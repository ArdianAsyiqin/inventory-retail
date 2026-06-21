<?php
namespace App\Models;
use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table         = 'category';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['name', 'parent_id'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';

    protected $validationRules = [
        'name' => 'required|max_length[100]',
    ];

    public function getAllWithParent()
    {
        return $this->db->table('category c')
            ->select('c.id, c.name, p.name AS parent_name, c.created_at')
            ->join('category p', 'p.id = c.parent_id', 'left')
            ->orderBy('c.id', 'ASC')
            ->get()->getResultArray();
    }
}