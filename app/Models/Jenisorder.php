<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Jenisorder extends Model
{
    use SoftDeletes;
    protected $table = 'jenis_order';
    protected $primaryKey = 'jns_order_id';

    protected $fillable = [
        'jns_order_kode',
        'jns_order_nama',
        'jns_order_keterangan',
        'prefix_order',
        'prefix_shipment',
        'jns_order_status',
        'created_by',
        'updated_by',
        'deleted_by',
        'flag_deleted',
    ];
}
