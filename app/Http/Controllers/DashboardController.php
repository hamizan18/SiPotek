<?php

namespace App\Http\Controllers;

use App\Models\BatchObat;
use App\Models\Hutang;
use App\Models\Obat;
use App\Models\Penjualan;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $yesterday = Carbon::yesterday();
        $limit90 = $today->copy()->addDays(90);

        $penjualanHariIni = (float) Penjualan::whereDate('tanggal_transaksi', $today)
            ->where('status', 'Selesai')
            ->sum('total_harga');

        $penjualanKemarin = (float) Penjualan::whereDate('tanggal_transaksi', $yesterday)
            ->where('status', 'Selesai')
            ->sum('total_harga');

        $deltaHariIni = $penjualanKemarin > 0
            ? round((($penjualanHariIni - $penjualanKemarin) / $penjualanKemarin) * 100, 1)
            : ($penjualanHariIni > 0 ? 100.0 : 0.0);

        $transaksiHariIni = Penjualan::whereDate('tanggal_transaksi', $today)
            ->where('status', 'Selesai')
            ->count();

        $rataTransaksi = $transaksiHariIni > 0 ? $penjualanHariIni / $transaksiHariIni : 0;

        $obatStokMenipis = Obat::where('status', 'Aktif')
            ->whereColumn('stok', '<=', 'minimum_stok')
            ->count();

        $obatStokBerlebih = Obat::where('status', 'Aktif')
            ->where('maksimum_stok', '>', 0)
            ->whereColumn('stok', '>', 'maksimum_stok')
            ->count();

        $segeraKedaluwarsa = BatchObat::query()
            ->join('detail_pembelian', 'batch_obat.id_detail_pembelian', '=', 'detail_pembelian.id_detail_pembelian')
            ->where('batch_obat.stok_batch', '>', 0)
            ->whereDate('detail_pembelian.tanggal_kedaluwarsa', '>', $today->toDateString())
            ->whereDate('detail_pembelian.tanggal_kedaluwarsa', '<=', $limit90->toDateString())
            ->count();

        $batchKedaluwarsa = BatchObat::query()
            ->join('detail_pembelian', 'batch_obat.id_detail_pembelian', '=', 'detail_pembelian.id_detail_pembelian')
            ->where('batch_obat.stok_batch', '>', 0)
            ->whereDate('detail_pembelian.tanggal_kedaluwarsa', '<=', $today->toDateString())
            ->count();

        $hutangJatuhTempo = Hutang::where('status', '!=', 'Lunas')
            ->whereDate('tanggal_jatuh_tempo', '<', $today->toDateString())
            ->count();

        // 7-day sales trend
        $tren7Hari = [];
        $total7Hari = 0;
        $maxHarian = 1;
        for ($i = 6; $i >= 0; $i--) {
            $d = $today->copy()->subDays($i);
            $sum = (float) Penjualan::whereDate('tanggal_transaksi', $d)
                ->where('status', 'Selesai')
                ->sum('total_harga');
            $total7Hari += $sum;
            if ($sum > $maxHarian) {
                $maxHarian = $sum;
            }
            $tren7Hari[] = [
                'label' => $d->locale('id')->translatedFormat('d M'),
                'total' => $sum,
                'is_today' => $i === 0,
            ];
        }

        $transaksiTerbaru = Penjualan::with('user')
            ->orderByDesc('tanggal_transaksi')
            ->limit(6)
            ->get();

        return view('dashboard', compact(
            'penjualanHariIni',
            'deltaHariIni',
            'transaksiHariIni',
            'rataTransaksi',
            'obatStokMenipis',
            'obatStokBerlebih',
            'segeraKedaluwarsa',
            'batchKedaluwarsa',
            'hutangJatuhTempo',
            'tren7Hari',
            'total7Hari',
            'maxHarian',
            'transaksiTerbaru'
        ));
    }
}
