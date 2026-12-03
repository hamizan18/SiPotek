<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    protected $table = 'pengaturan';
    protected $primaryKey = 'id_pengaturan';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_pengaturan',
        'ppn_persen',
        'persen_untung_default',
        'persen_zakat',
        'dasar_zakat',
        'kas_bank_usaha',
        'piutang_tertagih',
        'alasan_perubahan',
        'diperbarui_oleh',
    ];

    protected function casts(): array
    {
        return [
            'ppn_persen' => 'decimal:2',
            'persen_untung_default' => 'decimal:2',
            'persen_zakat' => 'decimal:2',
            'kas_bank_usaha' => 'decimal:2',
            'piutang_tertagih' => 'decimal:2',
        ];
    }

    public static function current(): self
    {
        return self::firstOrCreate(
            ['id_pengaturan' => 'CFG001'],
            [
                'ppn_persen' => 11.00,
                'persen_untung_default' => 20.00,
                'persen_zakat' => 2.50,
                'dasar_zakat' => 'Laba Bersih',
                'kas_bank_usaha' => 15000000,
                'piutang_tertagih' => 5000000,
                'alasan_perubahan' => 'Pengaturan awal Apotek Mandiri Lhokseumawe',
                'diperbarui_oleh' => 'Sistem',
            ]
        );
    }
}
