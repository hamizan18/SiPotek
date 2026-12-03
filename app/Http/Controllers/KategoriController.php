<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Obat;
use App\Support\IdGenerator;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $kategoris = Kategori::withCount('obat')
            ->when($search !== '', fn ($q) => $q->where('nama_kategori', 'like', "%{$search}%"))
            ->orderBy('nama_kategori')
            ->get();

        $golonganList = Obat::GOLONGAN_LIST;

        return view('master.kategori', compact('kategoris', 'golonganList', 'search'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:50', 'unique:kategori,nama_kategori'],
            'deskripsi' => ['nullable', 'string', 'max:200'],
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.unique' => 'Nama kategori sudah terdaftar.',
        ]);

        Kategori::create([
            'id_kategori' => IdGenerator::sequential('kategori', 'id_kategori', 'KAT', 3),
            'nama_kategori' => $validated['nama_kategori'],
            'deskripsi' => $validated['deskripsi'] ?? null,
        ]);

        return back()->with('success', 'Kategori obat berhasil ditambahkan.');
    }

    public function update(Request $request, Kategori $kategori)
    {
        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:50', 'unique:kategori,nama_kategori,'.$kategori->id_kategori.',id_kategori'],
            'deskripsi' => ['nullable', 'string', 'max:200'],
        ]);

        $kategori->update($validated);

        return back()->with('success', 'Kategori obat berhasil diperbarui.');
    }

    public function destroy(Kategori $kategori)
    {
        if ($kategori->obat()->exists()) {
            return back()->withErrors(['kategori' => 'Kategori yang sedang digunakan oleh data obat tidak dapat dihapus.']);
        }

        $kategori->delete();

        return back()->with('success', 'Kategori obat berhasil dihapus.');
    }
}
