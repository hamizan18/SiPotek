@extends('layouts.app')

@section('title', 'Pembayaran Hutang Berhasil')
@section('breadcrumb', 'Pembayaran hutang berhasil')

@section('content')
@php use App\Support\Format; @endphp

<div class="mb-6">
    <h1 class="text-[26px] font-semibold text-[#1F2937]">Pembayaran hutang berhasil</h1>
    <p class="text-sm text-gray-500 mt-0.5">Pembayaran {{ $pembayaran->hutang->status === 'Lunas' ? 'pelunasan' : 'sebagian' }} telah dicatat pada faktur distributor.</p>
</div>

<div class="p-6 rounded-2xl bg-[#ECFDF5] border border-teal-200 mb-6">
    <div class="text-xs font-semibold text-[#0F766E]">Pembayaran tercatat · {{ $pembayaran->id_pembayaran }}</div>
    <div class="text-3xl font-bold text-[#123B3A] mt-1">{{ Format::rupiah($pembayaran->jumlah_bayar) }}</div>
    <div class="text-xs text-teal-800 mt-1">{{ $pembayaran->metode_pembayaran }} · {{ Format::tanggalWaktu($pembayaran->tanggal_bayar) }}</div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-5 mb-6">
    <div class="lg:col-span-8 sp-card p-6">
        <h2 class="text-[17px] font-semibold text-[#1F2937] mb-4">Rincian pembayaran</h2>
        <div class="divide-y divide-gray-100 text-sm">
            <div class="py-2.5 flex justify-between"><span class="text-gray-500">Distributor</span><span class="font-semibold">{{ $pembayaran->hutang->distributor?->nama_distributor }}</span></div>
            <div class="py-2.5 flex justify-between"><span class="text-gray-500">Nomor faktur</span><span class="font-semibold">{{ $pembayaran->hutang->pembelian?->no_faktur }}</span></div>
            <div class="py-2.5 flex justify-between"><span class="text-gray-500">Total faktur</span><span class="font-semibold">{{ Format::rupiah($pembayaran->hutang->total_hutang) }}</span></div>
            <div class="py-2.5 flex justify-between"><span class="text-gray-500">Sisa sebelum pembayaran</span><span class="font-semibold">{{ Format::rupiah($sisaSebelum) }}</span></div>
            <div class="py-2.5 flex justify-between"><span class="text-gray-500">Pembayaran ini</span><span class="font-semibold text-emerald-700">{{ Format::rupiah($pembayaran->jumlah_bayar) }}</span></div>
            <div class="py-2.5 flex justify-between"><span class="text-gray-500">Sisa hutang</span><span class="font-bold text-[#123B3A]">{{ Format::rupiah($pembayaran->hutang->sisa_hutang) }}</span></div>
            <div class="py-2.5 flex justify-between"><span class="text-gray-500">Status faktur</span><span class="font-semibold">{{ $pembayaran->hutang->status }} · Jatuh tempo {{ Format::tanggal($pembayaran->hutang->tanggal_jatuh_tempo) }}</span></div>
        </div>
    </div>

    <div class="lg:col-span-4 sp-card p-6">
        <h2 class="text-[17px] font-semibold text-[#1F2937] mb-3">Jejak audit</h2>
        <div class="text-xs font-semibold text-[#1F2937]">{{ Format::tanggalWaktu($pembayaran->tanggal_bayar) }}</div>
        <p class="text-xs text-gray-600 mt-1">Pembayaran {{ Format::rupiah($pembayaran->jumlah_bayar) }} dicatat oleh <strong>{{ $pembayaran->user?->nama }}</strong> ({{ $pembayaran->user?->role }}).</p>

        <div class="mt-4 pt-4 border-t border-gray-100">
            <div class="text-xs text-gray-500">Referensi bank</div>
            <div class="text-sm font-bold text-[#1F2937] mt-0.5">{{ $pembayaran->referensi_bank ?: '—' }}</div>
        </div>

        <p class="text-[11px] text-gray-400 mt-4">Transaksi pembayaran hutang tidak mengubah stok obat. Setiap pembayaran tersimpan permanen pada database.</p>
    </div>
</div>

<div class="flex flex-wrap items-center gap-3">
    <a href="{{ route('hutang.index') }}" class="sp-btn-primary">Kembali ke hutang</a>
    <a href="{{ route('pembelian.show', $pembayaran->hutang->id_pembelian) }}" class="sp-btn-secondary">Lihat faktur penerimaan</a>
    <button type="button" onclick="window.print()" class="sp-btn-secondary no-print">Cetak bukti</button>
</div>

<p class="text-xs font-semibold text-[#123B3A] mt-4">Total hutang apotek setelah pembayaran: {{ Format::rupiah($totalHutangSekarang) }} · Sisa faktur ini: {{ Format::rupiah($pembayaran->hutang->sisa_hutang) }}</p>
@endsection
