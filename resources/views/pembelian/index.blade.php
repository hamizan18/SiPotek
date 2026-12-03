@extends('layouts.app')

@section('title', 'Pembelian & Barang Masuk')
@section('breadcrumb', 'Pembelian')

@section('content')
@php use App\Support\Format; @endphp

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <div>
        <h1 class="text-[26px] font-semibold text-[#1F2937]">Pembelian / Barang Masuk</h1>
        <p class="text-sm text-gray-500 mt-0.5">Pantau faktur distributor, penerimaan obat (konversi otomatis box ke satuan terkecil), dan status pembayaran.</p>
    </div>
    <a href="{{ route('pembelian.create') }}" class="sp-btn-primary">+ Pembelian baru</a>
</div>

{{-- Summary Cards --}}
<div class="sp-stagger grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
    <div class="sp-card sp-card-hover p-5">
        <div class="text-xs text-gray-500 font-medium">Pembelian bulan ini</div>
        <div class="text-2xl font-bold text-[#1F2937] mt-1.5">{{ Format::rupiah($pembelianBulanIni) }}</div>
        <div class="text-xs text-gray-500 mt-1">{{ $jumlahFakturBulanIni }} faktur · {{ now()->locale('id')->translatedFormat('F Y') }}</div>
    </div>
    <div class="sp-card p-5">
        <div class="text-xs text-gray-500 font-medium">Menunggu penerimaan</div>
        <div class="text-2xl font-bold text-[#1F2937] mt-1.5">{{ $menungguCount }} faktur</div>
        <div class="text-xs text-amber-600 font-medium mt-1">Periksa fisik &amp; batch saat tiba</div>
    </div>
    <div class="sp-card p-5">
        <div class="text-xs text-gray-500 font-medium">Hutang distributor</div>
        <div class="text-2xl font-bold text-[#1F2937] mt-1.5">{{ Format::rupiah($totalHutang) }}</div>
        <div class="text-xs text-gray-500 mt-1">Jatuh tempo terdekat: {{ $jatuhTempoTerdekat ? Format::tanggal($jatuhTempoTerdekat) : '—' }}</div>
    </div>
    <div class="sp-card p-5">
        <div class="text-xs text-gray-500 font-medium">Faktur diterima</div>
        <div class="text-2xl font-bold text-[#1F2937] mt-1.5">{{ $diterimaCount }} faktur</div>
        <div class="text-xs text-emerald-600 font-medium mt-1">Stok batch telah diperbarui</div>
    </div>
</div>

{{-- Table Card --}}
<div class="sp-card overflow-hidden">
    <div class="p-5 border-b border-[#E5E7EB]">
        <div class="flex flex-wrap items-center gap-6 border-b border-gray-100 pb-3 mb-4 text-sm">
            <a href="{{ route('pembelian.index', ['tab' => 'semua']) }}" class="pb-2 -mb-3.5 border-b-2 {{ $tab === 'semua' ? 'border-[#0D9488] text-[#0D9488] font-semibold' : 'border-transparent text-gray-500 hover:text-gray-800' }}">Semua pembelian</a>
            <a href="{{ route('pembelian.index', ['tab' => 'menunggu']) }}" class="pb-2 -mb-3.5 border-b-2 {{ $tab === 'menunggu' ? 'border-[#0D9488] text-[#0D9488] font-semibold' : 'border-transparent text-gray-500 hover:text-gray-800' }}">Menunggu penerimaan ({{ $menungguCount }})</a>
            <a href="{{ route('pembelian.index', ['tab' => 'diterima']) }}" class="pb-2 -mb-3.5 border-b-2 {{ $tab === 'diterima' ? 'border-[#0D9488] text-[#0D9488] font-semibold' : 'border-transparent text-gray-500 hover:text-gray-800' }}">Diterima ({{ $diterimaCount }})</a>
        </div>

        <form method="GET" class="flex flex-wrap items-center gap-2.5">
            <input type="hidden" name="tab" value="{{ $tab }}">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari no. faktur / PO / distributor..." class="sp-input max-w-xs">
            <select name="distributor" class="sp-input max-w-xs">
                <option value="">Semua distributor</option>
                @foreach($distributors as $d)
                    <option value="{{ $d->id_distributor }}" @selected($distributorId === $d->id_distributor)>{{ $d->nama_distributor }}</option>
                @endforeach
            </select>
            <button type="submit" class="sp-btn-secondary">Filter</button>
            <a href="{{ route('pembelian.export') }}" class="sp-btn-secondary ml-auto">Ekspor CSV</a>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-[#F9FAFB] text-left text-xs font-semibold text-gray-500 border-b border-[#E5E7EB]">
                    <th class="px-5 py-3">No. faktur / tanggal</th>
                    <th class="px-5 py-3">Distributor</th>
                    <th class="px-5 py-3 text-right">Total Tagihan (inc. PPN)</th>
                    <th class="px-5 py-3">Penerimaan</th>
                    <th class="px-5 py-3">Pembayaran</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($pembelians as $p)
                <tr class="hover:bg-gray-50/70">
                    <td class="px-5 py-3.5">
                        <div class="font-semibold text-[#1F2937]">{{ $p->no_faktur }}</div>
                        <div class="text-xs text-gray-500">{{ Format::tanggal($p->tanggal_faktur) }} @if($p->no_po) · {{ $p->no_po }} @endif</div>
                    </td>
                    <td class="px-5 py-3.5 text-gray-700">{{ $p->distributor?->nama_distributor }}</td>
                    <td class="px-5 py-3.5 text-right font-semibold text-[#1F2937]">{{ Format::rupiah($p->total_harga) }}</td>
                    <td class="px-5 py-3.5">
                        <span class="px-2.5 py-0.5 rounded-md text-xs font-semibold {{ $p->status_penerimaan === 'Diterima' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-100 text-amber-800' }}">
                            {{ $p->status_penerimaan }}
                        </span>
                    </td>
                    <td class="px-5 py-3.5">
                        <span class="px-2.5 py-0.5 rounded-md text-xs font-semibold {{ $p->status_bayar === 'Lunas' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-100 text-amber-800' }}">
                            {{ $p->status_bayar === 'Hutang' ? 'Belum lunas' : $p->status_bayar }}
                        </span>
                    </td>
                    <td class="px-5 py-3.5 text-right">
                        <a href="{{ route('pembelian.show', $p->id_pembelian) }}" class="text-xs font-semibold text-[#0D9488] hover:underline">
                            {{ $p->status_penerimaan !== 'Diterima' ? 'Terima / Detail' : 'Detail' }}
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-5 py-8 text-center text-gray-500">Belum ada faktur pembelian.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-5 py-3 border-t border-[#E5E7EB]">{{ $pembelians->links() }}</div>
</div>

<div class="mt-4 px-4 py-3 rounded-xl bg-[#ECFDF5] border border-teal-200 text-xs text-[#123B3A]">
    <strong>Stok bertambah setelah penerimaan dikonfirmasi.</strong> Faktur yang disimpan sebagai draf/menunggu belum mengubah persediaan. Pastikan jumlah box, nomor batch, dan tanggal kedaluwarsa sesuai faktur fisik distributor sebelum mengonfirmasi penerimaan.
</div>
@endsection
