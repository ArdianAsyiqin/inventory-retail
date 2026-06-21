<?php
namespace App\Models;
use CodeIgniter\Model;

class PickingDetailModel extends Model
{
    protected $table         = 'picking_detail';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['picking_list_id','transfer_detail_id','product_id','from_location_id','batch_id','qty_picked','status'];
    protected $useTimestamps = false;
}