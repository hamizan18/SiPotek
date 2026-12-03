@extends('layouts.app')

@section('title', 'Riwayat Penjualan')
@section('breadcrumb', 'Penjualan / Riwayat')

@section('content')
@php use App\Support\Format; @endphp

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <div>
        <h1 class="text-[26px] font-semibold text-[#1F2937]">Riwayat penjualan</h1>
        <p class="text-sm text-gray-500 mt-0.5">Daftar transaksi penjualan yang tersimpan beserta akses cetak ulang nota.</p>
    </div>
    <a href="{{ route('penjualan.index') }}" class="sp-btn-primary">+ Transaksi baru</a>
</div>

<div class="sp-card overflow-hidden">
    <div class="p-5 border-b border-[#E5E7EB]">
        <form method="GET" class="grid grid-cols-1 sm:grid-cols-5 gap-2.5">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari no. transaksi / pasien / resep..." class="sp-input sm:col-span-2">
            <select name="jenis" class="sp-input">
                <option value="">Semua jenis</option>
                <option value="Umum" @selected($jenis === 'Umum')>Umum</option>
                <option value="Resep" @selected($jenis === 'Resep')>Resep</option>
            </select>
            <input type="date" name="dari" value="{{ $dari }}" class="sp-input">
            <div class="flex gap-2">
                <input type="date" name="sampai" value="{{ $sampai }}" class="sp-input">
                <button type="submit" class="sp-btn-secondary shrink-0">Filter</button>
            </div>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-[#F9FAFB] text-left text-xs font-semibold text-gray-500 border-b border-[#E5E7EB]">
                    <th class="px-5 py-3">No. transaksi</th>
                    <th class="px-5 py-3">Tanggal &amp; Waktu</th>
                    <th class="px-5 py-3">Jenis / Resep</th>
                    <th class="px-5 py-3">Kasir</th>
                    <th class="px-5 py-3">Metode</th>
                    <th class="px-5 py-3 text-right">Total</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($penjualans as $p)
                <tr class="hover:bg-gray-50/70">
                    <td class="px-5 py-3.5 font-semibold text-[#123B3A]">{{ $p->id_penjualan }}</td>
                    <td class="px-5 py-3.5 text-xs text-gray-600">{{ Format::tanggalWaktu($p->tanggal_transaksi) }}</td>
                    <td class="px-5 py-3.5 text-xs">
                        <span class="px-2 py-0.5 rounded font-semibold {{ $p->jenis_penjualan === 'Resep' ? 'bg-teal-50 text-teal-700' : 'bg-gray-100 text-gray-700' }}">{{ $p->jenis_penjualan }}</span>
                        @if($p->no_resep) <span class="text-gray-500 ml-1">{{ $p->no_resep }}</span> @endif
                    </td>
                    <td class="px-5 py-3.5 text-xs text-gray-700">{{ $p->user?->nama }}</td>
                    <td class="px-5 py-3.5 text-xs text-gray-600">{{ $p->metode_bayar }}</td>
                    <td class="px-5 py-3.5 text-right font-semibold">{{ Format::rupiah($p->total_harga) }}</td>
                    <td class="px-5 py-3.5 text-right">
                        <a href="{{ route('penjualan.show', $p->id_penjualan) }}" class="text-xs font-semibold text-[#0D9488] hover:underline">Nota / Detail</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-5 py-8 text-center text-gray-500">Belum ada riwayat penjualan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-5 py-3 border-t border-[#E5E7EB]">{{ $penjualans->links() }}</div>
</div>
@endsection
