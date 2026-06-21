<?php
namespace App\Models;
use CodeIgniter\Model;

class InventoryModel extends Model
{
    protected $table         = 'inventory';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['product_id','location_id','batch_id','qty_on_hand','qty_allocated'];
    protected $useTimestamps = false;
}
