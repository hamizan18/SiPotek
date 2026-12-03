@extends('layouts.app')

@section('title', 'Pemantauan Batch & Batas Stok')
@section('breadcrumb', 'Pemantauan batch & batas stok')

@section('content')
@php use App\Support\Format; @endphp

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <div>
        <h1 class="text-[26px] font-semibold text-[#1F2937]">Pemantauan batch &amp; batas stok</h1>
        <p class="text-sm text-gray-500 mt-0.5">Posisi {{ Format::tanggal(now()) }} · Minimum &amp; maksimum per obat · Kedaluwarsa diperiksa per batch.</p>
    </div>
    <div class="flex items-center gap-2">
        <a href="{{ route('persediaan.index') }}" class="sp-btn-secondary">Kembali ke mutasi</a>
        <a href="{{ route('opname.create') }}" class="sp-btn-secondary">Mulai stok opname</a>
        <a href="{{ route('pembelian.create') }}" class="sp-btn-primary">Buat penerimaan</a>
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
    <div class="sp-card p-5">
        <div class="text-xs text-gray-500 font-medium">Stok menipis</div>
        <div class="text-2xl font-bold text-amber-700 mt-1.5">{{ $stokMenipisCount }} obat</div>
    </div>
    <div class="sp-card p-5">
        <div class="text-xs text-gray-500 font-medium">Stok berlebih (&gt; maks)</div>
        <div class="text-2xl font-bold text-[#0D9488] mt-1.5">{{ $stokBerlebihCount }} obat</div>
    </div>
    <div class="sp-card p-5">
        <div class="text-xs text-gray-500 font-medium">Kedaluwarsa ≤ 3 bulan</div>
        <div class="text-2xl font-bold text-amber-700 mt-1.5">{{ $segeraEdCount }} batch</div>
    </div>
    <div class="sp-card p-5">
        <div class="text-xs text-gray-500 font-medium">Kedaluwarsa / diblokir</div>
        <div class="text-2xl font-bold text-red-600 mt-1.5">{{ $kedaluwarsaCount }} batch</div>
    </div>
</div>

<div class="sp-card overflow-hidden">
    <div class="px-5 py-4 border-b border-[#E5E7EB]">
        <h2 class="text-[17px] font-semibold text-[#1F2937]">Daftar prioritas · Menipis, berlebih, dan kedaluwarsa per batch</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-[#F9FAFB] text-left text-xs font-semibold text-gray-500 border-b border-[#E5E7EB]">
                    <th class="px-5 py-3">Obat / Batch</th>
                    <th class="px-5 py-3">Kedaluwarsa</th>
                    <th class="px-5 py-3 text-right">Stok Batch / Total</th>
                    <th class="px-5 py-3 text-right">Min.</th>
                    <th class="px-5 py-3 text-right">Maks.</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3">Tindak lanjut</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($allBatches as $b)
                @php
                    $o = $b->obat;
                    $statusLabel = 'Aman';
                    $statusCls = 'text-emerald-700 font-medium';
                    $tindak = 'Pantau rutin';
                    if ($b->isExpired()) {
                        $statusLabel = 'Diblokir';
                        $statusCls = 'text-red-600 font-bold';
                        $tindak = 'Karantina / retur / musnah';
                    } elseif ($b->isNearExpiry(90)) {
                        $statusLabel = $b->sisa_hari.' hari';
                        $statusCls = 'text-amber-700 font-bold';
                        $tindak = 'Prioritaskan FEFO / cek retur';
                    } elseif ($o && $o->isStokMenipis()) {
                        $statusLabel = 'Menipis';
                        $statusCls = 'text-amber-700 font-bold';
                        $tindak = 'Pesan ulang ke distributor';
                    } elseif ($o && $o->isStokBerlebih()) {
                        $lebih = $o->stok - $o->maksimum_stok;
                        $statusLabel = 'Berlebih +'.$lebih;
                        $statusCls = 'text-[#0D9488] font-bold';
                        $tindak = 'Tunda pengadaan baru';
                    }
                @endphp
                <tr class="hover:bg-gray-50/70">
                    <td class="px-5 py-3">
                        <div class="font-semibold text-[#1F2937]">{{ $o?->nama_obat }}</div>
                        <div class="text-xs text-gray-500">{{ $b->nomor_batch }}</div>
                    </td>
                    <td class="px-5 py-3 text-xs">{{ Format::tanggal($b->tanggal_kedaluwarsa) }}</td>
                    <td class="px-5 py-3 text-right font-semibold">{{ $b->stok_batch }} <span class="text-xs font-normal text-gray-400">/ {{ $o?->stok }} {{ strtolower($o?->satuan_kecil ?? '') }}</span></td>
                    <td class="px-5 py-3 text-right text-xs text-gray-600">{{ $o?->minimum_stok }}</td>
                    <td class="px-5 py-3 text-right text-xs text-gray-600">{{ $o?->maksimum_stok }}</td>
                    <td class="px-5 py-3 text-xs {{ $statusCls }}">{{ $statusLabel }}</td>
                    <td class="px-5 py-3 text-xs text-gray-600">{{ $tindak }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
