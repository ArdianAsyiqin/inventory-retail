<?php
namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\SupplierModel;
use App\Models\ProductModel;
use App\Models\LocationModel;

class Dashboard extends Controller
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        // Statistik utama
        $total_supplier = (new SupplierModel())->where('is_active', 1)->countAllResults();
        $total_product  = (new ProductModel())->where('is_active', 1)->countAllResults();
        $total_location = (new LocationModel())->where('is_active', 1)->countAllResults();

        // Total stok keseluruhan
        $total_stok = $this->db->table('inventory')
            ->selectSum('qty_on_hand')
            ->get()->getRow()->qty_on_hand ?? 0;

        // Produk low stock (stok tersedia <= min_stock)
        $low_stock = $this->db->table('inventory i')
            ->select('p.sku, p.name AS product_name, p.unit,
                      l.code AS location_code, l.name AS location_name,
                      l.min_stock, i.qty_on_hand,
                      (i.qty_on_hand - i.qty_allocated) AS qty_available')
            ->join('product p',  'p.id = i.product_id',  'left')
            ->join('location l', 'l.id = i.location_id', 'left')
            ->where('l.min_stock > 0')
            ->where('(i.qty_on_hand - i.qty_allocated) <= l.min_stock')
            ->where('i.qty_on_hand >', 0)
            ->orderBy('qty_available', 'ASC')
            ->limit(10)
            ->get()->getResultArray();

        // Produk out of stock
        $out_of_stock = $this->db->table('inventory i')
            ->select('p.sku, p.name AS product_name, p.unit,
                      l.code AS location_code')
            ->join('product p',  'p.id = i.product_id',  'left')
            ->join('location l', 'l.id = i.location_id', 'left')
            ->where('i.qty_on_hand <=', 0)
            ->orderBy('p.name')
            ->limit(10)
            ->get()->getResultArray();

        // Transfer request pending
        $pending_transfer = $this->db->table('transfer_request tr')
            ->select('tr.request_number, tr.request_date, tr.status, u.name AS created_by_name')
            ->join('users u', 'u.id = tr.created_by', 'left')
            ->where('tr.status', 'PENDING')
            ->orderBy('tr.created_at', 'DESC')
            ->limit(5)
            ->get()->getResultArray();

        // PO yang masih open
        $open_po = $this->db->table('purchase_order po')
            ->select('po.po_number, po.order_date, po.status, s.name AS supplier_name')
            ->join('supplier s', 's.id = po.supplier_id', 'left')
            ->whereIn('po.status', ['DRAFT', 'ORDERED', 'PARTIAL'])
            ->orderBy('po.created_at', 'DESC')
            ->limit(5)
            ->get()->getResultArray();

        // Hitung jumlah stok kritis
        $total_low = $this->db->table('inventory i')
            ->join('location l', 'l.id = i.location_id')
            ->where('l.min_stock > 0')
            ->where('(i.qty_on_hand - i.qty_allocated) <= l.min_stock')
            ->where('i.qty_on_hand >', 0)
            ->countAllResults();

        $total_out = $this->db->table('inventory i')
            ->where('i.qty_on_hand <=', 0)
            ->countAllResults();

        return view('dashboard', [
            'title'            => 'Dashboard',
            'total_supplier'   => $total_supplier,
            'total_product'    => $total_product,
            'total_location'   => $total_location,
            'total_stok'       => $total_stok,
            'low_stock'        => $low_stock,
            'out_of_stock'     => $out_of_stock,
            'pending_transfer' => $pending_transfer,
            'open_po'          => $open_po,
            'total_low'        => $total_low,
            'total_out'        => $total_out,
        ]);
    }
}