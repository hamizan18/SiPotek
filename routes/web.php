<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DistributorController;
use App\Http\Controllers\HutangController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\PembelianController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\PengeluaranController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\PersediaanController;
use App\Http\Controllers\ResepController;
use App\Http\Controllers\StokOpnameController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Guest Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// Authenticated Routes
Route::middleware(['auth', 'role:Admin,Apoteker,Kasir'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/ubah-sandi', [AuthController::class, 'showChangePassword'])->name('password.change');
    Route::put('/ubah-sandi', [AuthController::class, 'updatePassword'])->name('password.update');

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Proses 7.0 — Penjualan / Kasir FEFO (Semua Peran)
    Route::get('/penjualan', [PenjualanController::class, 'index'])->name('penjualan.index');
    Route::post('/penjualan', [PenjualanController::class, 'store'])->name('penjualan.store');
    Route::get('/penjualan/riwayat', [PenjualanController::class, 'riwayat'])->name('penjualan.riwayat');
    Route::get('/penjualan/{penjualan}', [PenjualanController::class, 'show'])->name('penjualan.show');

    // Proses 9.0 — Cek Harga Resep (Semua Peran)
    Route::get('/cek-harga-resep', [ResepController::class, 'index'])->name('resep.index');
    Route::post('/cek-harga-resep', [ResepController::class, 'store'])->name('resep.store');
    Route::get('/cek-harga-resep/{resep}', [ResepController::class, 'show'])->name('resep.show');

    // Pusat Laporan & Laporan Penjualan (Kasir melihat transaksi sendiri)
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/penjualan', [LaporanController::class, 'penjualan'])->name('laporan.penjualan');

    // Akses Admin & Apoteker
    Route::middleware('role:Admin,Apoteker')->group(function () {
        // Proses 2.0 — Data Master Obat, Kategori, Distributor
        Route::get('/obat/ekspor', [ObatController::class, 'exportCsv'])->name('obat.export');
        Route::get('/obat', [ObatController::class, 'index'])->name('obat.index');
        Route::get('/obat/tambah', [ObatController::class, 'create'])->name('obat.create');
        Route::post('/obat', [ObatController::class, 'store'])->name('obat.store');
        Route::get('/obat/{obat}/edit', [ObatController::class, 'edit'])->name('obat.edit');
        Route::put('/obat/{obat}', [ObatController::class, 'update'])->name('obat.update');
        Route::delete('/obat/{obat}', [ObatController::class, 'destroy'])->name('obat.destroy');

        Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');
        Route::post('/kategori', [KategoriController::class, 'store'])->name('kategori.store');
        Route::put('/kategori/{kategori}', [KategoriController::class, 'update'])->name('kategori.update');
        Route::delete('/kategori/{kategori}', [KategoriController::class, 'destroy'])->name('kategori.destroy');

        Route::get('/distributor', [DistributorController::class, 'index'])->name('distributor.index');
        Route::post('/distributor', [DistributorController::class, 'store'])->name('distributor.store');
        Route::put('/distributor/{distributor}', [DistributorController::class, 'update'])->name('distributor.update');
        Route::delete('/distributor/{distributor}', [DistributorController::class, 'destroy'])->name('distributor.destroy');

        // Proses 5.0 — Pembelian / Barang Masuk dari Faktur Distributor
        Route::get('/pembelian/ekspor', [PembelianController::class, 'exportCsv'])->name('pembelian.export');
        Route::get('/pembelian', [PembelianController::class, 'index'])->name('pembelian.index');
        Route::get('/pembelian/baru', [PembelianController::class, 'create'])->name('pembelian.create');
        Route::post('/pembelian', [PembelianController::class, 'store'])->name('pembelian.store');
        Route::get('/pembelian/{pembelian}', [PembelianController::class, 'show'])->name('pembelian.show');
        Route::post('/pembelian/{pembelian}/terima', [PembelianController::class, 'terima'])->name('pembelian.terima');

        // Proses 6.0 — Persediaan & Pemantauan Batch
        Route::get('/persediaan', [PersediaanController::class, 'index'])->name('persediaan.index');
        Route::get('/persediaan/pemantauan', [PersediaanController::class, 'pemantauan'])->name('persediaan.pemantauan');
        Route::get('/persediaan/ekspor', [PersediaanController::class, 'exportCsv'])->name('persediaan.export');

        // Proses 8.0 — Stok Opname
        Route::get('/stok-opname', [StokOpnameController::class, 'index'])->name('opname.index');
        Route::get('/stok-opname/baru', [StokOpnameController::class, 'create'])->name('opname.create');
        Route::post('/stok-opname', [StokOpnameController::class, 'store'])->name('opname.store');
        Route::get('/stok-opname/{opname}', [StokOpnameController::class, 'show'])->name('opname.show');
        Route::post('/stok-opname/{opname}/setujui', [StokOpnameController::class, 'setujui'])->name('opname.setujui');

        // Laporan lingkup Apoteker & Admin
        Route::get('/laporan/pembelian', [LaporanController::class, 'pembelian'])->name('laporan.pembelian');
        Route::get('/laporan/persediaan', [LaporanController::class, 'persediaan'])->name('laporan.persediaan');
        Route::get('/laporan/opname', [LaporanController::class, 'opname'])->name('laporan.opname');
        Route::get('/laporan/obat-terlaris', [LaporanController::class, 'obatTerlaris'])->name('laporan.terlaris');
        Route::get('/laporan/obat-laba-terbesar', [LaporanController::class, 'obatLabaTerbesar'])->name('laporan.laba_terbesar');
        Route::get('/laporan/narkotika', [LaporanController::class, 'narkotika'])->name('laporan.narkotika');
    });

    // Khusus Admin
    Route::middleware('role:Admin')->group(function () {
        // Proses 4.0 — Hutang Distributor
        Route::get('/hutang/ekspor', [HutangController::class, 'exportCsv'])->name('hutang.export');
        Route::get('/hutang', [HutangController::class, 'index'])->name('hutang.index');
        Route::post('/hutang/{hutang}/bayar', [HutangController::class, 'bayar'])->name('hutang.bayar');
        Route::get('/hutang/bukti/{pembayaran}', [HutangController::class, 'bukti'])->name('hutang.bukti');

        // Pengeluaran Operasional & Laporan Keuangan
        Route::get('/pengeluaran', [PengeluaranController::class, 'index'])->name('pengeluaran.index');
        Route::post('/pengeluaran', [PengeluaranController::class, 'store'])->name('pengeluaran.store');
        Route::delete('/pengeluaran/{pengeluaran}', [PengeluaranController::class, 'destroy'])->name('pengeluaran.destroy');

        Route::get('/laporan/hutang', [LaporanController::class, 'hutang'])->name('laporan.hutang');
        Route::get('/laporan/rugi-laba', [LaporanController::class, 'rugiLaba'])->name('laporan.rugi_laba');

        // Proses 1.0 — Pengguna & Hak Akses
        Route::get('/pengguna', [UserController::class, 'index'])->name('users.index');
        Route::post('/pengguna', [UserController::class, 'store'])->name('users.store');
        Route::put('/pengguna/{user}', [UserController::class, 'update'])->name('users.update');
        Route::put('/pengguna/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset_password');
        Route::delete('/pengguna/{user}', [UserController::class, 'destroy'])->name('users.destroy');

        // Pengaturan PPN, Margin, Zakat & Backup Database
        Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
        Route::put('/pengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');
        Route::get('/pengaturan/backup', [PengaturanController::class, 'backupDatabase'])->name('pengaturan.backup');
    });
});
