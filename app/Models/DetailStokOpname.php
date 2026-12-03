<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailStokOpname extends Model
{
    protected $table = 'detail_stok_opname';
    protected $primaryKey = 'id_detail_opname';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_detail_opname',
        'id_opname',
        'id_obat',
        'id_batch',
        'stok_sistem',
        'stok_fisik',
        'selisih',
        'tindak_lanjut',
        'alasan',
    ];

    protected function casts(): array
    {
        return [
            'stok_sistem' => 'integer',
            'stok_fisik' => 'integer',
            'selisih' => 'integer',
        ];
    }

    public function opname()
    {
        return $this->belongsTo(StokOpname::class, 'id_opname', 'id_opname');
    }

    public function obat()
    {
        return $this->belongsTo(Obat::class, 'id_obat', 'id_obat');
    }

    public function batch()
    {
        return $this->belongsTo(BatchObat::class, 'id_batch', 'id_batch');
    }
}
