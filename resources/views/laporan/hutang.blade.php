@extends('layouts.app')

@section('title', 'Laporan Hutang Distributor')
@section('breadcrumb', 'Laporan / Hutang')

@section('content')
@php use App\Support\Format; @endphp

<div class="no-print flex items-center justify-between gap-3 mb-6">
    <div>
        <h1 class="text-[26px] font-semibold text-[#1F2937]">Laporan Hutang Distributor</h1>
        <p class="text-sm text-gray-500 mt-0.5">Rekap total kewajiban faktur kredit, pembayaran, dan sisa hutang per distributor.</p>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('laporan.index') }}" class="sp-btn-secondary">← Pusat laporan</a>
        <a href="{{ route('hutang.export') }}" class="sp-btn-secondary">Ekspor CSV</a>
        <button type="button" onclick="window.print()" class="sp-btn-primary">Cetak</button>
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-5">
    <div class="sp-card p-5"><div class="text-xs text-gray-500">Total Hutang Faktur</div><div class="text-2xl font-bold mt-1">{{ Format::rupiah($totalHutang) }}</div></div>
    <div class="sp-card p-5"><div class="text-xs text-gray-500">Total Sudah Dibayar</div><div class="text-2xl font-bold text-emerald-700 mt-1">{{ Format::rupiah($totalDibayar) }}</div></div>
    <div class="sp-card p-5"><div class="text-xs text-gray-500">Total Sisa Hutang</div><div class="text-2xl font-bold text-amber-700 mt-1">{{ Format::rupiah($totalSisa) }}</div></div>
</div>

<div class="sp-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-[#F9FAFB] text-left text-xs font-semibold text-gray-500 border-b border-[#E5E7EB]">
                    <th class="px-5 py-3">Faktur / Distributor</th>
                    <th class="px-4 py-3">Jatuh Tempo</th>
                    <th class="px-4 py-3 text-right">Total Hutang</th>
                    <th class="px-4 py-3 text-right">Dibayar</th>
                    <th class="px-4 py-3 text-right">Sisa</th>
                    <th class="px-5 py-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($hutangs as $h)
                <tr>
                    <td class="px-5 py-3"><div class="font-semibold">{{ $h->pembelian?->no_faktur }}</div><div class="text-xs text-gray-500">{{ $h->distributor?->nama_distributor }}</div></td>
                    <td class="px-4 py-3 text-xs {{ $h->isTerlambat() ? 'text-red-600 font-semibold' : '' }}">{{ Format::tanggal($h->tanggal_jatuh_tempo) }}</td>
                    <td class="px-4 py-3 text-right text-xs">{{ Format::rupiah($h->total_hutang) }}</td>
                    <td class="px-4 py-3 text-right text-xs text-emerald-700">{{ Format::rupiah($h->total_dibayar) }}</td>
                    <td class="px-4 py-3 text-right font-semibold">{{ Format::rupiah($h->sisa_hutang) }}</td>
                    <td class="px-5 py-3 text-xs font-semibold">{{ $h->isTerlambat() ? 'Terlambat ('.$h->hari_terlambat.' hr)' : $h->status }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
