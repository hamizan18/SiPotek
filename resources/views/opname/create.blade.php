@extends('layouts.app')

@section('title', 'Buat Sesi Stok Opname')
@section('breadcrumb', 'Stok opname / Sesi baru')

@section('content')
@php use App\Support\Format; @endphp

<div class="flex items-center justify-between gap-3 mb-6">
    <div>
        <h1 class="text-[26px] font-semibold text-[#1F2937]">Sesi stok opname baru</h1>
        <p class="text-sm text-gray-500 mt-0.5">1 Hitung fisik → 2 Periksa selisih &amp; kedaluwarsa → 3 Setujui &amp; catat mutasi.</p>
    </div>
    <a href="{{ route('opname.index') }}" class="sp-btn-secondary">← Kembali</a>
</div>

<form method="POST" action="{{ route('opname.store') }}" class="space-y-5">
    @csrf

    <div class="sp-card p-5 grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
            <label class="sp-label">Tanggal opname</label>
            <input type="text" value="{{ Format::tanggal(now()) }}" disabled class="sp-input bg-gray-50 text-gray-600">
        </div>
        <div>
            <label class="sp-label">Petugas penghitung</label>
            <input type="text" value="{{ auth()->user()->nama }}" disabled class="sp-input bg-gray-50 text-gray-600">
        </div>
        <div>
            <label class="sp-label" for="keterangan">Keterangan / Area Rak *</label>
            <input id="keterangan" name="keterangan" type="text" required value="{{ old('keterangan', 'Stok opname rutin '.now()->locale('id')->translatedFormat('F Y')) }}" class="sp-input">
        </div>
    </div>

    <div class="p-3.5 rounded-xl bg-[#ECFDF5] border border-teal-200 text-xs font-semibold text-[#123B3A]">
        1 Hitung fisik &nbsp;→&nbsp; 2 Periksa selisih &amp; obat kedaluwarsa &nbsp;→&nbsp; 3 Setujui &amp; catat mutasi
    </div>

    <div class="sp-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead>
                    <tr class="bg-[#F9FAFB] text-left text-gray-500 border-b border-[#E5E7EB]">
                        <th class="px-4 py-3">Obat / Batch &amp; ED</th>
                        <th class="px-3 py-3 text-right">Stok Sistem</th>
                        <th class="px-3 py-3 w-28">Stok Fisik *</th>
                        <th class="px-3 py-3 text-right">Selisih</th>
                        <th class="px-3 py-3 w-36">Tindak Lanjut</th>
                        <th class="px-4 py-3">Alasan / Catatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($batches as $i => $b)
                    @php
                        $isExp = $b->isExpired();
                        $isNear = $b->isNearExpiry(90);
                    @endphp
                    <tr class="{{ $isExp ? 'bg-red-50/50' : ($isNear ? 'bg-amber-50/40' : '') }}">
                        <td class="px-4 py-3">
                            <input type="hidden" name="items[{{ $i }}][id_batch]" value="{{ $b->id_batch }}">
                            <div class="font-semibold text-[#1F2937]">{{ $b->obat?->nama_obat }}</div>
                            <div class="text-[11px] text-gray-500">
                                {{ $b->nomor_batch }} · ED {{ Format::tanggal($b->tanggal_kedaluwarsa) }}
                                @if($isExp)
                                    <span class="ml-1 px-1.5 py-0.5 rounded bg-red-100 text-red-700 font-bold">KEDALUWARSA</span>
                                @elseif($isNear)
                                    <span class="ml-1 px-1.5 py-0.5 rounded bg-amber-100 text-amber-800 font-bold">{{ $b->sisa_hari }} hari</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-3 py-3 text-right font-semibold text-gray-700">{{ $b->stok_batch }} {{ strtolower($b->obat?->satuan_kecil ?? '') }}</td>
                        <td class="px-3 py-3">
                            <input type="number" min="0" name="items[{{ $i }}][stok_fisik]" value="{{ $isExp ? 0 : $b->stok_batch }}" data-sistem="{{ $b->stok_batch }}" data-harga="{{ $b->harga_beli_satuan }}" data-idx="{{ $i }}" oninput="recalcOpname(this)" class="sp-input h-8 text-xs op-fisik">
                        </td>
                        <td class="px-3 py-3 text-right font-bold op-selisih" id="selisih_{{ $i }}">{{ $isExp ? -$b->stok_batch : 0 }}</td>
                        <td class="px-3 py-3">
                            <select name="items[{{ $i }}][tindak_lanjut]" id="tl_{{ $i }}" class="sp-input h-8 text-xs">
                                <option value="Sesuai" @selected(! $isExp)>Sesuai</option>
                                <option value="Penyesuaian">Penyesuaian</option>
                                <option value="Retur">Retur ke Distributor</option>
                                <option value="Musnah" @selected($isExp)>Musnah (ED/Rusak)</option>
                            </select>
                        </td>
                        <td class="px-4 py-3">
                            <input type="text" name="items[{{ $i }}][alasan]" value="{{ $isExp ? 'Obat kedaluwarsa — dipisahkan untuk pemusnahan' : 'Sesuai' }}" class="sp-input h-8 text-xs">
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <div class="lg:col-span-7 sp-card p-5">
            <div class="text-sm font-semibold text-[#1F2937]" id="opSummaryCount">{{ $batches->count() }} batch dihitung</div>
            <div class="text-base font-bold text-amber-700 mt-1" id="opSummaryValue">Estimasi koreksi nilai persediaan: Rp0</div>
            <p class="text-xs text-gray-500 mt-1">Batch kedaluwarsa yang diberi tindak lanjut <strong>Musnah</strong> akan otomatis dihitung sebagai kerugian obat kedaluwarsa pada Laporan Rugi/Laba.</p>
        </div>
        <div class="lg:col-span-5 sp-card p-5 flex flex-col justify-between">
            <div class="text-xs text-gray-600">
                <div class="font-semibold text-sm text-[#1F2937] mb-1">Persetujuan Apoteker</div>
                <p>Anda dapat menyimpan sebagai <strong>Menunggu Persetujuan</strong> (stok belum berubah) atau langsung klik <strong>Setujui &amp; catat mutasi</strong> untuk menerapkan penyesuaian stok.</p>
            </div>
            <div class="mt-4 flex justify-end gap-2">
                <button type="submit" name="aksi" value="simpan" class="sp-btn-secondary">Simpan draf</button>
                <button type="submit" name="aksi" value="setujui" class="sp-btn-primary">Setujui &amp; catat mutasi</button>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script>
function recalcOpname(el) {
    const idx = el.dataset.idx;
    const sistem = parseInt(el.dataset.sistem) || 0;
    const fisik = parseInt(el.value) || 0;
    const diff = fisik - sistem;
    const cell = document.getElementById('selisih_' + idx);
    cell.textContent = diff > 0 ? '+' + diff : String(diff);
    cell.className = 'px-3 py-3 text-right font-bold op-selisih ' + (diff < 0 ? 'text-amber-700' : (diff > 0 ? 'text-emerald-700' : 'text-gray-500'));

    const tl = document.getElementById('tl_' + idx);
    if (diff !== 0 && tl.value === 'Sesuai') {
        tl.value = 'Penyesuaian';
    }
    updateSummary();
}

function updateSummary() {
    let totalBatches = 0, diffCount = 0, valDelta = 0;
    document.querySelectorAll('.op-fisik').forEach(inp => {
        totalBatches++;
        const sistem = parseInt(inp.dataset.sistem) || 0;
        const fisik = parseInt(inp.value) || 0;
        const harga = parseFloat(inp.dataset.harga) || 0;
        const d = fisik - sistem;
        if (d !== 0) diffCount++;
        valDelta += d * harga;
    });
    document.getElementById('opSummaryCount').textContent = `${totalBatches} batch dihitung · ${diffCount} batch berselisih`;
    const sign = valDelta < 0 ? '−' : (valDelta > 0 ? '+' : '');
    document.getElementById('opSummaryValue').textContent = `Estimasi koreksi nilai persediaan: ${sign}Rp${Math.round(Math.abs(valDelta)).toLocaleString('id-ID')}`;
}
updateSummary();
</script>
@endpush
@endsection
