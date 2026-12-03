@extends('layouts.app')

@section('title', 'Laporan Penjualan')
@section('breadcrumb', 'Laporan / Penjualan')

@section('content')
@php use App\Support\Format; @endphp

<div class="no-print flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <div>
        <h1 class="text-[26px] font-semibold text-[#1F2937]">Laporan Penjualan</h1>
        <p class="text-sm text-gray-500 mt-0.5">Tinjau kinerja transaksi penjualan, HPP batch terjual, dan laba kotor per periode.</p>
    </div>
    <div class="flex items-center gap-2">
        <a href="{{ route('laporan.index') }}" class="sp-btn-secondary">← Pusat laporan</a>
        <button type="button" onclick="window.print()" class="sp-btn-secondary">Cetak / PDF</button>
        <a href="{{ route('laporan.penjualan', array_merge(request()->query(), ['export' => 'csv'])) }}" class="sp-btn-primary">Ekspor CSV</a>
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
        @if(!auth()->user()->isKasir())
        <div>
            <label class="sp-label">Kasir</label>
            <select name="kasir" class="sp-input">
                <option value="">Semua kasir</option>
                @foreach($kasirs as $k)
                    <option value="{{ $k->id_user }}" @selected($kasirId === $k->id_user)>{{ $k->nama }}</option>
                @endforeach
            </select>
        </div>
        @endif
        <div>
            <label class="sp-label">Metode</label>
            <select name="metode" class="sp-input">
                <option value="">Semua metode</option>
                @foreach(['Tunai', 'QRIS', 'Debit'] as $m)
                    <option value="{{ $m }}" @selected($metode === $m)>{{ $m }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="sp-btn-primary">Terapkan filter</button>
    </form>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
    <div class="sp-card p-5">
        <div class="text-xs text-gray-500">Penjualan bersih</div>
        <div class="text-2xl font-bold text-[#1F2937] mt-1">{{ Format::rupiah($penjualanBersih) }}</div>
        <div class="text-xs text-gray-500 mt-1">Setelah diskon transaksi</div>
    </div>
    <div class="sp-card p-5">
        <div class="text-xs text-gray-500">Jumlah transaksi</div>
        <div class="text-2xl font-bold text-[#1F2937] mt-1">{{ $jumlahTransaksi }}</div>
        <div class="text-xs text-gray-500 mt-1">Seluruh transaksi selesai</div>
    </div>
    <div class="sp-card p-5">
        <div class="text-xs text-gray-500">Harga pokok penjualan (HPP)</div>
        <div class="text-2xl font-bold text-[#1F2937] mt-1">{{ Format::rupiah($hpp) }}</div>
        <div class="text-xs text-gray-500 mt-1">Berdasarkan harga beli + PPN batch</div>
    </div>
    <div class="sp-card p-5">
        <div class="text-xs text-gray-500">Laba kotor</div>
        <div class="text-2xl font-bold text-[#0D9488] mt-1">{{ Format::rupiah($labaKotor) }}</div>
        <div class="text-xs text-emerald-700 font-medium mt-1">Margin kotor {{ $marginKotor }}%</div>
    </div>
</div>

<div class="sp-card overflow-hidden">
    <div class="px-5 py-4 border-b border-[#E5E7EB] flex items-center justify-between">
        <div>
            <h2 class="text-[17px] font-semibold text-[#1F2937]">Rincian penjualan</h2>
            <p class="text-xs text-gray-500">Periode {{ Format::tanggal($dari) }} – {{ Format::tanggal($sampai) }}</p>
        </div>
        <div class="text-xs text-gray-600">
            Tunai <strong>{{ Format::rupiah($distribusi['Tunai']) }}</strong> · QRIS <strong>{{ Format::rupiah($distribusi['QRIS']) }}</strong> · Debit <strong>{{ Format::rupiah($distribusi['Debit']) }}</strong>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-[#F9FAFB] text-left text-xs font-semibold text-gray-500 border-b border-[#E5E7EB]">
                    <th class="px-5 py-3">No. transaksi</th>
                    <th class="px-4 py-3">Waktu</th>
                    <th class="px-4 py-3">Jenis</th>
                    <th class="px-4 py-3">Kasir</th>
                    <th class="px-4 py-3">Metode</th>
                    <th class="px-4 py-3 text-right">Diskon</th>
                    <th class="px-5 py-3 text-right">Total bersih</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($penjualans as $p)
                <tr>
                    <td class="px-5 py-3 font-semibold text-[#123B3A]"><a href="{{ route('penjualan.show', $p->id_penjualan) }}" class="hover:underline">{{ $p->id_penjualan }}</a></td>
                    <td class="px-4 py-3 text-xs text-gray-600">{{ Format::tanggalWaktu($p->tanggal_transaksi) }}</td>
                    <td class="px-4 py-3 text-xs">{{ $p->jenis_penjualan }}</td>
                    <td class="px-4 py-3 text-xs">{{ $p->user?->nama }}</td>
                    <td class="px-4 py-3 text-xs">{{ $p->metode_bayar }}</td>
                    <td class="px-4 py-3 text-right text-xs">{{ Format::rupiah($p->diskon) }}</td>
                    <td class="px-5 py-3 text-right font-semibold">{{ Format::rupiah($p->total_harga) }}</td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-5 py-8 text-center text-gray-500">Tidak ada transaksi pada periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-5 py-3.5 bg-[#ECFDF5] border-t border-teal-200 flex justify-between text-sm font-bold text-[#123B3A]">
        <span>Total seluruh periode · {{ $jumlahTransaksi }} transaksi</span>
        <span>{{ Format::rupiah($penjualanBersih) }}</span>
    </div>
    <div class="px-5 py-3 border-t border-[#E5E7EB] no-print">{{ $penjualans->links() }}</div>
</div>
@endsection
