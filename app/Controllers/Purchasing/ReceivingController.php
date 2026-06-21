<?php
namespace App\Controllers\Purchasing;
use App\Controllers\BaseController;
use App\Models\ReceivingModel;
use App\Models\ReceivingDetailModel;
use App\Models\PurchaseOrderModel;
use App\Models\PoDetailModel;
use App\Models\SupplierModel;
use App\Models\ProductModel;
use App\Models\LocationModel;
use App\Models\InventoryModel;

class ReceivingController extends BaseController
{
    protected $model, $detailModel, $poModel, $poDetailModel;
    protected $supplierModel, $productModel, $locationModel;

    public function __construct()
    {
        $this->model         = new ReceivingModel();
        $this->detailModel   = new ReceivingDetailModel();
        $this->poModel       = new PurchaseOrderModel();
        $this->poDetailModel = new PoDetailModel();
        $this->supplierModel = new SupplierModel();
        $this->productModel  = new ProductModel();
        $this->locationModel = new LocationModel();
    }

    public function index()
    {
        return view('purchasing/receiving/index', [
            'title'      => 'Penerimaan Barang',
            'receivings' => $this->model->getAllWithSupplier(),
        ]);
    }

    public function create()
    {
        return view('purchasing/receiving/form', [
            'title'     => 'Tambah Penerimaan',
            'receiving' => null,
            'pos'       => $this->poModel->where('status !=', 'CANCELLED')
                                         ->where('status !=', 'RECEIVED')
                                         ->findAll(),
            'suppliers' => $this->supplierModel->where('is_active', 1)->findAll(),
            'products'  => $this->productModel->where('is_active', 1)->findAll(),
            'locations' => $this->locationModel->where('location_type', 'RECEIVING')->findAll(),
        ]);
    }

    public function getPoItems()
    {
        // AJAX: ambil detail item PO berdasarkan PO id
        $poId  = $this->request->getGet('po_id');
        $items = $this->db->table('po_detail pd')
            ->select('pd.id AS po_detail_id, pd.product_id, p.name AS product_name, p.unit, pd.qty_order, pd.qty_received')
            ->join('product p', 'p.id = pd.product_id')
            ->where('pd.po_id', $poId)
            ->get()->getResultArray();

        return $this->response->setJSON($items);
    }

    public function store()
    {
        $db = \Config\Database::connect();
        $db->transStart();

        $receiveNumber = $this->model->generateReceiveNumber();

        $receivingId = $this->model->insert([
            'receive_number' => $receiveNumber,
            'po_id'          => $this->request->getPost('po_id') ?: null,
            'supplier_id'    => $this->request->getPost('supplier_id'),
            'store_id'       => 1,
            'receive_date'   => $this->request->getPost('receive_date'),
            'delivery_note'  => $this->request->getPost('delivery_note'),
            'status'         => 'COMPLETED',
            'created_by'     => session()->get('user_id'),
            'notes'          => $this->request->getPost('notes'),
        ], true);

        $productIds    = $this->request->getPost('product_id');
        $qtyReceiveds  = $this->request->getPost('qty_received');
        $qtyDamageds   = $this->request->getPost('qty_damaged');
        $batchNumbers  = $this->request->getPost('batch_number');
        $expiredDates  = $this->request->getPost('expired_date');
        $locationIds   = $this->request->getPost('location_id');
        $poDetailIds   = $this->request->getPost('po_detail_id');

        foreach ($productIds as $i => $productId) {
            if (empty($productId)) continue;
            $qtyRecv    = (float)($qtyReceiveds[$i] ?? 0);
            $qtyDamaged = (float)($qtyDamageds[$i] ?? 0);
            $qtyGood    = $qtyRecv - $qtyDamaged;
            if ($qtyRecv <= 0) continue;

            $this->detailModel->insert([
                'receiving_id' => $receivingId,
                'product_id'   => $productId,
                'po_detail_id' => $poDetailIds[$i] ?: null,
                'qty_received' => $qtyRecv,
                'qty_good'     => $qtyGood,
                'qty_damaged'  => $qtyDamaged,
                'batch_number' => $batchNumbers[$i] ?: null,
                'expired_date' => $expiredDates[$i] ?: null,
                'location_id'  => $locationIds[$i] ?: null,
            ]);

            // Update stok inventory
            $this->updateInventory($productId, $locationIds[$i], $qtyGood);

            // Update qty_received di po_detail
            if (!empty($poDetailIds[$i])) {
                $pod = $this->poDetailModel->find($poDetailIds[$i]);
                if ($pod) {
                    $this->poDetailModel->update($poDetailIds[$i], [
                        'qty_received' => $pod['qty_received'] + $qtyRecv,
                    ]);
                }
            }
        }

        // Update status PO jika ada
        $poId = $this->request->getPost('po_id');
        if ($poId) {
            $this->updatePoStatus($poId);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->with('error', 'Gagal menyimpan penerimaan.');
        }

        return redirect()->to('/purchasing/receiving')->with('success', "Penerimaan {$receiveNumber} berhasil disimpan.");
    }

    private function updateInventory($productId, $locationId, $qty)
    {
        if (!$locationId || $qty <= 0) return;

        $existing = $this->db->table('inventory')
            ->where('product_id', $productId)
            ->where('location_id', $locationId)
            ->get()->getRowArray();

        if ($existing) {
            $this->db->table('inventory')
                ->where('id', $existing['id'])
                ->update(['qty_on_hand' => $existing['qty_on_hand'] + $qty]);
        } else {
            $this->db->table('inventory')->insert([
                'product_id'  => $productId,
                'location_id' => $locationId,
                'qty_on_hand' => $qty,
            ]);
        }
    }

    private function updatePoStatus($poId)
    {
        $details  = $this->poDetailModel->where('po_id', $poId)->findAll();
        $allDone  = true;
        $anyDone  = false;

        foreach ($details as $d) {
            if ($d['qty_received'] >= $d['qty_order']) {
                $anyDone = true;
            } else {
                $allDone = false;
            }
        }

        $status = $allDone ? 'RECEIVED' : ($anyDone ? 'PARTIAL' : 'ORDERED');
        $this->poModel->update($poId, ['status' => $status]);
    }

    public function show($id)
    {
        $recv = $this->model->getWithDetails($id);
        if (!$recv) return redirect()->to('/purchasing/receiving')->with('error', 'Data tidak ditemukan.');

        return view('purchasing/receiving/show', [
            'title'     => 'Detail Penerimaan: ' . $recv['receive_number'],
            'receiving' => $recv,
        ]);
    }
}