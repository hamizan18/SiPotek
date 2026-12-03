<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $table = 'penjualan';
    protected $primaryKey = 'id_penjualan';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_penjualan',
        'id_user',
        'tanggal_transaksi',
        'jenis_penjualan',
        'no_resep',
        'nama_pasien',
        'nama_dokter',
        'apoteker_pemeriksa',
        'metode_bayar',
        'diskon',
        'total_harga',
        'jumlah_bayar',
        'kembalian',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_transaksi' => 'datetime',
            'diskon' => 'decimal:2',
            'total_harga' => 'decimal:2',
            'jumlah_bayar' => 'decimal:2',
            'kembalian' => 'decimal:2',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function details()
    {
        return $this->hasMany(DetailPenjualan::class, 'id_penjualan', 'id_penjualan');
    }

    public function getSubtotalSebelumDiskonAttribute(): float
    {
        return (float) $this->total_harga + (float) $this->diskon;
    }
}
