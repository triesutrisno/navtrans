<?php

namespace App\Models;

use App\Models\Uom;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Konversi extends Model
{
    use SoftDeletes;
    protected $table = 'm_konversi';
    protected $primaryKey = 'konversi_id';

    protected $fillable = [
        'uom_id',
        'uom_id_konversi',
        /*'uom_kode_konversi',
        'uom_nama_konversi',*/
        'uom_nilai_konversi',
        'konversi_status',
        'created_by',
        'updated_by',
        'deleted_by',
        'flag_deleted',
    ];

    public function relasiwithuom()
    {
        return $this->belongsTo(Uom::class, 'uom_id', 'uom_id');
    }

    public function relasiwithuom2()
    {
        return $this->belongsTo(Uom::class, 'uom_id_konversi', 'uom_id');
    }
}
