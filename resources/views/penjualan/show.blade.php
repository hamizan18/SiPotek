@extends('layouts.app')

@section('title', 'Penjualan Berhasil — '.$penjualan->id_penjualan)
@section('breadcrumb', 'Penjualan / '.$penjualan->id_penjualan)

@section('content')
@php use App\Support\Format; @endphp

<div class="no-print flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <div>
        <h1 class="text-[26px] font-semibold text-[#1F2937]">Penjualan berhasil</h1>
        <p class="text-sm text-gray-500 mt-0.5">Transaksi {{ $penjualan->id_penjualan }} telah tersimpan dan stok batch diperbarui otomatis secara FEFO.</p>
    </div>
    <a href="{{ route('penjualan.index') }}" class="sp-btn-primary">+ Transaksi baru</a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
    {{-- Left Summary --}}
    <div class="no-print lg:col-span-7 space-y-5">
        <div class="sp-card p-6 flex items-center justify-between gap-4">
            <div>
                <div class="text-sm font-semibold text-emerald-700">✓ Pembayaran diterima</div>
                <div class="text-xs text-gray-500 mt-0.5">Terima kasih. Transaksi telah selesai dan harga pokok tercatat untuk laporan laba.</div>
                <div class="text-3xl font-bold text-[#123B3A] mt-3">{{ Format::rupiah($penjualan->total_harga) }}</div>
            </div>
            <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold">Lunas · {{ $penjualan->metode_bayar }}</span>
        </div>

        <div class="sp-card p-6">
            <h2 class="text-[17px] font-semibold text-[#1F2937] mb-3">Rincian penjualan</h2>
            <div class="grid grid-cols-2 gap-3 text-xs pb-4 mb-4 border-b border-gray-100">
                <div>
                    <div class="text-gray-500">No. transaksi</div>
                    <div class="font-bold text-[#1F2937] mt-0.5">{{ $penjualan->id_penjualan }}</div>
                    <div class="text-gray-500 mt-0.5">{{ Format::tanggalWaktu($penjualan->tanggal_transaksi) }}</div>
                </div>
                <div>
                    <div class="text-gray-500">Pelanggan / Kasir</div>
                    <div class="font-semibold text-[#1F2937] mt-0.5">{{ $penjualan->nama_pasien ?: 'Pelanggan Umum' }} / {{ $penjualan->user?->nama }}</div>
                    @if($penjualan->no_resep)
                        <div class="text-[#0D9488] font-medium mt-0.5">Resep: {{ $penjualan->no_resep }} ({{ $penjualan->nama_dokter }})</div>
                    @endif
                </div>
            </div>

            <table class="w-full text-xs mb-4">
                <thead>
                    <tr class="bg-[#F9FAFB] text-left text-gray-500 border-b border-gray-200">
                        <th class="px-3 py-2">Obat &amp; Batch FEFO</th>
                        <th class="px-3 py-2 text-right">Jumlah</th>
                        <th class="px-3 py-2 text-right">Harga</th>
                        <th class="px-3 py-2 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($penjualan->details as $d)
                    <tr>
                        <td class="px-3 py-2.5">
                            <div class="font-semibold text-[#1F2937]">{{ $d->obat?->nama_obat }}</div>
                            <div class="text-[11px] text-gray-500">Batch {{ $d->batch?->nomor_batch }} · ED {{ Format::tanggal($d->batch?->tanggal_kedaluwarsa) }}</div>
                        </td>
                        <td class="px-3 py-2.5 text-right">{{ $d->jumlah }} {{ strtolower($d->obat?->satuan_kecil ?? '') }}</td>
                        <td class="px-3 py-2.5 text-right">{{ Format::rupiah($d->harga_satuan) }}</td>
                        <td class="px-3 py-2.5 text-right font-semibold">{{ Format::rupiah($d->subtotal) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="space-y-1.5 text-sm border-t border-gray-200 pt-3">
                <div class="flex justify-between text-gray-600"><span>Subtotal</span><span>{{ Format::rupiah($penjualan->subtotal_sebelum_diskon) }}</span></div>
                @if($penjualan->diskon > 0)
                    <div class="flex justify-between text-gray-600"><span>Diskon transaksi</span><span>− {{ Format::rupiah($penjualan->diskon) }}</span></div>
                @endif
                <div class="flex justify-between font-bold text-[#1F2937]"><span>Total pembayaran</span><span>{{ Format::rupiah($penjualan->total_harga) }}</span></div>
                <div class="flex justify-between text-gray-600"><span>Uang diterima ({{ $penjualan->metode_bayar }})</span><span>{{ Format::rupiah($penjualan->jumlah_bayar) }}</span></div>
                <div class="flex justify-between font-bold text-emerald-700"><span>Kembalian</span><span>{{ Format::rupiah($penjualan->kembalian) }}</span></div>
            </div>
        </div>

        @if($penjualan->jenis_penjualan === 'Resep')
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-900">
            <strong>✓ Resep telah diverifikasi</strong> — Diperiksa oleh <strong>{{ $penjualan->apoteker_pemeriksa ?: 'Apoteker Penanggung Jawab' }}</strong> ({{ $penjualan->no_resep }} · Dokter: {{ $penjualan->nama_dokter ?: '—' }}).
        </div>
        @endif
    </div>

    {{-- Right: Thermal Receipt Preview 80mm --}}
    <div class="lg:col-span-5">
        <div class="sp-card p-5 print-only-area">
            <div class="no-print mb-3">
                <h2 class="text-[17px] font-semibold text-[#1F2937]">Pratinjau nota</h2>
                <p class="text-xs text-gray-500">Printer termal · Lebar kertas 80 mm</p>
            </div>

            <div class="border border-gray-200 rounded-xl p-5 bg-white font-mono text-xs max-w-[340px] mx-auto">
                <div class="text-center pb-3 border-b border-dashed border-gray-300">
                    <img src="{{ asset('images/sipotek-icon.png') }}" alt="Logo SiPotek" class="w-9 h-9 mx-auto mb-1.5 object-contain">
                    <div class="text-base font-bold text-[#123B3A]">SiPotek</div>
                    <div class="text-[11px] font-semibold">Apotek Mandiri Lhokseumawe</div>
                    <div class="text-[10px] text-gray-500">Jl. Merdeka No. 18, Lhokseumawe · 0645-41280</div>
                </div>

                <div class="py-2.5 border-b border-dashed border-gray-300 space-y-1 text-[11px]">
                    <div class="flex justify-between"><span>Nota</span><span class="font-semibold">{{ $penjualan->id_penjualan }}</span></div>
                    <div class="flex justify-between"><span>Tanggal</span><span>{{ $penjualan->tanggal_transaksi->format('d/m/Y H.i') }}</span></div>
                    <div class="flex justify-between"><span>Kasir</span><span>{{ $penjualan->user?->nama }}</span></div>
                    <div class="flex justify-between"><span>Jenis</span><span>{{ $penjualan->jenis_penjualan }}</span></div>
                </div>

                <div class="py-2.5 border-b border-dashed border-gray-300 space-y-2 text-[11px]">
                    @foreach($penjualan->details as $d)
                    <div>
                        <div class="font-semibold">{{ $d->obat?->nama_obat }}</div>
                        <div class="flex justify-between text-gray-600">
                            <span>{{ $d->jumlah }} × {{ Format::rupiah($d->harga_satuan) }}</span>
                            <span class="font-semibold text-gray-900">{{ Format::rupiah($d->subtotal) }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="py-2.5 border-b border-dashed border-gray-300 space-y-1 text-[11px]">
                    <div class="flex justify-between"><span>Subtotal</span><span>{{ Format::rupiah($penjualan->subtotal_sebelum_diskon) }}</span></div>
                    <div class="flex justify-between"><span>Diskon</span><span>{{ Format::rupiah($penjualan->diskon) }}</span></div>
                    <div class="flex justify-between text-sm font-bold pt-1"><span>TOTAL</span><span>{{ Format::rupiah($penjualan->total_harga) }}</span></div>
                    <div class="flex justify-between"><span>{{ $penjualan->metode_bayar }}</span><span>{{ Format::rupiah($penjualan->jumlah_bayar) }}</span></div>
                    <div class="flex justify-between"><span>Kembali</span><span>{{ Format::rupiah($penjualan->kembalian) }}</span></div>
                </div>

                <div class="pt-3 text-center text-[10px] text-gray-500">
                    <div class="font-semibold text-gray-800">Terima kasih atas kepercayaan Anda.</div>
                    <div>Semoga lekas sehat.</div>
                    <div>Simpan nota sebagai bukti pembayaran.</div>
                </div>
            </div>

            <div class="no-print mt-4 flex items-center justify-center gap-2.5">
                <button type="button" onclick="window.print()" class="sp-btn-primary">Cetak nota / PDF</button>
                <a href="{{ route('penjualan.riwayat') }}" class="sp-btn-secondary">Riwayat</a>
            </div>
        </div>
    </div>
</div>
@endsection
