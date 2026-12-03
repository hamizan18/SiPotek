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

        // 1. Pengaturan Apotek
        $pengaturan = Pengaturan::create([
            'id_pengaturan' => 'CFG001',
            'ppn_persen' => 11.00,
            'persen_untung_default' => 20.00,
            'persen_zakat' => 2.50,
            'dasar_zakat' => 'Laba Bersih',
            'kas_bank_usaha' => 24500000,
            'piutang_tertagih' => 4200000,
            'alasan_perubahan' => 'Penetapan kebijakan tarif PPN, margin standar, dan zakat Apotek Mandiri Lhokseumawe',
            'diperbarui_oleh' => 'Hayzar Muhaiyar',
        ]);

        $ppn = (float) $pengaturan->ppn_persen;

        // 2. Akun Petugas Final (2 Admin, 2 Apoteker, 2 Kasir — Semua Aktif)
        $users = [
            [
                'id_user' => 'USR001',
                'nama' => 'Hayzar Muhaiyar',
                'username' => 'hayzar',
                'email' => 'hayzar@sipotek.id',
                'password' => Hash::make('sipotek2026'),
                'role' => 'Admin',
                'no_hp' => '081265001001',
                'status' => 'Aktif',
                'last_login_at' => $now->copy()->subMinutes(25),
            ],
            [
                'id_user' => 'USR002',
                'nama' => 'Hamizan Putra Zulia',
                'username' => 'hamizan',
                'email' => 'hamizan@sipotek.id',
                'password' => Hash::make('sipotek2026'),
                'role' => 'Admin',
                'no_hp' => '081265001002',
                'status' => 'Aktif',
                'last_login_at' => $now->copy()->subHours(2),
            ],
            [
                'id_user' => 'USR003',
                'nama' => 'Faizul Abrar',
                'username' => 'faizul',
                'email' => 'faizul@sipotek.id',
                'password' => Hash::make('sipotek2026'),
                'role' => 'Apoteker',
                'no_hp' => '081265001003',
                'status' => 'Aktif',
                'last_login_at' => $now->copy()->subMinutes(45),
            ],
            [
                'id_user' => 'USR004',
                'nama' => 'Maisha Zahrani',
                'username' => 'maisha',
                'email' => 'maisha@sipotek.id',
                'password' => Hash::make('sipotek2026'),
                'role' => 'Apoteker',
                'no_hp' => '081265001004',
                'status' => 'Aktif',
                'last_login_at' => $now->copy()->subHours(1),
            ],
            [
                'id_user' => 'USR005',
                'nama' => 'Bunga Alfa Zahrah',
                'username' => 'bunga',
                'email' => 'bunga@sipotek.id',
                'password' => Hash::make('sipotek2026'),
                'role' => 'Kasir',
                'no_hp' => '081265001005',
                'status' => 'Aktif',
                'last_login_at' => $now->copy()->subMinutes(10),
            ],
            [
                'id_user' => 'USR006',
                'nama' => 'Firdhila Ananda Syahputri',
                'username' => 'firdhila',
                'email' => 'firdhila@sipotek.id',
                'password' => Hash::make('sipotek2026'),
                'role' => 'Kasir',
                'no_hp' => '081265001006',
                'status' => 'Aktif',
                'last_login_at' => $now->copy()->subHours(3),
            ],
        ];
        foreach ($users as $u) {
            User::create($u);
        }

        // 3. Kategori Obat (10 Kategori)
        $kategoris = [
            ['KAT001', 'Analgesik & Antipiretik', 'Obat pereda nyeri dan penurun demam.'],
            ['KAT002', 'Antibiotik', 'Obat untuk infeksi bakteri; wajib resep dokter.'],
            ['KAT003', 'Vitamin & Suplemen', 'Penunjang daya tahan tubuh, saraf, dan penambah darah.'],
            ['KAT004', 'Batuk & Flu', 'Sediaan sirup dan tablet untuk gejala flu, batuk, dan sesak.'],
            ['KAT005', 'Antihistamin', 'Obat pereda gejala alergi dan rinitis.'],
            ['KAT006', 'Hipertensi & Kardiovaskular', 'Obat pengendali tekanan darah dan kolesterol.'],
            ['KAT007', 'Sedatif & Psikotropika', 'Obat penenang golongan psikotropika; pengawasan khusus Apoteker.'],
            ['KAT008', 'Antitusif & Narkotika', 'Obat pereda batuk berat golongan khusus; wajib laporan bulanan.'],
            ['KAT009', 'Salep & Antiseptik Luar', 'Sediaan topikal, antiseptik, dan perawatan luka luar.'],
            ['KAT010', 'Lambung & Metabolik', 'Obat gangguan asam lambung dan diabetes melitus.'],
        ];
        foreach ($kategoris as [$id, $nama, $desk]) {
            Kategori::create([
                'id_kategori' => $id,
                'nama_kategori' => $nama,
                'deskripsi' => $desk,
            ]);
        }

        // 4. Distributor Resmi (5 Mitra Aktif)
        $distributors = [
            [
                'id_distributor' => 'DST001',
                'nama_distributor' => 'PT Kimia Farma Trading & Distribution',
                'kontak_person' => 'Hendra Saputra',
                'kota' => 'Banda Aceh',
                'alamat' => 'Jl. Tgk. Imum Lueng Bata No. 12, Banda Aceh',
                'no_telepon' => '081265432100',
                'email' => 'kft.aceh@kftd.co.id',
                'termin_hari' => 30,
                'rekening_bank' => 'BSI · 7123456789',
                'atas_nama_rekening' => 'PT Kimia Farma Trading & Distribution',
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
            [
                'id_distributor' => 'DST005',
                'nama_distributor' => 'PT Dos Ni Roha (DNR) Aceh',
                'kontak_person' => 'Teuku Rizky',
                'kota' => 'Lhokseumawe',
                'alamat' => 'Jl. Medan–Banda Aceh Km. 270, Lhokseumawe',
                'no_telepon' => '081260994411',
                'email' => 'lsm@dnr.id',
                'termin_hari' => 21,
                'rekening_bank' => 'BSI · 7144556677',
                'atas_nama_rekening' => 'PT Dos Ni Roha Aceh',
                'status' => 'Aktif',
            ],
        ];
        foreach ($distributors as $d) {
            Distributor::create($d);
        }

        // 5. Katalog 22 Obat Apotek Realistis (Mencakup 5 Golongan + Semua Kondisi Operasional)
        $obatsData = [
            ['OBT001', 'KAT001', 'Paracetamol 500 mg', 'Kimia Farma', 'Bebas', 'Tablet', 'Box', 100, 1000, 20, 50, 500, '1 box berisi 100 tablet (10 strip). Simpan di tempat sejuk dan kering.'],
            ['OBT002', 'KAT002', 'Amoxicillin 500 mg', 'Hexpharm Jaya', 'Keras', 'Strip', 'Box', 10, 9000, 20, 30, 200, 'Antibiotik spektrum luas; wajib menggunakan resep dokter dan validasi Apoteker.'],
            ['OBT003', 'KAT003', 'Vitamin C 500 mg', 'IPI', 'Bebas', 'Strip', 'Box', 10, 6000, 20, 30, 100, 'Suplemen harian untuk membantu menjaga daya tahan tubuh.'],
            ['OBT004', 'KAT005', 'CTM 4 mg', 'Kimia Farma', 'Bebas Terbatas', 'Strip', 'Box', 20, 2000, 25, 20, 100, 'Antihistamin untuk alergi; dapat menyebabkan kantuk.'],
            ['OBT005', 'KAT004', 'OBH Combi Batuk Berdahak 100 ml', 'Combiphar', 'Bebas Terbatas', 'Botol', 'Box', 12, 13500, 20, 10, 50, 'Sirup pereda batuk berdahak dewasa rasa menthol.'],
            ['OBT006', 'KAT006', 'Amlodipine 5 mg', 'Kimia Farma', 'Keras', 'Strip', 'Box', 10, 6500, 22, 20, 150, 'Antihipertensi golongan CCB; wajib resep dokter.'],
            ['OBT007', 'KAT007', 'Diazepam 2 mg', 'Kimia Farma', 'Psikotropika', 'Tablet', 'Box', 100, 1400, 25, 20, 150, 'Golongan Psikotropika; wajib resep dokter, identitas pasien, dan otorisasi Apoteker.'],
            ['OBT008', 'KAT008', 'Codeine 10 mg', 'Kimia Farma', 'Narkotika', 'Tablet', 'Box', 100, 2800, 25, 15, 100, 'Golongan Narkotika; wajib pelaporan bulanan dan otorisasi Apoteker.'],
            ['OBT009', 'KAT005', 'Cetirizine 10 mg', 'Dexa Medica', 'Bebas Terbatas', 'Strip', 'Box', 10, 4500, 20, 15, 100, 'Antihistamin generasi kedua untuk rinitis alergi dan urtikaria.'],
            ['OBT010', 'KAT001', 'Ibuprofen 200 mg', 'Generik', 'Bebas', 'Strip', 'Box', 10, 5000, 20, 20, 100, 'Antiinflamasi nonsteroid pereda nyeri ringan hingga sedang.'],
            ['OBT011', 'KAT010', 'Omeprazole 20 mg', 'Novell Pharma', 'Keras', 'Strip', 'Box', 10, 11000, 22, 25, 150, 'Penghambat pompa proton untuk tukak lambung dan GERD; wajib resep.'],
            ['OBT012', 'KAT010', 'Antasida Doen Kunyah', 'Kimia Farma', 'Bebas', 'Strip', 'Box', 10, 3200, 25, 30, 200, 'Meredakan nyeri ulu hati, maag, dan kembung akibat asam lambung.'],
            ['OBT013', 'KAT010', 'Metformin 500 mg', 'Dexa Medica', 'Keras', 'Strip', 'Box', 10, 5500, 20, 25, 180, 'Antidiabetik oral lini pertama untuk diabetes melitus tipe 2.'],
            ['OBT014', 'KAT006', 'Simvastatin 10 mg', 'Kimia Farma', 'Keras', 'Strip', 'Box', 10, 7200, 22, 20, 150, 'Penurun kolesterol LDL; diminum malam hari sesuai resep dokter.'],
            ['OBT015', 'KAT004', 'Salbutamol 2 mg', 'Phapros', 'Keras', 'Strip', 'Box', 10, 3800, 22, 20, 120, 'Bronkodilator untuk meredakan sesak napas akibat asma.'],
            ['OBT016', 'KAT001', 'Bodrex Extra', 'Tempo Scan', 'Bebas', 'Strip', 'Box', 25, 3500, 22, 25, 200, 'Pereda sakit kepala mencengkeram; 1 strip isi 4 kaplet.'],
            ['OBT017', 'KAT009', 'Betadine Solution 30 ml', 'Mahakam Beta Farma', 'Bebas', 'Botol', 'Box', 12, 21000, 18, 10, 60, 'Antiseptik povidone-iodine 10% untuk perawatan luka luar.'],
            ['OBT018', 'KAT003', 'Neurobion Forte', 'P&G Health', 'Bebas', 'Strip', 'Box', 5, 34000, 18, 15, 80, 'Vitamin neurotropik B1, B6, dan B12 untuk kesehatan saraf.'],
            ['OBT019', 'KAT002', 'Cefadroxil 500 mg', 'Hexpharm Jaya', 'Keras', 'Strip', 'Box', 10, 12500, 20, 20, 120, 'Antibiotik sefalosporin generasi pertama; wajib resep dokter.'],
            ['OBT020', 'KAT007', 'Alprazolam 0,5 mg', 'Kimia Farma', 'Psikotropika', 'Tablet', 'Box', 100, 1900, 25, 15, 100, 'Golongan Psikotropika; wajib resep dokter dan otorisasi Apoteker.'],
            ['OBT021', 'KAT005', 'Loratadine 10 mg', 'Novell Pharma', 'Bebas Terbatas', 'Strip', 'Box', 10, 5200, 20, 20, 120, 'Antihistamin non-sedatif untuk gejala alergi harian.'],
            ['OBT022', 'KAT003', 'Sangobion Kapsul', 'P&G Health', 'Bebas', 'Strip', 'Box', 25, 17500, 18, 20, 150, 'Suplemen zat besi, asam folat, dan multivitamin penambah darah.'],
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

        // Helper Pembelian + Detail + Batch + Riwayat Stok
        $riwayatSeq = 1;
        $batchSeq = 1;
        $detailPmbSeq = 1;

        $createPembelian = function (
            string $idPmb,
            string $distId,
            string $petugasId,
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
                'id_user' => $petugasId,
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
                        'id_user' => $petugasId,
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

        // 6 Faktur Pembelian Distributor Realistis
        [, $b1] = $createPembelian(
            'PMB-001', 'DST001', 'USR003',
            'FK-KFT-2026-101', 'PO-2026-011',
            $today->copy()->subDays(42), 'Lunas', 'Diterima', $today->copy()->subDays(12),
            [
                ['id_obat' => 'OBT001', 'jumlah_box' => 3, 'harga_beli_box' => 100000, 'batch' => 'PCM-0626', 'exp' => $today->copy()->addMonths(18)],
                ['id_obat' => 'OBT002', 'jumlah_box' => 10, 'harga_beli_box' => 90000, 'batch' => 'AMX-1225', 'exp' => $today->copy()->addMonths(14)],
                ['id_obat' => 'OBT007', 'jumlah_box' => 1, 'harga_beli_box' => 140000, 'batch' => 'DZP-0126', 'exp' => $today->copy()->addMonths(16)],
                ['id_obat' => 'OBT008', 'jumlah_box' => 1, 'harga_beli_box' => 280000, 'batch' => 'CDN-0226', 'exp' => $today->copy()->addMonths(15)],
                ['id_obat' => 'OBT020', 'jumlah_box' => 1, 'harga_beli_box' => 190000, 'batch' => 'ALP-0326', 'exp' => $today->copy()->addMonths(17)],
            ],
            'Kemasan utuh, nomor batch dan tanggal kedaluwarsa sesuai faktur Kimia Farma.'
        );

        [$pmb2, $b2] = $createPembelian(
            'PMB-002', 'DST002', 'USR004',
            'AAM-2026-092', 'PO-2026-014',
            $today->copy()->subDays(37), 'Hutang', 'Diterima', $today->copy()->subDays(7),
            [
                ['id_obat' => 'OBT003', 'jumlah_box' => 13, 'harga_beli_box' => 60000, 'batch' => 'VTC-0826', 'exp' => $today->copy()->addMonths(18)],
                ['id_obat' => 'OBT005', 'jumlah_box' => 3, 'harga_beli_box' => 162000, 'batch' => 'OBH-1224', 'exp' => $today->copy()->addDays(52)],
                ['id_obat' => 'OBT010', 'jumlah_box' => 1, 'harga_beli_box' => 50000, 'batch' => 'IBU-0924', 'exp' => $today->copy()->subDays(28)],
                ['id_obat' => 'OBT006', 'jumlah_box' => 8, 'harga_beli_box' => 65000, 'batch' => 'AML-0426', 'exp' => $today->copy()->addMonths(17)],
                ['id_obat' => 'OBT013', 'jumlah_box' => 9, 'harga_beli_box' => 55000, 'batch' => 'MTF-0526', 'exp' => $today->copy()->addMonths(19)],
            ],
            'Faktur kredit termin 30 hari dari PT Anugrah Argon Medica.'
        );

        [$pmb3, $b3] = $createPembelian(
            'PMB-003', 'DST003', 'USR003',
            'EPM-2026-074', 'PO-2026-016',
            $today->copy()->subDays(12), 'Hutang', 'Diterima', $today->copy()->addDays(18),
            [
                ['id_obat' => 'OBT001', 'jumlah_box' => 1, 'harga_beli_box' => 100000, 'batch' => 'PCM-1026', 'exp' => $today->copy()->addMonths(24)],
                ['id_obat' => 'OBT004', 'jumlah_box' => 1, 'harga_beli_box' => 40000, 'batch' => 'CTM-0526', 'exp' => $today->copy()->addMonths(16), 'stok_awal' => 12],
                ['id_obat' => 'OBT009', 'jumlah_box' => 1, 'harga_beli_box' => 45000, 'batch' => 'CET-0826', 'exp' => $today->copy()->addMonths(19), 'stok_awal' => 9],
                ['id_obat' => 'OBT011', 'jumlah_box' => 7, 'harga_beli_box' => 110000, 'batch' => 'OMP-0726', 'exp' => $today->copy()->addMonths(20)],
                ['id_obat' => 'OBT012', 'jumlah_box' => 8, 'harga_beli_box' => 32000, 'batch' => 'ANT-0626', 'exp' => $today->copy()->addDays(68)],
                ['id_obat' => 'OBT014', 'jumlah_box' => 6, 'harga_beli_box' => 72000, 'batch' => 'SMV-0726', 'exp' => $today->copy()->addMonths(18)],
            ],
            'Pengiriman reguler PT Enseval Putera Megatrading.'
        );

        [$pmb4, $b4] = $createPembelian(
            'PMB-004', 'DST001', 'USR004',
            'FK-KFT-2026-128', 'PO-2026-018',
            $today->copy()->subDays(5), 'Dibayar Sebagian', 'Diterima', $today->copy()->addDays(25),
            [
                ['id_obat' => 'OBT002', 'jumlah_box' => 4, 'harga_beli_box' => 90000, 'batch' => 'AMX-1026', 'exp' => $today->copy()->addMonths(22)],
                ['id_obat' => 'OBT015', 'jumlah_box' => 5, 'harga_beli_box' => 38000, 'batch' => 'SLB-0926', 'exp' => $today->copy()->addMonths(21)],
                ['id_obat' => 'OBT016', 'jumlah_box' => 4, 'harga_beli_box' => 87500, 'batch' => 'BDR-0926', 'exp' => $today->copy()->addMonths(20)],
                ['id_obat' => 'OBT019', 'jumlah_box' => 5, 'harga_beli_box' => 125000, 'batch' => 'CFD-1026', 'exp' => $today->copy()->addMonths(22)],
                ['id_obat' => 'OBT021', 'jumlah_box' => 5, 'harga_beli_box' => 52000, 'batch' => 'LRT-0926', 'exp' => $today->copy()->addMonths(23)],
            ],
            'Faktur kredit 30 hari; termin pembayaran pertama telah ditransfer.'
        );

        [, $b5] = $createPembelian(
            'PMB-005', 'DST005', 'USR003',
            'DNR-2026-041', 'PO-2026-019',
            $today->copy()->subDays(3), 'Lunas', 'Diterima', $today->copy()->subDays(3),
            [
                ['id_obat' => 'OBT017', 'jumlah_box' => 3, 'harga_beli_box' => 252000, 'batch' => 'BTD-0826', 'exp' => $today->copy()->addMonths(24)],
                ['id_obat' => 'OBT018', 'jumlah_box' => 6, 'harga_beli_box' => 170000, 'batch' => 'NRB-0926', 'exp' => $today->copy()->addMonths(21)],
                ['id_obat' => 'OBT022', 'jumlah_box' => 3, 'harga_beli_box' => 437500, 'batch' => 'SGB-0926', 'exp' => $today->copy()->addMonths(22)],
            ],
            'Pembelian tunai langsung dari PT Dos Ni Roha Aceh.'
        );

        // Faktur 6: Menunggu Konfirmasi Penerimaan oleh Apoteker
        $createPembelian(
            'PMB-006', 'DST004', 'USR004',
            'FK-KFT-2026-139', 'PO-2026-021',
            $today, 'Hutang', 'Menunggu', $today->copy()->addDays(14),
            [
                ['id_obat' => 'OBT004', 'jumlah_box' => 2, 'harga_beli_box' => 40000, 'batch' => 'CTM-1126', 'exp' => $today->copy()->addMonths(24)],
                ['id_obat' => 'OBT009', 'jumlah_box' => 3, 'harga_beli_box' => 45000, 'batch' => 'CET-1126', 'exp' => $today->copy()->addMonths(24)],
            ],
            'Pesanan pengisian ulang stok menipis; menunggu verifikasi fisik Apoteker.'
        );

        // 6. Hutang Distributor & Pembayaran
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

        $bayarSebagian = 500000;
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
            'tanggal_bayar' => $now->copy()->subDays(2)->setTime(11, 15),
            'jumlah_bayar' => $bayarSebagian,
            'metode_pembayaran' => 'Transfer · BSI',
            'referensi_bank' => 'BSI-2026-054',
            'catatan' => 'Pembayaran termin pertama faktur Kimia Farma',
        ]);

        // 7. Riwayat Penjualan 14 Hari Terakhir (24 Transaksi Realistis)
        $allBatches = array_merge($b1, $b2, $b3, $b4, $b5);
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
                    'keterangan' => "Penjualan {$jenis} (FEFO) · Batch {$ln['batch']}",
                ]);
            }
        };

        // 13 hari lalu s.d. 7 hari lalu
        $createPenjualan('TRX-001', 'USR005', $today->copy()->subDays(13)->setTime(9, 15), 'Umum', 'Tunai', 0, [
            ['id_obat' => 'OBT001', 'batch' => 'PCM-0626', 'jumlah' => 20],
            ['id_obat' => 'OBT016', 'batch' => 'BDR-0926', 'jumlah' => 4],
        ]);
        $createPenjualan('TRX-002', 'USR006', $today->copy()->subDays(12)->setTime(14, 10), 'Resep', 'QRIS', 0, [
            ['id_obat' => 'OBT002', 'batch' => 'AMX-1225', 'jumlah' => 5],
            ['id_obat' => 'OBT011', 'batch' => 'OMP-0726', 'jumlah' => 4],
        ], 'RSP-2026-004', 'M. Farhan', 'dr. Fadli Rahman', 'Faizul Abrar');
        $createPenjualan('TRX-003', 'USR005', $today->copy()->subDays(11)->setTime(10, 40), 'Umum', 'Debit', 0, [
            ['id_obat' => 'OBT018', 'batch' => 'NRB-0926', 'jumlah' => 3],
            ['id_obat' => 'OBT022', 'batch' => 'SGB-0926', 'jumlah' => 4],
        ]);
        $createPenjualan('TRX-004', 'USR006', $today->copy()->subDays(10)->setTime(16, 20), 'Resep', 'Tunai', 0, [
            ['id_obat' => 'OBT013', 'batch' => 'MTF-0526', 'jumlah' => 6],
            ['id_obat' => 'OBT014', 'batch' => 'SMV-0726', 'jumlah' => 4],
        ], 'RSP-2026-006', 'Hj. Aminah', 'dr. M. Reza Sp.PD', 'Maisha Zahrani');
        $createPenjualan('TRX-005', 'USR005', $today->copy()->subDays(9)->setTime(11, 5), 'Umum', 'QRIS', 0, [
            ['id_obat' => 'OBT017', 'batch' => 'BTD-0826', 'jumlah' => 2],
            ['id_obat' => 'OBT012', 'batch' => 'ANT-0626', 'jumlah' => 5],
        ]);
        $createPenjualan('TRX-006', 'USR006', $today->copy()->subDays(8)->setTime(15, 30), 'Resep', 'Debit', 2000, [
            ['id_obat' => 'OBT019', 'batch' => 'CFD-1026', 'jumlah' => 4],
            ['id_obat' => 'OBT001', 'batch' => 'PCM-0626', 'jumlah' => 20],
        ], 'RSP-2026-009', 'Zulkifli', 'dr. Fadli Rahman', 'Faizul Abrar');
        $createPenjualan('TRX-007', 'USR005', $today->copy()->subDays(7)->setTime(13, 12), 'Umum', 'Tunai', 0, [
            ['id_obat' => 'OBT003', 'batch' => 'VTC-0826', 'jumlah' => 5],
            ['id_obat' => 'OBT021', 'batch' => 'LRT-0926', 'jumlah' => 3],
        ]);

        // 6 hari lalu s.d. kemarin (terlihat di grafik 7 hari dashboard)
        $createPenjualan('TRX-008', 'USR005', $today->copy()->subDays(6)->setTime(9, 30), 'Umum', 'Tunai', 0, [
            ['id_obat' => 'OBT001', 'batch' => 'PCM-0626', 'jumlah' => 30],
            ['id_obat' => 'OBT018', 'batch' => 'NRB-0926', 'jumlah' => 2],
        ]);
        $createPenjualan('TRX-009', 'USR006', $today->copy()->subDays(6)->setTime(15, 10), 'Resep', 'QRIS', 0, [
            ['id_obat' => 'OBT002', 'batch' => 'AMX-1225', 'jumlah' => 6],
            ['id_obat' => 'OBT006', 'batch' => 'AML-0426', 'jumlah' => 5],
        ], 'RSP-2026-011', 'Rahmat Hidayat', 'dr. Fadli Rahman', 'Faizul Abrar');

        $createPenjualan('TRX-010', 'USR005', $today->copy()->subDays(5)->setTime(10, 45), 'Umum', 'Debit', 0, [
            ['id_obat' => 'OBT022', 'batch' => 'SGB-0926', 'jumlah' => 5],
            ['id_obat' => 'OBT017', 'batch' => 'BTD-0826', 'jumlah' => 2],
        ]);
        $createPenjualan('TRX-011', 'USR006', $today->copy()->subDays(5)->setTime(17, 20), 'Resep', 'Tunai', 0, [
            ['id_obat' => 'OBT011', 'batch' => 'OMP-0726', 'jumlah' => 5],
            ['id_obat' => 'OBT015', 'batch' => 'SLB-0926', 'jumlah' => 4],
        ], 'RSP-2026-012', 'Mardiana', 'dr. M. Reza Sp.PD', 'Maisha Zahrani');

        $createPenjualan('TRX-012', 'USR005', $today->copy()->subDays(4)->setTime(11, 20), 'Umum', 'QRIS', 0, [
            ['id_obat' => 'OBT005', 'batch' => 'OBH-1224', 'jumlah' => 4],
            ['id_obat' => 'OBT016', 'batch' => 'BDR-0926', 'jumlah' => 6],
            ['id_obat' => 'OBT018', 'batch' => 'NRB-0926', 'jumlah' => 2],
        ]);
        $createPenjualan('TRX-013', 'USR006', $today->copy()->subDays(4)->setTime(16, 15), 'Resep', 'Debit', 0, [
            ['id_obat' => 'OBT019', 'batch' => 'CFD-1026', 'jumlah' => 5],
            ['id_obat' => 'OBT014', 'batch' => 'SMV-0726', 'jumlah' => 5],
        ], 'RSP-2026-013', 'Saiful Bahri', 'dr. M. Reza Sp.PD', 'Faizul Abrar');

        $createPenjualan('TRX-014', 'USR005', $today->copy()->subDays(3)->setTime(10, 10), 'Resep', 'Tunai', 0, [
            ['id_obat' => 'OBT007', 'batch' => 'DZP-0126', 'jumlah' => 10],
            ['id_obat' => 'OBT008', 'batch' => 'CDN-0226', 'jumlah' => 10],
            ['id_obat' => 'OBT020', 'batch' => 'ALP-0326', 'jumlah' => 10],
        ], 'RSP-2026-014', 'T. Iskandar', 'dr. M. Reza Sp.PD', 'Faizul Abrar');
        $createPenjualan('TRX-015', 'USR006', $today->copy()->subDays(3)->setTime(14, 50), 'Umum', 'QRIS', 0, [
            ['id_obat' => 'OBT022', 'batch' => 'SGB-0926', 'jumlah' => 4],
            ['id_obat' => 'OBT012', 'batch' => 'ANT-0626', 'jumlah' => 6],
        ]);

        $createPenjualan('TRX-016', 'USR005', $today->copy()->subDays(2)->setTime(10, 45), 'Umum', 'QRIS', 0, [
            ['id_obat' => 'OBT003', 'batch' => 'VTC-0826', 'jumlah' => 5],
            ['id_obat' => 'OBT018', 'batch' => 'NRB-0926', 'jumlah' => 3],
            ['id_obat' => 'OBT005', 'batch' => 'OBH-1224', 'jumlah' => 3],
        ]);
        $createPenjualan('TRX-017', 'USR006', $today->copy()->subDays(2)->setTime(16, 30), 'Resep', 'Debit', 0, [
            ['id_obat' => 'OBT013', 'batch' => 'MTF-0526', 'jumlah' => 8],
            ['id_obat' => 'OBT006', 'batch' => 'AML-0426', 'jumlah' => 6],
        ], 'RSP-2026-015', 'Nurlaila', 'dr. Fadli Rahman', 'Maisha Zahrani');

        $createPenjualan('TRX-018', 'USR005', $today->copy()->subDay()->setTime(11, 25), 'Resep', 'Debit', 2000, [
            ['id_obat' => 'OBT002', 'batch' => 'AMX-1225', 'jumlah' => 8],
            ['id_obat' => 'OBT011', 'batch' => 'OMP-0726', 'jumlah' => 4],
            ['id_obat' => 'OBT001', 'batch' => 'PCM-0626', 'jumlah' => 20],
        ], 'RSP-2026-016', 'Cut Meutia', 'dr. Fadli Rahman', 'Faizul Abrar');
        $createPenjualan('TRX-019', 'USR006', $today->copy()->subDay()->setTime(16, 5), 'Umum', 'Tunai', 0, [
            ['id_obat' => 'OBT017', 'batch' => 'BTD-0826', 'jumlah' => 3],
            ['id_obat' => 'OBT022', 'batch' => 'SGB-0926', 'jumlah' => 3],
        ]);

        // Hari ini (5 transaksi aktif)
        $createPenjualan('TRX-020', 'USR006', $today->copy()->setTime(8, 25), 'Umum', 'Debit', 0, [
            ['id_obat' => 'OBT005', 'batch' => 'OBH-1224', 'jumlah' => 2],
            ['id_obat' => 'OBT018', 'batch' => 'NRB-0926', 'jumlah' => 2],
            ['id_obat' => 'OBT001', 'batch' => 'PCM-0626', 'jumlah' => 10],
        ]);
        $createPenjualan('TRX-021', 'USR005', $today->copy()->setTime(9, 18), 'Umum', 'Tunai', 0, [
            ['id_obat' => 'OBT004', 'batch' => 'CTM-0526', 'jumlah' => 4],
            ['id_obat' => 'OBT009', 'batch' => 'CET-0826', 'jumlah' => 4],
            ['id_obat' => 'OBT016', 'batch' => 'BDR-0926', 'jumlah' => 3],
        ]);
        $createPenjualan('TRX-022', 'USR005', $today->copy()->setTime(10, 12), 'Resep', 'QRIS', 0, [
            ['id_obat' => 'OBT006', 'batch' => 'AML-0426', 'jumlah' => 5],
            ['id_obat' => 'OBT014', 'batch' => 'SMV-0726', 'jumlah' => 4],
            ['id_obat' => 'OBT013', 'batch' => 'MTF-0526', 'jumlah' => 5],
        ], 'RSP-2026-017', 'Sulaiman', 'dr. M. Reza Sp.PD', 'Maisha Zahrani');
        $createPenjualan('TRX-023', 'USR006', $today->copy()->setTime(10, 35), 'Umum', 'QRIS', 0, [
            ['id_obat' => 'OBT022', 'batch' => 'SGB-0926', 'jumlah' => 4],
            ['id_obat' => 'OBT017', 'batch' => 'BTD-0826', 'jumlah' => 2],
        ]);
        $createPenjualan('TRX-024', 'USR005', $today->copy()->setTime(10, 52), 'Resep', 'Tunai', 1000, [
            ['id_obat' => 'OBT001', 'batch' => 'PCM-0626', 'jumlah' => 10],
            ['id_obat' => 'OBT002', 'batch' => 'AMX-1225', 'jumlah' => 3],
            ['id_obat' => 'OBT003', 'batch' => 'VTC-0826', 'jumlah' => 3],
        ], 'RSP-2026-018', 'Nur Aisyah', 'dr. Fadli Rahman', 'Faizul Abrar');

        // 8. Resep (Estimasi Aktif di Menu Cek Harga Resep)
        $seedResep = function (string $id, string $noResep, string $pasien, string $dokter, string $apt, string $ket, array $items) use ($obats, $now) {
            static $drsSeq = 1;
            $total = 0;
            foreach ($items as $ri) {
                $total += $ri['jumlah'] * (float) $obats[$ri['id_obat']]->harga_jual;
            }
            Resep::create([
                'id_resep' => $id,
                'id_user' => 'USR005',
                'no_resep' => $noResep,
                'nama_pasien' => $pasien,
                'nama_dokter' => $dokter,
                'apoteker_pemeriksa' => $apt,
                'tanggal' => $now->copy()->subMinutes(15),
                'keterangan' => $ket,
                'diskon' => 0,
                'total_harga' => $total,
                'status' => 'Estimasi',
            ]);
            foreach ($items as $ri) {
                $h = (float) $obats[$ri['id_obat']]->harga_jual;
                DetailResep::create([
                    'id_detail_resep' => 'DRS'.str_pad((string) $drsSeq++, 4, '0', STR_PAD_LEFT),
                    'id_resep' => $id,
                    'id_obat' => $ri['id_obat'],
                    'jumlah' => $ri['jumlah'],
                    'harga_satuan' => $h,
                    'subtotal' => $h * $ri['jumlah'],
                ]);
            }
        };

        $seedResep('RSP-001', 'RSP-2026-019', 'Zulfa Nadia', 'dr. Fadli Rahman', 'Faizul Abrar', 'Estimasi resep rawat jalan poli umum', [
            ['id_obat' => 'OBT001', 'jumlah' => 10],
            ['id_obat' => 'OBT002', 'jumlah' => 2],
            ['id_obat' => 'OBT003', 'jumlah' => 2],
        ]);
        $seedResep('RSP-002', 'RSP-2026-020', 'Hendra Wijaya', 'dr. M. Reza Sp.PD', 'Maisha Zahrani', 'Estimasi resep kontrol hipertensi & lambung', [
            ['id_obat' => 'OBT006', 'jumlah' => 3],
            ['id_obat' => 'OBT011', 'jumlah' => 2],
            ['id_obat' => 'OBT014', 'jumlah' => 2],
        ]);

        // 9. Stok Opname (1 Disetujui + 1 Menunggu Persetujuan)
        $opn1 = StokOpname::create([
            'id_opname' => 'OPN-001',
            'id_user' => 'USR003',
            'tanggal' => $today->copy()->subDays(5)->setTime(11, 30),
            'keterangan' => 'Stok opname berkala rak obat bebas & antibiotik',
            'status' => 'Disetujui',
            'disetujui_oleh' => 'Faizul Abrar',
            'disetujui_pada' => $today->copy()->subDays(5)->setTime(12, 0),
        ]);
        $batchPcm = $allBatches['PCM-0626'];
        DetailStokOpname::create([
            'id_detail_opname' => 'DOP0001',
            'id_opname' => $opn1->id_opname,
            'id_obat' => 'OBT001',
            'id_batch' => $batchPcm->id_batch,
            'stok_sistem' => $batchPcm->stok_batch + 4,
            'stok_fisik' => $batchPcm->stok_batch,
            'selisih' => -4,
            'tindak_lanjut' => 'Musnah',
            'alasan' => 'Kemasan blister rusak saat penyimpanan',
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
            'alasan' => 'Jumlah fisik sesuai catatan sistem',
        ]);

        // Sesi Opname ke-2: Menunggu Persetujuan Apoteker
        $opn2 = StokOpname::create([
            'id_opname' => 'OPN-002',
            'id_user' => 'USR004',
            'tanggal' => $today->copy()->setTime(9, 0),
            'keterangan' => 'Pemeriksaan batch kedaluwarsa & rak sirup',
            'status' => 'Menunggu Persetujuan',
        ]);
        DetailStokOpname::create([
            'id_detail_opname' => 'DOP0003',
            'id_opname' => $opn2->id_opname,
            'id_obat' => 'OBT010',
            'id_batch' => $allBatches['IBU-0924']->id_batch,
            'stok_sistem' => $allBatches['IBU-0924']->stok_batch,
            'stok_fisik' => 0,
            'selisih' => -$allBatches['IBU-0924']->stok_batch,
            'tindak_lanjut' => 'Musnah',
            'alasan' => 'Batch melewati tanggal kedaluwarsa — dipisahkan untuk pemusnahan',
        ]);
        DetailStokOpname::create([
            'id_detail_opname' => 'DOP0004',
            'id_opname' => $opn2->id_opname,
            'id_obat' => 'OBT005',
            'id_batch' => $allBatches['OBH-1224']->id_batch,
            'stok_sistem' => $allBatches['OBH-1224']->stok_batch,
            'stok_fisik' => $allBatches['OBH-1224']->stok_batch,
            'selisih' => 0,
            'tindak_lanjut' => 'Sesuai',
            'alasan' => 'Mendekati ED — diprioritaskan pada pengeluaran FEFO',
        ]);

        // 10. Pengeluaran Operasional Apotek
        $pengeluarans = [
            ['PGL001', 'USR001', $today->copy()->subDays(10)->toDateString(), 'Tagihan listrik & air PDAM apotek', 285000],
            ['PGL002', 'USR002', $today->copy()->subDays(7)->toDateString(), 'Langganan internet & pemeliharaan sistem', 175000],
            ['PGL003', 'USR001', $today->copy()->subDays(5)->toDateString(), 'Pembelian kertas struk thermal 80mm & ATK', 85000],
            ['PGL004', 'USR002', $today->copy()->subDays(3)->toDateString(), 'Perawatan AC ruang penyimpanan obat', 150000],
            ['PGL005', 'USR001', $today->copy()->subDay()->toDateString(), 'Biaya administrasi dan kantong plastik resep', 90000],
            ['PGL006', 'USR002', $today->toDateString(), 'Biaya kebersihan dan operasional harian', 65000],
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
