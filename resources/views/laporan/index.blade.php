@extends('layouts.app')

@section('title', 'Pusat Laporan')
@section('breadcrumb', 'Pusat laporan')

@section('content')
@php
    $role = auth()->user()->role;
    $cards = [
        ['01 / Penjualan', 'Transaksi umum & resep, metode bayar, diskon, HPP, dan omzet bersih.', route('laporan.penjualan'), 'Buka penjualan', ['Admin', 'Apoteker', 'Kasir']],
        ['02 / Pembelian', 'Penerimaan distributor, faktur, nilai pembelian, PPN, dan status pembayaran.', route('laporan.pembelian'), 'Buka pembelian', ['Admin', 'Apoteker']],
        ['03 / Persediaan & Kedaluwarsa', 'Stok per batch, nilai persediaan, batas min/maks, dan obat kedaluwarsa.', route('laporan.persediaan'), 'Buka persediaan', ['Admin', 'Apoteker']],
        ['04 / Hutang Distributor', 'Sisa faktur, umur hutang, jatuh tempo, dan riwayat pembayaran distributor.', route('laporan.hutang'), 'Buka hutang', ['Admin']],
        ['05 / Stok Opname', 'Hasil hitung fisik, selisih, tindak lanjut (retur/musnah/penyesuaian), dan koreksi nilai.', route('laporan.opname'), 'Buka opname', ['Admin', 'Apoteker']],
        ['06 / Obat Terlaris', 'Peringkat volume penjualan terbanyak berdasarkan periode terpilih.', route('laporan.terlaris'), 'Buka obat terlaris', ['Admin', 'Apoteker']],
        ['07 / Obat Laba Terbesar', 'Kontribusi laba kotor tertinggi berdasarkan HPP batch yang terjual.', route('laporan.laba_terbesar'), 'Buka laba obat', ['Admin', 'Apoteker']],
        ['08 / Rugi / Laba', 'Penjualan bersih dikurangi HPP, biaya operasional, dan kerugian obat kedaluwarsa.', route('laporan.rugi_laba'), 'Buka rugi laba', ['Admin']],
        ['09 / Zakat', 'Perhitungan zakat dari Laba Bersih maupun simulasi Aset Lancar Bersih sesuai pengaturan.', route('laporan.rugi_laba', ['dasar_zakat' => 'Aset Lancar Bersih']), 'Buka zakat', ['Admin']],
        ['10 / Obat Narkotika & Psikotropika', 'Laporan bulanan pengeluaran obat golongan Narkotika & Psikotropika sesuai ketentuan Dinkes.', route('laporan.narkotika'), 'Buka narkotika', ['Admin', 'Apoteker']],
    ];
@endphp

<div class="mb-6">
    <h1 class="text-[26px] font-semibold text-[#1F2937]">Pusat laporan</h1>
    <p class="text-sm text-gray-500 mt-0.5">Laporan operasional, analitik obat, keuangan rugi/laba, zakat, dan pelaporan khusus · Akses disesuaikan dengan peran ({{ $role }}).</p>
    <div class="text-xs text-gray-500 mt-2 font-medium">Periode aktif: {{ now()->locale('id')->translatedFormat('F Y') }} · Cabang: Apotek Mandiri Lhokseumawe</div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
    @foreach($cards as [$judul, $desk, $url, $btn, $allowed])
        @if(in_array($role, $allowed, true))
        <div class="sp-card p-5 flex flex-col justify-between hover:border-[#0D9488] transition">
            <div>
                <h2 class="text-base font-bold text-[#1F2937]">{{ $judul }}</h2>
                <p class="text-xs text-gray-500 mt-1.5 leading-relaxed">{{ $desk }}</p>
            </div>
            <div class="mt-5">
                <a href="{{ $url }}" class="sp-btn-secondary h-9 text-xs">{{ $btn }}</a>
            </div>
        </div>
        @endif
    @endforeach
</div>
@endsection
