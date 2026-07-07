<?php
namespace App\Controllers\Inventory;
use App\Controllers\BaseController;
use App\Models\TransferRequestModel;
use App\Models\TransferRequestDetailModel;
use App\Models\PickingListModel;
use App\Models\PickingDetailModel;
use App\Models\ProductModel;
use App\Models\LocationModel;

class TransferController extends BaseController
{
    protected $model, $detailModel, $pickingModel, $pickingDetailModel;
    protected $productModel, $locationModel;

    public function __construct()
    {
        $this->model              = new TransferRequestModel();
        $this->detailModel        = new TransferRequestDetailModel();
        $this->pickingModel       = new PickingListModel();
        $this->pickingDetailModel = new PickingDetailModel();
        $this->productModel       = new ProductModel();
        $this->locationModel      = new LocationModel();
        helper('role');
    }

    // ── Transfer Request ──────────────────────────────────────

    public function index()
    {
        // Hitung pending untuk notifikasi
        $pending_count = $this->model->where('status', 'PENDING')->countAllResults();

        return view('inventory/transfer/index', [
            'title'         => 'Transfer Request',
            'transfers'     => $this->model->getAllWithStore(),
            'pending_count' => $pending_count,
        ]);
    }

    public function create()
    {
        return view('inventory/transfer/form', [
            'title'      => 'Buat Transfer Request',
            'products'   => $this->productModel->where('is_active', 1)->findAll(),
            'warehouses' => $this->locationModel->whereIn('location_type', ['WAREHOUSE'])->findAll(),
            'shelves'    => $this->locationModel->whereIn('location_type', ['SHELF', 'BIN'])->findAll(),
        ]);
    }

    public function store()
    {
        $db = \Config\Database::connect();
        $db->transStart();

        $requestNumber = $this->model->generateRequestNumber();

        $trId = $this->model->insert([
            'request_number' => $requestNumber,
            'store_id'       => 1,
            'request_date'   => $this->request->getPost('request_date'),
            'status'         => 'PENDING',
            'notes'          => $this->request->getPost('notes'),
            'created_by'     => session()->get('user_id'),
        ], true);

        $productIds      = $this->request->getPost('product_id');
        $qtyRequesteds   = $this->request->getPost('qty_requested');
        $fromLocationIds = $this->request->getPost('from_location_id');
        $toLocationIds   = $this->request->getPost('to_location_id');

        foreach ($productIds as $i => $productId) {
            if (empty($productId)) continue;
            $qty = (float)($qtyRequesteds[$i] ?? 0);
            if ($qty <= 0) continue;

            $this->detailModel->insert([
                'transfer_request_id' => $trId,
                'product_id'          => $productId,
                'qty_requested'       => $qty,
                'qty_approved'        => $qty,
                'from_location_id'    => $fromLocationIds[$i] ?: null,
                'to_location_id'      => $toLocationIds[$i] ?: null,
            ]);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->with('error', 'Gagal menyimpan transfer request.');
        }

        return redirect()->to('/inventory/transfer')
                         ->with('success', "Transfer Request {$requestNumber} berhasil dibuat. Menunggu persetujuan Manager.");
    }

    public function show($id)
    {
        $tr = $this->model->getWithDetails($id);
        if (!$tr) {
            return redirect()->to('/inventory/transfer')->with('error', 'Data tidak ditemukan.');
        }

        $picking = $this->pickingModel->where('transfer_request_id', $id)->first();

        // Riwayat approval
        $db = \Config\Database::connect();
        $logs = $db->table('transfer_approval_log tal')
            ->select('tal.*, u.name AS actor_name')
            ->join('users u', 'u.id = tal.user_id', 'left')
            ->where('tal.transfer_request_id', $id)
            ->orderBy('tal.created_at', 'ASC')
            ->get()->getResultArray();

        return view('inventory/transfer/show', [
            'title'   => 'Detail Transfer: ' . $tr['request_number'],
            'tr'      => $tr,
            'picking' => $picking,
            'logs'    => $logs,
        ]);
    }

    public function approve($id)
    {
        // Hanya manager yang bisa approve
        require_role('manager', 'admin_gudang');

        $tr = $this->model->find($id);
        if (!$tr || $tr['status'] !== 'PENDING') {
            return redirect()->back()->with('error', 'Transfer tidak bisa disetujui.');
        }

        $db = \Config\Database::connect();
        $db->transStart();

        // Update status
        $this->model->update($id, ['status' => 'APPROVED']);

        // Catat log approval
        $db->table('transfer_approval_log')->insert([
            'transfer_request_id' => $id,
            'user_id'             => session()->get('user_id'),
            'action'              => 'APPROVED',
            'notes'               => 'Disetujui oleh ' . session()->get('user_name'),
            'created_at'          => date('Y-m-d H:i:s'),
        ]);

        // Buat picking list otomatis
        $pickNumber = $this->pickingModel->generatePickNumber();
        $pickId = $this->pickingModel->insert([
            'transfer_request_id' => $id,
            'pick_number'         => $pickNumber,
            'status'              => 'READY',
            'assigned_to'         => session()->get('user_id'),
        ], true);

        // Buat picking detail
        $details = $this->detailModel->where('transfer_request_id', $id)->findAll();
        foreach ($details as $d) {
            $this->pickingDetailModel->insert([
                'picking_list_id'    => $pickId,
                'transfer_detail_id' => $d['id'],
                'product_id'         => $d['product_id'],
                'from_location_id'   => $d['from_location_id'],
                'qty_picked'         => $d['qty_approved'] ?? $d['qty_requested'],
                'status'             => 'PICKED',
            ]);
        }

        // Update status ke IN_PICKING
        $this->model->update($id, ['status' => 'IN_PICKING']);

        $db->transComplete();

        return redirect()->to("/inventory/transfer/show/{$id}")
                         ->with('success', "Transfer disetujui. Picking List {$pickNumber} berhasil dibuat.");
    }

    public function reject($id)
    {
        // Hanya manager yang bisa reject
        require_role('manager', 'admin_gudang');

        $tr = $this->model->find($id);
        if (!$tr || $tr['status'] !== 'PENDING') {
            return redirect()->back()->with('error', 'Transfer tidak bisa ditolak.');
        }

        $notes = $this->request->getPost('reject_notes') ?? 'Ditolak oleh manager';

        $db = \Config\Database::connect();
        $this->model->update($id, ['status' => 'CANCELLED']);

        $db->table('transfer_approval_log')->insert([
            'transfer_request_id' => $id,
            'user_id'             => session()->get('user_id'),
            'action'              => 'REJECTED',
            'notes'               => $notes,
            'created_at'          => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/inventory/transfer')
                         ->with('error', 'Transfer Request ditolak.');
    }

    public function cancel($id)
    {
        $tr = $this->model->find($id);
        if ($tr && in_array($tr['status'], ['PENDING'])) {
            $this->model->update($id, ['status' => 'CANCELLED']);
            return redirect()->to('/inventory/transfer')->with('success', 'Transfer request dibatalkan.');
        }
        return redirect()->back()->with('error', 'Transfer tidak bisa dibatalkan.');
    }

    // ── Picking List ──────────────────────────────────────────

    public function pickingIndex()
    {
        return view('inventory/picking/index', [
            'title'    => 'Picking List',
            'pickings' => $this->pickingModel->getAllWithRequest(),
        ]);
    }

    public function pickingShow($id)
    {
        $pl = $this->pickingModel->getWithDetails($id);
        if (!$pl) {
            return redirect()->to('/inventory/picking')->with('error', 'Data tidak ditemukan.');
        }

        return view('inventory/picking/show', [
            'title' => 'Detail Picking: ' . $pl['pick_number'],
            'pl'    => $pl,
        ]);
    }

    public function pickingComplete($id)
    {
        $pl = $this->pickingModel->find($id);
        if (!$pl || $pl['status'] === 'DONE') {
            return redirect()->back()->with('error', 'Picking sudah selesai.');
        }

        $db = \Config\Database::connect();
        $db->transStart();

        $details = $this->pickingDetailModel->where('picking_list_id', $id)->findAll();

        foreach ($details as $d) {
            $qty       = (float)$d['qty_picked'];
            $fromLocId = $d['from_location_id'];
            $trDetail  = $this->detailModel->find($d['transfer_detail_id']);
            $toLocId   = $trDetail['to_location_id'] ?? null;

            // Kurangi stok dari lokasi asal
            if ($fromLocId && $qty > 0) {
                $invFrom = $db->table('inventory')
                    ->where('product_id', $d['product_id'])
                    ->where('location_id', $fromLocId)
                    ->get()->getRowArray();

                if ($invFrom) {
                    $db->table('inventory')
                        ->where('id', $invFrom['id'])
                        ->update(['qty_on_hand' => max(0, $invFrom['qty_on_hand'] - $qty)]);
                }
            }

            // Tambah stok di lokasi tujuan
            if ($toLocId && $qty > 0) {
                $invTo = $db->table('inventory')
                    ->where('product_id', $d['product_id'])
                    ->where('location_id', $toLocId)
                    ->get()->getRowArray();

                if ($invTo) {
                    $db->table('inventory')
                        ->where('id', $invTo['id'])
                        ->update(['qty_on_hand' => $invTo['qty_on_hand'] + $qty]);
                } else {
                    $db->table('inventory')->insert([
                        'product_id'  => $d['product_id'],
                        'location_id' => $toLocId,
                        'qty_on_hand' => $qty,
                    ]);
                }
            }

            // Catat stock movement
            $db->table('stock_movement')->insert([
                'product_id'       => $d['product_id'],
                'from_location_id' => $fromLocId,
                'to_location_id'   => $toLocId,
                'movement_type'    => 'PICKING',
                'qty_change'       => $qty,
                'reference_type'   => 'picking_list',
                'reference_id'     => $id,
                'created_by'       => session()->get('user_id'),
                'created_at'       => date('Y-m-d H:i:s'),
            ]);
        }

        $this->pickingModel->update($id, [
            'status'   => 'DONE',
            'end_time' => date('Y-m-d H:i:s'),
        ]);

        $this->model->update($pl['transfer_request_id'], ['status' => 'COMPLETED']);

        $db->transComplete();

        return redirect()->to("/inventory/picking/show/{$id}")
                         ->with('success', 'Picking selesai. Stok berhasil dipindahkan.');
    }
}