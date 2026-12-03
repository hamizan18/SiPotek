<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resep extends Model
{
    protected $table = 'resep';
    protected $primaryKey = 'id_resep';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_resep',
        'id_user',
        'no_resep',
        'nama_pasien',
        'nama_dokter',
        'apoteker_pemeriksa',
        'tanggal',
        'keterangan',
        'diskon',
        'total_harga',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'datetime',
            'diskon' => 'decimal:2',
            'total_harga' => 'decimal:2',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function details()
    {
        return $this->hasMany(DetailResep::class, 'id_resep', 'id_resep');
    }
}
