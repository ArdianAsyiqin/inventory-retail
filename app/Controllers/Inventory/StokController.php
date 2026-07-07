<?php
namespace App\Controllers\Inventory;
use App\Controllers\BaseController;

class StokController extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function index()
    {
        $stok = $this->db->table('inventory i')
            ->select('
                p.sku,
                p.name AS product_name,
                p.unit,
                l.code AS location_code,
                l.name AS location_name,
                l.location_type,
                l.min_stock,
                l.max_stock,
                i.qty_on_hand,
                i.qty_allocated,
                (i.qty_on_hand - i.qty_allocated) AS qty_available
            ')
            ->join('product p',  'p.id = i.product_id',  'left')
            ->join('location l', 'l.id = i.location_id', 'left')
            ->where('i.qty_on_hand >', 0)
            ->orderBy('l.location_type')
            ->orderBy('p.name')
            ->get()->getResultArray();

        // Hitung status per baris
        foreach ($stok as &$row) {
            $available = $row['qty_available'];
            $min       = $row['min_stock'];

            if ($available <= 0) {
                $row['status'] = 'OUT';
            } elseif ($min > 0 && $available <= $min) {
                $row['status'] = 'LOW';
            } else {
                $row['status'] = 'NORMAL';
            }
        }

        // Hitung ringkasan
        $summary = [
            'total_produk'  => count(array_unique(array_column($stok, 'sku'))),
            'total_lokasi'  => count(array_unique(array_column($stok, 'location_code'))),
            'normal'        => count(array_filter($stok, fn($r) => $r['status'] === 'NORMAL')),
            'low'           => count(array_filter($stok, fn($r) => $r['status'] === 'LOW')),
            'out'           => count(array_filter($stok, fn($r) => $r['status'] === 'OUT')),
        ];

        return view('inventory/stok/index', [
            'title'   => 'Status Stok',
            'stok'    => $stok,
            'summary' => $summary,
        ]);
    }

    public function perProduk()
    {
        $data = $this->db->table('inventory i')
            ->select('
                p.id AS product_id,
                p.sku,
                p.name AS product_name,
                p.unit,
                SUM(i.qty_on_hand) AS total_on_hand,
                SUM(i.qty_allocated) AS total_allocated,
                SUM(i.qty_on_hand - i.qty_allocated) AS total_available
            ')
            ->join('product p', 'p.id = i.product_id', 'left')
            ->groupBy('p.id')
            ->orderBy('p.name')
            ->get()->getResultArray();

        return view('inventory/stok/per_produk', [
            'title' => 'Stok Per Produk',
            'data'  => $data,
        ]);
    }

    public function perLokasi()
    {
        $data = $this->db->table('inventory i')
            ->select('
                l.code AS location_code,
                l.name AS location_name,
                l.location_type,
                l.min_stock,
                l.max_stock,
                COUNT(DISTINCT i.product_id) AS jumlah_produk,
                SUM(i.qty_on_hand) AS total_on_hand
            ')
            ->join('location l', 'l.id = i.location_id', 'left')
            ->groupBy('l.id')
            ->orderBy('l.location_type')
            ->get()->getResultArray();

        return view('inventory/stok/per_lokasi', [
            'title' => 'Stok Per Lokasi',
            'data'  => $data,
        ]);
    }
}