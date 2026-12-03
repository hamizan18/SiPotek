@extends('layouts.app')

@section('title', 'Hasil Stok Opname '.$opname->id_opname)
@section('breadcrumb', 'Hasil stok opname / '.$opname->id_opname)

@section('content')
@php use App\Support\Format; @endphp

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <div>
        <h1 class="text-[26px] font-semibold text-[#1F2937]">
            {{ $opname->status === 'Disetujui' ? 'Stok opname disetujui' : 'Stok opname menunggu persetujuan' }}
        </h1>
        <p class="text-sm text-gray-500 mt-0.5">
            {{ $opname->id_opname }} · {{ $opname->keterangan }}
            @if($opname->disetujui_oleh)
                · Disetujui {{ $opname->disetujui_oleh }} pada {{ Format::tanggalWaktu($opname->disetujui_pada) }}
            @endif
        </p>
    </div>
    <div class="flex items-center gap-2 no-print">
        <button type="button" onclick="window.print()" class="sp-btn-secondary">Cetak opname</button>
        @if($opname->status !== 'Disetujui')
            <form method="POST" action="{{ route('opname.setujui', $opname->id_opname) }}" onsubmit="return confirm('Setujui hasil stok opname ini dan terapkan mutasi stok ke sistem?');">
                @csrf
                <button type="submit" class="sp-btn-primary">Setujui &amp; catat mutasi</button>
            </form>
        @else
            <a href="{{ route('persediaan.index') }}" class="sp-btn-primary">Lihat mutasi stok</a>
        @endif
    </div>
</div>

<div class="sp-card p-5 grid grid-cols-1 sm:grid-cols-3 gap-4 mb-5 text-sm">
    <div><span class="text-xs text-gray-500 block">Tanggal opname</span><strong class="text-[#1F2937]">{{ Format::tanggalWaktu($opname->tanggal) }}</strong></div>
    <div><span class="text-xs text-gray-500 block">Petugas penghitung</span><strong class="text-[#1F2937]">{{ $opname->user?->nama }}</strong></div>
    <div>
        <span class="text-xs text-gray-500 block">Status sesi</span>
        <span class="inline-block mt-0.5 px-2.5 py-0.5 rounded-md text-xs font-semibold {{ $opname->status === 'Disetujui' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-100 text-amber-800' }}">{{ $opname->status }}</span>
    </div>
</div>

@if($opname->status === 'Disetujui')
<div class="mb-5 px-4 py-3 rounded-xl bg-[#ECFDF5] border border-teal-200 text-xs font-semibold text-[#123B3A]">
    ✓ Selesai · Stok fisik menjadi stok sistem terbaru · {{ $jumlahBerselisih }} mutasi koreksi telah dicatat ke riwayat stok.
</div>
@endif

<div class="sp-card overflow-hidden mb-5">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-[#F9FAFB] text-left text-xs font-semibold text-gray-500 border-b border-[#E5E7EB]">
                    <th class="px-5 py-3">Obat / Batch</th>
                    <th class="px-4 py-3 text-right">Stok sebelum</th>
                    <th class="px-4 py-3 text-right">Stok fisik / akhir</th>
                    <th class="px-4 py-3 text-right">Selisih</th>
                    <th class="px-4 py-3">Tindak lanjut</th>
                    <th class="px-5 py-3">Alasan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($opname->details as $d)
                <tr>
                    <td class="px-5 py-3">
                        <div class="font-semibold text-[#1F2937]">{{ $d->obat?->nama_obat }}</div>
                        <div class="text-xs text-gray-500">{{ $d->batch?->nomor_batch }} · ED {{ Format::tanggal($d->batch?->tanggal_kedaluwarsa) }}</div>
                    </td>
                    <td class="px-4 py-3 text-right text-xs">{{ $d->stok_sistem }}</td>
                    <td class="px-4 py-3 text-right text-xs font-semibold">{{ $d->stok_fisik }}</td>
                    <td class="px-4 py-3 text-right font-bold text-xs {{ $d->selisih < 0 ? 'text-amber-700' : ($d->selisih > 0 ? 'text-emerald-700' : 'text-gray-500') }}">
                        {{ $d->selisih > 0 ? '+'.$d->selisih : $d->selisih }}
                    </td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-0.5 rounded text-xs font-semibold {{ $d->tindak_lanjut === 'Sesuai' ? 'bg-gray-100 text-gray-700' : ($d->tindak_lanjut === 'Musnah' ? 'bg-red-50 text-red-700' : 'bg-amber-50 text-amber-800') }}">{{ $d->tindak_lanjut }}</span>
                    </td>
                    <td class="px-5 py-3 text-xs text-gray-600">{{ $d->alasan ?: '—' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="sp-card p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
    <div>
        <div class="text-sm font-semibold text-[#1F2937]">{{ $opname->details->count() }} batch selesai · {{ $jumlahBerselisih }} batch berselisih</div>
        <div class="text-base font-bold text-amber-700 mt-0.5">Koreksi nilai persediaan: {{ Format::rupiah($estimasiKoreksiNilai) }}</div>
    </div>
    <a href="{{ route('opname.index') }}" class="sp-btn-secondary no-print">Kembali ke daftar opname</a>
</div>
@endsection
