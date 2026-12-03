# Panduan Alur Program — SiPotek (Sistem Manajemen Apotek Mandiri Lhokseumawe)

Dokumen ini menjelaskan secara lengkap struktur, cara menjalankan, pembagian peran, skema database 18 tabel (sesuai ERD), rumus perhitungan, serta alur kerja end-to-end dari aplikasi **SiPotek** yang dibangun mengikuti dokumen spesifikasi **`Project Sistem Manajemen Apotek Revisi.docx`**.

---

## 1. Gambaran Sistem & Teknologi

- **Nama Sistem**: SiPotek — Sistem Manajemen Apotek (Studi Kasus: Apotek Mandiri Lhokseumawe)
- **Framework**: Laravel (PHP 8.4) + Tailwind CSS v4 (Vite)
- **Database**: SQLite (`database/database.sqlite`) — langsung siap pakai tanpa konfigurasi server database tambahan, mengimplementasikan seluruh **18 tabel relasional ERD** sesuai dokumen revisi.
- **Identitas Visual (UI Kit)**: Font `Inter`, Primary `#123B3A`, Accent `#0D9488`, Background `#F5F7FA`, Text `#1F2937`, Success `#16A34A`, Warning `#F59E0B`, Danger `#DC2626`.

---

## 2. Cara Menjalankan Aplikasi

1. Pastikan berada di folder proyek ini, lalu jalankan perintah berikut jika ingin mereset database ke data contoh awal:
   ```bash
   php artisan migrate:fresh --seed
   ```
2. Jika melakukan perubahan tampilan CSS/Tailwind, jalankan build aset:
   ```bash
   npm run build
   ```
3. Jalankan server lokal Laravel:
   ```bash
   php artisan serve
   ```
4. Buka browser (Chrome / Edge / Firefox) dan akses:
   ```
   http://127.0.0.1:8000
   ```

### Daftar Akun Petugas Final (Aktif)
Seluruh akun resmi tim berikut sudah terdaftar dan berstatus **Aktif** (kata sandi awal: **`sipotek2026`** — masing-masing petugas dapat menggantinya melalui menu profil → *Ubah Kata Sandi*):

| Peran | Nama Lengkap | Username | Email |
| :--- | :--- | :--- | :--- |
| **Admin** | Hayzar Muhaiyar | `hayzar` | `hayzar@sipotek.id` |
| **Admin** | Hamizan Putra Zulia | `hamizan` | `hamizan@sipotek.id` |
| **Apoteker** | Faizul Abrar | `faizul` | `faizul@sipotek.id` |
| **Apoteker** | Maisha Zahrani | `maisha` | `maisha@sipotek.id` |
| **Kasir** | Bunga Alfa Zahrah | `bunga` | `bunga@sipotek.id` |
| **Kasir** | Firdhila Ananda Syahputri | `firdhila` | `firdhila@sipotek.id` |

> **Catatan**: Layar Login dibuat bersih tanpa daftar akun uji/demo layaknya aplikasi produksi. Gunakan kredensial tabel di atas untuk masuk sesuai peran yang diinginkan.

### Kelengkapan Data Operasional Awal & Fitur Interaktif UI
- **Data Operasional Siap Pakai**: 22 katalog obat lintas 10 kategori & 5 golongan baku, 5 distributor resmi (Kimia Farma, Anugrah Argon Medica, Enseval, Dos Ni Roha), 6 faktur pembelian (termasuk 1 faktur menunggu penerimaan), 3 faktur hutang (terlambat, sebagian, berjalan), 24 transaksi penjualan 14 hari terakhir, 2 estimasi cek harga resep, 2 sesi stok opname (1 disetujui & 1 menunggu persetujuan), serta 6 catatan pengeluaran operasional.
- **Animasi & Mikro-Interaksi**: Transisi halaman halus (*fade-up*), animasi *stagger* pada kartu KPI & Pusat Laporan, *count-up* angka KPI Dashboard, grafik batang animasi dengan *hover tooltip* rupiah, efek *ripple* & umpan balik tekan di setiap tombol/menu, tombol *quick-pay* nominal cepat di Kasir, *spinner* otomatis saat mengirim formulir, tombol tampil/sembunyikan kata sandi, serta modal/popover & *toast* notifikasi beranimasi.

---

## 3. Matriks Hak Akses (Role-Based Access Control)

Sesuai **DFD Level 0 & Level 1**, sistem membedakan 3 peran utama:

| Modul / Fitur | Admin | Apoteker | Kasir |
| :--- | :---: | :---: | :---: |
| Dashboard Operasional & Peringatan | ✅ | ✅ | ✅ |
| Penjualan / Kasir (FEFO) & Cetak Nota | ✅ | ✅ | ✅ |
| Cek Harga Resep & Teruskan ke Kasir | ✅ | ✅ | ✅ |
| Data Obat, Kategori & Golongan, Distributor | ✅ | ✅ | ❌ |
| Pembelian / Barang Masuk dari Faktur | ✅ | ✅ | ❌ |
| Persediaan, Mutasi Stok & Pemantauan Batch | ✅ | ✅ | ❌ |
| Stok Opname & Persetujuan Koreksi | ✅ | ✅ | ❌ |
| Hutang Distributor & Pembayaran Hutang | ✅ | ❌ | ❌ |
| Pengeluaran Operasional | ✅ | ❌ | ❌ |
| Pusat Laporan (Penjualan / Pembelian / Stok / Terlaris / Laba Obat / Narkotika) | ✅ | ✅ *(sesuai lingkup)* | ✅ *(Penjualan sendiri)* |
| Laporan Rugi/Laba, Zakat & Hutang | ✅ | ❌ | ❌ |
| Pengguna & Hak Akses + Pengaturan & Backup DB | ✅ | ❌ | ❌ |

---

## 4. Arsitektur Database (18 Tabel ERD)

Seluruh tabel berikut dibangun persis mengikuti bagian **Desain ERD & Tabel Relasional** pada dokumen revisi:

1. `user` — Akun petugas (`Admin`, `Apoteker`, `Kasir`), status aktif/nonaktif, waktu login terakhir.
2. `kategori` — Kelompok terapi obat (Analgesik, Antibiotik, Vitamin, dll.).
3. `obat` — Master obat meliputi golongan (`Bebas`, `Bebas Terbatas`, `Keras`, `Psikotropika`, `Narkotika`), `satuan_kecil`, `satuan_besar` (`Box`), `isi_per_box`, `harga_beli`, `persen_untung`, `harga_jual`, `stok`, `minimum_stok`, `maksimum_stok`.
4. `distributor` — Data pemasok (mis. PT Kimia Farma Trading, PT Anugrah Argon Medica, PT Enseval), termin pembayaran, rekening bank.
5. `pembelian` — Header faktur barang masuk distributor (`no_faktur`, `subtotal`, `ppn`, `total_harga`, `status_bayar`, `status_penerimaan`, `tanggal_jatuh_tempo`).
6. `detail_pembelian` — Rincian item faktur: `jumlah_box`, `isi_per_box`, `jumlah_satuan` (hasil konversi otomatis), `harga_beli_box`, `harga_beli_satuan`, `batch`, `tanggal_kedaluwarsa`.
7. `batch_obat` — Pelacakan stok aktual per batch (berelasi ke `detail_pembelian` untuk nomor batch & tanggal kedaluwarsa).
8. `hutang` — Kewajiban faktur kredit ke distributor (`total_hutang`, `total_dibayar`, `sisa_hutang`, `tanggal_jatuh_tempo`, `status`).
9. `pembayaran_hutang` — Riwayat pembayaran parsial/pelunasan beserta petugas dan referensi bank.
10. `penjualan` — Header transaksi kasir (`Umum`/`Resep`, diskon, metode bayar `Tunai`/`QRIS`/`Debit`, uang bayar, kembalian, info resep & Apoteker pemeriksa).
11. `detail_penjualan` — Rincian item terjual beserta `id_batch` (FEFO) dan **`harga_pokok`** (harga beli + PPN) untuk perhitungan laba yang akurat.
12. `resep` — Header estimasi pada menu **Cek Harga Resep**.
13. `detail_resep` — Rincian obat dan subtotal estimasi resep.
14. `stok_opname` — Header sesi stok opname, status `Menunggu Persetujuan` / `Disetujui`.
15. `detail_stok_opname` — Perbandingan `stok_sistem`, `stok_fisik`, `selisih`, dan `tindak_lanjut` (`Sesuai`, `Retur`, `Musnah`, `Penyesuaian`).
16. `riwayat_stok` — Jejak audit setiap mutasi stok (`Masuk`, `Keluar`, `Koreksi`, `Retur`, `Musnah`) lengkap dengan pengguna & waktu.
17. `pengeluaran` — Catatan pengeluaran operasional apotek (listrik, administrasi, ATK, dll.).
18. `pengaturan` — Tabel mandiri penyimpanan `ppn_persen`, `persen_untung_default`, `persen_zakat`, `dasar_zakat`, dan parameter simulasi aset lancar.

---

## 5. Penjelasan Lengkap Alur Program (Sesuai DFD Level 1 & Level 2)

### A. Alur Autentikasi & Manajemen Pengguna (Proses 1.0)
1. Pengguna membuka `/login` dan masuk menggunakan **username** atau **email** + kata sandi (atau mendaftar mandiri di `/register` yang otomatis diberi peran `Kasir`).
2. Sistem memverifikasi hash kata sandi dan memeriksa status akun (`Aktif`). Akun `Nonaktif` otomatis ditolak.
3. Admin dapat menambah, mengubah peran/status, dan mereset kata sandi petugas di menu **Pengguna & Hak Akses** (`/pengguna`). Setiap petugas juga dapat mengubah kata sandinya sendiri melalui dropdown profil → **Ubah Kata Sandi**.

### B. Alur Data Master & Rumus Harga Otomatis (Proses 2.0)
1. Admin atau Apoteker mengelola **Kategori & Golongan** (`/kategori`), **Distributor** (`/distributor`), dan **Data Obat** (`/obat`).
2. Pada saat menambah/mengubah obat, petugas mengisi:
   - `satuan_kecil` (mis. `Tablet` / `Strip` / `Botol`), `satuan_besar` (`Box`), dan `isi_per_box` (mis. `100`).
   - `harga_beli` per satuan terkecil dan `persen_untung` (default diambil dari Pengaturan, mis. `20%`).
   - `minimum_stok` (untuk peringatan stok menipis) dan `maksimum_stok` (untuk mencegah penumpukan obat kurang laku).
3. **Rumus Harga Otomatis** (persis sesuai dokumen revisi):
   $$\text{Harga Pokok (HPP)} = \text{Harga Beli per Satuan} \times \left(1 + \frac{\text{PPN\%}}{100}\right)$$
   $$\text{Harga Jual per Satuan} = \text{Harga Pokok} \times \left(1 + \frac{\text{Persen Untung\%}}{100}\right)$$
   *Contoh nyata pada data seed `OBT001` (Paracetamol 500 mg)*:
   - Harga beli per box (isi 100 tablet) = `Rp100.000` → Harga beli per tablet = `Rp1.000`
   - Ditambah PPN `11%` → Harga pokok = `Rp1.110`
   - Ditambah keuntungan `20%` → Harga jual otomatis = **`Rp1.332` / tablet**

### C. Alur Pembelian / Barang Masuk dari Faktur Distributor (Proses 5.0 — DFD Level 2)
1. **5.1 Input Faktur**: Apoteker/Admin membuka **Pembelian → + Pembelian baru** (`/pembelian/baru`), memilih Distributor (mis. *PT Kimia Farma Trading*), mengisi Nomor Faktur, Tanggal Faktur, dan Status Pembayaran (`Lunas` atau `Hutang` + Tanggal Jatuh Tempo).
2. **5.2 Konversi Box ke Satuan Terkecil**: Petugas memilih obat dan memasukkan **Jumlah Box**. Sistem otomatis mengambil `isi_per_box` dan menampilkan hasil konversi `Jumlah Satuan = Jumlah Box × Isi per Box` secara real-time.
3. **5.3 Hitung Harga Beli & PPN**: Petugas memasukkan **Harga Beli per Box**. Sistem otomatis menghitung `Harga Beli per Satuan = Harga Beli Box ÷ Isi per Box`, `Subtotal`, `PPN` (sesuai Pengaturan), dan `Total Tagihan`.
4. **5.4 Cek Stok Maksimal**: Jika `Stok Saat Ini + Jumlah Satuan Masuk > Stok Maksimal`, sistem langsung menampilkan **banner peringatan kuning** agar petugas waspada terhadap penumpukan barang.
5. **5.5 Simpan Faktur & Batch**:
   - Validasi menolak batch yang tanggal kedaluwarsanya sudah lewat/hari ini.
   - **Simpan Draf**: Faktur tersimpan berstatus `Menunggu` tanpa mengubah stok; Apoteker dapat mengonfirmasi nanti lewat tombol **Terima & perbarui stok** di halaman detail faktur.
   - **Terima & Perbarui Stok**: Sistem otomatis:
     1. Membuat record baru di `batch_obat`.
     2. Memperbarui `obat.stok`, `obat.harga_beli`, dan menghitung ulang `obat.harga_jual`.
     3. Mencatat mutasi `Masuk` di `riwayat_stok`.
     4. Jika status bayar = `Hutang`, otomatis membuat catatan tagihan di modul **Hutang Distributor**.

### D. Alur Pencatatan & Pembayaran Hutang Distributor (Proses 4.0)
1. Setiap faktur berstatus `Hutang` yang telah diterima otomatis tampil di menu **Hutang distributor** (`/hutang`) — khusus Admin.
2. Dashboard hutang menyoroti total hutang aktif, faktur **Terlambat** (lewat jatuh tempo), dan jatuh tempo terdekat.
3. Admin memilih faktur, memasukkan tanggal bayar, metode transfer, referensi bank, dan jumlah bayar (**pembayaran sebagian/cicilan maupun pelunasan penuh** diperbolehkan; sistem memvalidasi agar jumlah bayar tidak melebihi sisa hutang).
4. Setelah dikonfirmasi, sistem memperbarui `sisa_hutang`, mengubah status (`Dibayar Sebagian` / `Lunas`), menyinkronkan status bayar faktur, dan menampilkan halaman **Pembayaran Hutang Berhasil** lengkap dengan jejak audit petugas.

### E. Alur Persediaan, Mutasi Stok & Pemantauan Batch (Proses 6.0)
1. Menu **Persediaan** (`/persediaan`) menampilkan 4 KPI utama (Nilai persediaan aktif, Stok menipis, Segera kedaluwarsa ≤ 90 hari, dan Batch kedaluwarsa/diblokir) serta 4 tab interaktif termasuk seluruh **Riwayat Mutasi Stok**.
2. Subhalaman **Pemantauan Batch & Batas Stok** (`/persediaan/pemantauan`) menampilkan status setiap batch beserta rekomendasi tindak lanjut (*Pesan ulang*, *Tunda pengadaan* untuk stok berlebih, *Prioritaskan FEFO* untuk ED ≤ 90 hari, dan *Karantina / retur / musnah* untuk batch kedaluwarsa).
3. Ikon lonceng notifikasi di pojok kanan atas selalu menampilkan ringkasan peringatan operasional secara real-time.

### F. Alur Cek Harga Resep (Proses 9.0)
1. Kasir/Apoteker membuka **Cek harga resep** (`/cek-harga-resep`), mengisi info resep (Nomor Resep, Pasien, Dokter, Apoteker pemeriksa), lalu menambahkan obat beserta jumlahnya.
2. Sistem menghitung estimasi harga menggunakan harga jual aktif (sudah termasuk PPN + keuntungan) dan memeriksa ketersediaan stok **tanpa memotong stok sama sekali**.
3. Petugas dapat **Simpan estimasi saja** atau langsung menekan **Lanjut ke kasir →** sehingga seluruh item dan data resep otomatis terisi di halaman Kasir.

### G. Alur Transaksi Penjualan / Kasir FEFO (Proses 7.0 — DFD Level 2)
1. **7.1 Cari Obat & FEFO**: Di halaman **Penjualan / Kasir** (`/penjualan`), kasir mencari obat berdasarkan nama/kode atau menyaring (*Semua / Bebas / Wajib resep*). Batch yang sudah kedaluwarsa (contoh: `Ibuprofen 200 mg · IBU-0924`) otomatis berlabel **`Diblokir`** dan tidak dapat dipilih.
2. **Validasi Golongan Obat**: Jika keranjang berisi obat golongan **`Keras`**, **`Psikotropika`**, atau **`Narkotika`**, sistem otomatis mewajibkan pengisian Nomor Resep, Nama Pasien, Dokter, dan **Apoteker Pemeriksa**.
3. **7.2 & 7.3 Hitung Total, Pembayaran & Pengurangan Stok FEFO**:
   - Sistem menghitung subtotal, diskon, total bayar, dan kembalian untuk metode **Tunai / QRIS / Debit**.
   - Saat pembayaran diselesaikan, sistem memotong `batch_obat.stok_batch` mulai dari **batch dengan tanggal kedaluwarsa terdekat (FEFO)** — otomatis memecah ke batch berikutnya jika batch pertama habis.
   - Setiap item menyimpan **`harga_pokok`** (harga beli batch + PPN) ke `detail_penjualan` agar perhitungan laba historis akurat meskipun harga beli berubah di masa depan.
   - Mutasi `Keluar` otomatis dicatat pada `riwayat_stok`.
4. **7.4 Cetak Nota**: Setelah transaksi selesai, tampil halaman **Penjualan Berhasil** lengkap dengan **Pratinjau Nota Termal 80 mm** yang dapat langsung dicetak atau disimpan sebagai PDF melalui tombol **Cetak nota / PDF**.

### H. Alur Stok Opname (Proses 8.0 — DFD Level 2)
1. **8.1 Tampilkan Stok Sistem**: Apoteker membuka **Stok opname → + Buat sesi stok opname** (`/stok-opname/baru`). Sistem menampilkan seluruh batch aktif beserta stok sistem dan penanda khusus untuk batch **Kedaluwarsa** dan **≤ 90 hari**.
2. **8.2 & 8.3 Input Stok Fisik & Hitung Selisih**: Petugas memasukkan hasil hitung fisik per batch; sistem otomatis menghitung `selisih = stok_fisik − stok_sistem` serta estimasi koreksi nilai persediaan.
3. **8.4 Catat Tindak Lanjut & Persetujuan**: Petugas memilih tindak lanjut (`Sesuai`, `Penyesuaian`, `Retur`, atau `Musnah`) beserta alasan. Sesi dapat disimpan sebagai `Menunggu Persetujuan` terlebih dahulu atau langsung disetujui (`Setujui & catat mutasi`).
4. Begitu disetujui, stok fisik menjadi stok sistem terbaru dan mutasi (`Koreksi`/`Retur`/`Musnah`) langsung tercatat ke `riwayat_stok`. Obat dengan tindak lanjut `Musnah` otomatis tercatat sebagai **kerugian obat kedaluwarsa** pada Laporan Rugi/Laba.

### I. Alur Pengeluaran, Pusat Laporan, Rugi/Laba, Zakat & Pengaturan (Proses 3.0)
1. **Pengeluaran Operasional** (`/pengeluaran`): Admin mencatat biaya administrasi, listrik/air, ATK, dll.
2. **Pusat Laporan** (`/laporan`): Menyediakan **10 laporan lengkap** dengan filter periode, cetak/PDF, dan ekspor CSV:
   - `01 / Penjualan` (omzet, HPP, laba kotor, distribusi Tunai/QRIS/Debit)
   - `02 / Pembelian` (faktur, subtotal, PPN masukan)
   - `03 / Persediaan & Kedaluwarsa` (nilai layak jual vs potensi kerugian kedaluwarsa)
   - `04 / Hutang Distributor`
   - `05 / Stok Opname`
   - `06 / Obat Terlaris` (peringkat volume terjual terbanyak)
   - `07 / Obat Laba Terbesar` (peringkat kontribusi laba kotor terbesar)
   - `08 & 09 / Rugi / Laba & Zakat`:
     $$\text{Laba Kotor} = \text{Penjualan Bersih} - \text{HPP Batch Terjual}$$
     $$\text{Laba Bersih} = \text{Laba Kotor} - \text{Biaya Operasional} - \text{Kerugian Obat Musnah/Kedaluwarsa}$$
     - **Zakat Mendukung 2 Metode** (dapat dipilih di Pengaturan maupun dibandingkan langsung di halaman laporan):
       1. **Laba Bersih** *(sesuai teks bimbingan)*: $\text{Persentase Zakat} \times \text{Laba Bersih}$
       2. **Aset Lancar Bersih** *(simulasi zakat perdagangan sesuai mockup UI)*: $\text{Persentase Zakat} \times (\text{Persediaan Layak Jual} + \text{Kas/Bank} + \text{Piutang} - \text{Hutang Aktif})$
   - `10 / Obat Narkotika & Psikotropika` *(sesuai hasil wawancara #8 untuk pelaporan bulanan)*
3. **Pengaturan Apotek** (`/pengaturan`): Admin mengatur PPN (%), Persen Keuntungan Standar (%), Persen & Dasar Zakat, opsi **Hitung ulang harga jual seluruh obat**, serta tombol **Unduh Backup Database (.sqlite)**.

---

## 6. Skenario Presentasi / Alur Penggunaan Langsung

Urutan demonstrasi yang disarankan saat presentasi:
1. **Login sebagai Apoteker (`faizul` atau `maisha` / `sipotek2026`)**:
   - Tunjukkan **Data Obat** (22 katalog obat; `Paracetamol 500 mg` menunjukkan rumus exact `Rp1.000 + PPN 11% + 20% = Rp1.332`).
   - Buka **Pembelian → + Pembelian baru**, masukkan 2 Box obat dari *PT Kimia Farma Trading* berstatus `Hutang` → perlihatkan konversi otomatis box ke satuan terkecil & peringatan stok maksimal jika melebihi batas → klik **Terima & perbarui stok** (atau konfirmasi faktur `FK-KFT-2026-139` yang berstatus *Menunggu*).
   - Buka **Persediaan → Pemantauan Batch** (lihat status `Menipis`, `Berlebih`, `52 hari`, dan `Diblokir` pada Ibuprofen kedaluwarsa).
   - Buka **Stok Opname** → setujui sesi `OPN-002` yang berstatus *Menunggu Persetujuan* (memusnahkan batch Ibuprofen kedaluwarsa) dan lihat mutasi koreksinya di **Persediaan**.
2. **Login sebagai Kasir (`bunga` atau `firdhila` / `sipotek2026`)**:
   - Tunjukkan menu Admin/Pembelian/Hutang otomatis tersembunyi & terproteksi.
   - Buka **Cek Harga Resep** → lihat estimasi `RSP-2026-019` atau buat estimasi baru → klik **Lanjut ke kasir →**.
   - Di **Penjualan / Kasir**, tunjukkan Ibuprofen berstatus `Diblokir`, obat Keras wajib verifikasi resep & Apoteker, gunakan tombol nominal cepat (*Uang Pas / Rp50.000 / Rp100.000*), selesaikan pembayaran → tampil **Pratinjau Nota 80 mm** siap cetak.
3. **Login sebagai Admin (`hayzar` atau `hamizan` / `sipotek2026`)**:
   - Buka **Hutang Distributor** → bayar sebagian faktur kredit → tampil bukti pembayaran & jejak audit.
   - Buka **Pusat Laporan → Rugi / Laba & Zakat** → bandingkan Zakat berbasis *Laba Bersih* vs *Aset Lancar Bersih*, lalu cek **Obat Terlaris**, **Obat Laba Terbesar**, dan **Laporan Narkotika & Psikotropika**.
   - Buka **Pengguna & Hak Akses** (tunjukkan 6 akun aktif tim) dan **Pengaturan Apotek** → tunjukkan pengaturan PPN/Margin/Zakat serta tombol **Unduh Backup Database**.
