<?php

namespace App\Http\Controllers;

use App\Models\DetailResep;
use App\Models\Obat;
use App\Models\Resep;
use App\Models\User;
use App\Support\IdGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ResepController extends Controller
{
    public function index()
    {
        $obats = Obat::where('status', 'Aktif')->orderBy('nama_obat')->get();
        $apotekers = User::where('role', 'Apoteker')->where('status', 'Aktif')->orderBy('nama')->get();
        $riwayatResep = Resep::with(['user', 'details.obat'])
            ->orderByDesc('tanggal')
            ->limit(10)
            ->get();

        return view('resep.index', compact('obats', 'apotekers', 'riwayatResep'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'no_resep' => ['nullable', 'string', 'max:30'],
            'nama_pasien' => ['nullable', 'string', 'max:100'],
            'nama_dokter' => ['nullable', 'string', 'max:100'],
            'apoteker_pemeriksa' => ['nullable', 'string', 'max:100'],
            'keterangan' => ['nullable', 'string', 'max:150'],
            'diskon' => ['nullable', 'numeric', 'min:0'],
            'aksi' => ['required', 'in:simpan,kasir'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.id_obat' => ['required', 'exists:obat,id_obat'],
            'items.*.jumlah' => ['required', 'integer', 'min:1'],
        ], [
            'items.required' => 'Tambahkan minimal satu obat untuk menghitung estimasi harga resep.',
        ]);

        $resep = DB::transaction(function () use ($validated, $request) {
            $subtotalAll = 0;
            $lines = [];
            foreach ($validated['items'] as $it) {
                $obat = Obat::findOrFail($it['id_obat']);
                $harga = (float) $obat->harga_jual;
                $sub = $harga * (int) $it['jumlah'];
                $subtotalAll += $sub;
                $lines[] = [
                    'obat' => $obat,
                    'jumlah' => (int) $it['jumlah'],
                    'harga_satuan' => $harga,
                    'subtotal' => $sub,
                ];
            }

            $diskon = min((float) ($validated['diskon'] ?? 0), $subtotalAll);
            $total = max(0, round($subtotalAll - $diskon, 2));
            $idResep = IdGenerator::dated('resep', 'id_resep', 'RSP', 3);

            $resep = Resep::create([
                'id_resep' => $idResep,
                'id_user' => $request->user()->id_user,
                'no_resep' => ($validated['no_resep'] ?? null) ?: $idResep,
                'nama_pasien' => ($validated['nama_pasien'] ?? null) ?: null,
                'nama_dokter' => ($validated['nama_dokter'] ?? null) ?: null,
                'apoteker_pemeriksa' => ($validated['apoteker_pemeriksa'] ?? null) ?: null,
                'tanggal' => now(),
                'keterangan' => ($validated['keterangan'] ?? null) ?: 'Cek harga resep',
                'diskon' => $diskon,
                'total_harga' => $total,
                'status' => 'Estimasi',
            ]);

            foreach ($lines as $ln) {
                DetailResep::create([
                    'id_detail_resep' => IdGenerator::sequential('detail_resep', 'id_detail_resep', 'DRS', 4),
                    'id_resep' => $idResep,
                    'id_obat' => $ln['obat']->id_obat,
                    'jumlah' => $ln['jumlah'],
                    'harga_satuan' => $ln['harga_satuan'],
                    'subtotal' => $ln['subtotal'],
                ]);
            }

            return $resep;
        });

        if ($validated['aksi'] === 'kasir') {
            return redirect()->route('penjualan.index', ['resep' => $resep->id_resep])
                ->with('success', "Estimasi resep {$resep->no_resep} berhasil diteruskan ke halaman Kasir.");
        }

        return redirect()->route('resep.show', $resep->id_resep)
            ->with('success', "Estimasi harga resep {$resep->no_resep} tersimpan. Tidak ada stok yang dikurangi pada tahap ini.");
    }

    public function show(Resep $resep)
    {
        $resep->load(['user', 'details.obat']);

        return view('resep.show', compact('resep'));
    }
}
