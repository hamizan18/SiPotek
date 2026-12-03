@extends('layouts.app')

@section('title', 'Laporan Pembelian')
@section('breadcrumb', 'Laporan / Pembelian')

@section('content')
@php use App\Support\Format; @endphp

<div class="no-print flex items-center justify-between gap-3 mb-6">
    <div>
        <h1 class="text-[26px] font-semibold text-[#1F2937]">Laporan Pembelian / Barang Masuk</h1>
        <p class="text-sm text-gray-500 mt-0.5">Rekap faktur distributor, PPN masukan, dan status penerimaan per periode.</p>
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
        <div>
            <label class="sp-label">Distributor</label>
            <select name="distributor" class="sp-input">
                <option value="">Semua distributor</option>
                @foreach($distributors as $d)
                    <option value="{{ $d->id_distributor }}" @selected($distId === $d->id_distributor)>{{ $d->nama_distributor }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="sp-btn-primary">Terapkan</button>
    </form>
</div>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-5">
    <div class="sp-card p-5"><div class="text-xs text-gray-500">Total Subtotal</div><div class="text-2xl font-bold mt-1">{{ Format::rupiah($totalSubtotal) }}</div></div>
    <div class="sp-card p-5"><div class="text-xs text-gray-500">Total PPN</div><div class="text-2xl font-bold mt-1">{{ Format::rupiah($totalPpn) }}</div></div>
    <div class="sp-card p-5"><div class="text-xs text-gray-500">Total Tagihan Pembelian</div><div class="text-2xl font-bold text-[#123B3A] mt-1">{{ Format::rupiah($totalPembelian) }}</div></div>
</div>

<div class="sp-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-[#F9FAFB] text-left text-xs font-semibold text-gray-500 border-b border-[#E5E7EB]">
                    <th class="px-5 py-3">No. Faktur</th>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3">Distributor</th>
                    <th class="px-4 py-3 text-right">Subtotal</th>
                    <th class="px-4 py-3 text-right">PPN</th>
                    <th class="px-4 py-3 text-right">Total</th>
                    <th class="px-5 py-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($rows as $r)
                <tr>
                    <td class="px-5 py-3 font-semibold"><a href="{{ route('pembelian.show', $r->id_pembelian) }}" class="text-[#123B3A] hover:underline">{{ $r->no_faktur }}</a></td>
                    <td class="px-4 py-3 text-xs">{{ Format::tanggal($r->tanggal_faktur) }}</td>
                    <td class="px-4 py-3 text-xs">{{ $r->distributor?->nama_distributor }}</td>
                    <td class="px-4 py-3 text-right text-xs">{{ Format::rupiah($r->subtotal) }}</td>
                    <td class="px-4 py-3 text-right text-xs">{{ Format::rupiah($r->ppn) }}</td>
                    <td class="px-4 py-3 text-right font-semibold">{{ Format::rupiah($r->total_harga) }}</td>
                    <td class="px-5 py-3 text-xs">{{ $r->status_penerimaan }} · {{ $r->status_bayar }}</td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-5 py-8 text-center text-gray-500">Tidak ada faktur pembelian pada periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
