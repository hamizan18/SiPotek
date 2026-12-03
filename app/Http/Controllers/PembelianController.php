<?php

namespace App\Http\Controllers;

use App\Models\BatchObat;
use App\Models\DetailPembelian;
use App\Models\Distributor;
use App\Models\Hutang;
use App\Models\Obat;
use App\Models\Pembelian;
use App\Models\Pengaturan;
use App\Models\RiwayatStok;
use App\Support\IdGenerator;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PembelianController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->query('tab', 'semua');
        $search = trim((string) $request->query('q', ''));
        $distributorId = $request->query('distributor', '');

        $pembelians = Pembelian::with(['distributor', 'user', 'details'])
            ->when($tab === 'menunggu', fn ($q) => $q->whereIn('status_penerimaan', ['Menunggu', 'Draf']))
            ->when($tab === 'diterima', fn ($q) => $q->where('status_penerimaan', 'Diterima'))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('no_faktur', 'like', "%{$search}%")
                        ->orWhere('no_po', 'like', "%{$search}%")
                        ->orWhereHas('distributor', fn ($dq) => $dq->where('nama_distributor', 'like', "%{$search}%"));
                });
            })
            ->when($distributorId !== '', fn ($q) => $q->where('id_distributor', $distributorId))
            ->orderByDesc('tanggal_faktur')
            ->orderByDesc('tanggal_input')
            ->paginate(10)
            ->withQueryString();

        $pembelianBulanIni = (float) Pembelian::whereMonth('tanggal_faktur', now()->month)
            ->whereYear('tanggal_faktur', now()->year)
            ->sum('total_harga');
        $jumlahFakturBulanIni = Pembelian::whereMonth('tanggal_faktur', now()->month)
            ->whereYear('tanggal_faktur', now()->year)
            ->count();
        $menungguCount = Pembelian::whereIn('status_penerimaan', ['Menunggu', 'Draf'])->count();
        $diterimaCount = Pembelian::where('status_penerimaan', 'Diterima')->count();
        $totalHutang = (float) Hutang::where('status', '!=', 'Lunas')->sum('sisa_hutang');
        $jatuhTempoTerdekat = Hutang::where('status', '!=', 'Lunas')->orderBy('tanggal_jatuh_tempo')->value('tanggal_jatuh_tempo');

        $distributors = Distributor::where('status', 'Aktif')->orderBy('nama_distributor')->get();

        return view('pembelian.index', compact(
            'pembelians',
            'tab',
            'search',
            'distributorId',
            'pembelianBulanIni',
            'jumlahFakturBulanIni',
            'menungguCount',
            'diterimaCount',
            'totalHutang',
            'jatuhTempoTerdekat',
            'distributors'
        ));
    }

    public function create()
    {
        $distributors = Distributor::where('status', 'Aktif')->orderBy('nama_distributor')->get();
        $obats = Obat::where('status', 'Aktif')->orderBy('nama_obat')->get();
        $pengaturan = Pengaturan::current();

        return view('pembelian.create', compact('distributors', 'obats', 'pengaturan'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_distributor' => ['required', 'exists:distributor,id_distributor'],
            'no_faktur' => ['required', 'string', 'max:40', 'unique:pembelian,no_faktur'],
            'no_po' => ['nullable', 'string', 'max:30'],
            'tanggal_faktur' => ['required', 'date'],
            'status_bayar' => ['required', 'in:Lunas,Hutang'],
            'tanggal_jatuh_tempo' => ['nullable', 'date', 'required_if:status_bayar,Hutang'],
            'catatan' => ['nullable', 'string', 'max:500'],
            'aksi' => ['required', 'in:draf,terima'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.id_obat' => ['required', 'exists:obat,id_obat'],
            'items.*.jumlah_box' => ['required', 'integer', 'min:1'],
            'items.*.harga_beli_box' => ['required', 'numeric', 'min:1'],
            'items.*.batch' => ['required', 'string', 'max:35'],
            'items.*.tanggal_kedaluwarsa' => ['required', 'date', 'after:today'],
        ], [
            'no_faktur.required' => 'Nomor faktur distributor wajib diisi.',
            'no_faktur.unique' => 'Nomor faktur ini sudah tercatat di sistem.',
            'tanggal_jatuh_tempo.required_if' => 'Tanggal jatuh tempo wajib diisi untuk faktur berstatus Hutang.',
            'items.required' => 'Minimal harus ada 1 item obat pada faktur.',
            'items.*.tanggal_kedaluwarsa.after' => 'Tanggal kedaluwarsa harus setelah hari ini. Batch kedaluwarsa tidak dapat diterima sebagai stok layak jual.',
        ]);

        $pengaturan = Pengaturan::current();
        $ppnPersen = (float) $pengaturan->ppn_persen;
        $statusPenerimaan = $validated['aksi'] === 'terima' ? 'Diterima' : 'Menunggu';
        $peringatanMaks = [];

        $pembelian = DB::transaction(function () use ($validated, $ppnPersen, $statusPenerimaan, $request, &$peringatanMaks) {
            $subtotal = 0;
            foreach ($validated['items'] as $item) {
                $subtotal += ((int) $item['jumlah_box']) * ((float) $item['harga_beli_box']);
            }
            $ppnVal = round($subtotal * ($ppnPersen / 100), 2);
            $totalHarga = $subtotal + $ppnVal;

            $idPembelian = IdGenerator::dated('pembelian', 'id_pembelian', 'PMB', 3);

            $pembelian = Pembelian::create([
                'id_pembelian' => $idPembelian,
                'id_distributor' => $validated['id_distributor'],
                'id_user' => $request->user()->id_user,
                'no_faktur' => $validated['no_faktur'],
                'no_po' => ($validated['no_po'] ?? null) ?: null,
                'tanggal_faktur' => $validated['tanggal_faktur'],
                'tanggal_input' => now(),
                'subtotal' => $subtotal,
                'ppn' => $ppnVal,
                'total_harga' => $totalHarga,
                'status_bayar' => $validated['status_bayar'],
                'status_penerimaan' => $statusPenerimaan,
                'tanggal_jatuh_tempo' => $validated['status_bayar'] === 'Hutang'
                    ? $validated['tanggal_jatuh_tempo']
                    : $validated['tanggal_faktur'],
                'catatan' => $validated['catatan'] ?? null,
            ]);

            foreach ($validated['items'] as $item) {
                $obat = Obat::findOrFail($item['id_obat']);
                $isiPerBox = max(1, (int) $obat->isi_per_box);
                $jumlahBox = (int) $item['jumlah_box'];
                $jumlahSatuan = $jumlahBox * $isiPerBox;
                $hargaBox = (float) $item['harga_beli_box'];
                $hargaSatuan = round($hargaBox / $isiPerBox, 2);
                $lineSubtotal = $jumlahBox * $hargaBox;

                if ($obat->maksimum_stok > 0 && ($obat->stok + $jumlahSatuan) > $obat->maksimum_stok) {
                    $peringatanMaks[] = "{$obat->nama_obat} (stok akan menjadi ".($obat->stok + $jumlahSatuan)." melebihi batas maks {$obat->maksimum_stok})";
                }

                $detail = DetailPembelian::create([
                    'id_detail_pembelian' => IdGenerator::sequential('detail_pembelian', 'id_detail_pembelian', 'DPB', 4),
                    'id_pembelian' => $idPembelian,
                    'id_obat' => $obat->id_obat,
                    'jumlah_box' => $jumlahBox,
                    'isi_per_box' => $isiPerBox,
                    'jumlah_satuan' => $jumlahSatuan,
                    'harga_beli_box' => $hargaBox,
                    'harga_beli_satuan' => $hargaSatuan,
                    'subtotal' => $lineSubtotal,
                    'batch' => $item['batch'],
                    'tanggal_kedaluwarsa' => $item['tanggal_kedaluwarsa'],
                ]);

                if ($statusPenerimaan === 'Diterima') {
                    $this->applyStockIntake($pembelian, $detail, $obat, $ppnPersen, $request->user()->id_user);
                }
            }

            if ($statusPenerimaan === 'Diterima' && $validated['status_bayar'] === 'Hutang') {
                $this->createHutangFromPembelian($pembelian);
            }

            return $pembelian;
        });

        $msg = $statusPenerimaan === 'Diterima'
            ? "Faktur {$pembelian->no_faktur} berhasil diterima. Konversi box ke satuan terkecil, stok batch, harga jual, dan pencatatan hutang (jika kredit) telah diperbarui otomatis."
            : "Faktur {$pembelian->no_faktur} disimpan sebagai Menunggu Penerimaan. Stok belum berubah sampai penerimaan dikonfirmasi.";

        $redirect = redirect()->route('pembelian.show', $pembelian->id_pembelian)->with('success', $msg);
        if (! empty($peringatanMaks)) {
            $redirect->with('warning', 'Peringatan batas stok maksimal terlampaui pada: '.implode('; ', $peringatanMaks));
        }

        return $redirect;
    }

    public function show(Pembelian $pembelian)
    {
        $pembelian->load(['distributor', 'user', 'details.obat', 'details.batchObat', 'hutang.pembayaran.user']);
        $pengaturan = Pengaturan::current();

        return view('pembelian.show', compact('pembelian', 'pengaturan'));
    }

    public function terima(Request $request, Pembelian $pembelian)
    {
        if ($pembelian->status_penerimaan === 'Diterima') {
            return back()->with('warning', 'Faktur ini sudah diterima sebelumnya.');
        }

        $pembelian->load(['details.obat']);
        foreach ($pembelian->details as $detail) {
            if (Carbon::parse($detail->tanggal_kedaluwarsa)->lte(Carbon::today())) {
                return back()->withErrors([
                    'batch' => "Batch {$detail->batch} ({$detail->obat->nama_obat}) sudah kedaluwarsa dan tidak boleh diterima sebagai stok layak jual.",
                ]);
            }
        }

        $pengaturan = Pengaturan::current();
        $ppnPersen = (float) $pengaturan->ppn_persen;
        $peringatanMaks = [];

        DB::transaction(function () use ($pembelian, $ppnPersen, $request, &$peringatanMaks) {
            $pembelian->update([
                'status_penerimaan' => 'Diterima',
                'id_user' => $request->user()->id_user,
            ]);

            foreach ($pembelian->details as $detail) {
                $obat = $detail->obat;
                if ($obat->maksimum_stok > 0 && ($obat->stok + $detail->jumlah_satuan) > $obat->maksimum_stok) {
                    $peringatanMaks[] = "{$obat->nama_obat} (menjadi ".($obat->stok + $detail->jumlah_satuan)." > maks {$obat->maksimum_stok})";
                }
                $this->applyStockIntake($pembelian, $detail, $obat, $ppnPersen, $request->user()->id_user);
            }

            if ($pembelian->status_bayar === 'Hutang' && ! $pembelian->hutang()->exists()) {
                $this->createHutangFromPembelian($pembelian);
            }
        });

        $redirect = redirect()->route('pembelian.show', $pembelian->id_pembelian)
            ->with('success', "Penerimaan faktur {$pembelian->no_faktur} dikonfirmasi! Stok batch dan riwayat mutasi berhasil diperbarui.");

        if (! empty($peringatanMaks)) {
            $redirect->with('warning', 'Perhatian stok maksimal terlampaui: '.implode('; ', $peringatanMaks));
        }

        return $redirect;
    }

    private function applyStockIntake(Pembelian $pembelian, DetailPembelian $detail, Obat $obat, float $ppnPersen, string $userId): void
    {
        $batch = BatchObat::create([
            'id_batch' => IdGenerator::sequential('batch_obat', 'id_batch', 'BCH', 4),
            'id_obat' => $obat->id_obat,
            'id_detail_pembelian' => $detail->id_detail_pembelian,
            'stok_batch' => $detail->jumlah_satuan,
        ]);

        // Update harga beli per satuan & hitung ulang harga jual otomatis (Harga Beli + PPN + % Keuntungan)
        $obat->harga_beli = $detail->harga_beli_satuan;
        $obat->harga_jual = Obat::hitungHargaJual((float) $detail->harga_beli_satuan, $ppnPersen, (float) $obat->persen_untung);
        $obat->save();
        $obat->syncStokLayakJual();

        RiwayatStok::create([
            'id_riwayat' => IdGenerator::sequential('riwayat_stok', 'id_riwayat', 'RWT', 4),
            'id_obat' => $obat->id_obat,
            'id_batch' => $batch->id_batch,
            'id_user' => $userId,
            'referensi' => $pembelian->no_faktur,
            'tanggal' => now(),
            'jenis' => 'Masuk',
            'jumlah' => $detail->jumlah_satuan,
            'stok_akhir' => $obat->stok,
            'keterangan' => "Faktur masuk {$detail->jumlah_box} {$obat->satuan_besar} × {$detail->isi_per_box} = {$detail->jumlah_satuan} {$obat->satuan_kecil} · Batch {$detail->batch}",
        ]);
    }

    private function createHutangFromPembelian(Pembelian $pembelian): void
    {
        Hutang::create([
            'id_hutang' => IdGenerator::dated('hutang', 'id_hutang', 'HTG', 3),
            'id_pembelian' => $pembelian->id_pembelian,
            'id_distributor' => $pembelian->id_distributor,
            'total_hutang' => $pembelian->total_harga,
            'total_dibayar' => 0,
            'sisa_hutang' => $pembelian->total_harga,
            'tanggal_jatuh_tempo' => $pembelian->tanggal_jatuh_tempo ?? now()->addDays(30)->toDateString(),
            'status' => 'Belum Lunas',
        ]);
    }

    public function exportCsv()
    {
        $rows = Pembelian::with(['distributor', 'user'])->orderByDesc('tanggal_faktur')->get();
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="pembelian-faktur-'.now()->format('Ymd').'.csv"',
        ];

        $callback = function () use ($rows) {
            $out = fopen('php://output', 'w');
            fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($out, ['ID Pembelian', 'No Faktur', 'Tanggal Faktur', 'Distributor', 'Subtotal', 'PPN', 'Total Tagihan', 'Penerimaan', 'Pembayaran', 'Jatuh Tempo', 'Petugas']);
            foreach ($rows as $r) {
                fputcsv($out, [
                    $r->id_pembelian, $r->no_faktur, $r->tanggal_faktur?->format('Y-m-d'),
                    $r->distributor?->nama_distributor, $r->subtotal, $r->ppn, $r->total_harga,
                    $r->status_penerimaan, $r->status_bayar, $r->tanggal_jatuh_tempo?->format('Y-m-d'),
                    $r->user?->nama,
                ]);
            }
            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }
}
