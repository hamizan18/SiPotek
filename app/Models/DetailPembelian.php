<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPembelian extends Model
{
    protected $table = 'detail_pembelian';
    protected $primaryKey = 'id_detail_pembelian';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_detail_pembelian',
        'id_pembelian',
        'id_obat',
        'jumlah_box',
        'isi_per_box',
        'jumlah_satuan',
        'harga_beli_box',
        'harga_beli_satuan',
        'subtotal',
        'batch',
        'tanggal_kedaluwarsa',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_box' => 'integer',
            'isi_per_box' => 'integer',
            'jumlah_satuan' => 'integer',
            'harga_beli_box' => 'decimal:2',
            'harga_beli_satuan' => 'decimal:2',
            'subtotal' => 'decimal:2',
            'tanggal_kedaluwarsa' => 'date',
        ];
    }

    public function pembelian()
    {
        return $this->belongsTo(Pembelian::class, 'id_pembelian', 'id_pembelian');
    }

    public function obat()
    {
        return $this->belongsTo(Obat::class, 'id_obat', 'id_obat');
    }

    public function batchObat()
    {
        return $this->hasOne(BatchObat::class, 'id_detail_pembelian', 'id_detail_pembelian');
    }
}
