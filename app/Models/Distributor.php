<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Distributor extends Model
{
    protected $table = 'distributor';
    protected $primaryKey = 'id_distributor';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_distributor',
        'nama_distributor',
        'kontak_person',
        'kota',
        'alamat',
        'no_telepon',
        'email',
        'termin_hari',
        'rekening_bank',
        'atas_nama_rekening',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'termin_hari' => 'integer',
        ];
    }

    public function pembelian()
    {
        return $this->hasMany(Pembelian::class, 'id_distributor', 'id_distributor');
    }

    public function hutang()
    {
        return $this->hasMany(Hutang::class, 'id_distributor', 'id_distributor');
    }
}
