@extends('layouts.app')

@section('title', $title)
@section('breadcrumb', 'Laporan / '.$title)

@section('content')
@php use App\Support\Format; @endphp

<div class="no-print flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <div>
        <h1 class="text-[26px] font-semibold text-[#1F2937]">{{ $title }}</h1>
        <p class="text-sm text-gray-500 mt-0.5">{{ $subtitle }}</p>
    </div>
    <div class="flex items-center gap-2">
        <a href="{{ route('laporan.index') }}" class="sp-btn-secondary">← Pusat laporan</a>
        <a href="{{ $mode === 'terlaris' ? route('laporan.laba_terbesar', request()->query()) : route('laporan.terlaris', request()->query()) }}" class="sp-btn-secondary">
            {{ $mode === 'terlaris' ? 'Lihat Obat Laba Terbesar →' : 'Lihat Obat Terlaris →' }}
        </a>
        <button type="button" onclick="window.print()" class="sp-btn-primary">Cetak</button>
    </div>
</div>

<div class="no-print sp-card p-4 mb-5">
    <form method="GET" class="flex flex-wrap items-end gap-3">
        <div>
            <label class="sp-label">Dari tanggal</label>
            <input type="date" name="dari" value="{{ $dari }}" class="sp-input">
        </div>
        <div>
            <label class="sp-label">Sampai tanggal</label>
            <input type="date" name="sampai" value="{{ $sampai }}" class="sp-input">
        </div>
        <button type="submit" class="sp-btn-primary">Terapkan periode</button>
    </form>
</div>

<div class="sp-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-[#F9FAFB] text-left text-xs font-semibold text-gray-500 border-b border-[#E5E7EB]">
                    <th class="px-5 py-3 w-16">Peringkat</th>
                    <th class="px-4 py-3">Obat / Kode</th>
                    <th class="px-4 py-3">Golongan</th>
                    <th class="px-4 py-3 text-right">Volume Terjual</th>
                    <th class="px-4 py-3 text-right">Total Omzet</th>
                    <th class="px-5 py-3 text-right">Kontribusi Laba Kotor</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($rows as $idx => $r)
                <tr class="hover:bg-gray-50/70">
                    <td class="px-5 py-3.5 font-bold text-[#123B3A]">#{{ $idx + 1 }}</td>
                    <td class="px-4 py-3.5">
                        <div class="font-semibold text-[#1F2937]">{{ $r->nama_obat }}</div>
                        <div class="text-xs text-gray-500">{{ $r->id_obat }}</div>
                    </td>
                    <td class="px-4 py-3.5"><span class="px-2 py-0.5 rounded text-xs font-semibold {{ Format::golonganBadgeClass($r->golongan) }}">{{ $r->golongan }}</span></td>
                    <td class="px-4 py-3.5 text-right {{ $mode === 'terlaris' ? 'font-bold text-[#0D9488]' : 'font-medium' }}">{{ $r->total_terjual }} {{ strtolower($r->satuan_kecil) }}</td>
                    <td class="px-4 py-3.5 text-right text-gray-700">{{ Format::rupiah($r->total_omzet) }}</td>
                    <td class="px-5 py-3.5 text-right {{ $mode === 'laba' ? 'font-bold text-[#0D9488]' : 'font-semibold' }}">{{ Format::rupiah($r->total_laba) }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-5 py-8 text-center text-gray-500">Belum ada penjualan pada periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
