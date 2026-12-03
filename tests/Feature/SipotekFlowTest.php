<?php

namespace Tests\Feature;

use App\Models\BatchObat;
use App\Models\Hutang;
use App\Models\Obat;
use App\Models\Pembelian;
use App\Models\Pengaturan;
use App\Models\Penjualan;
use App\Models\Resep;
use App\Models\StokOpname;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SipotekFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_formula_harga_jual_otomatis_sesuai_dokumen(): void
    {
        // Dokumen revisi: Rp100.000 / 100 tablet = Rp1.000 + PPN 11% = Rp1.110 + 20% = Rp1.332
        $obat = Obat::findOrFail('OBT001');
        $this->assertEquals(1000.0, (float) $obat->harga_beli);
        $this->assertEquals(1332.0, (float) $obat->harga_jual);
    }

    public function test_semua_halaman_utama_dapat_diakses_admin_dengan_status_200(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();

        $urls = [
            '/',
            '/penjualan',
            '/penjualan/riwayat',
            '/cek-harga-resep',
            '/pembelian',
            '/pembelian/baru',
            '/hutang',
            '/persediaan',
            '/persediaan/pemantauan',
            '/stok-opname',
            '/stok-opname/baru',
            '/obat',
            '/obat/tambah',
            '/obat/OBT001/edit',
            '/kategori',
            '/distributor',
            '/laporan',
            '/laporan/penjualan',
            '/laporan/pembelian',
            '/laporan/persediaan',
            '/laporan/hutang',
            '/laporan/opname',
            '/laporan/obat-terlaris',
            '/laporan/obat-laba-terbesar',
            '/laporan/rugi-laba',
            '/laporan/narkotika',
            '/pengeluaran',
            '/pengguna',
            '/pengaturan',
            '/ubah-sandi',
        ];

        foreach ($urls as $url) {
            $response = $this->actingAs($admin)->get($url);
            $response->assertStatus(200, "Gagal memuat halaman {$url}");
        }
    }

    public function test_hak_akses_kasir_dan_apoteker_ditegakkan(): void
    {
        $kasir = User::where('username', 'kasir')->firstOrFail();
        $apoteker = User::where('username', 'apoteker')->firstOrFail();

        // Kasir boleh akses kasir & cek resep, dilarang akses pembelian, hutang, pengguna, pengaturan
        $this->actingAs($kasir)->get('/penjualan')->assertStatus(200);
        $this->actingAs($kasir)->get('/cek-harga-resep')->assertStatus(200);
        $this->actingAs($kasir)->get('/pembelian')->assertStatus(403);
        $this->actingAs($kasir)->get('/hutang')->assertStatus(403);
        $this->actingAs($kasir)->get('/pengguna')->assertStatus(403);
        $this->actingAs($kasir)->get('/pengaturan')->assertStatus(403);

        // Apoteker boleh pembelian & stok opname, dilarang akses hutang & pengaturan & pengguna
        $this->actingAs($apoteker)->get('/pembelian')->assertStatus(200);
        $this->actingAs($apoteker)->get('/stok-opname')->assertStatus(200);
        $this->actingAs($apoteker)->get('/hutang')->assertStatus(403);
        $this->actingAs($apoteker)->get('/pengguna')->assertStatus(403);
        $this->actingAs($apoteker)->get('/pengaturan')->assertStatus(403);
    }

    public function test_alur_pembelian_konversi_box_otomatis_dan_hutang_serta_pembayaran(): void
    {
        $apoteker = User::where('username', 'apoteker')->firstOrFail();
        $admin = User::where('username', 'admin')->firstOrFail();

        $obat = Obat::findOrFail('OBT001'); // isi_per_box = 100
        $stokAwal = $obat->stok;

        // Input faktur 2 box Paracetamol @ Rp100.000/box = Rp200.000 + PPN 11% (Rp22.000) = Rp222.000 (Hutang)
        $res = $this->actingAs($apoteker)->post('/pembelian', [
            'id_distributor' => 'DST001',
            'no_faktur' => 'FK-TEST-999',
            'tanggal_faktur' => now()->toDateString(),
            'status_bayar' => 'Hutang',
            'tanggal_jatuh_tempo' => now()->addDays(30)->toDateString(),
            'aksi' => 'terima',
            'items' => [
                [
                    'id_obat' => 'OBT001',
                    'jumlah_box' => 2,
                    'harga_beli_box' => 100000,
                    'batch' => 'PCM-TEST-01',
                    'tanggal_kedaluwarsa' => now()->addMonths(12)->toDateString(),
                ],
            ],
        ]);
        $res->assertRedirect();

        $obat->refresh();
        // Konversi otomatis: 2 box * 100 tablet = +200 tablet
        $this->assertEquals($stokAwal + 200, $obat->stok);

        $pembelian = Pembelian::where('no_faktur', 'FK-TEST-999')->firstOrFail();
        $this->assertEquals(200000.0, (float) $pembelian->subtotal);
        $this->assertEquals(22000.0, (float) $pembelian->ppn);
        $this->assertEquals(222000.0, (float) $pembelian->total_harga);

        // Hutang otomatis terbuat
        $hutang = Hutang::where('id_pembelian', $pembelian->id_pembelian)->firstOrFail();
        $this->assertEquals(222000.0, (float) $hutang->sisa_hutang);
        $this->assertEquals('Belum Lunas', $hutang->status);

        // Admin membayar sebagian Rp100.000
        $this->actingAs($admin)->post("/hutang/{$hutang->id_hutang}/bayar", [
            'tanggal_bayar' => now()->toDateString(),
            'metode_pembayaran' => 'Transfer · BSI',
            'jumlah_bayar' => 100000,
            'referensi_bank' => 'BSI-TEST-01',
        ])->assertRedirect();

        $hutang->refresh();
        $this->assertEquals(122000.0, (float) $hutang->sisa_hutang);
        $this->assertEquals('Dibayar Sebagian', $hutang->status);

        // Pelunasan sisa Rp122.000
        $this->actingAs($admin)->post("/hutang/{$hutang->id_hutang}/bayar", [
            'tanggal_bayar' => now()->toDateString(),
            'metode_pembayaran' => 'Transfer · BSI',
            'jumlah_bayar' => 122000,
            'referensi_bank' => 'BSI-TEST-02',
        ])->assertRedirect();

        $hutang->refresh();
        $this->assertEquals(0.0, (float) $hutang->sisa_hutang);
        $this->assertEquals('Lunas', $hutang->status);
    }

    public function test_cek_harga_resep_tidak_memotong_stok_dan_kasir_fefo_wajib_resep(): void
    {
        $kasir = User::where('username', 'kasir')->firstOrFail();
        $obatBebas = Obat::findOrFail('OBT001');
        $obatKeras = Obat::findOrFail('OBT002');
        $stokBebasAwal = $obatBebas->stok;
        $stokKerasAwal = $obatKeras->stok;

        // 1. Cek harga resep — stok tidak boleh berkurang
        $this->actingAs($kasir)->post('/cek-harga-resep', [
            'no_resep' => 'RSP-TEST-01',
            'nama_pasien' => 'Pasien Uji',
            'nama_dokter' => 'dr. Uji',
            'apoteker_pemeriksa' => 'Prof. Faizul Abrar, S.Farm., Apt.',
            'aksi' => 'simpan',
            'items' => [
                ['id_obat' => 'OBT001', 'jumlah' => 5],
                ['id_obat' => 'OBT002', 'jumlah' => 2],
            ],
        ])->assertRedirect();

        $this->assertEquals($stokBebasAwal, $obatBebas->fresh()->stok);
        $this->assertEquals($stokKerasAwal, $obatKeras->fresh()->stok);

        // 2. Penjualan obat Keras TANPA data resep harus ditolak
        $this->actingAs($kasir)->post('/penjualan', [
            'items' => [['id_obat' => 'OBT002', 'jumlah' => 1]],
            'metode_bayar' => 'Tunai',
            'jumlah_bayar' => 50000,
        ])->assertSessionHasErrors('resep');

        // 3. Penjualan obat kedaluwarsa (OBT010 Ibuprofen hanya punya batch ED) harus ditolak
        $this->actingAs($kasir)->post('/penjualan', [
            'items' => [['id_obat' => 'OBT010', 'jumlah' => 1]],
            'metode_bayar' => 'Tunai',
            'jumlah_bayar' => 50000,
        ])->assertSessionHasErrors('kasir');

        // 4. Penjualan Resep lengkap berhasil + FEFO mengambil batch dengan ED paling dekat (PCM-0626 sebelum PCM-1026)
        $resep = Resep::where('no_resep', 'RSP-TEST-01')->firstOrFail();
        $this->actingAs($kasir)->post('/penjualan', [
            'id_resep' => $resep->id_resep,
            'no_resep' => 'RSP-TEST-01',
            'nama_pasien' => 'Pasien Uji',
            'nama_dokter' => 'dr. Uji',
            'apoteker_pemeriksa' => 'Prof. Faizul Abrar, S.Farm., Apt.',
            'metode_bayar' => 'Tunai',
            'diskon' => 0,
            'jumlah_bayar' => 100000,
            'items' => [
                ['id_obat' => 'OBT001', 'jumlah' => 5],
                ['id_obat' => 'OBT002', 'jumlah' => 2],
            ],
        ])->assertRedirect();

        $this->assertEquals($stokBebasAwal - 5, $obatBebas->fresh()->stok);
        $this->assertEquals($stokKerasAwal - 2, $obatKeras->fresh()->stok);
        $this->assertEquals('Diproses', $resep->fresh()->status);

        $trx = Penjualan::where('no_resep', 'RSP-TEST-01')->firstOrFail();
        $this->assertEquals('Resep', $trx->jenis_penjualan);
        $detailPcm = $trx->details()->where('id_obat', 'OBT001')->firstOrFail();
        $this->assertEquals('PCM-0626', $detailPcm->batch->nomor_batch);
        $this->assertGreaterThan(0, (float) $detailPcm->harga_pokok);
    }

    public function test_stok_opname_pemusnahan_kedaluwarsa_dan_pengaturan_recalculate(): void
    {
        $apoteker = User::where('username', 'apoteker')->firstOrFail();
        $admin = User::where('username', 'admin')->firstOrFail();

        // Batch kedaluwarsa Ibuprofen
        $expiredBatch = BatchObat::where('id_obat', 'OBT010')->firstOrFail();
        $this->assertGreaterThan(0, $expiredBatch->stok_batch);

        $this->actingAs($apoteker)->post('/stok-opname', [
            'keterangan' => 'Opname pemusnahan batch kedaluwarsa',
            'aksi' => 'setujui',
            'items' => [
                [
                    'id_batch' => $expiredBatch->id_batch,
                    'stok_fisik' => 0,
                    'tindak_lanjut' => 'Musnah',
                    'alasan' => 'Kedaluwarsa, dimusnahkan sesuai SOP Dinkes',
                ],
            ],
        ])->assertRedirect();

        $this->assertEquals(0, $expiredBatch->fresh()->stok_batch);
        $opname = StokOpname::where('keterangan', 'Opname pemusnahan batch kedaluwarsa')->firstOrFail();
        $this->assertEquals('Disetujui', $opname->status);

        // Pengaturan PPN & hitung ulang harga jual
        $this->actingAs($admin)->put('/pengaturan', [
            'ppn_persen' => 12,
            'persen_untung_default' => 20,
            'persen_zakat' => 2.5,
            'dasar_zakat' => 'Aset Lancar Bersih',
            'kas_bank_usaha' => 15000000,
            'piutang_tertagih' => 5000000,
            'alasan_perubahan' => 'Uji perubahan PPN 12%',
            'hitung_ulang_obat' => 1,
        ])->assertRedirect();

        $this->assertEquals(12.0, (float) Pengaturan::current()->ppn_persen);
        // Paracetamol: 1000 * 1.12 * 1.20 = 1344
        $this->assertEquals(1344.0, (float) Obat::findOrFail('OBT001')->harga_jual);
    }
}
