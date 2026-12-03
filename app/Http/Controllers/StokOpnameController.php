<?php

namespace App\Http\Controllers;

use App\Models\BatchObat;
use App\Models\DetailStokOpname;
use App\Models\RiwayatStok;
use App\Models\StokOpname;
use App\Support\IdGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StokOpnameController extends Controller
{
    public function index()
    {
        $riwayat = StokOpname::with(['user', 'details'])
            ->orderByDesc('tanggal')
            ->paginate(10);

        return view('opname.index', compact('riwayat'));
    }

    public function create()
    {
        $batches = BatchObat::with(['obat', 'detailPembelian'])
            ->where('stok_batch', '>', 0)
            ->get()
            ->sortBy(fn ($b) => $b->tanggal_kedaluwarsa)
            ->values();

        return view('opname.create', compact('batches'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'keterangan' => ['required', 'string', 'max:150'],
            'aksi' => ['required', 'in:simpan,setujui'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.id_batch' => ['required', 'exists:batch_obat,id_batch'],
            'items.*.stok_fisik' => ['required', 'integer', 'min:0'],
            'items.*.tindak_lanjut' => ['required', 'in:Sesuai,Retur,Musnah,Penyesuaian'],
            'items.*.alasan' => ['nullable', 'string', 'max:150'],
        ]);

        $opname = DB::transaction(function () use ($validated, $request) {
            $idOpname = IdGenerator::dated('stok_opname', 'id_opname', 'OPN', 3);

            $opname = StokOpname::create([
                'id_opname' => $idOpname,
                'id_user' => $request->user()->id_user,
                'tanggal' => now(),
                'keterangan' => $validated['keterangan'],
                'status' => 'Menunggu Persetujuan',
            ]);

            foreach ($validated['items'] as $it) {
                $batch = BatchObat::with('obat')->findOrFail($it['id_batch']);
                $stokSistem = (int) $batch->stok_batch;
                $stokFisik = (int) $it['stok_fisik'];
                $tindakLanjut = $it['tindak_lanjut'];

                // Untuk Retur / Musnah seluruh batch kedaluwarsa, stok akhir menjadi 0 jika stok_fisik tidak diturunkan
                $selisih = $stokFisik - $stokSistem;
                if (in_array($tindakLanjut, ['Retur', 'Musnah'], true) && $selisih === 0 && $stokSistem > 0) {
                    $stokFisik = 0;
                    $selisih = -$stokSistem;
                }

                DetailStokOpname::create([
                    'id_detail_opname' => IdGenerator::sequential('detail_stok_opname', 'id_detail_opname', 'DOP', 4),
                    'id_opname' => $idOpname,
                    'id_obat' => $batch->id_obat,
                    'id_batch' => $batch->id_batch,
                    'stok_sistem' => $stokSistem,
                    'stok_fisik' => $stokFisik,
                    'selisih' => $selisih,
                    'tindak_lanjut' => $tindakLanjut,
                    'alasan' => ($it['alasan'] ?? null) ?: ($tindakLanjut === 'Sesuai' ? 'Sesuai' : $tindakLanjut),
                ]);
            }

            if ($validated['aksi'] === 'setujui') {
                $this->applyApproval($opname, $request->user()->id_user, $request->user()->nama);
            }

            return $opname;
        });

        $msg = $opname->status === 'Disetujui'
            ? "Stok opname {$opname->id_opname} disetujui! Stok batch dan riwayat mutasi koreksi berhasil dicatat."
            : "Sesi stok opname {$opname->id_opname} disimpan (Menunggu Persetujuan). Stok sistem belum berubah sebelum disetujui.";

        return redirect()->route('opname.show', $opname->id_opname)->with('success', $msg);
    }

    public function show(StokOpname $opname)
    {
        $opname->load(['user', 'details.obat', 'details.batch.detailPembelian']);

        $estimasiKoreksiNilai = $opname->details->sum(function ($d) {
            $hargaBeli = $d->batch?->harga_beli_satuan ?? (float) ($d->obat?->harga_beli ?? 0);

            return $d->selisih * $hargaBeli;
        });

        $jumlahBerselisih = $opname->details->where('selisih', '!=', 0)->count();

        return view('opname.show', compact('opname', 'estimasiKoreksiNilai', 'jumlahBerselisih'));
    }

    public function setujui(Request $request, StokOpname $opname)
    {
        if ($opname->status === 'Disetujui') {
            return back()->with('warning', 'Sesi stok opname ini sudah disetujui sebelumnya.');
        }

        DB::transaction(function () use ($opname, $request) {
            $this->applyApproval($opname, $request->user()->id_user, $request->user()->nama);
        });

        return redirect()->route('opname.show', $opname->id_opname)
            ->with('success', "Stok opname {$opname->id_opname} berhasil disetujui. Stok fisik kini menjadi stok sistem terbaru.");
    }

    private function applyApproval(StokOpname $opname, string $userId, string $namaUser): void
    {
        $opname->load(['details.obat', 'details.batch.detailPembelian']);

        foreach ($opname->details as $d) {
            if ($d->selisih === 0 && $d->tindak_lanjut === 'Sesuai') {
                continue;
            }

            $batch = $d->batch;
            $obat = $d->obat;

            $batch->stok_batch = max(0, (int) $d->stok_fisik);
            $batch->save();
            $obat->syncStokLayakJual();

            $jenisMutasi = match ($d->tindak_lanjut) {
                'Retur' => 'Retur',
                'Musnah' => 'Musnah',
                default => 'Koreksi',
            };

            RiwayatStok::create([
                'id_riwayat' => IdGenerator::sequential('riwayat_stok', 'id_riwayat', 'RWT', 4),
                'id_obat' => $obat->id_obat,
                'id_batch' => $batch->id_batch,
                'id_user' => $userId,
                'referensi' => $opname->id_opname,
                'tanggal' => now(),
                'jenis' => $jenisMutasi,
                'jumlah' => $d->selisih,
                'stok_akhir' => $obat->stok,
                'keterangan' => "Opname {$d->tindak_lanjut}: ".($d->alasan ?: 'Penyesuaian stok fisik')." · Batch {$batch->nomor_batch}",
            ]);
        }

        $opname->update([
            'status' => 'Disetujui',
            'disetujui_oleh' => $namaUser,
            'disetujui_pada' => now(),
        ]);
    }
}
