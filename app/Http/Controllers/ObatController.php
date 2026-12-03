<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Obat;
use App\Models\Pengaturan;
use App\Support\IdGenerator;
use Illuminate\Http\Request;

class ObatController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $kategoriId = $request->query('kategori', '');
        $golongan = $request->query('golongan', '');
        $status = $request->query('status', '');

        $obats = Obat::with(['kategori', 'batches.detailPembelian'])
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('nama_obat', 'like', "%{$search}%")
                        ->orWhere('id_obat', 'like', "%{$search}%")
                        ->orWhere('merek', 'like', "%{$search}%");
                });
            })
            ->when($kategoriId !== '', fn ($q) => $q->where('id_kategori', $kategoriId))
            ->when($golongan !== '', fn ($q) => $q->where('golongan', $golongan))
            ->when($status !== '', function ($q) use ($status) {
                if ($status === 'Menipis') {
                    $q->whereColumn('stok', '<=', 'minimum_stok');
                } elseif ($status === 'Berlebih') {
                    $q->where('maksimum_stok', '>', 0)->whereColumn('stok', '>', 'maksimum_stok');
                } else {
                    $q->where('status', $status);
                }
            })
            ->orderBy('id_obat')
            ->paginate(12)
            ->withQueryString();

        $kategoris = Kategori::orderBy('nama_kategori')->get();
        $golonganList = array_keys(Obat::GOLONGAN_LIST);
        $pengaturan = Pengaturan::current();
        $totalObat = Obat::count();

        return view('master.obat-index', compact(
            'obats',
            'kategoris',
            'golonganList',
            'pengaturan',
            'totalObat',
            'search',
            'kategoriId',
            'golongan',
            'status'
        ));
    }

    public function create()
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();
        $golonganList = array_keys(Obat::GOLONGAN_LIST);
        $pengaturan = Pengaturan::current();
        $kodeBaru = IdGenerator::sequential('obat', 'id_obat', 'OBT', 3);

        return view('master.obat-form', [
            'obat' => null,
            'kategoris' => $kategoris,
            'golonganList' => $golonganList,
            'pengaturan' => $pengaturan,
            'kodeBaru' => $kodeBaru,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_obat' => ['required', 'string', 'max:100'],
            'id_kategori' => ['required', 'exists:kategori,id_kategori'],
            'merek' => ['nullable', 'string', 'max:100'],
            'golongan' => ['required', 'in:Bebas,Bebas Terbatas,Keras,Psikotropika,Narkotika'],
            'satuan_kecil' => ['required', 'string', 'max:20'],
            'satuan_besar' => ['required', 'string', 'max:20'],
            'isi_per_box' => ['required', 'integer', 'min:1'],
            'harga_beli' => ['required', 'numeric', 'min:0'],
            'persen_untung' => ['required', 'numeric', 'min:0', 'max:500'],
            'harga_jual' => ['nullable', 'numeric', 'min:0'],
            'auto_harga' => ['nullable', 'boolean'],
            'minimum_stok' => ['required', 'integer', 'min:0'],
            'maksimum_stok' => ['required', 'integer', 'gte:minimum_stok'],
            'status' => ['required', 'in:Aktif,Nonaktif'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ], [
            'maksimum_stok.gte' => 'Stok maksimal harus lebih besar atau sama dengan stok minimum.',
        ]);

        $pengaturan = Pengaturan::current();
        $hargaJual = $request->boolean('auto_harga', true) || empty($validated['harga_jual'])
            ? Obat::hitungHargaJual((float) $validated['harga_beli'], (float) $pengaturan->ppn_persen, (float) $validated['persen_untung'])
            : (float) $validated['harga_jual'];

        Obat::create([
            'id_obat' => IdGenerator::sequential('obat', 'id_obat', 'OBT', 3),
            'id_kategori' => $validated['id_kategori'],
            'nama_obat' => $validated['nama_obat'],
            'merek' => $validated['merek'] ?? null,
            'golongan' => $validated['golongan'],
            'satuan_kecil' => $validated['satuan_kecil'],
            'satuan_besar' => $validated['satuan_besar'],
            'isi_per_box' => $validated['isi_per_box'],
            'harga_beli' => $validated['harga_beli'],
            'persen_untung' => $validated['persen_untung'],
            'harga_jual' => $hargaJual,
            'stok' => 0,
            'minimum_stok' => $validated['minimum_stok'],
            'maksimum_stok' => $validated['maksimum_stok'],
            'status' => $validated['status'],
            'keterangan' => $validated['keterangan'] ?? null,
        ]);

        return redirect()->route('obat.index')->with('success', 'Data obat berhasil ditambahkan. Stok awal diisi melalui Pembelian / Barang Masuk.');
    }

    public function edit(Obat $obat)
    {
        $obat->load(['kategori', 'batches.detailPembelian']);
        $kategoris = Kategori::orderBy('nama_kategori')->get();
        $golonganList = array_keys(Obat::GOLONGAN_LIST);
        $pengaturan = Pengaturan::current();

        return view('master.obat-form', [
            'obat' => $obat,
            'kategoris' => $kategoris,
            'golonganList' => $golonganList,
            'pengaturan' => $pengaturan,
            'kodeBaru' => $obat->id_obat,
        ]);
    }

    public function update(Request $request, Obat $obat)
    {
        $validated = $request->validate([
            'nama_obat' => ['required', 'string', 'max:100'],
            'id_kategori' => ['required', 'exists:kategori,id_kategori'],
            'merek' => ['nullable', 'string', 'max:100'],
            'golongan' => ['required', 'in:Bebas,Bebas Terbatas,Keras,Psikotropika,Narkotika'],
            'satuan_kecil' => ['required', 'string', 'max:20'],
            'satuan_besar' => ['required', 'string', 'max:20'],
            'isi_per_box' => ['required', 'integer', 'min:1'],
            'harga_beli' => ['required', 'numeric', 'min:0'],
            'persen_untung' => ['required', 'numeric', 'min:0', 'max:500'],
            'harga_jual' => ['nullable', 'numeric', 'min:0'],
            'auto_harga' => ['nullable', 'boolean'],
            'minimum_stok' => ['required', 'integer', 'min:0'],
            'maksimum_stok' => ['required', 'integer', 'gte:minimum_stok'],
            'status' => ['required', 'in:Aktif,Nonaktif'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        $pengaturan = Pengaturan::current();
        $hargaJual = $request->boolean('auto_harga') || empty($validated['harga_jual'])
            ? Obat::hitungHargaJual((float) $validated['harga_beli'], (float) $pengaturan->ppn_persen, (float) $validated['persen_untung'])
            : (float) $validated['harga_jual'];

        $obat->update([
            'id_kategori' => $validated['id_kategori'],
            'nama_obat' => $validated['nama_obat'],
            'merek' => $validated['merek'] ?? null,
            'golongan' => $validated['golongan'],
            'satuan_kecil' => $validated['satuan_kecil'],
            'satuan_besar' => $validated['satuan_besar'],
            'isi_per_box' => $validated['isi_per_box'],
            'harga_beli' => $validated['harga_beli'],
            'persen_untung' => $validated['persen_untung'],
            'harga_jual' => $hargaJual,
            'minimum_stok' => $validated['minimum_stok'],
            'maksimum_stok' => $validated['maksimum_stok'],
            'status' => $validated['status'],
            'keterangan' => $validated['keterangan'] ?? null,
        ]);

        return redirect()->route('obat.index')->with('success', "Data obat {$obat->nama_obat} berhasil diperbarui.");
    }

    public function destroy(Obat $obat)
    {
        if ($obat->detailPembelian()->exists() || $obat->detailPenjualan()->exists() || $obat->batches()->exists()) {
            return back()->withErrors(['obat' => 'Obat yang sudah memiliki riwayat batch/transaksi tidak dapat dihapus. Ubah status obat menjadi Nonaktif.']);
        }

        $obat->delete();

        return redirect()->route('obat.index')->with('success', 'Data obat berhasil dihapus.');
    }

    public function exportCsv()
    {
        $obats = Obat::with('kategori')->orderBy('id_obat')->get();
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="data-obat-sipotek-'.now()->format('Ymd').'.csv"',
        ];

        $callback = function () use ($obats) {
            $out = fopen('php://output', 'w');
            fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($out, ['ID Obat', 'Nama Obat', 'Kategori', 'Golongan', 'Satuan Terkecil', 'Satuan Besar', 'Isi/Box', 'Harga Beli', 'Untung (%)', 'Harga Jual', 'Stok', 'Stok Min', 'Stok Maks', 'Status']);
            foreach ($obats as $o) {
                fputcsv($out, [
                    $o->id_obat, $o->nama_obat, $o->kategori?->nama_kategori, $o->golongan,
                    $o->satuan_kecil, $o->satuan_besar, $o->isi_per_box, $o->harga_beli,
                    $o->persen_untung, $o->harga_jual, $o->stok, $o->minimum_stok, $o->maksimum_stok, $o->status,
                ]);
            }
            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }
}
