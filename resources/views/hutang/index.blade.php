@extends('layouts.app')

@section('title', 'Hutang Distributor')
@section('breadcrumb', 'Hutang distributor')

@section('content')
@php use App\Support\Format; @endphp

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <div>
        <h1 class="text-[26px] font-semibold text-[#1F2937]">Hutang distributor</h1>
        <p class="text-sm text-gray-500 mt-0.5">Pantau faktur kredit, tanggal jatuh tempo, pembayaran sebagian/penuh, dan sisa hutang per distributor.</p>
    </div>
    <a href="{{ route('hutang.export') }}" class="sp-btn-secondary">Ekspor hutang CSV</a>
</div>

{{-- Summary KPI --}}
<div class="sp-stagger grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="sp-card sp-card-hover p-5">
        <div class="text-xs text-gray-500 font-medium">Total hutang belum lunas</div>
        <div class="text-2xl font-bold text-[#1F2937] mt-1.5">{{ Format::rupiah($totalHutang) }}</div>
        <div class="text-xs text-gray-500 mt-1">{{ $jumlahFakturBelumLunas }} faktur belum lunas</div>
    </div>
    <div class="sp-card p-5">
        <div class="text-xs text-gray-500 font-medium">Lewat jatuh tempo</div>
        <div class="text-2xl font-bold text-[#B45309] mt-1.5">{{ Format::rupiah($totalLewatJatuhTempo) }}</div>
        <div class="text-xs text-amber-700 mt-1">{{ $jumlahLewatJatuhTempo }} faktur terlambat bayar</div>
    </div>
    <div class="sp-card p-5">
        <div class="text-xs text-gray-500 font-medium">Jatuh tempo berikutnya</div>
        @if($upcoming)
            <div class="text-2xl font-bold text-[#1F2937] mt-1.5">{{ Format::tanggal($upcoming->tanggal_jatuh_tempo) }}</div>
            <div class="text-xs text-gray-500 mt-1">{{ $upcoming->distributor?->nama_distributor }} · {{ Format::rupiah($upcoming->sisa_hutang) }}</div>
        @else
            <div class="text-2xl font-bold text-emerald-700 mt-1.5">Lunas semua</div>
            <div class="text-xs text-gray-500 mt-1">Tidak ada tagihan aktif</div>
        @endif
    </div>
</div>

{{-- Tabel Hutang --}}
<div class="sp-card overflow-hidden mb-6">
    <div class="p-5 border-b border-[#E5E7EB] flex items-center justify-between">
        <h2 class="text-[17px] font-semibold text-[#1F2937]">Daftar faktur hutang</h2>
        <div class="flex gap-2 text-xs">
            <a href="{{ route('hutang.index', ['status' => 'aktif']) }}" class="px-3 py-1.5 rounded-lg font-medium {{ $statusFilter === 'aktif' ? 'bg-[#E6F7F5] text-[#0D9488]' : 'bg-gray-100 text-gray-600' }}">Belum lunas</a>
            <a href="{{ route('hutang.index', ['status' => 'lunas']) }}" class="px-3 py-1.5 rounded-lg font-medium {{ $statusFilter === 'lunas' ? 'bg-[#E6F7F5] text-[#0D9488]' : 'bg-gray-100 text-gray-600' }}">Sudah lunas</a>
            <a href="{{ route('hutang.index', ['status' => 'semua']) }}" class="px-3 py-1.5 rounded-lg font-medium {{ $statusFilter === 'semua' ? 'bg-[#E6F7F5] text-[#0D9488]' : 'bg-gray-100 text-gray-600' }}">Semua</a>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-[#F9FAFB] text-left text-xs font-semibold text-gray-500 border-b border-[#E5E7EB]">
                    <th class="px-5 py-3">Faktur / Distributor</th>
                    <th class="px-5 py-3">Tanggal faktur</th>
                    <th class="px-5 py-3">Jatuh tempo</th>
                    <th class="px-5 py-3 text-right">Total hutang</th>
                    <th class="px-5 py-3 text-right">Sudah dibayar</th>
                    <th class="px-5 py-3 text-right">Sisa hutang</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($hutangs as $h)
                <tr class="hover:bg-gray-50/70 {{ $selectedHutang && $selectedHutang->id_hutang === $h->id_hutang ? 'bg-[#F0FDFA]' : '' }}">
                    <td class="px-5 py-3.5">
                        <div class="font-semibold text-[#1F2937]">{{ $h->pembelian?->no_faktur }} · {{ $h->distributor?->nama_distributor }}</div>
                        <div class="text-xs text-gray-500">{{ $h->id_hutang }}</div>
                    </td>
                    <td class="px-5 py-3.5 text-xs text-gray-600">{{ Format::tanggal($h->pembelian?->tanggal_faktur) }}</td>
                    <td class="px-5 py-3.5 text-xs {{ $h->isTerlambat() ? 'text-red-600 font-semibold' : 'text-gray-600' }}">
                        {{ Format::tanggal($h->tanggal_jatuh_tempo) }}
                        @if($h->isTerlambat())
                            <div class="text-[11px]">Terlambat {{ $h->hari_terlambat }} hari</div>
                        @endif
                    </td>
                    <td class="px-5 py-3.5 text-right text-xs">{{ Format::rupiah($h->total_hutang) }}</td>
                    <td class="px-5 py-3.5 text-right text-xs text-emerald-700">{{ Format::rupiah($h->total_dibayar) }}</td>
                    <td class="px-5 py-3.5 text-right font-semibold text-[#1F2937]">{{ Format::rupiah($h->sisa_hutang) }}</td>
                    <td class="px-5 py-3.5">
                        @if($h->status === 'Lunas')
                            <span class="px-2 py-0.5 rounded-md text-xs font-semibold bg-emerald-50 text-emerald-700">Lunas</span>
                        @elseif($h->isTerlambat())
                            <span class="px-2 py-0.5 rounded-md text-xs font-semibold bg-red-50 text-red-700">Terlambat</span>
                        @elseif($h->status === 'Dibayar Sebagian')
                            <span class="px-2 py-0.5 rounded-md text-xs font-semibold bg-teal-50 text-teal-700">Dibayar sebagian</span>
                        @else
                            <span class="px-2 py-0.5 rounded-md text-xs font-semibold bg-amber-50 text-amber-800">Belum lunas</span>
                        @endif
                    </td>
                    <td class="px-5 py-3.5 text-right">
                        @if($h->status !== 'Lunas')
                            <a href="{{ route('hutang.index', ['status' => $statusFilter, 'pilih' => $h->id_hutang]) }}#formBayar" class="text-xs font-semibold text-[#0D9488] hover:underline">Bayar</a>
                        @else
                            <a href="{{ route('pembelian.show', $h->id_pembelian) }}" class="text-xs text-gray-500 hover:underline">Faktur</a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="px-5 py-8 text-center text-gray-500">Tidak ada data hutang pada filter ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Panel Catat Pembayaran --}}
@if($selectedHutang)
<div id="formBayar" class="sp-card p-6">
    <div class="mb-4">
        <h2 class="text-[17px] font-semibold text-[#1F2937]">Catat pembayaran · {{ $selectedHutang->pembelian?->no_faktur }}</h2>
        <p class="text-xs text-gray-500 mt-0.5">
            {{ $selectedHutang->distributor?->nama_distributor }} · Total {{ Format::rupiah($selectedHutang->total_hutang) }} · Dibayar {{ Format::rupiah($selectedHutang->total_dibayar) }} · Sisa {{ Format::rupiah($selectedHutang->sisa_hutang) }}
        </p>
    </div>

    <form method="POST" action="{{ route('hutang.bayar', $selectedHutang->id_hutang) }}" class="space-y-4">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label class="sp-label" for="tanggal_bayar">Tanggal pembayaran *</label>
                <input id="tanggal_bayar" name="tanggal_bayar" type="date" required value="{{ old('tanggal_bayar', now()->format('Y-m-d')) }}" class="sp-input">
            </div>
            <div>
                <label class="sp-label" for="metode_pembayaran">Metode pembayaran *</label>
                <select id="metode_pembayaran" name="metode_pembayaran" class="sp-input">
                    <option value="Transfer · BSI">Transfer · BSI</option>
                    <option value="Transfer · Bank Mandiri">Transfer · Bank Mandiri</option>
                    <option value="Transfer · BCA">Transfer · BCA</option>
                    <option value="Tunai">Tunai</option>
                </select>
            </div>
            <div>
                <label class="sp-label" for="jumlah_bayar">Jumlah bayar (Rp) *</label>
                <input id="jumlah_bayar" name="jumlah_bayar" type="number" step="1" min="1" max="{{ (float) $selectedHutang->sisa_hutang }}" required value="{{ old('jumlah_bayar', (float) $selectedHutang->sisa_hutang) }}" class="sp-input">
            </div>
            <div>
                <label class="sp-label" for="referensi_bank">Referensi bank / bukti</label>
                <input id="referensi_bank" name="referensi_bank" type="text" value="{{ old('referensi_bank', 'BSI-'.now()->format('dmy').'-'.rand(10,99)) }}" placeholder="BSI-281026-054" class="sp-input">
            </div>
        </div>

        <div class="p-4 rounded-xl bg-[#F5F7FA] border border-[#E5E7EB]">
            <div id="sisaPreview" class="text-base font-bold text-[#123B3A]">Sisa setelah pembayaran: Rp0</div>
            <p class="text-xs text-gray-500 mt-0.5">Pembayaran sebagian diperbolehkan. Jumlah bayar tidak boleh melebihi sisa hutang.</p>
        </div>

        <div class="flex items-center justify-between pt-2">
            <a href="{{ route('pembelian.show', $selectedHutang->id_pembelian) }}" class="sp-btn-secondary">Lihat penerimaan</a>
            <button type="submit" class="sp-btn-primary">Konfirmasi pembayaran</button>
        </div>
    </form>

    @if($selectedHutang->pembayaran->isNotEmpty())
    <div class="mt-6 pt-5 border-t border-gray-100">
        <div class="text-xs font-semibold text-gray-700 mb-2">Riwayat pembayaran faktur ini</div>
        <div class="space-y-1.5 text-xs">
            @foreach($selectedHutang->pembayaran as $pb)
            <div class="flex items-center justify-between py-1.5 px-3 rounded-lg bg-gray-50">
                <div>
                    <span class="font-semibold text-[#123B3A]">{{ $pb->id_pembayaran }}</span> · {{ Format::tanggalWaktu($pb->tanggal_bayar) }} · {{ $pb->metode_pembayaran }} ({{ $pb->referensi_bank ?: '—' }}) · Petugas: {{ $pb->user?->nama }}
                </div>
                <div class="flex items-center gap-3">
                    <span class="font-bold text-emerald-700">{{ Format::rupiah($pb->jumlah_bayar) }}</span>
                    <a href="{{ route('hutang.bukti', $pb->id_pembayaran) }}" class="text-[#0D9488] font-semibold hover:underline">Bukti</a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>

@push('scripts')
<script>
(function () {
    const sisaAwal = {{ (float) $selectedHutang->sisa_hutang }};
    const input = document.getElementById('jumlah_bayar');
    const out = document.getElementById('sisaPreview');
    function update() {
        const bayar = parseFloat(input.value) || 0;
        const sisa = Math.max(0, Math.round(sisaAwal - bayar));
        out.textContent = 'Sisa setelah pembayaran: Rp' + sisa.toLocaleString('id-ID') + (sisa === 0 ? ' (Lunas)' : '');
    }
    input.addEventListener('input', update);
    update();
})();
</script>
@endpush
@endif

<p class="text-[11px] text-gray-400 mt-4">Hanya Admin yang dapat mencatat pembayaran hutang. Setiap pembayaran tersimpan dalam jejak audit beserta nama petugas dan waktu transaksi.</p>
@endsection
