<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Obat extends Model
{
    protected $table = 'obat';
    protected $primaryKey = 'id_obat';
    public $incrementing = false;
    protected $keyType = 'string';

    public const GOLONGAN_LIST = [
        'Bebas' => 'Tanpa resep; edukasi penggunaan.',
        'Bebas Terbatas' => 'Tanpa resep; perhatikan peringatan.',
        'Keras' => 'Resep wajib; validasi Apoteker.',
        'Psikotropika' => 'Resep & otorisasi Apoteker; catat identitas.',
        'Narkotika' => 'Resep & otorisasi Apoteker; pencatatan khusus.',
    ];

    protected $fillable = [
        'id_obat',
        'id_kategori',
        'nama_obat',
        'merek',
        'golongan',
        'satuan_kecil',
        'satuan_besar',
        'isi_per_box',
        'harga_beli',
        'persen_untung',
        'harga_jual',
        'stok',
        'minimum_stok',
        'maksimum_stok',
        'status',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'isi_per_box' => 'integer',
            'harga_beli' => 'decimal:2',
            'persen_untung' => 'decimal:2',
            'harga_jual' => 'decimal:2',
            'stok' => 'integer',
            'minimum_stok' => 'integer',
            'maksimum_stok' => 'integer',
        ];
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    public function batches()
    {
        return $this->hasMany(BatchObat::class, 'id_obat', 'id_obat');
    }

    public function detailPembelian()
    {
        return $this->hasMany(DetailPembelian::class, 'id_obat', 'id_obat');
    }

    public function detailPenjualan()
    {
        return $this->hasMany(DetailPenjualan::class, 'id_obat', 'id_obat');
    }

    public function riwayatStok()
    {
        return $this->hasMany(RiwayatStok::class, 'id_obat', 'id_obat');
    }

    public function wajibResep(): bool
    {
        return in_array($this->golongan, ['Keras', 'Psikotropika', 'Narkotika'], true);
    }

    /**
     * Formula resmi sesuai dokumen revisi:
     * harga_pokok = harga_beli * (1 + ppn/100)
     * harga_jual = harga_pokok * (1 + persen_untung/100)
     */
    public static function hitungHargaPokok(float $hargaBeli, float $ppnPersen): float
    {
        return round($hargaBeli * (1 + ($ppnPersen / 100)), 2);
    }

    public static function hitungHargaJual(float $hargaBeli, float $ppnPersen, float $persenUntung): float
    {
        $hargaPokok = self::hitungHargaPokok($hargaBeli, $ppnPersen);

        return round($hargaPokok * (1 + ($persenUntung / 100)), 2);
    }

    public function syncStokLayakJual(): int
    {
        $today = Carbon::today()->toDateString();

        $stokAktif = BatchObat::query()
            ->join('detail_pembelian', 'batch_obat.id_detail_pembelian', '=', 'detail_pembelian.id_detail_pembelian')
            ->where('batch_obat.id_obat', $this->id_obat)
            ->where('batch_obat.stok_batch', '>', 0)
            ->whereDate('detail_pembelian.tanggal_kedaluwarsa', '>', $today)
            ->sum('batch_obat.stok_batch');

        $this->stok = (int) $stokAktif;
        $this->save();

        return $this->stok;
    }

    public function getKedaluwarsaTerdekatAttribute(): ?Carbon
    {
        $today = Carbon::today()->toDateString();

        $date = BatchObat::query()
            ->join('detail_pembelian', 'batch_obat.id_detail_pembelian', '=', 'detail_pembelian.id_detail_pembelian')
            ->where('batch_obat.id_obat', $this->id_obat)
            ->where('batch_obat.stok_batch', '>', 0)
            ->whereDate('detail_pembelian.tanggal_kedaluwarsa', '>', $today)
            ->orderBy('detail_pembelian.tanggal_kedaluwarsa')
            ->value('detail_pembelian.tanggal_kedaluwarsa');

        return $date ? Carbon::parse($date) : null;
    }

    public function isStokMenipis(): bool
    {
        return $this->stok <= $this->minimum_stok;
    }

    public function isStokBerlebih(): bool
    {
        return $this->maksimum_stok > 0 && $this->stok > $this->maksimum_stok;
    }
}
