<?php

namespace App\Http\Controllers;

use App\Models\Pengeluaran;
use App\Support\IdGenerator;
use Illuminate\Http\Request;

class PengeluaranController extends Controller
{
    public function index(Request $request)
    {
        $dari = $request->query('dari', now()->startOfMonth()->toDateString());
        $sampai = $request->query('sampai', now()->toDateString());

        $pengeluarans = Pengeluaran::with('user')
            ->whereDate('tanggal', '>=', $dari)
            ->whereDate('tanggal', '<=', $sampai)
            ->orderByDesc('tanggal')
            ->orderByDesc('id_pengeluaran')
            ->paginate(12)
            ->withQueryString();

        $totalPeriode = (float) Pengeluaran::whereDate('tanggal', '>=', $dari)
            ->whereDate('tanggal', '<=', $sampai)
            ->sum('jumlah');

        return view('pengeluaran.index', compact('pengeluarans', 'dari', 'sampai', 'totalPeriode'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'keterangan' => ['required', 'string', 'max:150'],
            'jumlah' => ['required', 'numeric', 'min:1'],
        ]);

        Pengeluaran::create([
            'id_pengeluaran' => IdGenerator::sequential('pengeluaran', 'id_pengeluaran', 'PGL', 4),
            'id_user' => $request->user()->id_user,
            'tanggal' => $validated['tanggal'],
            'keterangan' => $validated['keterangan'],
            'jumlah' => $validated['jumlah'],
        ]);

        return back()->with('success', 'Pengeluaran operasional berhasil dicatat dan otomatis masuk ke Laporan Rugi/Laba.');
    }

    public function destroy(Pengeluaran $pengeluaran)
    {
        $pengeluaran->delete();

        return back()->with('success', 'Data pengeluaran berhasil dihapus.');
    }
}
