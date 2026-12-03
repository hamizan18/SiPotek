<?php

namespace App\Http\Controllers;

use App\Models\BatchObat;
use App\Models\Obat;
use App\Models\RiwayatStok;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PersediaanController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->query('tab', 'mutasi');
        $search = trim((string) $request->query('q', ''));
        $jenis = $request->query('jenis', '');
        $today = Carbon::today();
        $limit90 = $today->copy()->addDays(90);

        $activeBatches = BatchObat::with(['obat', 'detailPembelian'])
            ->where('stok_batch', '>', 0)
            ->get();

        $nilaiPersediaanAktif = $activeBatches
            ->filter(fn ($b) => ! $b->isExpired())
            ->sum(fn ($b) => $b->stok_batch * $b->harga_beli_satuan);

        $stokMenipis = Obat::with('kategori')
            ->where('status', 'Aktif')
            ->whereColumn('stok', '<=', 'minimum_stok')
            ->orderBy('stok')
            ->get();

        $segeraEd = $activeBatches
            ->filter(fn ($b) => $b->isNearExpiry(90))
            ->sortBy(fn ($b) => $b->tanggal_kedaluwarsa)
            ->values();

        $kedaluwarsa = $activeBatches
            ->filter(fn ($b) => $b->isExpired())
            ->sortBy(fn ($b) => $b->tanggal_kedaluwarsa)
            ->values();

        $mutasi = RiwayatStok::with(['obat', 'batch.detailPembelian', 'user'])
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('referensi', 'like', "%{$search}%")
                        ->orWhere('keterangan', 'like', "%{$search}%")
                        ->orWhereHas('obat', fn ($oq) => $oq->where('nama_obat', 'like', "%{$search}%")->orWhere('id_obat', 'like', "%{$search}%"));
                });
            })
            ->when($jenis !== '', fn ($q) => $q->where('jenis', $jenis))
            ->orderByDesc('tanggal')
            ->orderByDesc('id_riwayat')
            ->paginate(12)
            ->withQueryString();

        $totalJenisObat = Obat::where('status', 'Aktif')->count();

        return view('persediaan.index', compact(
            'tab',
            'search',
            'jenis',
            'nilaiPersediaanAktif',
            'totalJenisObat',
            'stokMenipis',
            'segeraEd',
            'kedaluwarsa',
            'mutasi'
        ));
    }

    public function pemantauan()
    {
        $obats = Obat::with(['kategori', 'batches.detailPembelian'])
            ->where('status', 'Aktif')
            ->orderBy('nama_obat')
            ->get();

        $stokMenipisCount = $obats->filter(fn ($o) => $o->isStokMenipis())->count();
        $stokBerlebihCount = $obats->filter(fn ($o) => $o->isStokBerlebih())->count();

        $allBatches = BatchObat::with(['obat', 'detailPembelian'])
            ->where('stok_batch', '>', 0)
            ->get()
            ->sortBy(fn ($b) => $b->tanggal_kedaluwarsa)
            ->values();

        $segeraEdCount = $allBatches->filter(fn ($b) => $b->isNearExpiry(90))->count();
        $kedaluwarsaCount = $allBatches->filter(fn ($b) => $b->isExpired())->count();

        return view('persediaan.pemantauan', compact(
            'obats',
            'allBatches',
            'stokMenipisCount',
            'stokBerlebihCount',
            'segeraEdCount',
            'kedaluwarsaCount'
        ));
    }

    public function exportCsv()
    {
        $batches = BatchObat::with(['obat.kategori', 'detailPembelian'])
            ->where('stok_batch', '>', 0)
            ->get()
            ->sortBy(fn ($b) => $b->tanggal_kedaluwarsa);

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="persediaan-batch-'.now()->format('Ymd').'.csv"',
        ];

        $callback = function () use ($batches) {
            $out = fopen('php://output', 'w');
            fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($out, ['ID Batch', 'Kode Obat', 'Nama Obat', 'Nomor Batch', 'Kedaluwarsa', 'Stok Batch', 'Satuan', 'Stok Min', 'Stok Maks', 'Status']);
            foreach ($batches as $b) {
                $status = $b->isExpired() ? 'Kedaluwarsa (Diblokir)' : ($b->isNearExpiry(90) ? 'Segera ED ('.$b->sisa_hari.' hari)' : 'Layak Jual');
                fputcsv($out, [
                    $b->id_batch, $b->id_obat, $b->obat?->nama_obat, $b->nomor_batch,
                    $b->tanggal_kedaluwarsa?->format('Y-m-d'), $b->stok_batch, $b->obat?->satuan_kecil,
                    $b->obat?->minimum_stok, $b->obat?->maksimum_stok, $status,
                ]);
            }
            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }
}
