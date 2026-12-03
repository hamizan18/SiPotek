@extends('layouts.app')

@section('title', 'Pengaturan Apotek')
@section('breadcrumb', 'Pengaturan apotek')

@section('content')
@php use App\Support\Format; @endphp

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <div>
        <h1 class="text-[26px] font-semibold text-[#1F2937]">Pengaturan apotek</h1>
        <p class="text-sm text-gray-500 mt-0.5">Kebijakan PPN, persentase keuntungan standar, zakat, dan backup database · Hanya Admin dapat mengubah pengaturan.</p>
    </div>
    <a href="{{ route('pengaturan.backup') }}" class="sp-btn-secondary">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m7 10 5 5 5-5"/><path d="M12 15V3"/></svg>
        <span>Unduh Backup Database (.sqlite)</span>
    </a>
</div>

<form method="POST" action="{{ route('pengaturan.update') }}">
    @csrf @method('PUT')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <div class="lg:col-span-8 space-y-5">
            {{-- PPN & Keuntungan Standar --}}
            <div class="sp-card p-6 space-y-4">
                <h2 class="text-[17px] font-semibold text-[#1F2937]">PPN &amp; keuntungan standar</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="sp-label" for="ppn_persen">Tarif PPN (%) *</label>
                        <input id="ppn_persen" name="ppn_persen" type="number" step="0.01" min="0" max="50" required value="{{ old('ppn_persen', (float) $pengaturan->ppn_persen) }}" class="sp-input">
                    </div>
                    <div>
                        <label class="sp-label" for="persen_untung_default">Persentase keuntungan standar / markup (%) *</label>
                        <input id="persen_untung_default" name="persen_untung_default" type="number" step="0.01" min="0" max="500" required value="{{ old('persen_untung_default', (float) $pengaturan->persen_untung_default) }}" class="sp-input">
                    </div>
                </div>

                <div class="p-3.5 rounded-xl bg-[#F5F7FA] border border-[#E5E7EB] text-xs text-gray-600 space-y-2">
                    <div>Rumus otomatis: <strong>Harga Jual = Harga Beli × (1 + PPN%) × (1 + Persen Untung%)</strong>.</div>
                    <label class="inline-flex items-center gap-2 font-semibold text-[#123B3A] cursor-pointer">
                        <input type="checkbox" name="hitung_ulang_obat" value="1" class="rounded border-gray-300 text-[#0D9488] focus:ring-[#0D9488]">
                        <span>Hitung ulang otomatis harga jual seluruh obat mengikuti tarif PPN baru</span>
                    </label>
                </div>
            </div>

            {{-- Zakat --}}
            <div class="sp-card p-6 space-y-4">
                <h2 class="text-[17px] font-semibold text-[#1F2937]">Pengaturan zakat</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="sp-label" for="persen_zakat">Persentase zakat (%) *</label>
                        <input id="persen_zakat" name="persen_zakat" type="number" step="0.01" min="0" max="50" required value="{{ old('persen_zakat', (float) $pengaturan->persen_zakat) }}" class="sp-input">
                    </div>
                    <div>
                        <label class="sp-label" for="dasar_zakat">Dasar perhitungan zakat default *</label>
                        <select id="dasar_zakat" name="dasar_zakat" class="sp-input">
                            <option value="Laba Bersih" @selected(old('dasar_zakat', $pengaturan->dasar_zakat) === 'Laba Bersih')>Laba Bersih (sesuai dokumen bimbingan)</option>
                            <option value="Aset Lancar Bersih" @selected(old('dasar_zakat', $pengaturan->dasar_zakat) === 'Aset Lancar Bersih')>Aset Lancar Bersih (simulasi zakat perdagangan)</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="sp-label" for="kas_bank_usaha">Kas / bank usaha (untuk simulasi aset lancar)</label>
                        <input id="kas_bank_usaha" name="kas_bank_usaha" type="number" step="1000" min="0" required value="{{ old('kas_bank_usaha', (float) $pengaturan->kas_bank_usaha) }}" class="sp-input">
                    </div>
                    <div>
                        <label class="sp-label" for="piutang_tertagih">Piutang tertagih (untuk simulasi aset lancar)</label>
                        <input id="piutang_tertagih" name="piutang_tertagih" type="number" step="1000" min="0" required value="{{ old('piutang_tertagih', (float) $pengaturan->piutang_tertagih) }}" class="sp-input">
                    </div>
                </div>
                <p class="text-xs text-gray-500">Verifikasi nisab dan haul sebelum menetapkan kewajiban. Kedua metode tetap dapat dibandingkan pada halaman Laporan Rugi/Laba &amp; Zakat.</p>
            </div>
        </div>

        <div class="lg:col-span-4 space-y-5">
            <div class="sp-card p-6 text-xs text-gray-600 space-y-3">
                <h2 class="text-[17px] font-semibold text-[#1F2937]">Berlaku untuk transaksi baru</h2>
                <p>Transaksi penjualan, faktur pembelian, dan nota yang sudah tersimpan tetap mempertahankan nilai historisnya.</p>
                <p>Semua perubahan kebijakan memerlukan alasan dan dicatat dalam jejak audit Admin.</p>

                <div class="pt-3 border-t border-gray-100">
                    <label class="sp-label" for="alasan_perubahan">Alasan perubahan *</label>
                    <input id="alasan_perubahan" name="alasan_perubahan" type="text" required value="{{ old('alasan_perubahan', 'Peninjauan kebijakan harga & zakat') }}" class="sp-input">
                </div>

                <div class="text-[11px] text-gray-400 pt-1">
                    Terakhir diperbarui: {{ Format::tanggalWaktu($pengaturan->updated_at) }}<br>
                    Oleh: <strong>{{ $pengaturan->diperbarui_oleh ?: 'Admin' }}</strong>
                </div>
            </div>

            <div class="flex justify-end gap-2">
                <a href="{{ route('dashboard') }}" class="sp-btn-secondary">Kembali</a>
                <button type="submit" class="sp-btn-primary">Simpan pengaturan</button>
            </div>
        </div>
    </div>
</form>
@endsection
