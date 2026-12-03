@extends('layouts.app')

@section('title', 'Detail Faktur '.$pembelian->no_faktur)
@section('breadcrumb', 'Pembelian / '.$pembelian->no_faktur)

@section('content')
@php use App\Support\Format; @endphp

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <div>
        <div class="flex items-center gap-2.5">
            <h1 class="text-[26px] font-semibold text-[#1F2937]">Faktur {{ $pembelian->no_faktur }}</h1>
            <span class="px-2.5 py-0.5 rounded-md text-xs font-semibold {{ $pembelian->status_penerimaan === 'Diterima' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-100 text-amber-800' }}">
                {{ $pembelian->status_penerimaan }}
            </span>
        </div>
        <p class="text-sm text-gray-500 mt-0.5">{{ $pembelian->id_pembelian }} · {{ $pembelian->distributor?->nama_distributor }} · Tanggal faktur {{ Format::tanggal($pembelian->tanggal_faktur) }}</p>
    </div>
    <div class="flex items-center gap-2">
        <a href="{{ route('pembelian.index') }}" class="sp-btn-secondary">← Daftar pembelian</a>
        @if($pembelian->status_penerimaan !== 'Diterima')
            <form method="POST" action="{{ route('pembelian.terima', $pembelian->id_pembelian) }}" onsubmit="return confirm('Konfirmasi penerimaan fisik obat dan perbarui stok batch sekarang?');">
                @csrf
                <button type="submit" class="sp-btn-primary">✓ Terima &amp; perbarui stok</button>
            </form>
        @endif
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-5 mb-6">
    <div class="lg:col-span-8 sp-card p-5">
        <h2 class="text-[17px] font-semibold text-[#1F2937] mb-4">Rincian obat &amp; konversi box</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead>
                    <tr class="bg-[#F9FAFB] text-left text-gray-500 border-b border-[#E5E7EB]">
                        <th class="px-3 py-2.5">Obat</th>
                        <th class="px-3 py-2.5">Box × Isi</th>
                        <th class="px-3 py-2.5">Konversi Satuan</th>
                        <th class="px-3 py-2.5 text-right">Harga/Box</th>
                        <th class="px-3 py-2.5 text-right">Harga/Satuan</th>
                        <th class="px-3 py-2.5">Batch &amp; ED</th>
                        <th class="px-3 py-2.5 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($pembelian->details as $d)
                    <tr>
                        <td class="px-3 py-3">
                            <div class="font-semibold text-[#1F2937]">{{ $d->obat?->nama_obat }}</div>
                            <div class="text-gray-500">{{ $d->id_obat }}</div>
                        </td>
                        <td class="px-3 py-3">{{ $d->jumlah_box }} {{ $d->obat?->satuan_besar }} × {{ $d->isi_per_box }}</td>
                        <td class="px-3 py-3 font-semibold text-[#0D9488]">{{ $d->jumlah_satuan }} {{ $d->obat?->satuan_kecil }}</td>
                        <td class="px-3 py-3 text-right">{{ Format::rupiah($d->harga_beli_box) }}</td>
                        <td class="px-3 py-3 text-right">{{ Format::rupiah($d->harga_beli_satuan) }}</td>
                        <td class="px-3 py-3">
                            <div class="font-semibold">{{ $d->batch }}</div>
                            <div class="text-gray-500">ED: {{ Format::tanggal($d->tanggal_kedaluwarsa) }}</div>
                        </td>
                        <td class="px-3 py-3 text-right font-semibold">{{ Format::rupiah($d->subtotal) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="lg:col-span-4 space-y-5">
        <div class="sp-card p-5 space-y-3 text-sm">
            <h2 class="text-[17px] font-semibold text-[#1F2937]">Ringkasan faktur</h2>
            <div class="flex justify-between text-gray-600"><span>Subtotal</span><span>{{ Format::rupiah($pembelian->subtotal) }}</span></div>
            <div class="flex justify-between text-gray-600"><span>PPN</span><span>{{ Format::rupiah($pembelian->ppn) }}</span></div>
            <div class="pt-2 border-t border-gray-200 flex justify-between font-bold text-[#123B3A] text-base">
                <span>Total tagihan</span><span>{{ Format::rupiah($pembelian->total_harga) }}</span>
            </div>
            <div class="pt-3 border-t border-gray-100 space-y-1.5 text-xs text-gray-600">
                <div class="flex justify-between"><span>Status pembayaran</span><strong class="text-[#1F2937]">{{ $pembelian->status_bayar }}</strong></div>
                <div class="flex justify-between"><span>Jatuh tempo</span><span>{{ Format::tanggal($pembelian->tanggal_jatuh_tempo) }}</span></div>
                <div class="flex justify-between"><span>Petugas input</span><span>{{ $pembelian->user?->nama }}</span></div>
                <div class="flex justify-between"><span>Waktu input</span><span>{{ Format::tanggalWaktu($pembelian->tanggal_input) }}</span></div>
            </div>
            @if($pembelian->catatan)
                <div class="pt-2 text-xs text-gray-500 bg-gray-50 p-3 rounded-lg">Catatan: {{ $pembelian->catatan }}</div>
            @endif
        </div>

        @if($pembelian->hutang && auth()->user()->isAdmin())
        <div class="sp-card p-5 text-xs space-y-2">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-semibold text-[#1F2937]">Status Hutang Faktur</h3>
                <span class="px-2 py-0.5 rounded bg-amber-100 text-amber-800 font-semibold">{{ $pembelian->hutang->status }}</span>
            </div>
            <div class="flex justify-between"><span>Total hutang</span><strong>{{ Format::rupiah($pembelian->hutang->total_hutang) }}</strong></div>
            <div class="flex justify-between"><span>Sudah dibayar</span><strong class="text-emerald-700">{{ Format::rupiah($pembelian->hutang->total_dibayar) }}</strong></div>
            <div class="flex justify-between"><span>Sisa hutang</span><strong class="text-red-700">{{ Format::rupiah($pembelian->hutang->sisa_hutang) }}</strong></div>
            @if($pembelian->hutang->status !== 'Lunas')
                <a href="{{ route('hutang.index', ['pilih' => $pembelian->hutang->id_hutang]) }}" class="sp-btn-primary w-full mt-2 h-9 text-xs">Catat pembayaran hutang →</a>
            @endif
        </div>
        @endif
    </div>
</div>
@endsection
