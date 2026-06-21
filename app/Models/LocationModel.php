<?php
namespace App\Models;
use CodeIgniter\Model;

class LocationModel extends Model
{
    protected $table         = 'location';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['store_id','code','name','location_type','parent_id','capacity','min_stock','max_stock','is_active'];
    protected $useTimestamps = false;

    protected $validationRules = [
        'code'          => 'required|max_length[50]|is_unique[location.code,id,{id}]',
        'location_type' => 'required|in_list[RECEIVING,WAREHOUSE,SHELF,BIN]',
    ];

    public function getAllWithParent()
    {
        return $this->db->table('location l')
            ->select('l.*, p.name AS parent_name')
            ->join('location p', 'p.id = l.parent_id', 'left')
            ->orderBy('l.id', 'ASC')
            ->get()->getResultArray();
    }
}