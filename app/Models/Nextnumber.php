<?php

namespace App\Models;

use App\Models\Jenisorder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Nextnumber extends Model
{
    use SoftDeletes;
    protected $table = 'next_number';
    protected $primaryKey = 'next_id';

    protected $fillable = [
        'jns_order_id',
        'tahun',
        'last_number_so',
        'last_number_shipment',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
        'flag_deleted',
    ];

    public function relasijnsorder()
    {
        return $this->belongsTo(Jenisorder::class, 'jns_order_id', 'jns_order_id');
    }
}
