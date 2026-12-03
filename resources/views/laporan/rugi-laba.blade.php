@extends('layouts.app')

@section('title', 'Laporan Rugi / Laba & Zakat')
@section('breadcrumb', 'Laporan rugi laba & zakat')

@section('content')
@php use App\Support\Format; @endphp

<div class="no-print flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <div>
        <h1 class="text-[26px] font-semibold text-[#1F2937]">Laporan rugi / laba &amp; zakat</h1>
        <p class="text-sm text-gray-500 mt-0.5">Periode {{ Format::tanggal($dari) }} – {{ Format::tanggal($sampai) }} · Persentase zakat aktif: {{ $persenZakat }}% (Dasar aktif: {{ $modeZakat }}).</p>
    </div>
    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('laporan.index') }}" class="sp-btn-secondary">← Pusat laporan</a>
        <a href="{{ route('pengaturan.index') }}" class="sp-btn-secondary">Pengaturan persentase</a>
        <button type="button" onclick="window.print()" class="sp-btn-primary">Cetak laporan</button>
    </div>
</div>

{{-- Filter Periode & Metode Zakat --}}
<div class="no-print sp-card p-4 mb-6">
    <form method="GET" class="flex flex-wrap items-end gap-3">
        <div>
            <label class="sp-label">Dari tanggal</label>
            <input type="date" name="dari" value="{{ $dari }}" class="sp-input">
        </div>
        <div>
            <label class="sp-label">Sampai tanggal</label>
            <input type="date" name="sampai" value="{{ $sampai }}" class="sp-input">
        </div>
        <div>
            <label class="sp-label">Dasar perhitungan zakat</label>
            <select name="dasar_zakat" class="sp-input">
                <option value="Laba Bersih" @selected($modeZakat === 'Laba Bersih')>Laba Bersih (sesuai teks bimbingan)</option>
                <option value="Aset Lancar Bersih" @selected($modeZakat === 'Aset Lancar Bersih')>Aset Lancar Bersih (simulasi zakat perdagangan)</option>
            </select>
        </div>
        <button type="submit" class="sp-btn-primary">Terapkan</button>
    </form>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-6">
    {{-- Rugi / Laba --}}
    <div class="sp-card p-6">
        <h2 class="text-[17px] font-semibold text-[#1F2937] mb-4">Rugi / laba periode</h2>
        <div class="space-y-3 text-sm">
            <div class="flex justify-between py-2 border-b border-gray-100">
                <span class="text-gray-600">Penjualan bersih</span>
                <span class="font-bold text-[#1F2937]">{{ Format::rupiah($penjualanBersih) }}</span>
            </div>
            <div class="flex justify-between py-2 border-b border-gray-100">
                <span class="text-gray-600">Harga pokok penjualan (HPP batch)</span>
                <span class="font-semibold text-gray-800">−{{ Format::rupiah($hpp) }}</span>
            </div>
            <div class="flex justify-between py-2 border-b border-gray-200 font-semibold">
                <span class="text-gray-700">Laba kotor</span>
                <span class="text-[#1F2937]">{{ Format::rupiah($labaKotor) }}</span>
            </div>
            <div class="flex justify-between py-2 border-b border-gray-100">
                <span class="text-gray-600">Biaya operasional (pengeluaran)</span>
                <span class="font-semibold text-gray-800">−{{ Format::rupiah($biayaOperasional) }}</span>
            </div>
            <div class="flex justify-between py-2 border-b border-gray-100">
                <span class="text-gray-600">Kerugian obat kedaluwarsa / musnah</span>
                <span class="font-semibold text-gray-800">−{{ Format::rupiah($kerugianMusnah) }}</span>
            </div>
            <div class="flex justify-between pt-2 text-base font-bold">
                <span class="text-[#1F2937]">Laba bersih sebelum zakat</span>
                <span class="{{ $labaBersih >= 0 ? 'text-[#0D9488]' : 'text-red-600' }}">{{ Format::rupiah($labaBersih) }}</span>
            </div>
        </div>
        <p class="text-[11px] text-gray-400 mt-4">HPP mengikuti harga beli + PPN batch terjual. Biaya operasional berasal dari modul Pengeluaran, dan kerugian kedaluwarsa dihitung dari opname bertindak lanjut Musnah.</p>
    </div>

    {{-- Perhitungan Zakat --}}
    <div class="sp-card p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-[17px] font-semibold text-[#1F2937]">
                {{ $modeZakat === 'Laba Bersih' ? 'Zakat dari Laba Bersih' : 'Zakat Perdagangan · Simulasi' }}
            </h2>
            <span class="px-2.5 py-0.5 rounded-md bg-[#E6F7F5] text-[#0D9488] text-xs font-semibold">{{ $persenZakat }}%</span>
        </div>

        @if($modeZakat === 'Laba Bersih')
            <div class="space-y-3 text-sm">
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <span class="text-gray-600">Laba bersih periode</span>
                    <span class="font-bold">{{ Format::rupiah($labaBersih) }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <span class="text-gray-600">Tarif zakat diatur pengelola</span>
                    <span class="font-semibold">{{ $persenZakat }}%</span>
                </div>
                <div class="pt-4">
                    <div class="text-xs text-gray-500">{{ $persenZakat }}% × {{ Format::rupiah(max(0, $labaBersih)) }}</div>
                    <div class="text-3xl font-bold text-[#123B3A] mt-1">{{ Format::rupiah($zakatLabaBersih) }}</div>
                </div>
                <div class="mt-4 pt-3 border-t border-gray-100 text-xs text-gray-500 flex justify-between">
                    <span>Perbandingan simulasi Aset Lancar Bersih:</span>
                    <strong class="text-gray-700">{{ Format::rupiah($zakatAsetBersih) }}</strong>
                </div>
            </div>
        @else
            <div class="space-y-2.5 text-sm">
                <div class="flex justify-between py-1.5 border-b border-gray-100">
                    <span class="text-gray-600">Persediaan layak jual (harga beli)</span>
                    <span class="font-semibold">{{ Format::rupiah($persediaanLayakJual) }}</span>
                </div>
                <div class="flex justify-between py-1.5 border-b border-gray-100">
                    <span class="text-gray-600">Kas / bank usaha</span>
                    <span class="font-semibold">{{ Format::rupiah($kasBank) }}</span>
                </div>
                <div class="flex justify-between py-1.5 border-b border-gray-100">
                    <span class="text-gray-600">Piutang tertagih</span>
                    <span class="font-semibold">{{ Format::rupiah($piutang) }}</span>
                </div>
                <div class="flex justify-between py-1.5 border-b border-gray-100">
                    <span class="text-gray-600">Hutang distributor belum lunas</span>
                    <span class="font-semibold">−{{ Format::rupiah($hutangAktif) }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-200 font-bold">
                    <span>Dasar simulasi zakat (Aset lancar bersih)</span>
                    <span>{{ Format::rupiah($asetLancarBersih) }}</span>
                </div>
                <div class="pt-3">
                    <div class="text-xs text-gray-500">{{ $persenZakat }}% × {{ Format::rupiah($asetLancarBersih) }}</div>
                    <div class="text-3xl font-bold text-[#123B3A] mt-1">{{ Format::rupiah($zakatAsetBersih) }}</div>
                </div>
                <div class="mt-3 pt-3 border-t border-gray-100 text-xs text-gray-500 flex justify-between">
                    <span>Perbandingan dari Laba Bersih periode:</span>
                    <strong class="text-gray-700">{{ Format::rupiah($zakatLabaBersih) }}</strong>
                </div>
            </div>
        @endif
    </div>
</div>

<div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-900">
    <div class="font-bold">Catatan Verifikasi Nisab &amp; Haul</div>
    <p class="mt-0.5 text-amber-800">Perhitungan ini membantu pengelola menyiapkan kewajiban zakat usaha. Nisab, haul, kas/bank, dan piutang perlu diverifikasi penanggung jawab sebelum pembayaran zakat dicatat sebagai pengeluaran.</p>
</div>
@endsection
