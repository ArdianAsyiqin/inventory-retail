<?php
namespace App\Controllers\Purchasing;
use App\Controllers\BaseController;
use App\Models\PurchaseOrderModel;
use App\Models\PoDetailModel;
use App\Models\SupplierModel;
use App\Models\ProductModel;

class PurchaseOrderController extends BaseController
{
    protected $model, $detailModel, $supplierModel, $productModel;

    public function __construct()
    {
        $this->model         = new PurchaseOrderModel();
        $this->detailModel   = new PoDetailModel();
        $this->supplierModel = new SupplierModel();
        $this->productModel  = new ProductModel();
    }

    public function index()
    {
        return view('purchasing/purchase_order/index', [
            'title' => 'Purchase Order',
            'pos'   => $this->model->getAllWithSupplier(),
        ]);
    }

    public function create()
    {
        return view('purchasing/purchase_order/form', [
            'title'     => 'Buat Purchase Order',
            'po'        => null,
            'suppliers' => $this->supplierModel->where('is_active', 1)->findAll(),
            'products'  => $this->productModel->where('is_active', 1)->findAll(),
        ]);
    }

    public function store()
    {
        $db = \Config\Database::connect();
        $db->transStart();

        $poNumber = $this->model->generatePoNumber();

        $poId = $this->model->insert([
            'po_number'     => $poNumber,
            'supplier_id'   => $this->request->getPost('supplier_id'),
            'store_id'      => 1,
            'order_date'    => $this->request->getPost('order_date'),
            'expected_date' => $this->request->getPost('expected_date') ?: null,
            'status'        => 'ORDERED',
            'created_by'    => session()->get('user_id'),
            'notes'         => $this->request->getPost('notes'),
        ], true);

        // Simpan detail produk
        $productIds  = $this->request->getPost('product_id');
        $qtyOrders   = $this->request->getPost('qty_order');
        $unitPrices  = $this->request->getPost('unit_price');

        foreach ($productIds as $i => $productId) {
            if (empty($productId)) continue;
            $qty   = (float)($qtyOrders[$i] ?? 0);
            $price = (float)($unitPrices[$i] ?? 0);
            if ($qty <= 0) continue;

            $this->detailModel->insert([
                'po_id'      => $poId,
                'product_id' => $productId,
                'qty_order'  => $qty,
                'unit_price' => $price,
                'line_total' => $qty * $price,
            ]);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->with('error', 'Gagal menyimpan PO.');
        }

        return redirect()->to('/purchasing/po')->with('success', "PO {$poNumber} berhasil dibuat.");
    }

    public function show($id)
    {
        $po = $this->model->getWithDetails($id);
        if (!$po) return redirect()->to('/purchasing/po')->with('error', 'PO tidak ditemukan.');

        return view('purchasing/purchase_order/show', [
            'title' => 'Detail PO: ' . $po['po_number'],
            'po'    => $po,
        ]);
    }

    public function updateStatus($id)
    {
        $status = $this->request->getPost('status');
        $allowed = ['DRAFT','ORDERED','PARTIAL','RECEIVED','CANCELLED'];
        if (!in_array($status, $allowed)) {
            return redirect()->back()->with('error', 'Status tidak valid.');
        }
        $this->model->update($id, ['status' => $status]);
        return redirect()->to("/purchasing/po/show/{$id}")->with('success', 'Status PO diperbarui.');
    }

    public function delete($id)
    {
        $po = $this->model->find($id);
        if ($po && $po['status'] === 'DRAFT') {
            $this->detailModel->where('po_id', $id)->delete();
            $this->model->delete($id);
            return redirect()->to('/purchasing/po')->with('success', 'PO berhasil dihapus.');
        }
        return redirect()->to('/purchasing/po')->with('error', 'Hanya PO berstatus DRAFT yang bisa dihapus.');
    }
}