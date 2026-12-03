<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. User
        Schema::create('user', function (Blueprint $table) {
            $table->string('id_user', 15)->primary();
            $table->string('nama', 100);
            $table->string('username', 50)->unique();
            $table->string('email', 100)->nullable()->unique();
            $table->string('password', 255);
            $table->string('role', 20)->default('Kasir'); // Admin, Apoteker, Kasir
            $table->string('no_hp', 20)->nullable();
            $table->string('status', 20)->default('Aktif'); // Aktif, Nonaktif
            $table->dateTime('last_login_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        // 2. Kategori
        Schema::create('kategori', function (Blueprint $table) {
            $table->string('id_kategori', 15)->primary();
            $table->string('nama_kategori', 50)->unique();
            $table->string('deskripsi', 200)->nullable();
            $table->timestamps();
        });

        // 3. Obat
        Schema::create('obat', function (Blueprint $table) {
            $table->string('id_obat', 15)->primary();
            $table->string('id_kategori', 15);
            $table->string('nama_obat', 100);
            $table->string('merek', 100)->nullable();
            $table->string('golongan', 30); // Bebas, Bebas Terbatas, Keras, Psikotropika, Narkotika
            $table->string('satuan_kecil', 20)->default('Tablet');
            $table->string('satuan_besar', 20)->default('Box');
            $table->integer('isi_per_box')->default(100);
            $table->decimal('harga_beli', 12, 2)->default(0);
            $table->decimal('persen_untung', 5, 2)->default(20);
            $table->decimal('harga_jual', 12, 2)->default(0);
            $table->integer('stok')->default(0);
            $table->integer('minimum_stok')->default(20);
            $table->integer('maksimum_stok')->default(500);
            $table->string('status', 20)->default('Aktif'); // Aktif, Nonaktif
            $table->string('keterangan', 255)->nullable();
            $table->timestamps();

            $table->foreign('id_kategori')->references('id_kategori')->on('kategori')->restrictOnDelete();
        });

        // 4. Distributor
        Schema::create('distributor', function (Blueprint $table) {
            $table->string('id_distributor', 15)->primary();
            $table->string('nama_distributor', 100);
            $table->string('kontak_person', 100)->nullable();
            $table->string('kota', 60)->nullable();
            $table->text('alamat')->nullable();
            $table->string('no_telepon', 20)->nullable();
            $table->string('email', 100)->nullable();
            $table->integer('termin_hari')->default(30);
            $table->string('rekening_bank', 80)->nullable();
            $table->string('atas_nama_rekening', 100)->nullable();
            $table->string('status', 20)->default('Aktif'); // Aktif, Nonaktif
            $table->timestamps();
        });

        // 5. Pembelian (Faktur Barang Masuk)
        Schema::create('pembelian', function (Blueprint $table) {
            $table->string('id_pembelian', 20)->primary();
            $table->string('id_distributor', 15);
            $table->string('id_user', 15);
            $table->string('no_faktur', 40)->unique();
            $table->string('no_po', 30)->nullable();
            $table->date('tanggal_faktur');
            $table->dateTime('tanggal_input');
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('ppn', 12, 2)->default(0);
            $table->decimal('total_harga', 12, 2)->default(0);
            $table->string('status_bayar', 25)->default('Lunas'); // Lunas, Hutang, Dibayar Sebagian
            $table->string('status_penerimaan', 25)->default('Diterima'); // Draf, Menunggu, Diterima
            $table->date('tanggal_jatuh_tempo')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->foreign('id_distributor')->references('id_distributor')->on('distributor')->restrictOnDelete();
            $table->foreign('id_user')->references('id_user')->on('user')->restrictOnDelete();
        });

        // 6. Detail Pembelian
        Schema::create('detail_pembelian', function (Blueprint $table) {
            $table->string('id_detail_pembelian', 20)->primary();
            $table->string('id_pembelian', 20);
            $table->string('id_obat', 15);
            $table->integer('jumlah_box')->default(1);
            $table->integer('isi_per_box')->default(100);
            $table->integer('jumlah_satuan')->default(100);
            $table->decimal('harga_beli_box', 12, 2)->default(0);
            $table->decimal('harga_beli_satuan', 12, 2)->default(0);
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->string('batch', 35);
            $table->date('tanggal_kedaluwarsa');
            $table->timestamps();

            $table->foreign('id_pembelian')->references('id_pembelian')->on('pembelian')->cascadeOnDelete();
            $table->foreign('id_obat')->references('id_obat')->on('obat')->restrictOnDelete();
        });

        // 7. Batch Obat
        Schema::create('batch_obat', function (Blueprint $table) {
            $table->string('id_batch', 20)->primary();
            $table->string('id_obat', 15);
            $table->string('id_detail_pembelian', 20);
            $table->integer('stok_batch')->default(0);
            $table->timestamps();

            $table->foreign('id_obat')->references('id_obat')->on('obat')->restrictOnDelete();
            $table->foreign('id_detail_pembelian')->references('id_detail_pembelian')->on('detail_pembelian')->restrictOnDelete();
        });

        // 8. Hutang Distributor
        Schema::create('hutang', function (Blueprint $table) {
            $table->string('id_hutang', 20)->primary();
            $table->string('id_pembelian', 20);
            $table->string('id_distributor', 15);
            $table->decimal('total_hutang', 12, 2)->default(0);
            $table->decimal('total_dibayar', 12, 2)->default(0);
            $table->decimal('sisa_hutang', 12, 2)->default(0);
            $table->date('tanggal_jatuh_tempo');
            $table->string('status', 25)->default('Belum Lunas'); // Belum Lunas, Dibayar Sebagian, Lunas
            $table->timestamps();

            $table->foreign('id_pembelian')->references('id_pembelian')->on('pembelian')->restrictOnDelete();
            $table->foreign('id_distributor')->references('id_distributor')->on('distributor')->restrictOnDelete();
        });

        // 9. Pembayaran Hutang
        Schema::create('pembayaran_hutang', function (Blueprint $table) {
            $table->string('id_pembayaran', 20)->primary();
            $table->string('id_hutang', 20);
            $table->string('id_user', 15);
            $table->dateTime('tanggal_bayar');
            $table->decimal('jumlah_bayar', 12, 2);
            $table->string('metode_pembayaran', 50)->default('Transfer · BSI');
            $table->string('referensi_bank', 80)->nullable();
            $table->string('catatan', 200)->nullable();
            $table->timestamps();

            $table->foreign('id_hutang')->references('id_hutang')->on('hutang')->restrictOnDelete();
            $table->foreign('id_user')->references('id_user')->on('user')->restrictOnDelete();
        });

        // 10. Penjualan
        Schema::create('penjualan', function (Blueprint $table) {
            $table->string('id_penjualan', 20)->primary();
            $table->string('id_user', 15);
            $table->dateTime('tanggal_transaksi');
            $table->string('jenis_penjualan', 20)->default('Umum'); // Umum, Resep
            $table->string('no_resep', 30)->nullable();
            $table->string('nama_pasien', 100)->nullable();
            $table->string('nama_dokter', 100)->nullable();
            $table->string('apoteker_pemeriksa', 100)->nullable();
            $table->string('metode_bayar', 20)->default('Tunai'); // Tunai, QRIS, Debit
            $table->decimal('diskon', 12, 2)->default(0);
            $table->decimal('total_harga', 12, 2)->default(0);
            $table->decimal('jumlah_bayar', 12, 2)->default(0);
            $table->decimal('kembalian', 12, 2)->default(0);
            $table->string('status', 20)->default('Selesai'); // Selesai, Batal
            $table->timestamps();

            $table->foreign('id_user')->references('id_user')->on('user')->restrictOnDelete();
        });

        // 11. Detail Penjualan
        Schema::create('detail_penjualan', function (Blueprint $table) {
            $table->string('id_detail_penjualan', 20)->primary();
            $table->string('id_penjualan', 20);
            $table->string('id_obat', 15);
            $table->string('id_batch', 20);
            $table->integer('jumlah');
            $table->decimal('harga_satuan', 12, 2);
            $table->decimal('harga_pokok', 12, 2);
            $table->decimal('subtotal', 12, 2);
            $table->timestamps();

            $table->foreign('id_penjualan')->references('id_penjualan')->on('penjualan')->cascadeOnDelete();
            $table->foreign('id_obat')->references('id_obat')->on('obat')->restrictOnDelete();
            $table->foreign('id_batch')->references('id_batch')->on('batch_obat')->restrictOnDelete();
        });

        // 12. Resep (Cek Harga Resep)
        Schema::create('resep', function (Blueprint $table) {
            $table->string('id_resep', 20)->primary();
            $table->string('id_user', 15);
            $table->string('no_resep', 30)->nullable();
            $table->string('nama_pasien', 100)->nullable();
            $table->string('nama_dokter', 100)->nullable();
            $table->string('apoteker_pemeriksa', 100)->nullable();
            $table->dateTime('tanggal');
            $table->string('keterangan', 150)->nullable();
            $table->decimal('diskon', 12, 2)->default(0);
            $table->decimal('total_harga', 12, 2)->default(0);
            $table->string('status', 20)->default('Estimasi'); // Estimasi, Diproses
            $table->timestamps();

            $table->foreign('id_user')->references('id_user')->on('user')->restrictOnDelete();
        });

        // 13. Detail Resep
        Schema::create('detail_resep', function (Blueprint $table) {
            $table->string('id_detail_resep', 20)->primary();
            $table->string('id_resep', 20);
            $table->string('id_obat', 15);
            $table->integer('jumlah');
            $table->decimal('harga_satuan', 12, 2);
            $table->decimal('subtotal', 12, 2);
            $table->timestamps();

            $table->foreign('id_resep')->references('id_resep')->on('resep')->cascadeOnDelete();
            $table->foreign('id_obat')->references('id_obat')->on('obat')->restrictOnDelete();
        });

        // 14. Stok Opname
        Schema::create('stok_opname', function (Blueprint $table) {
            $table->string('id_opname', 20)->primary();
            $table->string('id_user', 15);
            $table->dateTime('tanggal');
            $table->string('keterangan', 150)->nullable();
            $table->string('status', 30)->default('Menunggu Persetujuan'); // Menunggu Persetujuan, Disetujui
            $table->string('disetujui_oleh', 100)->nullable();
            $table->dateTime('disetujui_pada')->nullable();
            $table->timestamps();

            $table->foreign('id_user')->references('id_user')->on('user')->restrictOnDelete();
        });

        // 15. Detail Stok Opname
        Schema::create('detail_stok_opname', function (Blueprint $table) {
            $table->string('id_detail_opname', 20)->primary();
            $table->string('id_opname', 20);
            $table->string('id_obat', 15);
            $table->string('id_batch', 20);
            $table->integer('stok_sistem');
            $table->integer('stok_fisik');
            $table->integer('selisih');
            $table->string('tindak_lanjut', 25)->default('Sesuai'); // Sesuai, Retur, Musnah, Penyesuaian
            $table->string('alasan', 150)->nullable();
            $table->timestamps();

            $table->foreign('id_opname')->references('id_opname')->on('stok_opname')->cascadeOnDelete();
            $table->foreign('id_obat')->references('id_obat')->on('obat')->restrictOnDelete();
            $table->foreign('id_batch')->references('id_batch')->on('batch_obat')->restrictOnDelete();
        });

        // 16. Riwayat Stok
        Schema::create('riwayat_stok', function (Blueprint $table) {
            $table->string('id_riwayat', 20)->primary();
            $table->string('id_obat', 15);
            $table->string('id_batch', 20)->nullable();
            $table->string('id_user', 15);
            $table->string('referensi', 40)->nullable();
            $table->dateTime('tanggal');
            $table->string('jenis', 25); // Masuk, Keluar, Koreksi, Retur, Musnah
            $table->integer('jumlah');
            $table->integer('stok_akhir')->nullable();
            $table->string('keterangan', 150)->nullable();
            $table->timestamps();

            $table->foreign('id_obat')->references('id_obat')->on('obat')->restrictOnDelete();
            $table->foreign('id_batch')->references('id_batch')->on('batch_obat')->nullOnDelete();
            $table->foreign('id_user')->references('id_user')->on('user')->restrictOnDelete();
        });

        // 17. Pengeluaran Operasional
        Schema::create('pengeluaran', function (Blueprint $table) {
            $table->string('id_pengeluaran', 20)->primary();
            $table->string('id_user', 15);
            $table->date('tanggal');
            $table->string('keterangan', 150);
            $table->decimal('jumlah', 12, 2);
            $table->timestamps();

            $table->foreign('id_user')->references('id_user')->on('user')->restrictOnDelete();
        });

        // 18. Pengaturan
        Schema::create('pengaturan', function (Blueprint $table) {
            $table->string('id_pengaturan', 15)->primary();
            $table->decimal('ppn_persen', 5, 2)->default(11.00);
            $table->decimal('persen_untung_default', 5, 2)->default(20.00);
            $table->decimal('persen_zakat', 5, 2)->default(2.50);
            $table->string('dasar_zakat', 30)->default('Laba Bersih'); // Laba Bersih, Aset Lancar Bersih
            $table->decimal('kas_bank_usaha', 14, 2)->default(15000000);
            $table->decimal('piutang_tertagih', 14, 2)->default(5000000);
            $table->string('alasan_perubahan', 200)->nullable();
            $table->string('diperbarui_oleh', 100)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaturan');
        Schema::dropIfExists('pengeluaran');
        Schema::dropIfExists('riwayat_stok');
        Schema::dropIfExists('detail_stok_opname');
        Schema::dropIfExists('stok_opname');
        Schema::dropIfExists('detail_resep');
        Schema::dropIfExists('resep');
        Schema::dropIfExists('detail_penjualan');
        Schema::dropIfExists('penjualan');
        Schema::dropIfExists('pembayaran_hutang');
        Schema::dropIfExists('hutang');
        Schema::dropIfExists('batch_obat');
        Schema::dropIfExists('detail_pembelian');
        Schema::dropIfExists('pembelian');
        Schema::dropIfExists('distributor');
        Schema::dropIfExists('obat');
        Schema::dropIfExists('kategori');
        Schema::dropIfExists('user');
    }
};
