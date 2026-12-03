<?php

namespace App\Http\Controllers;

use App\Models\BatchObat;
use App\Models\DetailPenjualan;
use App\Models\Obat;
use App\Models\Pengaturan;
use App\Models\Penjualan;
use App\Models\Resep;
use App\Models\RiwayatStok;
use App\Models\User;
use App\Support\IdGenerator;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenjualanController extends Controller
{
    public function index(Request $request)
    {
        $today = Carbon::today()->toDateString();

        $obats = Obat::with(['kategori', 'batches.detailPembelian'])
            ->where('status', 'Aktif')
            ->orderBy('nama_obat')
            ->get()
            ->map(function (Obat $o) use ($today) {
                $expiredBatch = $o->batches->first(fn ($b) => $b->stok_batch > 0 && $b->isExpired());
                $nearestActive = $o->batches
                    ->filter(fn ($b) => $b->stok_batch > 0 && $b->tanggal_kedaluwarsa && $b->tanggal_kedaluwarsa->gt(Carbon::parse($today)))
                    ->sortBy(fn ($b) => $b->tanggal_kedaluwarsa)
                    ->first();

                return [
                    'id_obat' => $o->id_obat,
                    'nama_obat' => $o->nama_obat,
                    'golongan' => $o->golongan,
                    'wajib_resep' => $o->wajibResep(),
                    'satuan_kecil' => $o->satuan_kecil,
                    'stok' => (int) $o->stok,
                    'minimum_stok' => (int) $o->minimum_stok,
                    'harga_jual' => (float) $o->harga_jual,
                    'nearest_batch' => $nearestActive?->nomor_batch,
                    'nearest_ed' => $nearestActive?->tanggal_kedaluwarsa?->locale('id')->translatedFormat('d M Y'),
                    'only_expired' => $o->stok <= 0 && $expiredBatch !== null,
                    'expired_ed' => $expiredBatch?->tanggal_kedaluwarsa?->locale('id')->translatedFormat('d M Y'),
                ];
            });

        $apotekers = User::where('role', 'Apoteker')->where('status', 'Aktif')->orderBy('nama')->get();

        $preloadResep = null;
        if ($resepId = $request->query('resep')) {
            $resep = Resep::with('details.obat')->find($resepId);
            if ($resep) {
                $preloadResep = [
                    'id_resep' => $resep->id_resep,
                    'no_resep' => $resep->no_resep ?: $resep->id_resep,
                    'nama_pasien' => $resep->nama_pasien,
                    'nama_dokter' => $resep->nama_dokter,
                    'apoteker_pemeriksa' => $resep->apoteker_pemeriksa,
                    'diskon' => (float) $resep->diskon,
                    'items' => $resep->details->map(fn ($d) => [
                        'id_obat' => $d->id_obat,
                        'jumlah' => (int) $d->jumlah,
                    ])->values(),
                ];
            }
        }

        $nextTrx = IdGenerator::dated('penjualan', 'id_penjualan', 'TRX', 3);

        return view('penjualan.index', compact('obats', 'apotekers', 'preloadResep', 'nextTrx'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.id_obat' => ['required', 'exists:obat,id_obat'],
            'items.*.jumlah' => ['required', 'integer', 'min:1'],
            'diskon' => ['nullable', 'numeric', 'min:0'],
            'metode_bayar' => ['required', 'in:Tunai,QRIS,Debit'],
            'jumlah_bayar' => ['required', 'numeric', 'min:0'],
            'id_resep' => ['nullable', 'exists:resep,id_resep'],
            'no_resep' => ['nullable', 'string', 'max:30'],
            'nama_pasien' => ['nullable', 'string', 'max:100'],
            'nama_dokter' => ['nullable', 'string', 'max:100'],
            'apoteker_pemeriksa' => ['nullable', 'string', 'max:100'],
        ], [
            'items.required' => 'Keranjang penjualan masih kosong. Pilih minimal satu obat.',
        ]);

        // Cek kebutuhan resep dokter (Obat Keras, Psikotropika, Narkotika)
        $hasWajibResep = false;
        foreach ($validated['items'] as $it) {
            $o = Obat::findOrFail($it['id_obat']);
            if ($o->wajibResep()) {
                $hasWajibResep = true;
            }
        }

        if ($hasWajibResep) {
            if (empty($validated['no_resep']) || empty($validated['nama_pasien']) || empty($validated['nama_dokter']) || empty($validated['apoteker_pemeriksa'])) {
                return back()->withInput()->withErrors([
                    'resep' => 'Keranjang berisi obat golongan Keras/Psikotropika/Narkotika. Nomor resep, nama pasien, nama dokter, dan Apoteker pemeriksa wajib diisi.',
                ]);
            }
        }

        $pengaturan = Pengaturan::current();
        $ppnPersen = (float) $pengaturan->ppn_persen;
        $today = Carbon::today()->toDateString();

        try {
            $penjualan = DB::transaction(function () use ($validated, $hasWajibResep, $ppnPersen, $today, $request) {
                $subtotalAll = 0;
                $allocations = [];

                // Alokasi FEFO (batch belum kedaluwarsa dengan tanggal ED terdekat terlebih dahulu)
                foreach ($validated['items'] as $it) {
                    $obat = Obat::lockForUpdate()->findOrFail($it['id_obat']);
                    $qtyNeeded = (int) $it['jumlah'];

                    $batches = BatchObat::query()
                        ->select('batch_obat.*')
                        ->join('detail_pembelian', 'batch_obat.id_detail_pembelian', '=', 'detail_pembelian.id_detail_pembelian')
                        ->where('batch_obat.id_obat', $obat->id_obat)
                        ->where('batch_obat.stok_batch', '>', 0)
                        ->whereDate('detail_pembelian.tanggal_kedaluwarsa', '>', $today)
                        ->orderBy('detail_pembelian.tanggal_kedaluwarsa', 'asc')
                        ->lockForUpdate()
                        ->get();

                    $available = (int) $batches->sum('stok_batch');
                    if ($available < $qtyNeeded) {
                        throw new \RuntimeException("Stok layak jual {$obat->nama_obat} tidak mencukupi (tersedia {$available} {$obat->satuan_kecil}, diminta {$qtyNeeded}). Batch kedaluwarsa diblokir otomatis.");
                    }

                    $remaining = $qtyNeeded;
                    foreach ($batches as $batch) {
                        if ($remaining <= 0) {
                            break;
                        }
                        $take = min($remaining, (int) $batch->stok_batch);
                        $hargaJual = (float) $obat->harga_jual;
                        $hargaPokok = Obat::hitungHargaPokok((float) $batch->harga_beli_satuan, $ppnPersen);
                        $lineSub = $take * $hargaJual;
                        $subtotalAll += $lineSub;

                        $allocations[] = [
                            'obat' => $obat,
                            'batch' => $batch,
                            'jumlah' => $take,
                            'harga_satuan' => $hargaJual,
                            'harga_pokok' => $hargaPokok,
                            'subtotal' => $lineSub,
                        ];
                        $remaining -= $take;
                    }
                }

                $diskon = min((float) ($validated['diskon'] ?? 0), $subtotalAll);
                $totalHarga = max(0, round($subtotalAll - $diskon, 2));
                $jumlahBayar = $validated['metode_bayar'] === 'Tunai'
                    ? (float) $validated['jumlah_bayar']
                    : $totalHarga;

                if ($jumlahBayar < $totalHarga) {
                    throw new \RuntimeException('Jumlah uang diterima kurang dari total pembayaran (Rp'.number_format($totalHarga, 0, ',', '.').').');
                }

                $kembalian = round($jumlahBayar - $totalHarga, 2);
                $jenisPenjualan = ($hasWajibResep || ! empty($validated['no_resep'])) ? 'Resep' : 'Umum';
                $idPenjualan = IdGenerator::dated('penjualan', 'id_penjualan', 'TRX', 3);

                $penjualan = Penjualan::create([
                    'id_penjualan' => $idPenjualan,
                    'id_user' => $request->user()->id_user,
                    'tanggal_transaksi' => now(),
                    'jenis_penjualan' => $jenisPenjualan,
                    'no_resep' => ($validated['no_resep'] ?? null) ?: null,
                    'nama_pasien' => ($validated['nama_pasien'] ?? null) ?: null,
                    'nama_dokter' => ($validated['nama_dokter'] ?? null) ?: null,
                    'apoteker_pemeriksa' => ($validated['apoteker_pemeriksa'] ?? null) ?: null,
                    'metode_bayar' => $validated['metode_bayar'],
                    'diskon' => $diskon,
                    'total_harga' => $totalHarga,
                    'jumlah_bayar' => $jumlahBayar,
                    'kembalian' => $kembalian,
                    'status' => 'Selesai',
                ]);

                foreach ($allocations as $alloc) {
                    /** @var Obat $obat */
                    $obat = $alloc['obat'];
                    /** @var BatchObat $batch */
                    $batch = $alloc['batch'];

                    DetailPenjualan::create([
                        'id_detail_penjualan' => IdGenerator::sequential('detail_penjualan', 'id_detail_penjualan', 'DPJ', 4),
                        'id_penjualan' => $idPenjualan,
                        'id_obat' => $obat->id_obat,
                        'id_batch' => $batch->id_batch,
                        'jumlah' => $alloc['jumlah'],
                        'harga_satuan' => $alloc['harga_satuan'],
                        'harga_pokok' => $alloc['harga_pokok'],
                        'subtotal' => $alloc['subtotal'],
                    ]);

                    $batch->stok_batch = max(0, $batch->stok_batch - $alloc['jumlah']);
                    $batch->save();
                    $obat->syncStokLayakJual();

                    RiwayatStok::create([
                        'id_riwayat' => IdGenerator::sequential('riwayat_stok', 'id_riwayat', 'RWT', 4),
                        'id_obat' => $obat->id_obat,
                        'id_batch' => $batch->id_batch,
                        'id_user' => $request->user()->id_user,
                        'referensi' => $idPenjualan,
                        'tanggal' => now(),
                        'jenis' => 'Keluar',
                        'jumlah' => -$alloc['jumlah'],
                        'stok_akhir' => $obat->stok,
                        'keterangan' => "Penjualan {$jenisPenjualan} (FEFO) · Batch {$batch->nomor_batch}",
                    ]);
                }

                if (! empty($validated['id_resep'])) {
                    Resep::where('id_resep', $validated['id_resep'])->update(['status' => 'Diproses']);
                }

                return $penjualan;
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->withErrors(['kasir' => $e->getMessage()]);
        }

        return redirect()->route('penjualan.show', $penjualan->id_penjualan)
            ->with('success', "Transaksi {$penjualan->id_penjualan} berhasil disimpan dan stok batch telah dikurangi otomatis secara FEFO.");
    }

    public function show(Penjualan $penjualan)
    {
        $penjualan->load(['user', 'details.obat', 'details.batch.detailPembelian']);

        return view('penjualan.show', compact('penjualan'));
    }

    public function riwayat(Request $request)
    {
        $user = $request->user();
        $search = trim((string) $request->query('q', ''));
        $jenis = $request->query('jenis', '');
        $dari = $request->query('dari', '');
        $sampai = $request->query('sampai', '');

        $penjualans = Penjualan::with(['user', 'details'])
            ->when($user->isKasir(), fn ($q) => $q->where('id_user', $user->id_user))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('id_penjualan', 'like', "%{$search}%")
                        ->orWhere('nama_pasien', 'like', "%{$search}%")
                        ->orWhere('no_resep', 'like', "%{$search}%");
                });
            })
            ->when($jenis !== '', fn ($q) => $q->where('jenis_penjualan', $jenis))
            ->when($dari !== '', fn ($q) => $q->whereDate('tanggal_transaksi', '>=', $dari))
            ->when($sampai !== '', fn ($q) => $q->whereDate('tanggal_transaksi', '<=', $sampai))
            ->orderByDesc('tanggal_transaksi')
            ->paginate(12)
            ->withQueryString();

        return view('penjualan.riwayat', compact('penjualans', 'search', 'jenis', 'dari', 'sampai'));
    }
}
