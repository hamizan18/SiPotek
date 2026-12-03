@extends('layouts.app')

@section('title', 'Laporan Hasil Stok Opname')
@section('breadcrumb', 'Laporan / Stok opname')

@section('content')
@php use App\Support\Format; @endphp

<div class="no-print flex items-center justify-between gap-3 mb-6">
    <div>
        <h1 class="text-[26px] font-semibold text-[#1F2937]">Laporan Hasil Stok Opname</h1>
        <p class="text-sm text-gray-500 mt-0.5">Rekap sesi opname, selisih fisik vs sistem, dan tindak lanjut barang kedaluwarsa/rusak.</p>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('laporan.index') }}" class="sp-btn-secondary">← Pusat laporan</a>
        <button type="button" onclick="window.print()" class="sp-btn-primary">Cetak</button>
    </div>
</div>

<div class="no-print sp-card p-4 mb-5">
    <form method="GET" class="flex flex-wrap items-end gap-3">
        <div><label class="sp-label">Dari</label><input type="date" name="dari" value="{{ $dari }}" class="sp-input"></div>
        <div><label class="sp-label">Sampai</label><input type="date" name="sampai" value="{{ $sampai }}" class="sp-input"></div>
        <button type="submit" class="sp-btn-primary">Terapkan</button>
    </form>
</div>

<div class="space-y-4">
    @forelse($opnames as $op)
    <div class="sp-card p-5">
        <div class="flex items-center justify-between pb-3 mb-3 border-b border-gray-100">
            <div>
                <a href="{{ route('opname.show', $op->id_opname) }}" class="font-bold text-[#123B3A] hover:underline">{{ $op->id_opname }}</a>
                <span class="text-xs text-gray-500 ml-2">{{ Format::tanggalWaktu($op->tanggal) }} · {{ $op->user?->nama }} · {{ $op->keterangan }}</span>
            </div>
            <span class="px-2.5 py-0.5 rounded text-xs font-semibold {{ $op->status === 'Disetujui' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-100 text-amber-800' }}">{{ $op->status }}</span>
        </div>
        <table class="w-full text-xs">
            <thead>
                <tr class="text-left text-gray-500 border-b border-gray-100">
                    <th class="py-2">Obat / Batch</th>
                    <th class="py-2 text-right">Sistem</th>
                    <th class="py-2 text-right">Fisik</th>
                    <th class="py-2 text-right">Selisih</th>
                    <th class="py-2">Tindak Lanjut</th>
                    <th class="py-2">Alasan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($op->details as $d)
                <tr>
                    <td class="py-2 font-medium">{{ $d->obat?->nama_obat }} ({{ $d->batch?->nomor_batch }})</td>
                    <td class="py-2 text-right">{{ $d->stok_sistem }}</td>
                    <td class="py-2 text-right font-semibold">{{ $d->stok_fisik }}</td>
                    <td class="py-2 text-right font-bold {{ $d->selisih < 0 ? 'text-amber-700' : ($d->selisih > 0 ? 'text-emerald-700' : '') }}">{{ $d->selisih > 0 ? '+'.$d->selisih : $d->selisih }}</td>
                    <td class="py-2">{{ $d->tindak_lanjut }}</td>
                    <td class="py-2 text-gray-500">{{ $d->alasan }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @empty
    <div class="sp-card p-8 text-center text-gray-500 text-sm">Belum ada data stok opname pada periode ini.</div>
    @endforelse
</div>
@endsection
