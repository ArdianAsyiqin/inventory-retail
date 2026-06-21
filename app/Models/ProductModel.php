<?php
namespace App\Models;
use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table         = 'product';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['sku','barcode','name','category_id','unit','price_cost','price_sell','is_active'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';

    protected $validationRules = [
        'sku'  => 'required|max_length[50]|is_unique[product.sku,id,{id}]',
        'name' => 'required|max_length[255]',
        'unit' => 'required|max_length[20]',
    ];

    public function getAllWithCategory()
    {
        return $this->db->table('product p')
            ->select('p.*, c.name AS category_name')
            ->join('category c', 'c.id = p.category_id', 'left')
            ->orderBy('p.id', 'ASC')
            ->get()->getResultArray();
    }
}