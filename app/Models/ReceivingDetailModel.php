<?php
namespace App\Models;
use CodeIgniter\Model;

class ReceivingDetailModel extends Model
{
    protected $table         = 'receiving_detail';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['receiving_id','product_id','po_detail_id','qty_received','qty_good','qty_damaged','batch_number','expired_date','location_id','notes'];
    protected $useTimestamps = false;
}