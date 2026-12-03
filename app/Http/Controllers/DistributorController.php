<?php

namespace App\Http\Controllers;

use App\Models\Distributor;
use App\Models\Hutang;
use App\Support\IdGenerator;
use Illuminate\Http\Request;

class DistributorController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $status = $request->query('status', '');

        $distributors = Distributor::query()
            ->withSum(['hutang as sisa_hutang_aktif' => fn ($q) => $q->where('status', '!=', 'Lunas')], 'sisa_hutang')
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('nama_distributor', 'like', "%{$search}%")
                        ->orWhere('kontak_person', 'like', "%{$search}%")
                        ->orWhere('kota', 'like', "%{$search}%")
                        ->orWhere('no_telepon', 'like', "%{$search}%");
                });
            })
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->orderBy('id_distributor')
            ->paginate(10)
            ->withQueryString();

        $totalDistributor = Distributor::count();
        $distributorAktif = Distributor::where('status', 'Aktif')->count();
        $totalHutangAktif = (float) Hutang::where('status', '!=', 'Lunas')->sum('sisa_hutang');

        return view('master.distributor', compact(
            'distributors',
            'totalDistributor',
            'distributorAktif',
            'totalHutangAktif',
            'search',
            'status'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_distributor' => ['required', 'string', 'max:100'],
            'kontak_person' => ['nullable', 'string', 'max:100'],
            'kota' => ['nullable', 'string', 'max:60'],
            'alamat' => ['nullable', 'string'],
            'no_telepon' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:100'],
            'termin_hari' => ['required', 'integer', 'min:0', 'max:180'],
            'rekening_bank' => ['nullable', 'string', 'max:80'],
            'atas_nama_rekening' => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'in:Aktif,Nonaktif'],
        ]);

        Distributor::create([
            'id_distributor' => IdGenerator::sequential('distributor', 'id_distributor', 'DST', 3),
            ...$validated,
        ]);

        return back()->with('success', 'Data distributor berhasil ditambahkan.');
    }

    public function update(Request $request, Distributor $distributor)
    {
        $validated = $request->validate([
            'nama_distributor' => ['required', 'string', 'max:100'],
            'kontak_person' => ['nullable', 'string', 'max:100'],
            'kota' => ['nullable', 'string', 'max:60'],
            'alamat' => ['nullable', 'string'],
            'no_telepon' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:100'],
            'termin_hari' => ['required', 'integer', 'min:0', 'max:180'],
            'rekening_bank' => ['nullable', 'string', 'max:80'],
            'atas_nama_rekening' => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'in:Aktif,Nonaktif'],
        ]);

        $distributor->update($validated);

        return back()->with('success', 'Data distributor berhasil diperbarui.');
    }

    public function destroy(Distributor $distributor)
    {
        if ($distributor->pembelian()->exists() || $distributor->hutang()->exists()) {
            return back()->withErrors(['distributor' => 'Distributor yang memiliki riwayat faktur atau hutang tidak dapat dihapus. Ubah status menjadi Nonaktif.']);
        }

        $distributor->delete();

        return back()->with('success', 'Distributor berhasil dihapus.');
    }
}
