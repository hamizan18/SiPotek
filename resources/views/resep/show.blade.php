@extends('layouts.app')

@section('title', 'Estimasi Resep '.$resep->no_resep)
@section('breadcrumb', 'Cek harga resep / '.$resep->no_resep)

@section('content')
@php use App\Support\Format; @endphp

<div class="mb-6 flex items-center justify-between gap-3">
    <div>
        <h1 class="text-[26px] font-semibold text-[#1F2937]">Estimasi harga resep {{ $resep->no_resep }}</h1>
        <p class="text-sm text-gray-500 mt-0.5">{{ Format::tanggalWaktu($resep->tanggal) }} · Status: <strong>{{ $resep->status }}</strong></p>
    </div>
    <a href="{{ route('resep.index') }}" class="sp-btn-secondary">← Kembali</a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
    <div class="lg:col-span-8 sp-card p-6">
        <div class="grid grid-cols-3 gap-4 text-xs pb-4 mb-4 border-b border-gray-100">
            <div><span class="text-gray-500 block">Pasien</span><strong class="text-sm">{{ $resep->nama_pasien ?: '—' }}</strong></div>
            <div><span class="text-gray-500 block">Dokter</span><strong class="text-sm">{{ $resep->nama_dokter ?: '—' }}</strong></div>
            <div><span class="text-gray-500 block">Apoteker pemeriksa</span><strong class="text-sm">{{ $resep->apoteker_pemeriksa ?: '—' }}</strong></div>
        </div>

        <table class="w-full text-sm">
            <thead>
                <tr class="bg-[#F9FAFB] text-left text-xs text-gray-500 border-b border-gray-200">
                    <th class="px-3 py-2.5">Obat / Golongan</th>
                    <th class="px-3 py-2.5 text-right">Jumlah</th>
                    <th class="px-3 py-2.5 text-right">Harga satuan</th>
                    <th class="px-3 py-2.5 text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($resep->details as $d)
                <tr>
                    <td class="px-3 py-3 font-semibold">{{ $d->obat?->nama_obat }} <span class="text-xs font-normal text-gray-500">· {{ $d->obat?->golongan }}</span></td>
                    <td class="px-3 py-3 text-right">{{ $d->jumlah }} {{ strtolower($d->obat?->satuan_kecil ?? '') }}</td>
                    <td class="px-3 py-3 text-right">{{ Format::rupiah($d->harga_satuan) }}</td>
                    <td class="px-3 py-3 text-right font-semibold">{{ Format::rupiah($d->subtotal) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="lg:col-span-4 sp-card p-6 flex flex-col justify-between">
        <div>
            <h2 class="text-[17px] font-semibold text-[#1F2937] mb-3">Ringkasan estimasi</h2>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between text-gray-600"><span>Subtotal obat</span><span>{{ Format::rupiah((float)$resep->total_harga + (float)$resep->diskon) }}</span></div>
                <div class="flex justify-between text-gray-600"><span>Diskon</span><span>− {{ Format::rupiah($resep->diskon) }}</span></div>
                <div class="pt-3 border-t border-gray-200">
                    <div class="text-xs text-gray-500">Estimasi total</div>
                    <div class="text-3xl font-bold text-[#123B3A] mt-1">{{ Format::rupiah($resep->total_harga) }}</div>
                </div>
            </div>
        </div>

        <div class="mt-6 space-y-2">
            <a href="{{ route('penjualan.index', ['resep' => $resep->id_resep]) }}" class="sp-btn-primary w-full">Lanjut ke kasir →</a>
            <button type="button" onclick="window.print()" class="sp-btn-secondary w-full no-print">Cetak estimasi</button>
        </div>
    </div>
</div>
@endsection
