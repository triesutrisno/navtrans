<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Customer;
use App\Models\Material;
use App\Models\Lokasi;
use App\Models\Uom;
use App\Models\Jenisorder;
use App\Models\Jenisfleet;

class Order extends Model
{
    use SoftDeletes;
    protected $table = 'order';
    protected $primaryKey = 'order_id';

    protected $fillable = [
        'customer_id',
        'material_id',
        'uom_id',
        'jns_order_id',
        'plant',
        'shipto',
        'jns_fleet_id',
        'order_number',
        'order_date',
        'tgl_kirim',
        'tgl_rencana_kedatangan',
        'tgl_expired',
        'qty',
        'ton_qty',
        'qty_rilis',
        'ton_qty_rilis',
        'qty_sisa',
        'ton_qty_sisa',
        'order_kategori',
        'order_status',
        'created_by',
        'updated_by',
        'deleted_by',
        'flag_deleted',
    ];

    public function rcustomer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    public function rmaterial()
    {
        return $this->belongsTo(Material::class, 'material_id', 'material_id');
    }

    public function rplant()
    {
        return $this->belongsTo(Lokasi::class, 'plant', 'id');
    }

    public function rshipto()
    {
        return $this->belongsTo(Lokasi::class, 'shipto', 'id');
    }

    public function ruom()
    {
        return $this->belongsTo(Uom::class, 'uom_id', 'uom_id');
    }

    public function rjnsorder()
    {
        return $this->belongsTo(Jenisorder::class, 'jns_order_id', 'jns_order_id');
    }

    public function rjnsfleet()
    {
        return $this->belongsTo(Jenisfleet::class, 'jns_fleet_id', 'jns_fleet_id');
    }
}
