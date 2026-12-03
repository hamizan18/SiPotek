@extends('layouts.app')

@section('title', 'Persediaan & Mutasi Stok')
@section('breadcrumb', 'Persediaan')

@section('content')
@php use App\Support\Format; @endphp

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <div>
        <h1 class="text-[26px] font-semibold text-[#1F2937]">Persediaan &amp; Mutasi Stok</h1>
        <p class="text-sm text-gray-500 mt-0.5">Pantau pergerakan stok, kelayakan batch, obat menipis, dan kebutuhan pengadaan.</p>
    </div>
    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('persediaan.pemantauan') }}" class="sp-btn-secondary">Pemantauan batch &amp; batas stok</a>
        <a href="{{ route('persediaan.export') }}" class="sp-btn-secondary">Ekspor stok CSV</a>
        <a href="{{ route('opname.create') }}" class="sp-btn-primary">Mulai stok opname</a>
    </div>
</div>

{{-- Summary Cards --}}
<div class="sp-stagger grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
    <div class="sp-card sp-card-hover p-5">
        <div class="text-xs text-gray-500 font-medium">Nilai persediaan aktif</div>
        <div class="text-2xl font-bold text-[#1F2937] mt-1.5">{{ Format::rupiah($nilaiPersediaanAktif) }}</div>
        <div class="text-xs text-gray-500 mt-1">{{ $totalJenisObat }} jenis obat · Harga beli</div>
    </div>
    <div class="sp-card p-5">
        <div class="text-xs text-gray-500 font-medium">Stok menipis</div>
        <div class="text-2xl font-bold text-[#1F2937] mt-1.5">{{ $stokMenipis->count() }} obat</div>
        <div class="text-xs text-amber-600 font-medium mt-1">Di bawah batas minimum</div>
    </div>
    <div class="sp-card p-5">
        <div class="text-xs text-gray-500 font-medium">Segera kedaluwarsa</div>
        <div class="text-2xl font-bold text-[#1F2937] mt-1.5">{{ $segeraEd->count() }} batch</div>
        <div class="text-xs text-amber-600 font-medium mt-1">≤ 90 hari · Prioritaskan FEFO</div>
    </div>
    <div class="sp-card p-5">
        <div class="text-xs text-gray-500 font-medium">Kedaluwarsa</div>
        <div class="text-2xl font-bold text-red-600 mt-1.5">{{ $kedaluwarsa->count() }} batch</div>
        <div class="text-xs text-red-600 font-medium mt-1">Diblokir · Pisahkan dari rak jual</div>
    </div>
</div>

{{-- Main Tabs Card --}}
<div class="sp-card overflow-hidden mb-6">
    <div class="p-5 border-b border-[#E5E7EB]">
        <div class="flex flex-wrap items-center gap-6 border-b border-gray-100 pb-3 mb-4 text-sm">
            <a href="{{ route('persediaan.index', ['tab' => 'mutasi']) }}" class="pb-2 -mb-3.5 border-b-2 {{ $tab === 'mutasi' ? 'border-[#0D9488] text-[#0D9488] font-semibold' : 'border-transparent text-gray-500' }}">Mutasi stok</a>
            <a href="{{ route('persediaan.index', ['tab' => 'menipis']) }}" class="pb-2 -mb-3.5 border-b-2 {{ $tab === 'menipis' ? 'border-[#0D9488] text-[#0D9488] font-semibold' : 'border-transparent text-gray-500' }}">Stok menipis ({{ $stokMenipis->count() }})</a>
            <a href="{{ route('persediaan.index', ['tab' => 'segera_ed']) }}" class="pb-2 -mb-3.5 border-b-2 {{ $tab === 'segera_ed' ? 'border-[#0D9488] text-[#0D9488] font-semibold' : 'border-transparent text-gray-500' }}">Segera kedaluwarsa ({{ $segeraEd->count() }})</a>
            <a href="{{ route('persediaan.index', ['tab' => 'kedaluwarsa']) }}" class="pb-2 -mb-3.5 border-b-2 {{ $tab === 'kedaluwarsa' ? 'border-[#0D9488] text-[#0D9488] font-semibold' : 'border-transparent text-gray-500' }}">Kedaluwarsa ({{ $kedaluwarsa->count() }})</a>
        </div>

        @if($tab === 'mutasi')
        <form method="GET" class="flex flex-wrap gap-2.5">
            <input type="hidden" name="tab" value="mutasi">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama obat, referensi faktur/TRX..." class="sp-input max-w-xs">
            <select name="jenis" class="sp-input max-w-[180px]">
                <option value="">Semua jenis</option>
                @foreach(['Masuk', 'Keluar', 'Koreksi', 'Retur', 'Musnah'] as $j)
                    <option value="{{ $j }}" @selected($jenis === $j)>{{ $j }}</option>
                @endforeach
            </select>
            <button type="submit" class="sp-btn-secondary">Filter</button>
        </form>
        @endif
    </div>

    <div class="overflow-x-auto">
        @if($tab === 'mutasi')
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-[#F9FAFB] text-left text-xs font-semibold text-gray-500 border-b border-[#E5E7EB]">
                    <th class="px-5 py-3">Waktu / Referensi</th>
                    <th class="px-5 py-3">Obat / Batch</th>
                    <th class="px-5 py-3">Jenis</th>
                    <th class="px-5 py-3 text-right">Jumlah</th>
                    <th class="px-5 py-3 text-right">Stok akhir</th>
                    <th class="px-5 py-3">Petugas</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($mutasi as $m)
                <tr class="hover:bg-gray-50/70">
                    <td class="px-5 py-3 text-xs">
                        <div class="font-semibold text-[#1F2937]">{{ Format::tanggalWaktu($m->tanggal) }}</div>
                        <div class="text-gray-500">{{ $m->referensi ?: $m->id_riwayat }}</div>
                    </td>
                    <td class="px-5 py-3 text-xs">
                        <div class="font-semibold text-[#1F2937]">{{ $m->obat?->nama_obat }}</div>
                        <div class="text-gray-500">{{ $m->keterangan }}</div>
                    </td>
                    <td class="px-5 py-3">
                        <span class="px-2 py-0.5 rounded text-xs font-semibold {{ $m->jenis === 'Masuk' ? 'bg-emerald-50 text-emerald-700' : ($m->jenis === 'Keluar' ? 'bg-gray-100 text-gray-700' : 'bg-amber-50 text-amber-800') }}">{{ $m->jenis }}</span>
                    </td>
                    <td class="px-5 py-3 text-right font-semibold {{ $m->jumlah >= 0 ? 'text-emerald-700' : 'text-red-600' }}">
                        {{ $m->jumlah > 0 ? '+'.$m->jumlah : $m->jumlah }} {{ strtolower($m->obat?->satuan_kecil ?? '') }}
                    </td>
                    <td class="px-5 py-3 text-right text-xs font-medium text-gray-700">{{ $m->stok_akhir ?? $m->obat?->stok }} {{ strtolower($m->obat?->satuan_kecil ?? '') }}</td>
                    <td class="px-5 py-3 text-xs text-gray-700">{{ $m->user?->nama }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-5 py-8 text-center text-gray-500">Belum ada riwayat mutasi stok.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-5 py-3 border-t border-[#E5E7EB]">{{ $mutasi->links() }}</div>

        @elseif($tab === 'menipis')
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-[#F9FAFB] text-left text-xs font-semibold text-gray-500 border-b border-[#E5E7EB]">
                    <th class="px-5 py-3">Obat</th>
                    <th class="px-5 py-3">Kategori</th>
                    <th class="px-5 py-3 text-right">Stok Saat Ini</th>
                    <th class="px-5 py-3 text-right">Minimum / Maksimal</th>
                    <th class="px-5 py-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($stokMenipis as $o)
                <tr>
                    <td class="px-5 py-3 font-semibold">{{ $o->nama_obat }} <span class="text-xs font-normal text-gray-500">· {{ $o->id_obat }}</span></td>
                    <td class="px-5 py-3 text-xs text-gray-600">{{ $o->kategori?->nama_kategori }}</td>
                    <td class="px-5 py-3 text-right font-bold text-amber-700">{{ $o->stok }} {{ strtolower($o->satuan_kecil) }}</td>
                    <td class="px-5 py-3 text-right text-xs text-gray-600">{{ $o->minimum_stok }} / {{ $o->maksimum_stok }}</td>
                    <td class="px-5 py-3"><span class="px-2 py-0.5 rounded bg-amber-100 text-amber-800 text-xs font-semibold">Menipis · Pesan ulang</span></td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-5 py-8 text-center text-gray-500">Semua obat berada di atas batas minimum.</td></tr>
                @endforelse
            </tbody>
        </table>

        @else
        @php $list = $tab === 'segera_ed' ? $segeraEd : $kedaluwarsa; @endphp
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-[#F9FAFB] text-left text-xs font-semibold text-gray-500 border-b border-[#E5E7EB]">
                    <th class="px-5 py-3">Obat / Batch</th>
                    <th class="px-5 py-3">Tanggal Kedaluwarsa</th>
                    <th class="px-5 py-3 text-right">Stok Batch</th>
                    <th class="px-5 py-3">Status &amp; Tindak Lanjut</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($list as $b)
                <tr>
                    <td class="px-5 py-3">
                        <div class="font-semibold">{{ $b->obat?->nama_obat }}</div>
                        <div class="text-xs text-gray-500">Batch {{ $b->nomor_batch }}</div>
                    </td>
                    <td class="px-5 py-3 text-xs font-semibold">{{ Format::tanggal($b->tanggal_kedaluwarsa) }}</td>
                    <td class="px-5 py-3 text-right font-semibold">{{ $b->stok_batch }} {{ strtolower($b->obat?->satuan_kecil ?? '') }}</td>
                    <td class="px-5 py-3">
                        @if($b->isExpired())
                            <span class="px-2 py-0.5 rounded bg-red-100 text-red-700 text-xs font-semibold">Diblokir · Karantina / Retur / Musnah via Opname</span>
                        @else
                            <span class="px-2 py-0.5 rounded bg-amber-100 text-amber-800 text-xs font-semibold">{{ $b->sisa_hari }} hari lagi · Prioritaskan FEFO</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-5 py-8 text-center text-gray-500">Tidak ada batch pada kategori ini.</td></tr>
                @endforelse
            </tbody>
        </table>
        @endif
    </div>
</div>
@endsection
