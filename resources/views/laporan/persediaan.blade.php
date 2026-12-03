@extends('layouts.app')

@section('title', 'Laporan Persediaan & Obat Kedaluwarsa')
@section('breadcrumb', 'Laporan / Persediaan')

@section('content')
@php use App\Support\Format; @endphp

<div class="no-print flex items-center justify-between gap-3 mb-6">
    <div>
        <h1 class="text-[26px] font-semibold text-[#1F2937]">Laporan Stok &amp; Obat Kedaluwarsa</h1>
        <p class="text-sm text-gray-500 mt-0.5">Posisi persediaan per batch, nilai persediaan, dan identifikasi obat mendekati/melewati kedaluwarsa.</p>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('laporan.index') }}" class="sp-btn-secondary">← Pusat laporan</a>
        <a href="{{ route('persediaan.export') }}" class="sp-btn-secondary">Ekspor CSV</a>
        <button type="button" onclick="window.print()" class="sp-btn-primary">Cetak</button>
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-5">
    <div class="sp-card p-5"><div class="text-xs text-gray-500">Nilai Persediaan Layak Jual</div><div class="text-2xl font-bold text-[#123B3A] mt-1">{{ Format::rupiah($nilaiLayakJual) }}</div></div>
    <div class="sp-card p-5"><div class="text-xs text-gray-500">Nilai Batch Kedaluwarsa (Potensi Kerugian)</div><div class="text-2xl font-bold text-red-600 mt-1">{{ Format::rupiah($nilaiKedaluwarsa) }}</div></div>
</div>

<div class="sp-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-[#F9FAFB] text-left text-xs font-semibold text-gray-500 border-b border-[#E5E7EB]">
                    <th class="px-5 py-3">Obat / Batch</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Kedaluwarsa</th>
                    <th class="px-4 py-3 text-right">Stok Batch</th>
                    <th class="px-4 py-3 text-right">Nilai (Harga Beli)</th>
                    <th class="px-5 py-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($batches as $b)
                <tr>
                    <td class="px-5 py-3"><div class="font-semibold">{{ $b->obat?->nama_obat }}</div><div class="text-xs text-gray-500">{{ $b->nomor_batch }}</div></td>
                    <td class="px-4 py-3 text-xs text-gray-600">{{ $b->obat?->kategori?->nama_kategori }}</td>
                    <td class="px-4 py-3 text-xs">{{ Format::tanggal($b->tanggal_kedaluwarsa) }}</td>
                    <td class="px-4 py-3 text-right font-semibold">{{ $b->stok_batch }} {{ strtolower($b->obat?->satuan_kecil ?? '') }}</td>
                    <td class="px-4 py-3 text-right text-xs">{{ Format::rupiah($b->stok_batch * $b->harga_beli_satuan) }}</td>
                    <td class="px-5 py-3 text-xs">
                        @if($b->isExpired())
                            <span class="px-2 py-0.5 rounded bg-red-100 text-red-700 font-semibold">Kedaluwarsa</span>
                        @elseif($b->isNearExpiry(90))
                            <span class="px-2 py-0.5 rounded bg-amber-100 text-amber-800 font-semibold">{{ $b->sisa_hari }} hari lagi</span>
                        @else
                            <span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 font-semibold">Layak jual</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
