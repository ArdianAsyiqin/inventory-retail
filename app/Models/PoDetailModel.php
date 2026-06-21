<?php
namespace App\Models;
use CodeIgniter\Model;

class PoDetailModel extends Model
{
    protected $table         = 'po_detail';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['po_id','product_id','qty_order','qty_received','unit_price','line_total','notes'];
    protected $useTimestamps = false;
}