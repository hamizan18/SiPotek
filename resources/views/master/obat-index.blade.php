@extends('layouts.app')

@section('title', 'Data Obat')
@section('breadcrumb', 'Data Obat')

@section('content')
@php use App\Support\Format; @endphp

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <div>
        <h1 class="text-[26px] font-semibold text-[#1F2937]">Data Obat</h1>
        <p class="text-sm text-gray-500 mt-0.5">Kelola informasi obat, isi per box, persentase keuntungan, batas stok min/maks, dan harga jual otomatis (PPN {{ $pengaturan->ppn_persen }}%).</p>
    </div>
    <div class="flex items-center gap-2.5">
        <a href="{{ route('obat.export') }}" class="sp-btn-secondary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m7 10 5 5 5-5"/><path d="M12 15V3"/></svg>
            <span>Ekspor CSV</span>
        </a>
        <a href="{{ route('obat.create') }}" class="sp-btn-primary">
            <span>+ Tambah obat</span>
        </a>
    </div>
</div>

<div class="sp-card overflow-hidden">
    <div class="p-5 border-b border-[#E5E7EB]">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="text-[17px] font-semibold text-[#1F2937]">Daftar obat</h2>
                <p class="text-xs text-gray-500 mt-0.5">Stok yang ditampilkan adalah stok layak jual (tidak termasuk batch kedaluwarsa).</p>
            </div>
            <span class="px-2.5 py-1 rounded-md bg-gray-100 text-xs font-medium text-gray-700">{{ $totalObat }} obat terdaftar</span>
        </div>

        <form method="GET" action="{{ route('obat.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-2.5">
            <div class="md:col-span-4 relative">
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama, kode, atau merek obat..." class="sp-input">
            </div>
            <div class="md:col-span-3">
                <select name="kategori" class="sp-input">
                    <option value="">Semua kategori</option>
                    @foreach($kategoris as $k)
                        <option value="{{ $k->id_kategori }}" @selected($kategoriId === $k->id_kategori)>{{ $k->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <select name="golongan" class="sp-input">
                    <option value="">Semua golongan</option>
                    @foreach($golonganList as $g)
                        <option value="{{ $g }}" @selected($golongan === $g)>{{ $g }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <select name="status" class="sp-input">
                    <option value="">Semua status</option>
                    <option value="Aktif" @selected($status === 'Aktif')>Aktif</option>
                    <option value="Nonaktif" @selected($status === 'Nonaktif')>Nonaktif</option>
                    <option value="Menipis" @selected($status === 'Menipis')>Stok Menipis</option>
                    <option value="Berlebih" @selected($status === 'Berlebih')>Stok Berlebih</option>
                </select>
            </div>
            <div class="md:col-span-1 flex gap-1.5">
                <button type="submit" class="sp-btn-primary w-full">Cari</button>
            </div>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-[#F9FAFB] text-left text-xs font-semibold text-gray-500 border-b border-[#E5E7EB]">
                    <th class="px-4 py-3">Nama obat / kode</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Golongan</th>
                    <th class="px-4 py-3">Satuan &amp; Isi/Box</th>
                    <th class="px-4 py-3 text-right">Stok (Min / Maks)</th>
                    <th class="px-4 py-3 text-right">Harga Beli &amp; Margin</th>
                    <th class="px-4 py-3 text-right">Harga Jual</th>
                    <th class="px-4 py-3">ED Terdekat</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($obats as $o)
                @php
                    $ed = $o->kedaluwarsa_terdekat;
                    $nearEd = $ed && $ed->lte(now()->addDays(90));
                @endphp
                <tr class="hover:bg-gray-50/70 transition">
                    <td class="px-4 py-3.5">
                        <div class="font-semibold text-[#1F2937]">{{ $o->nama_obat }}</div>
                        <div class="text-xs text-gray-500">{{ $o->id_obat }} · {{ $o->merek ?: 'Generik' }} @if($o->status === 'Nonaktif') <span class="text-red-600 font-medium">· Nonaktif</span> @endif</div>
                    </td>
                    <td class="px-4 py-3.5 text-gray-700 text-xs">{{ $o->kategori?->nama_kategori }}</td>
                    <td class="px-4 py-3.5">
                        <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold {{ Format::golonganBadgeClass($o->golongan) }}">{{ $o->golongan }}</span>
                    </td>
                    <td class="px-4 py-3.5 text-xs text-gray-700">
                        <div class="font-medium">{{ $o->satuan_kecil }}</div>
                        <div class="text-gray-500">1 {{ $o->satuan_besar }} = {{ $o->isi_per_box }} {{ strtolower($o->satuan_kecil) }}</div>
                    </td>
                    <td class="px-4 py-3.5 text-right">
                        <span class="inline-block px-2 py-0.5 rounded-md text-xs font-bold {{ $o->isStokMenipis() ? 'bg-amber-100 text-amber-800' : ($o->isStokBerlebih() ? 'bg-teal-100 text-teal-800' : 'text-[#1F2937]') }}">
                            {{ $o->stok }}
                        </span>
                        <div class="text-[11px] text-gray-400">Min {{ $o->minimum_stok }} · Maks {{ $o->maksimum_stok }}</div>
                    </td>
                    <td class="px-4 py-3.5 text-right text-xs">
                        <div class="text-gray-700">{{ Format::rupiah($o->harga_beli) }}</div>
                        <div class="text-[#0D9488] font-medium">+{{ (float) $o->persen_untung }}%</div>
                    </td>
                    <td class="px-4 py-3.5 text-right font-semibold text-[#1F2937]">{{ Format::rupiah($o->harga_jual) }}</td>
                    <td class="px-4 py-3.5 text-xs">
                        @if($ed)
                            <span class="{{ $nearEd ? 'px-2 py-0.5 rounded bg-amber-100 text-amber-800 font-semibold' : 'text-gray-600' }}">{{ Format::tanggal($ed) }}</span>
                        @else
                            <span class="text-red-600 font-medium">Tidak ada batch aktif</span>
                        @endif
                    </td>
                    <td class="px-4 py-3.5 text-right">
                        <a href="{{ route('obat.edit', $o->id_obat) }}" class="text-xs font-semibold text-[#0D9488] hover:underline">Edit</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="px-5 py-10 text-center">
                        <div class="text-sm font-semibold text-gray-700">Obat tidak ditemukan</div>
                        <div class="text-xs text-gray-500 mt-1">Coba kata kunci lain atau hapus filter pencarian.</div>
                        <a href="{{ route('obat.index') }}" class="sp-btn-secondary mt-3">Reset filter</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="px-5 py-3.5 border-t border-[#E5E7EB]">
        {{ $obats->links() }}
    </div>
</div>

<div class="mt-4 px-4 py-3 rounded-xl bg-[#ECFDF5] border border-teal-200 text-xs text-[#123B3A]">
    <div class="font-semibold">Pengeluaran obat berdasarkan FEFO &amp; Rumus Harga Otomatis</div>
    <p class="text-gray-600 mt-0.5">Sistem memprioritaskan batch dengan tanggal kedaluwarsa terdekat (FEFO). Harga jual otomatis dihitung dari: <strong>Harga Beli per Satuan + PPN ({{ $pengaturan->ppn_persen }}%) + Persentase Keuntungan</strong>. Obat Keras, Psikotropika, dan Narkotika wajib validasi resep Apoteker.</p>
</div>
@endsection
