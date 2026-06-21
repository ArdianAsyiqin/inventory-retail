<?php
namespace App\Models;
use CodeIgniter\Model;

class ReceivingModel extends Model
{
    protected $table         = 'receiving';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['receive_number','po_id','supplier_id','store_id','receive_date','delivery_note','status','created_by','notes'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getAllWithSupplier()
    {
        return $this->db->table('receiving r')
            ->select('r.*, s.name AS supplier_name, po.po_number')
            ->join('supplier s', 's.id = r.supplier_id', 'left')
            ->join('purchase_order po', 'po.id = r.po_id', 'left')
            ->orderBy('r.id', 'DESC')
            ->get()->getResultArray();
    }

    public function getWithDetails($id)
    {
        $recv = $this->db->table('receiving r')
            ->select('r.*, s.name AS supplier_name, po.po_number')
            ->join('supplier s', 's.id = r.supplier_id', 'left')
            ->join('purchase_order po', 'po.id = r.po_id', 'left')
            ->where('r.id', $id)
            ->get()->getRowArray();

        if ($recv) {
            $recv['details'] = $this->db->table('receiving_detail rd')
                ->select('rd.*, p.name AS product_name, p.unit')
                ->join('product p', 'p.id = rd.product_id', 'left')
                ->where('rd.receiving_id', $id)
                ->get()->getResultArray();
        }

        return $recv;
    }

    public function generateReceiveNumber()
    {
        $prefix = 'RECV-' . date('Ymd') . '-';
        $last   = $this->db->table('receiving')
            ->like('receive_number', $prefix, 'after')
            ->orderBy('id', 'DESC')
            ->limit(1)
            ->get()->getRowArray();

        $seq = $last ? ((int) substr($last['receive_number'], -3)) + 1 : 1;
        return $prefix . str_pad($seq, 3, '0', STR_PAD_LEFT);
    }
}