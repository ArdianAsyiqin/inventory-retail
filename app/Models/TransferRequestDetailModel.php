<?php
namespace App\Models;
use CodeIgniter\Model;

class TransferRequestDetailModel extends Model
{
    protected $table         = 'transfer_request_detail';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['transfer_request_id','product_id','qty_requested','qty_approved','from_location_id','to_location_id','batch_id'];
    protected $useTimestamps = false;
}