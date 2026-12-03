<?php

namespace Database\Seeders;

use App\Models\BatchObat;
use App\Models\DetailPembelian;
use App\Models\DetailPenjualan;
use App\Models\DetailResep;
use App\Models\DetailStokOpname;
use App\Models\Distributor;
use App\Models\Hutang;
use App\Models\Kategori;
use App\Models\Obat;
use App\Models\PembayaranHutang;
use App\Models\Pembelian;
use App\Models\Pengaturan;
use App\Models\Pengeluaran;
use App\Models\Penjualan;
use App\Models\Resep;
use App\Models\RiwayatStok;
use App\Models\StokOpname;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();
        $today = Carbon::today();

        // 1. Pengaturan
        $pengaturan = Pengaturan::create([
            'id_pengaturan' => 'CFG001',
            'ppn_persen' => 11.00,
            'persen_untung_default' => 20.00,
            'persen_zakat' => 2.50,
            'dasar_zakat' => 'Laba Bersih',
            'kas_bank_usaha' => 15000000,
            'piutang_tertagih' => 5000000,
            'alasan_perubahan' => 'Pengaturan awal kebijakan harga, PPN, dan zakat Apotek Mandiri Lhokseumawe',
            'diperbarui_oleh' => 'Hayzar Muhaiyar',
        ]);

        $ppn = (float) $pengaturan->ppn_persen;

        // 2. User (Admin, Apoteker, Kasir)
        $users = [
            [
                'id_user' => 'USR001',
                'nama' => 'Hayzar Muhaiyar',
                'username' => 'admin',
                'email' => 'hayzarmuhaiyar@sipotek.id',
                'password' => Hash::make('password123'),
                'role' => 'Admin',
                'no_hp' => '081265001001',
                'status' => 'Aktif',
                'last_login_at' => $now->copy()->subHours(2),
            ],
            [
                'id_user' => 'USR002',
                'nama' => 'Prof. Faizul Abrar, S.Farm., Apt.',
                'username' => 'apoteker',
                'email' => 'faizul.abrar@sipotek.id',
                'password' => Hash::make('password123'),
                'role' => 'Apoteker',
                'no_hp' => '081265001002',
                'status' => 'Aktif',
                'last_login_at' => $now->copy()->subHours(1),
            ],
            [
                'id_user' => 'USR003',
                'nama' => 'Bunga Alfa Zahrah',
                'username' => 'kasir',
                'email' => 'bunga.alfazahrah@sipotek.id',
                'password' => Hash::make('password123'),
                'role' => 'Kasir',
                'no_hp' => '081265001003',
                'status' => 'Aktif',
                'last_login_at' => $now->copy()->subMinutes(40),
            ],
            [
                'id_user' => 'USR004',
                'nama' => 'Hamizan Putri Zulia',
                'username' => 'hamizan',
                'email' => 'hamizan.zulia@sipotek.id',
                'password' => Hash::make('password123'),
                'role' => 'Kasir',
                'no_hp' => '081265001004',
                'status' => 'Aktif',
                'last_login_at' => $now->copy()->subHours(3),
            ],
            [
                'id_user' => 'USR005',
                'nama' => 'Firdhila Ananda Syahputri',
                'username' => 'firdhila',
                'email' => 'firdhila@sipotek.id',
                'password' => Hash::make('password123'),
                'role' => 'Kasir',
                'no_hp' => '081265001005',
                'status' => 'Nonaktif',
                'last_login_at' => $now->copy()->subDays(12),
            ],
        ];
        foreach ($users as $u) {
            User::create($u);
        }

        // 3. Kategori
        $kategoris = [
            ['KAT001', 'Analgesik & Antipiretik', 'Obat pereda nyeri dan penurun demam.'],
            ['KAT002', 'Antibiotik', 'Obat untuk infeksi bakteri; wajib resep dokter.'],
            ['KAT003', 'Vitamin & Suplemen', 'Penunjang daya tahan tubuh dan suplemen harian.'],
            ['KAT004', 'Batuk & Flu', 'Sediaan sirup dan tablet untuk gejala flu dan batuk.'],
            ['KAT005', 'Antihistamin', 'Obat pereda gejala alergi.'],
            ['KAT006', 'Hipertensi', 'Obat pengendali tekanan darah tinggi.'],
            ['KAT007', 'Sedatif', 'Obat penenang golongan psikotropika; pengawasan ketat.'],
            ['KAT008', 'Antitusif', 'Obat pereda batuk kering golongan khusus.'],
            ['KAT009', 'Salep & Obat Luar', 'Sediaan topikal untuk pemakaian luar.'],
        ];
        foreach ($kategoris as [$id, $nama, $desk]) {
            Kategori::create([
                'id_kategori' => $id,
                'nama_kategori' => $nama,
                'deskripsi' => $desk,
            ]);
        }

        // 4. Distributor
        $distributors = [
            [
                'id_distributor' => 'DST001',
                'nama_distributor' => 'PT Kimia Farma Trading',
                'kontak_person' => 'Hendra Saputra',
                'kota' => 'Banda Aceh',
                'alamat' => 'Jl. Tgk. Imum Lueng Bata No. 12, Banda Aceh',
                'no_telepon' => '081265432100',
                'email' => 'kft.aceh@kftd.co.id',
                'termin_hari' => 30,
                'rekening_bank' => 'BSI · 7123456789',
                'atas_nama_rekening' => 'PT Kimia Farma Trading',
                'status' => 'Aktif',
            ],
            [
                'id_distributor' => 'DST002',
                'nama_distributor' => 'PT Anugrah Argon Medica',
                'kontak_person' => 'Fajar Rizal',
                'kota' => 'Banda Aceh',
                'alamat' => 'Jl. Soekarno Hatta No. 45, Banda Aceh',
                'no_telepon' => '081269003300',
                'email' => 'aceh@aam.co.id',
                'termin_hari' => 30,
                'rekening_bank' => 'Mandiri · 1580009912',
                'atas_nama_rekening' => 'PT Anugrah Argon Medica',
                'status' => 'Aktif',
            ],
            [
                'id_distributor' => 'DST003',
                'nama_distributor' => 'PT Enseval Putera Megatrading',
                'kontak_person' => 'Dewi Safitri',
                'kota' => 'Banda Aceh',
                'alamat' => 'Jl. Teuku Umar No. 88, Banda Aceh',
                'no_telepon' => '081167005500',
                'email' => 'aceh@enseval.com',
                'termin_hari' => 30,
                'rekening_bank' => 'BCA · 2840123456',
                'atas_nama_rekening' => 'PT Enseval Putera Megatrading',
                'status' => 'Aktif',
            ],
            [
                'id_distributor' => 'DST004',
                'nama_distributor' => 'PT Kimia Farma Trading Cabang Lhokseumawe',
                'kontak_person' => 'Siti Rahma',
                'kota' => 'Lhokseumawe',
                'alamat' => 'Jl. Merdeka Barat No. 24, Lhokseumawe',
                'no_telepon' => '081360218877',
                'email' => 'kft.lsm@kftd.co.id',
                'termin_hari' => 14,
                'rekening_bank' => 'BSI · 7129988776',
                'atas_nama_rekening' => 'PT Kimia Farma Trading Lhokseumawe',
                'status' => 'Aktif',
            ],
        ];
        foreach ($distributors as $d) {
            Distributor::create($d);
        }

        // 5. Obat (10 produk realistis mencakup 5 golongan & contoh rumus exact dokumen)
        $obatsData = [
            // Contoh persis dokumen: Rp100.000/box isi 100 tablet => Rp1.000/tablet + PPN 11% (Rp1.110) + 20% => Rp1.332
            ['OBT001', 'KAT001', 'Paracetamol 500 mg', 'Kimia Farma', 'Bebas', 'Tablet', 'Box', 100, 1000, 20, 50, 500, '1 box berisi 100 tablet (10 strip). Simpan di tempat kering.'],
            ['OBT002', 'KAT002', 'Amoxicillin 500 mg', 'Hexpharm Jaya', 'Keras', 'Strip', 'Box', 10, 9000, 20, 30, 200, 'Antibiotik; wajib menggunakan resep dokter & verifikasi Apoteker.'],
            ['OBT003', 'KAT003', 'Vitamin C 500 mg', 'IPI', 'Bebas', 'Strip', 'Box', 10, 6000, 20, 30, 100, 'Suplemen harian untuk daya tahan tubuh.'],
            ['OBT004', 'KAT005', 'CTM 4 mg', 'Generik', 'Bebas Terbatas', 'Strip', 'Box', 20, 2000, 25, 20, 100, 'Dapat menyebabkan kantuk.'],
            ['OBT005', 'KAT004', 'OBH Combi 100 ml', 'Combiphar', 'Bebas Terbatas', 'Botol', 'Box', 12, 13500, 20, 10, 50, 'Sirup batuk berdahak dewasa.'],
            ['OBT006', 'KAT006', 'Amlodipine 5 mg', 'Kimia Farma', 'Keras', 'Strip', 'Box', 10, 6500, 22, 20, 150, 'Obat antihipertensi; wajib resep dokter.'],
            ['OBT007', 'KAT007', 'Diazepam 2 mg', 'Kimia Farma', 'Psikotropika', 'Tablet', 'Box', 100, 1400, 25, 20, 150, 'Golongan Psikotropika; wajib resep dokter & otorisasi Apoteker.'],
            ['OBT008', 'KAT008', 'Codeine 10 mg', 'Kimia Farma', 'Narkotika', 'Tablet', 'Box', 100, 2800, 25, 15, 100, 'Golongan Narkotika; wajib pelaporan bulanan & otorisasi Apoteker.'],
            ['OBT009', 'KAT005', 'Cetirizine 10 mg', 'Dexa Medica', 'Bebas Terbatas', 'Strip', 'Box', 10, 4500, 20, 15, 100, 'Antihistamin generasi kedua.'],
            ['OBT010', 'KAT001', 'Ibuprofen 200 mg', 'Generik', 'Bebas', 'Strip', 'Box', 10, 5000, 20, 20, 100, 'Antiinflamasi dan pereda nyeri.'],
        ];

        $obats = [];
        foreach ($obatsData as [$id, $kat, $nama, $merek, $gol, $sk, $sb, $isi, $hb, $pu, $min, $maks, $ket]) {
            $obats[$id] = Obat::create([
                'id_obat' => $id,
                'id_kategori' => $kat,
                'nama_obat' => $nama,
                'merek' => $merek,
                'golongan' => $gol,
                'satuan_kecil' => $sk,
                'satuan_besar' => $sb,
                'isi_per_box' => $isi,
                'harga_beli' => $hb,
                'persen_untung' => $pu,
                'harga_jual' => Obat::hitungHargaJual($hb, $ppn, $pu),
                'stok' => 0,
                'minimum_stok' => $min,
                'maksimum_stok' => $maks,
                'status' => 'Aktif',
                'keterangan' => $ket,
            ]);
        }

        // Helper create pembelian + detail + batch + riwayat + hutang
        $riwayatSeq = 1;
        $batchSeq = 1;
        $detailPmbSeq = 1;

        $createPembelian = function (
            string $idPmb,
            string $distId,
            string $noFaktur,
            string $noPo,
            Carbon $tglFaktur,
            string $statusBayar,
            string $statusPenerimaan,
            ?Carbon $jatuhTempo,
            array $items,
            ?string $catatan = null
        ) use ($ppn, $obats, &$riwayatSeq, &$batchSeq, &$detailPmbSeq) {
            $subtotal = 0;
            foreach ($items as $it) {
                $subtotal += $it['jumlah_box'] * $it['harga_beli_box'];
            }
            $ppnVal = round($subtotal * ($ppn / 100), 2);
            $total = $subtotal + $ppnVal;

            $pmb = Pembelian::create([
                'id_pembelian' => $idPmb,
                'id_distributor' => $distId,
                'id_user' => 'USR002',
                'no_faktur' => $noFaktur,
                'no_po' => $noPo,
                'tanggal_faktur' => $tglFaktur->toDateString(),
                'tanggal_input' => $tglFaktur->copy()->setTime(10, 15),
                'subtotal' => $subtotal,
                'ppn' => $ppnVal,
                'total_harga' => $total,
                'status_bayar' => $statusBayar,
                'status_penerimaan' => $statusPenerimaan,
                'tanggal_jatuh_tempo' => $jatuhTempo?->toDateString(),
                'catatan' => $catatan,
            ]);

            $createdBatches = [];
            foreach ($items as $it) {
                $obat = $obats[$it['id_obat']];
                $isi = $obat->isi_per_box;
                $jmlSatuan = $it['jumlah_box'] * $isi;
                $hargaSatuan = round($it['harga_beli_box'] / $isi, 2);
                $lineSub = $it['jumlah_box'] * $it['harga_beli_box'];

                $idDetail = 'DPB'.str_pad((string) $detailPmbSeq++, 4, '0', STR_PAD_LEFT);
                DetailPembelian::create([
                    'id_detail_pembelian' => $idDetail,
                    'id_pembelian' => $idPmb,
                    'id_obat' => $it['id_obat'],
                    'jumlah_box' => $it['jumlah_box'],
                    'isi_per_box' => $isi,
                    'jumlah_satuan' => $jmlSatuan,
                    'harga_beli_box' => $it['harga_beli_box'],
                    'harga_beli_satuan' => $hargaSatuan,
                    'subtotal' => $lineSub,
                    'batch' => $it['batch'],
                    'tanggal_kedaluwarsa' => $it['exp']->toDateString(),
                ]);

                if ($statusPenerimaan === 'Diterima') {
                    $idBatch = 'BCH'.str_pad((string) $batchSeq++, 4, '0', STR_PAD_LEFT);
                    $stokBatch = $it['stok_awal'] ?? $jmlSatuan;
                    $batch = BatchObat::create([
                        'id_batch' => $idBatch,
                        'id_obat' => $it['id_obat'],
                        'id_detail_pembelian' => $idDetail,
                        'stok_batch' => $stokBatch,
                    ]);
                    $createdBatches[$it['batch']] = $batch;

                    $obat->syncStokLayakJual();

                    RiwayatStok::create([
                        'id_riwayat' => 'RWT'.str_pad((string) $riwayatSeq++, 4, '0', STR_PAD_LEFT),
                        'id_obat' => $it['id_obat'],
                        'id_batch' => $idBatch,
                        'id_user' => 'USR002',
                        'referensi' => $noFaktur,
                        'tanggal' => $tglFaktur->copy()->setTime(10, 20),
                        'jenis' => 'Masuk',
                        'jumlah' => $jmlSatuan,
                        'stok_akhir' => $obat->stok,
                        'keterangan' => "Barang masuk {$it['jumlah_box']} box ({$jmlSatuan} {$obat->satuan_kecil}) · Batch {$it['batch']}",
                    ]);
                }
            }

            return [$pmb, $createdBatches];
        };

        // Faktur 1: Kimia Farma (Lunas) — Paracetamol, Amoxicillin, Diazepam, Codeine
        [, $b1] = $createPembelian(
            'PMB-001',
            'DST001',
            'FK-KFT-2026-101',
            'PO-2026-011',
            $today->copy()->subDays(45),
            'Lunas',
            'Diterima',
            $today->copy()->subDays(15),
            [
                ['id_obat' => 'OBT001', 'jumlah_box' => 3, 'harga_beli_box' => 100000, 'batch' => 'PCM-0626', 'exp' => $today->copy()->addMonths(18)],
                ['id_obat' => 'OBT002', 'jumlah_box' => 10, 'harga_beli_box' => 90000, 'batch' => 'AMX-1225', 'exp' => $today->copy()->addMonths(14)],
                ['id_obat' => 'OBT007', 'jumlah_box' => 1, 'harga_beli_box' => 140000, 'batch' => 'DZP-0126', 'exp' => $today->copy()->addMonths(16)],
                ['id_obat' => 'OBT008', 'jumlah_box' => 1, 'harga_beli_box' => 280000, 'batch' => 'CDN-0226', 'exp' => $today->copy()->addMonths(15)],
            ],
            'Kemasan utuh, nomor batch dan tanggal kedaluwarsa sesuai faktur.'
        );

        // Faktur 2: Anugrah Argon Medica (TERLAMBAT bayar — lewat jatuh tempo 8 hari!)
        [$pmb2, $b2] = $createPembelian(
            'PMB-002',
            'DST002',
            'AAM-2026-092',
            'PO-2026-014',
            $today->copy()->subDays(38),
            'Hutang',
            'Diterima',
            $today->copy()->subDays(8),
            [
                // Vitamin C berlebih (130 > maks 100!)
                ['id_obat' => 'OBT003', 'jumlah_box' => 13, 'harga_beli_box' => 60000, 'batch' => 'VTC-0826', 'exp' => $today->copy()->addMonths(18)],
                // OBH Combi segera kedaluwarsa (48 hari lagi <= 90 hari!)
                ['id_obat' => 'OBT005', 'jumlah_box' => 3, 'harga_beli_box' => 162000, 'batch' => 'OBH-1224', 'exp' => $today->copy()->addDays(48)],
                // Ibuprofen sudah KEDALUWARSA (30 hari lalu -> diblokir di kasir!)
                ['id_obat' => 'OBT010', 'jumlah_box' => 1, 'harga_beli_box' => 50000, 'batch' => 'IBU-0924', 'exp' => $today->copy()->subDays(30)],
                ['id_obat' => 'OBT006', 'jumlah_box' => 8, 'harga_beli_box' => 65000, 'batch' => 'AML-0426', 'exp' => $today->copy()->addMonths(17)],
            ],
            'Faktur kredit 30 hari dari PT Anugrah Argon Medica.'
        );

        // Faktur 3: Enseval (Hutang belum lunas, jatuh tempo 24 hari lagi)
        [$pmb3, $b3] = $createPembelian(
            'PMB-003',
            'DST003',
            'EPM-2026-074',
            'PO-2026-016',
            $today->copy()->subDays(6),
            'Hutang',
            'Diterima',
            $today->copy()->addDays(24),
            [
                ['id_obat' => 'OBT001', 'jumlah_box' => 1, 'harga_beli_box' => 100000, 'batch' => 'PCM-1026', 'exp' => $today->copy()->addMonths(24)],
                // CTM stok menipis (sisa 8 setelah penjualan)
                ['id_obat' => 'OBT004', 'jumlah_box' => 1, 'harga_beli_box' => 40000, 'batch' => 'CTM-0526', 'exp' => $today->copy()->addMonths(16), 'stok_awal' => 10],
                // Cetirizine stok menipis (sisa 5)
                ['id_obat' => 'OBT009', 'jumlah_box' => 1, 'harga_beli_box' => 45000, 'batch' => 'CET-0826', 'exp' => $today->copy()->addMonths(19), 'stok_awal' => 5],
            ],
            'Pengiriman cepat via ekspedisi Enseval.'
        );

        // Faktur 4: Kimia Farma (Dibayar Sebagian — jatuh tempo 28 hari lagi)
        [$pmb4, $b4] = $createPembelian(
            'PMB-004',
            'DST001',
            'FK-KFT-2026-128',
            'PO-2026-018',
            $today->copy()->subDays(2),
            'Dibayar Sebagian',
            'Diterima',
            $today->copy()->addDays(28),
            [
                ['id_obat' => 'OBT002', 'jumlah_box' => 4, 'harga_beli_box' => 90000, 'batch' => 'AMX-1026', 'exp' => $today->copy()->addMonths(22)],
                ['id_obat' => 'OBT006', 'jumlah_box' => 5, 'harga_beli_box' => 65000, 'batch' => 'AML-1026', 'exp' => $today->copy()->addMonths(20)],
            ],
            'Faktur kredit 30 hari; pembayaran awal sebagian sudah dicatat.'
        );

        // Faktur 5: Menunggu penerimaan (belum menambah stok — bisa dikonfirmasi oleh Apoteker!)
        $createPembelian(
            'PMB-005',
            'DST004',
            'FK-KFT-2026-135',
            'PO-2026-019',
            $today,
            'Hutang',
            'Menunggu',
            $today->copy()->addDays(14),
            [
                ['id_obat' => 'OBT004', 'jumlah_box' => 2, 'harga_beli_box' => 40000, 'batch' => 'CTM-1126', 'exp' => $today->copy()->addMonths(24)],
                ['id_obat' => 'OBT009', 'jumlah_box' => 3, 'harga_beli_box' => 45000, 'batch' => 'CET-1126', 'exp' => $today->copy()->addMonths(24)],
            ],
            'Menunggu verifikasi fisik oleh Apoteker sebelum stok diperbarui.'
        );

        // 6. Hutang Distributor + Pembayaran sebagian
        Hutang::create([
            'id_hutang' => 'HTG-001',
            'id_pembelian' => $pmb2->id_pembelian,
            'id_distributor' => 'DST002',
            'total_hutang' => $pmb2->total_harga,
            'total_dibayar' => 0,
            'sisa_hutang' => $pmb2->total_harga,
            'tanggal_jatuh_tempo' => $pmb2->tanggal_jatuh_tempo,
            'status' => 'Belum Lunas',
        ]);

        Hutang::create([
            'id_hutang' => 'HTG-002',
            'id_pembelian' => $pmb3->id_pembelian,
            'id_distributor' => 'DST003',
            'total_hutang' => $pmb3->total_harga,
            'total_dibayar' => 0,
            'sisa_hutang' => $pmb3->total_harga,
            'tanggal_jatuh_tempo' => $pmb3->tanggal_jatuh_tempo,
            'status' => 'Belum Lunas',
        ]);

        $bayarSebagian = 300000;
        Hutang::create([
            'id_hutang' => 'HTG-003',
            'id_pembelian' => $pmb4->id_pembelian,
            'id_distributor' => 'DST001',
            'total_hutang' => $pmb4->total_harga,
            'total_dibayar' => $bayarSebagian,
            'sisa_hutang' => max(0, (float) $pmb4->total_harga - $bayarSebagian),
            'tanggal_jatuh_tempo' => $pmb4->tanggal_jatuh_tempo,
            'status' => 'Dibayar Sebagian',
        ]);

        PembayaranHutang::create([
            'id_pembayaran' => 'BYR-001',
            'id_hutang' => 'HTG-003',
            'id_user' => 'USR001',
            'tanggal_bayar' => $now->copy()->subDay()->setTime(11, 15),
            'jumlah_bayar' => $bayarSebagian,
            'metode_pembayaran' => 'Transfer · BSI',
            'referensi_bank' => 'BSI-281026-054',
            'catatan' => 'Pembayaran termin pertama faktur Kimia Farma',
        ]);

        // 7. Penjualan selama 7 hari terakhir (termasuk hari ini) + pengurangan stok FEFO
        $allBatches = array_merge($b1, $b2, $b3, $b4);
        $detailPjSeq = 1;

        $createPenjualan = function (
            string $idTrx,
            string $userId,
            Carbon $waktu,
            string $jenis,
            string $metode,
            float $diskon,
            array $lines,
            ?string $noResep = null,
            ?string $pasien = null,
            ?string $dokter = null,
            ?string $apoteker = null
        ) use ($obats, $allBatches, $ppn, &$detailPjSeq, &$riwayatSeq) {
            $subtotalAll = 0;
            foreach ($lines as $ln) {
                $obat = $obats[$ln['id_obat']];
                $subtotalAll += $ln['jumlah'] * (float) $obat->harga_jual;
            }
            $total = max(0, $subtotalAll - $diskon);
            $bayar = $metode === 'Tunai' ? (ceil($total / 5000) * 5000) : $total;
            $kembalian = $bayar - $total;

            Penjualan::create([
                'id_penjualan' => $idTrx,
                'id_user' => $userId,
                'tanggal_transaksi' => $waktu,
                'jenis_penjualan' => $jenis,
                'no_resep' => $noResep,
                'nama_pasien' => $pasien,
                'nama_dokter' => $dokter,
                'apoteker_pemeriksa' => $apoteker,
                'metode_bayar' => $metode,
                'diskon' => $diskon,
                'total_harga' => $total,
                'jumlah_bayar' => $bayar,
                'kembalian' => $kembalian,
                'status' => 'Selesai',
            ]);

            foreach ($lines as $ln) {
                $obat = $obats[$ln['id_obat']];
                $batch = $allBatches[$ln['batch']];
                $hargaJual = (float) $obat->harga_jual;
                $hargaPokok = Obat::hitungHargaPokok((float) $batch->harga_beli_satuan, $ppn);

                DetailPenjualan::create([
                    'id_detail_penjualan' => 'DPJ'.str_pad((string) $detailPjSeq++, 4, '0', STR_PAD_LEFT),
                    'id_penjualan' => $idTrx,
                    'id_obat' => $ln['id_obat'],
                    'id_batch' => $batch->id_batch,
                    'jumlah' => $ln['jumlah'],
                    'harga_satuan' => $hargaJual,
                    'harga_pokok' => $hargaPokok,
                    'subtotal' => $ln['jumlah'] * $hargaJual,
                ]);

                $batch->stok_batch = max(0, $batch->stok_batch - $ln['jumlah']);
                $batch->save();
                $obat->syncStokLayakJual();

                RiwayatStok::create([
                    'id_riwayat' => 'RWT'.str_pad((string) $riwayatSeq++, 4, '0', STR_PAD_LEFT),
                    'id_obat' => $ln['id_obat'],
                    'id_batch' => $batch->id_batch,
                    'id_user' => $userId,
                    'referensi' => $idTrx,
                    'tanggal' => $waktu,
                    'jenis' => 'Keluar',
                    'jumlah' => -$ln['jumlah'],
                    'stok_akhir' => $obat->stok,
                    'keterangan' => "Penjualan {$jenis} · Batch {$ln['batch']}",
                ]);
            }
        };

        // 6 hari lalu s.d. kemarin
        $createPenjualan('TRX-001', 'USR003', $today->copy()->subDays(6)->setTime(9, 30), 'Umum', 'Tunai', 0, [
            ['id_obat' => 'OBT001', 'batch' => 'PCM-0626', 'jumlah' => 20],
            ['id_obat' => 'OBT003', 'batch' => 'VTC-0826', 'jumlah' => 4],
        ]);
        $createPenjualan('TRX-002', 'USR004', $today->copy()->subDays(5)->setTime(11, 15), 'Resep', 'QRIS', 0, [
            ['id_obat' => 'OBT002', 'batch' => 'AMX-1225', 'jumlah' => 6],
            ['id_obat' => 'OBT006', 'batch' => 'AML-0426', 'jumlah' => 4],
        ], 'RSP-2026-011', 'Rahmat Hidayat', 'dr. Fadli Rahman', 'Prof. Faizul Abrar, S.Farm., Apt.');
        $createPenjualan('TRX-003', 'USR003', $today->copy()->subDays(4)->setTime(14, 20), 'Umum', 'Debit', 0, [
            ['id_obat' => 'OBT005', 'batch' => 'OBH-1224', 'jumlah' => 3],
            ['id_obat' => 'OBT001', 'batch' => 'PCM-0626', 'jumlah' => 30],
        ]);
        $createPenjualan('TRX-004', 'USR003', $today->copy()->subDays(3)->setTime(16, 10), 'Resep', 'Tunai', 0, [
            ['id_obat' => 'OBT007', 'batch' => 'DZP-0126', 'jumlah' => 10],
            ['id_obat' => 'OBT008', 'batch' => 'CDN-0226', 'jumlah' => 10],
        ], 'RSP-2026-014', 'T. Iskandar', 'dr. M. Reza Sp.PD', 'Prof. Faizul Abrar, S.Farm., Apt.');
        $createPenjualan('TRX-005', 'USR004', $today->copy()->subDays(2)->setTime(10, 45), 'Umum', 'QRIS', 0, [
            ['id_obat' => 'OBT003', 'batch' => 'VTC-0826', 'jumlah' => 5],
            ['id_obat' => 'OBT005', 'batch' => 'OBH-1224', 'jumlah' => 2],
        ]);
        $createPenjualan('TRX-006', 'USR003', $today->copy()->subDay()->setTime(13, 25), 'Resep', 'Debit', 2000, [
            ['id_obat' => 'OBT002', 'batch' => 'AMX-1225', 'jumlah' => 8],
            ['id_obat' => 'OBT001', 'batch' => 'PCM-0626', 'jumlah' => 20],
        ], 'RSP-2026-016', 'Cut Meutia', 'dr. Fadli Rahman', 'Prof. Faizul Abrar, S.Farm., Apt.');

        // Hari ini (4 transaksi)
        $createPenjualan('TRX-007', 'USR004', $today->copy()->setTime(8, 35), 'Umum', 'Debit', 0, [
            ['id_obat' => 'OBT005', 'batch' => 'OBH-1224', 'jumlah' => 2],
            ['id_obat' => 'OBT001', 'batch' => 'PCM-0626', 'jumlah' => 10],
        ]);
        $createPenjualan('TRX-008', 'USR003', $today->copy()->setTime(9, 28), 'Umum', 'Tunai', 0, [
            ['id_obat' => 'OBT004', 'batch' => 'CTM-0526', 'jumlah' => 2],
            ['id_obat' => 'OBT003', 'batch' => 'VTC-0826', 'jumlah' => 2],
        ]);
        $createPenjualan('TRX-009', 'USR003', $today->copy()->setTime(10, 12), 'Resep', 'QRIS', 0, [
            ['id_obat' => 'OBT006', 'batch' => 'AML-0426', 'jumlah' => 5],
            ['id_obat' => 'OBT002', 'batch' => 'AMX-1225', 'jumlah' => 3],
        ], 'RSP-2026-017', 'Sulaiman', 'dr. M. Reza Sp.PD', 'Prof. Faizul Abrar, S.Farm., Apt.');
        $createPenjualan('TRX-010', 'USR003', $today->copy()->setTime(10, 42), 'Resep', 'Tunai', 1000, [
            ['id_obat' => 'OBT001', 'batch' => 'PCM-0626', 'jumlah' => 10],
            ['id_obat' => 'OBT002', 'batch' => 'AMX-1225', 'jumlah' => 2],
            ['id_obat' => 'OBT003', 'batch' => 'VTC-0826', 'jumlah' => 3],
        ], 'RSP-2026-018', 'Nur Aisyah', 'dr. Fadli Rahman', 'Prof. Faizul Abrar, S.Farm., Apt.');

        // 8. Resep (Cek Harga Resep contoh siap diteruskan ke kasir)
        $resepItems = [
            ['id_obat' => 'OBT001', 'jumlah' => 10],
            ['id_obat' => 'OBT002', 'jumlah' => 2],
            ['id_obat' => 'OBT003', 'jumlah' => 2],
        ];
        $resepTotal = 0;
        foreach ($resepItems as $ri) {
            $resepTotal += $ri['jumlah'] * (float) $obats[$ri['id_obat']]->harga_jual;
        }
        Resep::create([
            'id_resep' => 'RSP-001',
            'id_user' => 'USR003',
            'no_resep' => 'RSP-2026-019',
            'nama_pasien' => 'Zulfa Nadia',
            'nama_dokter' => 'dr. Fadli Rahman',
            'apoteker_pemeriksa' => 'Prof. Faizul Abrar, S.Farm., Apt.',
            'tanggal' => $now->copy()->subMinutes(20),
            'keterangan' => 'Estimasi harga resep rawat jalan — belum transaksi',
            'diskon' => 0,
            'total_harga' => $resepTotal,
            'status' => 'Estimasi',
        ]);
        $drsSeq = 1;
        foreach ($resepItems as $ri) {
            $h = (float) $obats[$ri['id_obat']]->harga_jual;
            DetailResep::create([
                'id_detail_resep' => 'DRS'.str_pad((string) $drsSeq++, 4, '0', STR_PAD_LEFT),
                'id_resep' => 'RSP-001',
                'id_obat' => $ri['id_obat'],
                'jumlah' => $ri['jumlah'],
                'harga_satuan' => $h,
                'subtotal' => $h * $ri['jumlah'],
            ]);
        }

        // 9. Stok Opname (1 Disetujui sebagai histori + 1 Menunggu Persetujuan untuk diuji)
        $opn1 = StokOpname::create([
            'id_opname' => 'OPN-001',
            'id_user' => 'USR002',
            'tanggal' => $today->copy()->subDays(5)->setTime(11, 30),
            'keterangan' => 'Stok opname bulanan rak depan',
            'status' => 'Disetujui',
            'disetujui_oleh' => 'Prof. Faizul Abrar, S.Farm., Apt.',
            'disetujui_pada' => $today->copy()->subDays(5)->setTime(12, 0),
        ]);
        $batchPcm = $allBatches['PCM-0626'];
        DetailStokOpname::create([
            'id_detail_opname' => 'DOP0001',
            'id_opname' => $opn1->id_opname,
            'id_obat' => 'OBT001',
            'id_batch' => $batchPcm->id_batch,
            'stok_sistem' => $batchPcm->stok_batch + 2,
            'stok_fisik' => $batchPcm->stok_batch,
            'selisih' => -2,
            'tindak_lanjut' => 'Musnah',
            'alasan' => 'Kemasan rusak / pecah saat penyimpanan',
        ]);
        DetailStokOpname::create([
            'id_detail_opname' => 'DOP0002',
            'id_opname' => $opn1->id_opname,
            'id_obat' => 'OBT003',
            'id_batch' => $allBatches['VTC-0826']->id_batch,
            'stok_sistem' => $allBatches['VTC-0826']->stok_batch,
            'stok_fisik' => $allBatches['VTC-0826']->stok_batch,
            'selisih' => 0,
            'tindak_lanjut' => 'Sesuai',
            'alasan' => 'Sesuai fisik',
        ]);

        // 10. Pengeluaran Operasional
        $pengeluarans = [
            ['PGL001', 'USR001', $today->copy()->subDays(4)->toDateString(), 'Biaya listrik dan air apotek', 180000],
            ['PGL002', 'USR001', $today->copy()->subDays(2)->toDateString(), 'Pembelian kertas struk thermal 80mm & ATK', 65000],
            ['PGL003', 'USR001', $today->toDateString(), 'Biaya administrasi dan kebersihan harian', 75000],
        ];
        foreach ($pengeluarans as [$id, $uid, $tgl, $ket, $jml]) {
            Pengeluaran::create([
                'id_pengeluaran' => $id,
                'id_user' => $uid,
                'tanggal' => $tgl,
                'keterangan' => $ket,
                'jumlah' => $jml,
            ]);
        }
    }
}
