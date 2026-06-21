<?php
namespace App\Models;
use CodeIgniter\Model;

class PickingListModel extends Model
{
    protected $table         = 'picking_list';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['transfer_request_id','pick_number','status','assigned_to','start_time','end_time'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';

    public function getAllWithRequest()
    {
        return $this->db->table('picking_list pl')
            ->select('pl.*, tr.request_number, u.name AS assigned_name')
            ->join('transfer_request tr', 'tr.id = pl.transfer_request_id', 'left')
            ->join('users u', 'u.id = pl.assigned_to', 'left')
            ->orderBy('pl.id', 'DESC')
            ->get()->getResultArray();
    }

    public function getWithDetails($id)
    {
        $pl = $this->db->table('picking_list pl')
            ->select('pl.*, tr.request_number, u.name AS assigned_name')
            ->join('transfer_request tr', 'tr.id = pl.transfer_request_id', 'left')
            ->join('users u', 'u.id = pl.assigned_to', 'left')
            ->where('pl.id', $id)
            ->get()->getRowArray();

        if ($pl) {
            $pl['details'] = $this->db->table('picking_detail pd')
                ->select('pd.*, p.name AS product_name, p.unit, l.code AS from_location_code')
                ->join('product p',   'p.id = pd.product_id',       'left')
                ->join('location l',  'l.id = pd.from_location_id', 'left')
                ->where('pd.picking_list_id', $id)
                ->get()->getResultArray();
        }

        return $pl;
    }

    public function generatePickNumber()
    {
        $prefix = 'PICK-' . date('Ymd') . '-';
        $last   = $this->db->table('picking_list')
            ->like('pick_number', $prefix, 'after')
            ->orderBy('id', 'DESC')
            ->limit(1)
            ->get()->getRowArray();

        $seq = $last ? ((int) substr($last['pick_number'], -3)) + 1 : 1;
        return $prefix . str_pad($seq, 3, '0', STR_PAD_LEFT);
    }
}