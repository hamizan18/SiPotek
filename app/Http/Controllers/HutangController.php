<?php

namespace App\Http\Controllers;

use App\Models\Hutang;
use App\Models\PembayaranHutang;
use App\Support\IdGenerator;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HutangController extends Controller
{
    public function index(Request $request)
    {
        $statusFilter = $request->query('status', 'aktif');
        $selectedId = $request->query('pilih');

        $hutangs = Hutang::with(['distributor', 'pembelian', 'pembayaran.user'])
            ->when($statusFilter === 'aktif', fn ($q) => $q->where('status', '!=', 'Lunas'))
            ->when($statusFilter === 'lunas', fn ($q) => $q->where('status', 'Lunas'))
            ->orderBy('tanggal_jatuh_tempo')
            ->get();

        $allUnpaid = Hutang::with('distributor')->where('status', '!=', 'Lunas')->orderBy('tanggal_jatuh_tempo')->get();
        $today = Carbon::today();

        $totalHutang = (float) $allUnpaid->sum('sisa_hutang');
        $jumlahFakturBelumLunas = $allUnpaid->count();

        $overdue = $allUnpaid->filter(fn ($h) => $h->tanggal_jatuh_tempo->lt($today));
        $totalLewatJatuhTempo = (float) $overdue->sum('sisa_hutang');
        $jumlahLewatJatuhTempo = $overdue->count();

        $upcoming = $allUnpaid->first(fn ($h) => $h->tanggal_jatuh_tempo->gte($today)) ?? $allUnpaid->first();

        $selectedHutang = $selectedId
            ? $allUnpaid->firstWhere('id_hutang', $selectedId)
            : $allUnpaid->first();

        return view('hutang.index', compact(
            'hutangs',
            'statusFilter',
            'totalHutang',
            'jumlahFakturBelumLunas',
            'totalLewatJatuhTempo',
            'jumlahLewatJatuhTempo',
            'upcoming',
            'selectedHutang'
        ));
    }

    public function bayar(Request $request, Hutang $hutang)
    {
        if ($hutang->status === 'Lunas' || (float) $hutang->sisa_hutang <= 0) {
            return back()->withErrors(['jumlah_bayar' => 'Faktur hutang ini sudah berstatus Lunas.']);
        }

        $maxBayar = (float) $hutang->sisa_hutang;

        $validated = $request->validate([
            'tanggal_bayar' => ['required', 'date'],
            'metode_pembayaran' => ['required', 'string', 'max:50'],
            'jumlah_bayar' => ['required', 'numeric', 'min:1', 'max:'.$maxBayar],
            'referensi_bank' => ['nullable', 'string', 'max:80'],
            'catatan' => ['nullable', 'string', 'max:200'],
        ], [
            'jumlah_bayar.max' => 'Jumlah bayar tidak boleh melebihi sisa hutang (Rp'.number_format($maxBayar, 0, ',', '.').').',
        ]);

        $sisaSebelum = (float) $hutang->sisa_hutang;

        $pembayaran = DB::transaction(function () use ($hutang, $validated, $request) {
            $bayar = (float) $validated['jumlah_bayar'];

            $pembayaran = PembayaranHutang::create([
                'id_pembayaran' => IdGenerator::dated('pembayaran_hutang', 'id_pembayaran', 'BYR', 3),
                'id_hutang' => $hutang->id_hutang,
                'id_user' => $request->user()->id_user,
                'tanggal_bayar' => Carbon::parse($validated['tanggal_bayar'])->setTimeFrom(now()),
                'jumlah_bayar' => $bayar,
                'metode_pembayaran' => $validated['metode_pembayaran'],
                'referensi_bank' => ($validated['referensi_bank'] ?? null) ?: null,
                'catatan' => ($validated['catatan'] ?? null) ?: null,
            ]);

            $totalDibayar = (float) $hutang->total_dibayar + $bayar;
            $sisa = max(0, round((float) $hutang->total_hutang - $totalDibayar, 2));
            $statusBaru = $sisa <= 0 ? 'Lunas' : 'Dibayar Sebagian';

            $hutang->update([
                'total_dibayar' => $totalDibayar,
                'sisa_hutang' => $sisa,
                'status' => $statusBaru,
            ]);

            $hutang->pembelian()->update([
                'status_bayar' => $statusBaru === 'Lunas' ? 'Lunas' : 'Dibayar Sebagian',
            ]);

            return $pembayaran;
        });

        return redirect()
            ->route('hutang.bukti', $pembayaran->id_pembayaran)
            ->with('sisa_sebelum', $sisaSebelum)
            ->with('success', 'Pembayaran hutang distributor berhasil dicatat dan masuk jejak audit.');
    }

    public function bukti(PembayaranHutang $pembayaran)
    {
        $pembayaran->load(['hutang.distributor', 'hutang.pembelian', 'user']);
        $totalHutangSekarang = (float) Hutang::where('status', '!=', 'Lunas')->sum('sisa_hutang');
        $sisaSebelum = session('sisa_sebelum', (float) $pembayaran->hutang->sisa_hutang + (float) $pembayaran->jumlah_bayar);

        return view('hutang.bukti', compact('pembayaran', 'totalHutangSekarang', 'sisaSebelum'));
    }

    public function exportCsv()
    {
        $rows = Hutang::with(['distributor', 'pembelian'])->orderBy('tanggal_jatuh_tempo')->get();
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="hutang-distributor-'.now()->format('Ymd').'.csv"',
        ];

        $callback = function () use ($rows) {
            $out = fopen('php://output', 'w');
            fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($out, ['ID Hutang', 'No Faktur', 'Distributor', 'Total Hutang', 'Total Dibayar', 'Sisa Hutang', 'Jatuh Tempo', 'Status']);
            foreach ($rows as $r) {
                fputcsv($out, [
                    $r->id_hutang, $r->pembelian?->no_faktur, $r->distributor?->nama_distributor,
                    $r->total_hutang, $r->total_dibayar, $r->sisa_hutang,
                    $r->tanggal_jatuh_tempo?->format('Y-m-d'), $r->status,
                ]);
            }
            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }
}
