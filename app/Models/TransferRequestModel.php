<?php
namespace App\Models;
use CodeIgniter\Model;

class TransferRequestModel extends Model
{
    protected $table         = 'transfer_request';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['request_number','store_id','request_date','status','notes','created_by'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getAllWithStore()
    {
        return $this->db->table('transfer_request tr')
            ->select('tr.*, s.name AS store_name, u.name AS created_by_name')
            ->join('store s', 's.id = tr.store_id', 'left')
            ->join('users u', 'u.id = tr.created_by', 'left')
            ->orderBy('tr.id', 'DESC')
            ->get()->getResultArray();
    }

    public function getWithDetails($id)
    {
        $tr = $this->db->table('transfer_request tr')
            ->select('tr.*, s.name AS store_name, u.name AS created_by_name')
            ->join('store s', 's.id = tr.store_id', 'left')
            ->join('users u', 'u.id = tr.created_by', 'left')
            ->where('tr.id', $id)
            ->get()->getRowArray();

        if ($tr) {
            $tr['details'] = $this->db->table('transfer_request_detail trd')
                ->select('trd.*, p.name AS product_name, p.unit,
                          fl.code AS from_location_code, tl.code AS to_location_code')
                ->join('product p',   'p.id = trd.product_id',       'left')
                ->join('location fl', 'fl.id = trd.from_location_id', 'left')
                ->join('location tl', 'tl.id = trd.to_location_id',   'left')
                ->where('trd.transfer_request_id', $id)
                ->get()->getResultArray();
        }

        return $tr;
    }

    public function generateRequestNumber()
    {
        $prefix = 'TR-' . date('Ymd') . '-';
        $last   = $this->db->table('transfer_request')
            ->like('request_number', $prefix, 'after')
            ->orderBy('id', 'DESC')
            ->limit(1)
            ->get()->getRowArray();

        $seq = $last ? ((int) substr($last['request_number'], -3)) + 1 : 1;
        return $prefix . str_pad($seq, 3, '0', STR_PAD_LEFT);
    }
}