<?php

namespace App\Http\Controllers;

use App\Models\BatchObat;
use App\Models\DetailPenjualan;
use App\Models\DetailStokOpname;
use App\Models\Distributor;
use App\Models\Hutang;
use App\Models\Pembelian;
use App\Models\Pengaturan;
use App\Models\Pengeluaran;
use App\Models\Penjualan;
use App\Models\StokOpname;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    private function dateRange(Request $request): array
    {
        $dari = $request->query('dari', Carbon::today()->startOfMonth()->toDateString());
        $sampai = $request->query('sampai', Carbon::today()->toDateString());

        return [$dari, $sampai];
    }

    public function index()
    {
        return view('laporan.index');
    }

    public function penjualan(Request $request)
    {
        [$dari, $sampai] = $this->dateRange($request);
        $kasirId = $request->query('kasir', '');
        $metode = $request->query('metode', '');
        $user = $request->user();

        $query = Penjualan::with(['user', 'details'])
            ->where('status', 'Selesai')
            ->whereDate('tanggal_transaksi', '>=', $dari)
            ->whereDate('tanggal_transaksi', '<=', $sampai)
            ->when($user->isKasir(), fn ($q) => $q->where('id_user', $user->id_user))
            ->when(! $user->isKasir() && $kasirId !== '', fn ($q) => $q->where('id_user', $kasirId))
            ->when($metode !== '', fn ($q) => $q->where('metode_bayar', $metode));

        if ($request->query('export') === 'csv') {
            return $this->exportPenjualanCsv($query->orderByDesc('tanggal_transaksi')->get(), $dari, $sampai);
        }

        $all = (clone $query)->get();
        $penjualanBersih = (float) $all->sum('total_harga');
        $jumlahTransaksi = $all->count();
        $hpp = (float) $all->sum(fn ($p) => $p->details->sum(fn ($d) => $d->jumlah * (float) $d->harga_pokok));
        $labaKotor = $penjualanBersih - $hpp;
        $marginKotor = $penjualanBersih > 0 ? round(($labaKotor / $penjualanBersih) * 100, 1) : 0;

        $distribusi = [
            'Tunai' => (float) $all->where('metode_bayar', 'Tunai')->sum('total_harga'),
            'QRIS' => (float) $all->where('metode_bayar', 'QRIS')->sum('total_harga'),
            'Debit' => (float) $all->where('metode_bayar', 'Debit')->sum('total_harga'),
        ];

        $penjualans = $query->orderByDesc('tanggal_transaksi')->paginate(15)->withQueryString();
        $kasirs = User::whereIn('role', ['Admin', 'Apoteker', 'Kasir'])->orderBy('nama')->get();

        return view('laporan.penjualan', compact(
            'dari', 'sampai', 'kasirId', 'metode', 'kasirs', 'penjualans',
            'penjualanBersih', 'jumlahTransaksi', 'hpp', 'labaKotor', 'marginKotor', 'distribusi'
        ));
    }

    public function pembelian(Request $request)
    {
        [$dari, $sampai] = $this->dateRange($request);
        $distId = $request->query('distributor', '');

        $rows = Pembelian::with(['distributor', 'user', 'details'])
            ->whereDate('tanggal_faktur', '>=', $dari)
            ->whereDate('tanggal_faktur', '<=', $sampai)
            ->when($distId !== '', fn ($q) => $q->where('id_distributor', $distId))
            ->orderByDesc('tanggal_faktur')
            ->get();

        $totalSubtotal = (float) $rows->sum('subtotal');
        $totalPpn = (float) $rows->sum('ppn');
        $totalPembelian = (float) $rows->sum('total_harga');
        $distributors = Distributor::orderBy('nama_distributor')->get();

        return view('laporan.pembelian', compact('dari', 'sampai', 'distId', 'rows', 'totalSubtotal', 'totalPpn', 'totalPembelian', 'distributors'));
    }

    public function persediaan()
    {
        $batches = BatchObat::with(['obat.kategori', 'detailPembelian'])
            ->where('stok_batch', '>', 0)
            ->get()
            ->sortBy(fn ($b) => $b->tanggal_kedaluwarsa)
            ->values();

        $nilaiLayakJual = $batches->filter(fn ($b) => ! $b->isExpired())->sum(fn ($b) => $b->stok_batch * $b->harga_beli_satuan);
        $nilaiKedaluwarsa = $batches->filter(fn ($b) => $b->isExpired())->sum(fn ($b) => $b->stok_batch * $b->harga_beli_satuan);

        return view('laporan.persediaan', compact('batches', 'nilaiLayakJual', 'nilaiKedaluwarsa'));
    }

    public function hutang()
    {
        $hutangs = Hutang::with(['distributor', 'pembelian', 'pembayaran'])
            ->orderBy('tanggal_jatuh_tempo')
            ->get();

        $totalHutang = (float) $hutangs->sum('total_hutang');
        $totalDibayar = (float) $hutangs->sum('total_dibayar');
        $totalSisa = (float) $hutangs->sum('sisa_hutang');

        return view('laporan.hutang', compact('hutangs', 'totalHutang', 'totalDibayar', 'totalSisa'));
    }

    public function opname(Request $request)
    {
        [$dari, $sampai] = $this->dateRange($request);

        $opnames = StokOpname::with(['user', 'details.obat', 'details.batch.detailPembelian'])
            ->whereDate('tanggal', '>=', $dari)
            ->whereDate('tanggal', '<=', $sampai)
            ->orderByDesc('tanggal')
            ->get();

        return view('laporan.opname', compact('dari', 'sampai', 'opnames'));
    }

    public function obatTerlaris(Request $request)
    {
        [$dari, $sampai] = $this->dateRange($request);

        $rows = DetailPenjualan::query()
            ->select(
                'detail_penjualan.id_obat',
                'obat.nama_obat',
                'obat.satuan_kecil',
                'obat.golongan',
                DB::raw('SUM(detail_penjualan.jumlah) as total_terjual'),
                DB::raw('SUM(detail_penjualan.subtotal) as total_omzet'),
                DB::raw('SUM((detail_penjualan.harga_satuan - detail_penjualan.harga_pokok) * detail_penjualan.jumlah) as total_laba')
            )
            ->join('penjualan', 'detail_penjualan.id_penjualan', '=', 'penjualan.id_penjualan')
            ->join('obat', 'detail_penjualan.id_obat', '=', 'obat.id_obat')
            ->where('penjualan.status', 'Selesai')
            ->whereDate('penjualan.tanggal_transaksi', '>=', $dari)
            ->whereDate('penjualan.tanggal_transaksi', '<=', $sampai)
            ->groupBy('detail_penjualan.id_obat', 'obat.nama_obat', 'obat.satuan_kecil', 'obat.golongan')
            ->orderByDesc('total_terjual')
            ->get();

        return view('laporan.peringkat', [
            'mode' => 'terlaris',
            'title' => 'Laporan Obat Terlaris',
            'subtitle' => 'Peringkat volume unit terjual tertinggi berdasarkan periode terpilih.',
            'dari' => $dari,
            'sampai' => $sampai,
            'rows' => $rows,
        ]);
    }

    public function obatLabaTerbesar(Request $request)
    {
        [$dari, $sampai] = $this->dateRange($request);

        $rows = DetailPenjualan::query()
            ->select(
                'detail_penjualan.id_obat',
                'obat.nama_obat',
                'obat.satuan_kecil',
                'obat.golongan',
                DB::raw('SUM(detail_penjualan.jumlah) as total_terjual'),
                DB::raw('SUM(detail_penjualan.subtotal) as total_omzet'),
                DB::raw('SUM((detail_penjualan.harga_satuan - detail_penjualan.harga_pokok) * detail_penjualan.jumlah) as total_laba')
            )
            ->join('penjualan', 'detail_penjualan.id_penjualan', '=', 'penjualan.id_penjualan')
            ->join('obat', 'detail_penjualan.id_obat', '=', 'obat.id_obat')
            ->where('penjualan.status', 'Selesai')
            ->whereDate('penjualan.tanggal_transaksi', '>=', $dari)
            ->whereDate('penjualan.tanggal_transaksi', '<=', $sampai)
            ->groupBy('detail_penjualan.id_obat', 'obat.nama_obat', 'obat.satuan_kecil', 'obat.golongan')
            ->orderByDesc('total_laba')
            ->get();

        return view('laporan.peringkat', [
            'mode' => 'laba',
            'title' => 'Laporan Obat dengan Laba Terbesar',
            'subtitle' => 'Kontribusi laba kotor tertinggi berdasarkan selisih harga jual dan HPP (harga beli + PPN) batch terjual.',
            'dari' => $dari,
            'sampai' => $sampai,
            'rows' => $rows,
        ]);
    }

    public function rugiLaba(Request $request)
    {
        [$dari, $sampai] = $this->dateRange($request);
        $pengaturan = Pengaturan::current();
        $modeZakat = $request->query('dasar_zakat', $pengaturan->dasar_zakat);

        // 1. Penjualan bersih & HPP
        $penjualanBersih = (float) Penjualan::where('status', 'Selesai')
            ->whereDate('tanggal_transaksi', '>=', $dari)
            ->whereDate('tanggal_transaksi', '<=', $sampai)
            ->sum('total_harga');

        $hpp = (float) DetailPenjualan::query()
            ->join('penjualan', 'detail_penjualan.id_penjualan', '=', 'penjualan.id_penjualan')
            ->where('penjualan.status', 'Selesai')
            ->whereDate('penjualan.tanggal_transaksi', '>=', $dari)
            ->whereDate('penjualan.tanggal_transaksi', '<=', $sampai)
            ->sum(DB::raw('detail_penjualan.jumlah * detail_penjualan.harga_pokok'));

        $labaKotor = $penjualanBersih - $hpp;

        // 2. Biaya operasional (pengeluaran)
        $biayaOperasional = (float) Pengeluaran::whereDate('tanggal', '>=', $dari)
            ->whereDate('tanggal', '<=', $sampai)
            ->sum('jumlah');

        // 3. Kerugian obat kedaluwarsa / rusak yang dimusnahkan pada periode ini
        $kerugianMusnah = (float) DetailStokOpname::query()
            ->with(['batch.detailPembelian', 'obat'])
            ->where('tindak_lanjut', 'Musnah')
            ->whereHas('opname', function ($q) use ($dari, $sampai) {
                $q->where('status', 'Disetujui')
                    ->whereDate('tanggal', '>=', $dari)
                    ->whereDate('tanggal', '<=', $sampai);
            })
            ->get()
            ->sum(function ($d) {
                $qtyHilang = abs(min(0, (int) $d->selisih));
                $hargaBeli = $d->batch?->harga_beli_satuan ?? (float) ($d->obat?->harga_beli ?? 0);

                return $qtyHilang * $hargaBeli;
            });

        $labaBersih = $labaKotor - $biayaOperasional - $kerugianMusnah;

        // 4. Perhitungan Zakat — mendukung 2 metode (Laba Bersih vs Aset Lancar Bersih)
        $persenZakat = (float) $pengaturan->persen_zakat;

        // Metode A: Dari Laba Bersih (sesuai teks dokumen bimbingan)
        $zakatLabaBersih = $labaBersih > 0 ? round($labaBersih * ($persenZakat / 100), 2) : 0;

        // Metode B: Simulasi Zakat Perdagangan / Aset Lancar Bersih (sesuai mockup UI)
        $persediaanLayakJual = (float) BatchObat::with(['detailPembelian', 'obat'])
            ->where('stok_batch', '>', 0)
            ->get()
            ->filter(fn ($b) => ! $b->isExpired())
            ->sum(fn ($b) => $b->stok_batch * $b->harga_beli_satuan);

        $kasBank = (float) $pengaturan->kas_bank_usaha;
        $piutang = (float) $pengaturan->piutang_tertagih;
        $hutangAktif = (float) Hutang::where('status', '!=', 'Lunas')->sum('sisa_hutang');
        $asetLancarBersih = max(0, $persediaanLayakJual + $kasBank + $piutang - $hutangAktif);
        $zakatAsetBersih = round($asetLancarBersih * ($persenZakat / 100), 2);

        return view('laporan.rugi-laba', compact(
            'dari',
            'sampai',
            'pengaturan',
            'modeZakat',
            'penjualanBersih',
            'hpp',
            'labaKotor',
            'biayaOperasional',
            'kerugianMusnah',
            'labaBersih',
            'persenZakat',
            'zakatLabaBersih',
            'persediaanLayakJual',
            'kasBank',
            'piutang',
            'hutangAktif',
            'asetLancarBersih',
            'zakatAsetBersih'
        ));
    }

    public function narkotika(Request $request)
    {
        [$dari, $sampai] = $this->dateRange($request);

        $rows = DetailPenjualan::with(['penjualan.user', 'obat', 'batch.detailPembelian'])
            ->whereHas('obat', fn ($q) => $q->whereIn('golongan', ['Narkotika', 'Psikotropika']))
            ->whereHas('penjualan', function ($q) use ($dari, $sampai) {
                $q->where('status', 'Selesai')
                    ->whereDate('tanggal_transaksi', '>=', $dari)
                    ->whereDate('tanggal_transaksi', '<=', $sampai);
            })
            ->get()
            ->sortByDesc(fn ($d) => $d->penjualan?->tanggal_transaksi)
            ->values();

        return view('laporan.narkotika', compact('dari', 'sampai', 'rows'));
    }

    private function exportPenjualanCsv($rows, string $dari, string $sampai)
    {
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"laporan-penjualan-{$dari}-sd-{$sampai}.csv\"",
        ];

        $callback = function () use ($rows) {
            $out = fopen('php://output', 'w');
            fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($out, ['No Transaksi', 'Tanggal', 'Jenis', 'No Resep', 'Kasir', 'Metode', 'Diskon', 'Total Bersih', 'HPP', 'Laba Kotor']);
            foreach ($rows as $r) {
                $hpp = $r->details->sum(fn ($d) => $d->jumlah * (float) $d->harga_pokok);
                fputcsv($out, [
                    $r->id_penjualan, $r->tanggal_transaksi?->format('Y-m-d H:i'), $r->jenis_penjualan,
                    $r->no_resep ?: '-', $r->user?->nama, $r->metode_bayar, $r->diskon,
                    $r->total_harga, $hpp, (float) $r->total_harga - $hpp,
                ]);
            }
            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }
}
