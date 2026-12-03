@extends('layouts.app')

@section('title', 'Laporan Obat Narkotika & Psikotropika')
@section('breadcrumb', 'Laporan / Narkotika & Psikotropika')

@section('content')
@php use App\Support\Format; @endphp

<div class="no-print flex items-center justify-between gap-3 mb-6">
    <div>
        <h1 class="text-[26px] font-semibold text-[#1F2937]">Laporan Obat Narkotika &amp; Psikotropika</h1>
        <p class="text-sm text-gray-500 mt-0.5">Rekap bulanan penyerahan obat golongan Narkotika &amp; Psikotropika lengkap dengan nomor resep, pasien, dokter, dan Apoteker pemeriksa.</p>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('laporan.index') }}" class="sp-btn-secondary">← Pusat laporan</a>
        <button type="button" onclick="window.print()" class="sp-btn-primary">Cetak laporan</button>
    </div>
</div>

<div class="no-print sp-card p-4 mb-5">
    <form method="GET" class="flex flex-wrap items-end gap-3">
        <div><label class="sp-label">Dari</label><input type="date" name="dari" value="{{ $dari }}" class="sp-input"></div>
        <div><label class="sp-label">Sampai</label><input type="date" name="sampai" value="{{ $sampai }}" class="sp-input"></div>
        <button type="submit" class="sp-btn-primary">Terapkan</button>
    </form>
</div>

<div class="sp-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-[#F9FAFB] text-left text-xs font-semibold text-gray-500 border-b border-[#E5E7EB]">
                    <th class="px-5 py-3">Tanggal &amp; No. TRX</th>
                    <th class="px-4 py-3">Obat / Golongan</th>
                    <th class="px-4 py-3">Batch</th>
                    <th class="px-4 py-3 text-right">Jumlah</th>
                    <th class="px-4 py-3">No. Resep &amp; Dokter</th>
                    <th class="px-4 py-3">Pasien</th>
                    <th class="px-5 py-3">Apoteker Pemeriksa</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($rows as $r)
                <tr>
                    <td class="px-5 py-3 text-xs">
                        <div class="font-semibold">{{ $r->id_penjualan }}</div>
                        <div class="text-gray-500">{{ Format::tanggalWaktu($r->penjualan?->tanggal_transaksi) }}</div>
                    </td>
                    <td class="px-4 py-3 text-xs">
                        <div class="font-semibold">{{ $r->obat?->nama_obat }}</div>
                        <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold {{ Format::golonganBadgeClass($r->obat?->golongan ?? '') }}">{{ $r->obat?->golongan }}</span>
                    </td>
                    <td class="px-4 py-3 text-xs">{{ $r->batch?->nomor_batch }}</td>
                    <td class="px-4 py-3 text-right font-semibold">{{ $r->jumlah }} {{ strtolower($r->obat?->satuan_kecil ?? '') }}</td>
                    <td class="px-4 py-3 text-xs">{{ $r->penjualan?->no_resep ?: '—' }}<div class="text-gray-500">{{ $r->penjualan?->nama_dokter ?: '—' }}</div></td>
                    <td class="px-4 py-3 text-xs font-medium">{{ $r->penjualan?->nama_pasien ?: '—' }}</td>
                    <td class="px-5 py-3 text-xs">{{ $r->penjualan?->apoteker_pemeriksa ?: '—' }}</td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-5 py-8 text-center text-gray-500">Tidak ada pengeluaran obat Narkotika/Psikotropika pada periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
