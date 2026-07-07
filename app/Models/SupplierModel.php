<?php
namespace App\Models;
use CodeIgniter\Model;

class SupplierModel extends Model
{
    protected $table         = 'supplier';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['code', 'name', 'contact_person', 'phone', 'address', 'is_active'];
    protected $useTimestamps = false;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'code' => 'required|max_length[50]|is_unique[supplier.code,id,{id}]',
        'name' => 'required|max_length[255]',
    ];
}