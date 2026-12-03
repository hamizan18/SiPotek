<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use App\Models\Pengaturan;
use Illuminate\Http\Request;

class PengaturanController extends Controller
{
    public function index()
    {
        $pengaturan = Pengaturan::current();

        return view('pengaturan.index', compact('pengaturan'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'ppn_persen' => ['required', 'numeric', 'min:0', 'max:50'],
            'persen_untung_default' => ['required', 'numeric', 'min:0', 'max:500'],
            'persen_zakat' => ['required', 'numeric', 'min:0', 'max:50'],
            'dasar_zakat' => ['required', 'in:Laba Bersih,Aset Lancar Bersih'],
            'kas_bank_usaha' => ['required', 'numeric', 'min:0'],
            'piutang_tertagih' => ['required', 'numeric', 'min:0'],
            'alasan_perubahan' => ['required', 'string', 'max:200'],
            'hitung_ulang_obat' => ['nullable', 'boolean'],
        ], [
            'alasan_perubahan.required' => 'Alasan perubahan wajib diisi untuk jejak audit Admin.',
        ]);

        $pengaturan = Pengaturan::current();
        $pengaturan->update([
            'ppn_persen' => $validated['ppn_persen'],
            'persen_untung_default' => $validated['persen_untung_default'],
            'persen_zakat' => $validated['persen_zakat'],
            'dasar_zakat' => $validated['dasar_zakat'],
            'kas_bank_usaha' => $validated['kas_bank_usaha'],
            'piutang_tertagih' => $validated['piutang_tertagih'],
            'alasan_perubahan' => $validated['alasan_perubahan'],
            'diperbarui_oleh' => $request->user()->nama,
        ]);

        $updatedCount = 0;
        if ($request->boolean('hitung_ulang_obat')) {
            $ppn = (float) $pengaturan->ppn_persen;
            Obat::chunk(100, function ($obats) use ($ppn, &$updatedCount) {
                foreach ($obats as $o) {
                    $o->harga_jual = Obat::hitungHargaJual((float) $o->harga_beli, $ppn, (float) $o->persen_untung);
                    $o->save();
                    $updatedCount++;
                }
            });
        }

        $msg = 'Pengaturan PPN, persentase keuntungan standar, dan kebijakan zakat berhasil disimpan.';
        if ($updatedCount > 0) {
            $msg .= " Harga jual {$updatedCount} obat telah dihitung ulang mengikuti tarif PPN baru ({$pengaturan->ppn_persen}%).";
        }

        return back()->with('success', $msg);
    }

    public function backupDatabase()
    {
        $dbPath = database_path('database.sqlite');
        if (! file_exists($dbPath)) {
            return back()->withErrors(['backup' => 'File database SQLite tidak ditemukan.']);
        }

        $filename = 'backup-sipotek-'.now()->format('Ymd-His').'.sqlite';

        return response()->download($dbPath, $filename);
    }
}
