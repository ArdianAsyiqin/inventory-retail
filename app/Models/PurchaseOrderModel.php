<?php
namespace App\Models;
use CodeIgniter\Model;

class PurchaseOrderModel extends Model
{
    protected $table         = 'purchase_order';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['po_number','supplier_id','store_id','order_date','expected_date','status','created_by','notes'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'supplier_id' => 'required|integer',
        'order_date'  => 'required|valid_date',
    ];

    public function getAllWithSupplier()
    {
        return $this->db->table('purchase_order po')
            ->select('po.*, s.name AS supplier_name')
            ->join('supplier s', 's.id = po.supplier_id', 'left')
            ->orderBy('po.id', 'DESC')
            ->get()->getResultArray();
    }

    public function getWithDetails($id)
    {
        $po = $this->db->table('purchase_order po')
            ->select('po.*, s.name AS supplier_name')
            ->join('supplier s', 's.id = po.supplier_id', 'left')
            ->where('po.id', $id)
            ->get()->getRowArray();

        if ($po) {
            $po['details'] = $this->db->table('po_detail pd')
                ->select('pd.*, p.name AS product_name, p.unit')
                ->join('product p', 'p.id = pd.product_id', 'left')
                ->where('pd.po_id', $id)
                ->get()->getResultArray();
        }

        return $po;
    }

    // Generate nomor PO otomatis: PO-20240101-001
    public function generatePoNumber()
    {
        $prefix = 'PO-' . date('Ymd') . '-';
        $last   = $this->db->table('purchase_order')
            ->like('po_number', $prefix, 'after')
            ->orderBy('id', 'DESC')
            ->limit(1)
            ->get()->getRowArray();

        $seq = $last ? ((int) substr($last['po_number'], -3)) + 1 : 1;
        return $prefix . str_pad($seq, 3, '0', STR_PAD_LEFT);
    }
}