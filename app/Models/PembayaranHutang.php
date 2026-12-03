<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PembayaranHutang extends Model
{
    protected $table = 'pembayaran_hutang';
    protected $primaryKey = 'id_pembayaran';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_pembayaran',
        'id_hutang',
        'id_user',
        'tanggal_bayar',
        'jumlah_bayar',
        'metode_pembayaran',
        'referensi_bank',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_bayar' => 'datetime',
            'jumlah_bayar' => 'decimal:2',
        ];
    }

    public function hutang()
    {
        return $this->belongsTo(Hutang::class, 'id_hutang', 'id_hutang');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}
