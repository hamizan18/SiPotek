<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembelian extends Model
{
    protected $table = 'pembelian';
    protected $primaryKey = 'id_pembelian';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_pembelian',
        'id_distributor',
        'id_user',
        'no_faktur',
        'no_po',
        'tanggal_faktur',
        'tanggal_input',
        'subtotal',
        'ppn',
        'total_harga',
        'status_bayar',
        'status_penerimaan',
        'tanggal_jatuh_tempo',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_faktur' => 'date',
            'tanggal_input' => 'datetime',
            'tanggal_jatuh_tempo' => 'date',
            'subtotal' => 'decimal:2',
            'ppn' => 'decimal:2',
            'total_harga' => 'decimal:2',
        ];
    }

    public function distributor()
    {
        return $this->belongsTo(Distributor::class, 'id_distributor', 'id_distributor');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function details()
    {
        return $this->hasMany(DetailPembelian::class, 'id_pembelian', 'id_pembelian');
    }

    public function hutang()
    {
        return $this->hasOne(Hutang::class, 'id_pembelian', 'id_pembelian');
    }
}
