@extends('layouts.app')

@section('title', 'Dashboard Operasional')
@section('breadcrumb', 'Dashboard')

@section('content')
@php use App\Support\Format; @endphp

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <div>
        <h1 class="text-[26px] font-semibold text-[#1F2937] leading-tight">Dashboard operasional</h1>
        <p class="text-sm text-gray-500 mt-1">Selamat datang, {{ auth()->user()->nama }}. Berikut ringkasan operasional Apotek Mandiri Lhokseumawe hari ini.</p>
    </div>
    <div class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg bg-white border border-[#E5E7EB] text-xs font-medium text-gray-700 self-start shadow-2xs">
        <svg class="w-4 h-4 text-[#0D9488]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
        <span>Hari ini, {{ now()->locale('id')->translatedFormat('d M Y') }}</span>
    </div>
</div>

{{-- KPI Cards with Stagger + CountUp + Hover Lift --}}
<div class="sp-stagger grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
    <div class="sp-card sp-card-hover p-5">
        <div class="flex items-center justify-between text-xs text-gray-500 font-medium">
            <span>Penjualan hari ini</span>
            <span class="w-7 h-7 rounded-lg bg-[#E6F7F5] text-[#0D9488] flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M16 12h.01"/></svg>
            </span>
        </div>
        <div class="text-2xl font-bold text-[#1F2937] mt-2" data-countup="{{ round($penjualanHariIni) }}" data-prefix="Rp">{{ Format::rupiah($penjualanHariIni) }}</div>
        <div class="text-xs mt-1.5 {{ $deltaHariIni >= 0 ? 'text-emerald-600' : 'text-red-600' }} font-medium">
            {{ $deltaHariIni >= 0 ? '↑' : '↓' }} {{ abs($deltaHariIni) }}% dibanding kemarin
        </div>
    </div>

    <div class="sp-card sp-card-hover p-5">
        <div class="flex items-center justify-between text-xs text-gray-500 font-medium">
            <span>Transaksi hari ini</span>
            <span class="w-7 h-7 rounded-lg bg-[#E6F7F5] text-[#0D9488] flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6"/></svg>
            </span>
        </div>
        <div class="text-2xl font-bold text-[#1F2937] mt-2" data-countup="{{ $transaksiHariIni }}">{{ $transaksiHariIni }}</div>
        <div class="text-xs text-gray-500 mt-1.5">Rata-rata {{ Format::rupiah($rataTransaksi) }} / transaksi</div>
    </div>

    <div class="sp-card sp-card-hover p-5">
        <div class="flex items-center justify-between text-xs text-gray-500 font-medium">
            <span>Obat stok menipis</span>
            <span class="w-7 h-7 rounded-lg bg-amber-50 text-amber-500 flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="m7.5 4.27 9 5.15M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/></svg>
            </span>
        </div>
        <div class="text-2xl font-bold text-[#1F2937] mt-2" data-countup="{{ $obatStokMenipis }}" data-suffix=" obat">{{ $obatStokMenipis }} obat</div>
        <div class="text-xs text-amber-600 font-medium mt-1.5">Perlu pengadaan ulang</div>
    </div>

    <div class="sp-card sp-card-hover p-5">
        <div class="flex items-center justify-between text-xs text-gray-500 font-medium">
            <span>Mendekati kedaluwarsa</span>
            <span class="w-7 h-7 rounded-lg bg-amber-50 text-amber-500 flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
            </span>
        </div>
        <div class="text-2xl font-bold text-[#1F2937] mt-2" data-countup="{{ $segeraKedaluwarsa }}" data-suffix=" batch">{{ $segeraKedaluwarsa }} batch</div>
        <div class="text-xs text-amber-600 font-medium mt-1.5">Dalam 90 hari ke depan</div>
    </div>
</div>

{{-- Chart & Needs Attention --}}
<div class="grid grid-cols-1 lg:grid-cols-12 gap-5 mb-6">
    {{-- Tren Penjualan --}}
    <div class="lg:col-span-8 sp-card p-5">
        <div class="flex items-start justify-between mb-4">
            <div>
                <h2 class="text-[17px] font-semibold text-[#1F2937]">Tren penjualan</h2>
                <p class="text-xs text-gray-500 mt-0.5">{{ now()->subDays(6)->locale('id')->translatedFormat('d M') }} – {{ now()->locale('id')->translatedFormat('d M Y') }} · Dalam rupiah</p>
            </div>
            <span class="px-2.5 py-1 rounded-md bg-[#E6F7F5] text-[#0D9488] text-xs font-medium">7 hari terakhir</span>
        </div>

        <div class="text-2xl font-bold text-[#1F2937] mb-5" data-countup="{{ round($total7Hari) }}" data-prefix="Rp">{{ Format::rupiah($total7Hari) }}</div>

        <div class="h-48 flex items-end justify-between gap-3 pt-6 border-b border-gray-100 pb-2">
            @foreach($tren7Hari as $idx => $bar)
                @php
                    $pct = $maxHarian > 0 ? max(10, round(($bar['total'] / $maxHarian) * 100)) : 10;
                @endphp
                <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end group relative">
                    {{-- Hover Floating Tooltip --}}
                    <div class="pointer-events-none opacity-0 group-hover:opacity-100 -translate-y-1 group-hover:-translate-y-2 transition-all duration-200 absolute -top-2 z-10 px-2.5 py-1 rounded-lg bg-[#123B3A] text-white text-[11px] font-semibold whitespace-nowrap shadow-md">
                        {{ Format::rupiah($bar['total']) }}
                    </div>
                    <div class="text-[10px] font-medium text-gray-400 group-hover:text-[#0D9488] transition">
                        {{ $bar['total'] > 0 ? number_format($bar['total'] / 1000, 0, ',', '.').'rb' : '0' }}
                    </div>
                    <div class="sp-bar-animate w-full max-w-[54px] rounded-t-lg transition-all duration-200 cursor-pointer {{ $bar['is_today'] ? 'bg-[#0D9488] group-hover:bg-[#0F766E]' : 'bg-[#B2DFDB] group-hover:bg-[#0D9488]/80' }}"
                         style="height: {{ $bar['total'] > 0 ? $pct : 6 }}%; animation-delay: {{ $idx * 65 }}ms"></div>
                </div>
            @endforeach
        </div>
        <div class="flex items-center justify-between gap-3 mt-2 text-[11px] text-gray-500">
            @foreach($tren7Hari as $bar)
                <div class="flex-1 text-center {{ $bar['is_today'] ? 'font-semibold text-[#123B3A]' : '' }}">{{ $bar['label'] }}</div>
            @endforeach
        </div>
    </div>

    {{-- Perlu Perhatian --}}
    <div class="lg:col-span-4 sp-card p-5 flex flex-col justify-between">
        <div>
            <h2 class="text-[17px] font-semibold text-[#1F2937]">Perlu perhatian</h2>
            <p class="text-xs text-gray-500 mt-0.5 mb-4">Prioritaskan tindak lanjut hari ini</p>

            <div class="space-y-2.5">
                <a href="{{ in_array(auth()->user()->role, ['Admin', 'Apoteker']) ? route('persediaan.pemantauan') : route('penjualan.index') }}" class="group flex items-center justify-between p-3 rounded-xl border border-gray-100 hover:border-amber-200 hover:bg-amber-50/50 hover:translate-x-0.5 transition-all duration-200">
                    <div class="flex items-center gap-3">
                        <span class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center text-xs font-bold">!</span>
                        <div>
                            <div class="text-xs font-semibold text-[#1F2937]">Stok menipis</div>
                            <div class="text-[11px] text-gray-500">{{ $obatStokMenipis }} obat di bawah batas minimum</div>
                        </div>
                    </div>
                    <span class="text-gray-400 text-xs group-hover:translate-x-1 transition-transform">›</span>
                </a>

                <a href="{{ in_array(auth()->user()->role, ['Admin', 'Apoteker']) ? route('persediaan.pemantauan') : route('penjualan.index') }}" class="group flex items-center justify-between p-3 rounded-xl border border-gray-100 hover:border-amber-200 hover:bg-amber-50/50 hover:translate-x-0.5 transition-all duration-200">
                    <div class="flex items-center gap-3">
                        <span class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center text-xs font-bold">ED</span>
                        <div>
                            <div class="text-xs font-semibold text-[#1F2937]">Segera kedaluwarsa</div>
                            <div class="text-[11px] text-gray-500">{{ $segeraKedaluwarsa }} batch dalam ≤ 90 hari</div>
                        </div>
                    </div>
                    <span class="text-gray-400 text-xs group-hover:translate-x-1 transition-transform">›</span>
                </a>

                <a href="{{ in_array(auth()->user()->role, ['Admin', 'Apoteker']) ? route('persediaan.pemantauan') : route('penjualan.index') }}" class="group flex items-center justify-between p-3 rounded-xl border border-gray-100 hover:border-red-200 hover:bg-red-50/50 hover:translate-x-0.5 transition-all duration-200">
                    <div class="flex items-center gap-3">
                        <span class="w-8 h-8 rounded-lg bg-red-50 text-red-600 flex items-center justify-center text-xs font-bold">×</span>
                        <div>
                            <div class="text-xs font-semibold text-[#1F2937]">Batch kedaluwarsa</div>
                            <div class="text-[11px] text-gray-500">{{ $batchKedaluwarsa }} batch diblokir dari penjualan</div>
                        </div>
                    </div>
                    <span class="text-gray-400 text-xs group-hover:translate-x-1 transition-transform">›</span>
                </a>

                @if(auth()->user()->isAdmin())
                <a href="{{ route('hutang.index') }}" class="group flex items-center justify-between p-3 rounded-xl border border-gray-100 hover:border-red-200 hover:bg-red-50/50 hover:translate-x-0.5 transition-all duration-200">
                    <div class="flex items-center gap-3">
                        <span class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center text-xs font-bold">Rp</span>
                        <div>
                            <div class="text-xs font-semibold text-[#1F2937]">Hutang jatuh tempo</div>
                            <div class="text-[11px] text-gray-500">{{ $hutangJatuhTempo }} faktur terlambat bayar</div>
                        </div>
                    </div>
                    <span class="text-gray-400 text-xs group-hover:translate-x-1 transition-transform">›</span>
                </a>
                @endif
            </div>
        </div>

        @if(in_array(auth()->user()->role, ['Admin', 'Apoteker']))
        <div class="pt-4 mt-4 border-t border-gray-100">
            <a href="{{ route('persediaan.pemantauan') }}" class="text-xs font-semibold text-[#0D9488] hover:underline">Tinjau persediaan &amp; batas stok →</a>
        </div>
        @endif
    </div>
</div>

{{-- Transaksi Terbaru --}}
<div class="sp-card overflow-hidden">
    <div class="px-5 py-4 flex items-center justify-between border-b border-[#E5E7EB]">
        <div>
            <h2 class="text-[17px] font-semibold text-[#1F2937]">Transaksi terbaru</h2>
            <p class="text-xs text-gray-500 mt-0.5">Aktivitas penjualan terkini di kasir apotek</p>
        </div>
        <a href="{{ route('penjualan.riwayat') }}" class="text-xs font-semibold text-[#0D9488] hover:underline">Lihat semua transaksi →</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-[#F9FAFB] text-left text-xs font-semibold text-gray-500 border-b border-[#E5E7EB]">
                    <th class="px-5 py-3">No. transaksi</th>
                    <th class="px-5 py-3">Waktu</th>
                    <th class="px-5 py-3">Jenis</th>
                    <th class="px-5 py-3">Kasir</th>
                    <th class="px-5 py-3">Metode</th>
                    <th class="px-5 py-3 text-right">Total</th>
                    <th class="px-5 py-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($transaksiTerbaru as $trx)
                <tr class="hover:bg-[#F0FDFA]/60 transition">
                    <td class="px-5 py-3.5 font-semibold text-[#123B3A]">
                        <a href="{{ route('penjualan.show', $trx->id_penjualan) }}" class="hover:text-[#0D9488] hover:underline">{{ $trx->id_penjualan }}</a>
                    </td>
                    <td class="px-5 py-3.5 text-gray-600">{{ $trx->tanggal_transaksi->format('d/m H.i') }}</td>
                    <td class="px-5 py-3.5">
                        <span class="px-2 py-0.5 rounded-md text-xs font-medium {{ $trx->jenis_penjualan === 'Resep' ? 'bg-teal-50 text-teal-700' : 'bg-gray-100 text-gray-700' }}">{{ $trx->jenis_penjualan }}</span>
                    </td>
                    <td class="px-5 py-3.5 text-gray-700">{{ $trx->user?->nama ?? '—' }}</td>
                    <td class="px-5 py-3.5 text-gray-600">{{ $trx->metode_bayar }}</td>
                    <td class="px-5 py-3.5 text-right font-semibold text-[#1F2937]">{{ Format::rupiah($trx->total_harga) }}</td>
                    <td class="px-5 py-3.5">
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">{{ $trx->status }}</span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-5 py-8 text-center text-gray-500 text-sm">Belum ada transaksi penjualan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
