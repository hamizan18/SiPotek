<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class BatchObat extends Model
{
    protected $table = 'batch_obat';
    protected $primaryKey = 'id_batch';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_batch',
        'id_obat',
        'id_detail_pembelian',
        'stok_batch',
    ];

    protected function casts(): array
    {
        return [
            'stok_batch' => 'integer',
        ];
    }

    public function obat()
    {
        return $this->belongsTo(Obat::class, 'id_obat', 'id_obat');
    }

    public function detailPembelian()
    {
        return $this->belongsTo(DetailPembelian::class, 'id_detail_pembelian', 'id_detail_pembelian');
    }

    public function getNomorBatchAttribute(): string
    {
        return $this->detailPembelian?->batch ?? $this->id_batch;
    }

    public function getTanggalKedaluwarsaAttribute(): ?Carbon
    {
        return $this->detailPembelian?->tanggal_kedaluwarsa;
    }

    public function getHargaBeliSatuanAttribute(): float
    {
        return (float) ($this->detailPembelian?->harga_beli_satuan ?? $this->obat?->harga_beli ?? 0);
    }

    public function isExpired(): bool
    {
        $exp = $this->tanggal_kedaluwarsa;

        return $exp !== null && $exp->lte(Carbon::today());
    }

    public function isNearExpiry(int $days = 90): bool
    {
        $exp = $this->tanggal_kedaluwarsa;

        return $exp !== null && $exp->gt(Carbon::today()) && $exp->lte(Carbon::today()->addDays($days));
    }

    public function getSisaHariAttribute(): ?int
    {
        $exp = $this->tanggal_kedaluwarsa;

        return $exp ? (int) Carbon::today()->diffInDays($exp, false) : null;
    }
}
