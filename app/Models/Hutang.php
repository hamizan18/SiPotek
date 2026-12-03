<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Hutang extends Model
{
    protected $table = 'hutang';
    protected $primaryKey = 'id_hutang';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_hutang',
        'id_pembelian',
        'id_distributor',
        'total_hutang',
        'total_dibayar',
        'sisa_hutang',
        'tanggal_jatuh_tempo',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'total_hutang' => 'decimal:2',
            'total_dibayar' => 'decimal:2',
            'sisa_hutang' => 'decimal:2',
            'tanggal_jatuh_tempo' => 'date',
        ];
    }

    public function pembelian()
    {
        return $this->belongsTo(Pembelian::class, 'id_pembelian', 'id_pembelian');
    }

    public function distributor()
    {
        return $this->belongsTo(Distributor::class, 'id_distributor', 'id_distributor');
    }

    public function pembayaran()
    {
        return $this->hasMany(PembayaranHutang::class, 'id_hutang', 'id_hutang')->orderByDesc('tanggal_bayar');
    }

    public function isTerlambat(): bool
    {
        return $this->status !== 'Lunas' && $this->tanggal_jatuh_tempo->lt(Carbon::today());
    }

    public function getHariTerlambatAttribute(): int
    {
        if (! $this->isTerlambat()) {
            return 0;
        }

        return (int) $this->tanggal_jatuh_tempo->diffInDays(Carbon::today());
    }
}
