<?php

namespace App\Models;

use App\Models\Uom;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Material extends Model
{
    use SoftDeletes;
    protected $table = 'm_material';
    protected $primaryKey = 'material_id';

    protected $fillable = [
        'uom_id',
        'material_kode',
        'material_nama',
        'material_status',
        'created_by',
        'updated_by',
        'deleted_by',
        'flag_deleted',
    ];

    public function relasiwithuom()
    {
        return $this->belongsTo(Uom::class, 'uom_id', 'uom_id');
    }
}
