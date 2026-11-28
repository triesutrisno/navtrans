<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Uom extends Model
{
    use SoftDeletes;
    protected $table = 'm_uom';
    protected $primaryKey = 'uom_id';

    protected $fillable = [
        'uom_kode',
        'uom_nama',
        'uom_status',
        'created_by',
        'updated_by',
        'deleted_by',
        'flag_deleted',
    ];
}
