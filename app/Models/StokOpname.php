<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StokOpname extends Model
{
    protected $table = 'stok_opname';
    protected $primaryKey = 'id_opname';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_opname',
        'id_user',
        'tanggal',
        'keterangan',
        'status',
        'disetujui_oleh',
        'disetujui_pada',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'datetime',
            'disetujui_pada' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function details()
    {
        return $this->hasMany(DetailStokOpname::class, 'id_opname', 'id_opname');
    }
}
