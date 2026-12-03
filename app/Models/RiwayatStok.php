<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatStok extends Model
{
    protected $table = 'riwayat_stok';
    protected $primaryKey = 'id_riwayat';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_riwayat',
        'id_obat',
        'id_batch',
        'id_user',
        'referensi',
        'tanggal',
        'jenis',
        'jumlah',
        'stok_akhir',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'datetime',
            'jumlah' => 'integer',
            'stok_akhir' => 'integer',
        ];
    }

    public function obat()
    {
        return $this->belongsTo(Obat::class, 'id_obat', 'id_obat');
    }

    public function batch()
    {
        return $this->belongsTo(BatchObat::class, 'id_batch', 'id_batch');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}
