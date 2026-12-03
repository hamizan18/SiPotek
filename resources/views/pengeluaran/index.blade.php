@extends('layouts.app')

@section('title', 'Pengeluaran Operasional')
@section('breadcrumb', 'Pengeluaran operasional')

@section('content')
@php use App\Support\Format; @endphp

<div class="mb-6">
    <h1 class="text-[26px] font-semibold text-[#1F2937]">Pengeluaran operasional</h1>
    <p class="text-sm text-gray-500 mt-0.5">Catat biaya administrasi, listrik/air, ATK, dan operasional harian apotek untuk perhitungan Laporan Rugi/Laba.</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
    <div class="lg:col-span-4 sp-card p-5 self-start">
        <h2 class="text-[17px] font-semibold text-[#1F2937] mb-4">Catat pengeluaran baru</h2>
        <form method="POST" action="{{ route('pengeluaran.store') }}" class="space-y-3.5">
            @csrf
            <div>
                <label class="sp-label" for="tanggal">Tanggal *</label>
                <input id="tanggal" name="tanggal" type="date" required value="{{ old('tanggal', now()->format('Y-m-d')) }}" class="sp-input">
            </div>
            <div>
                <label class="sp-label" for="keterangan">Keterangan biaya *</label>
                <input id="keterangan" name="keterangan" type="text" required placeholder="Contoh: Biaya administrasi & listrik" class="sp-input">
            </div>
            <div>
                <label class="sp-label" for="jumlah">Jumlah (Rp) *</label>
                <input id="jumlah" name="jumlah" type="number" min="1" step="100" required placeholder="150000" class="sp-input">
            </div>
            <button type="submit" class="sp-btn-primary w-full">Simpan pengeluaran</button>
        </form>
    </div>

    <div class="lg:col-span-8 sp-card overflow-hidden">
        <div class="p-5 border-b border-[#E5E7EB] flex flex-wrap items-end justify-between gap-3">
            <div>
                <div class="text-xs text-gray-500">Total pengeluaran periode</div>
                <div class="text-2xl font-bold text-[#123B3A]">{{ Format::rupiah($totalPeriode) }}</div>
            </div>
            <form method="GET" class="flex items-end gap-2">
                <div><label class="sp-label">Dari</label><input type="date" name="dari" value="{{ $dari }}" class="sp-input h-9 text-xs"></div>
                <div><label class="sp-label">Sampai</label><input type="date" name="sampai" value="{{ $sampai }}" class="sp-input h-9 text-xs"></div>
                <button type="submit" class="sp-btn-secondary h-9 text-xs">Filter</button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-[#F9FAFB] text-left text-xs font-semibold text-gray-500 border-b border-[#E5E7EB]">
                        <th class="px-5 py-3">Tanggal</th>
                        <th class="px-4 py-3">Keterangan</th>
                        <th class="px-4 py-3">Petugas</th>
                        <th class="px-4 py-3 text-right">Jumlah</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($pengeluarans as $p)
                    <tr>
                        <td class="px-5 py-3 text-xs text-gray-600">{{ Format::tanggal($p->tanggal) }}</td>
                        <td class="px-4 py-3 font-medium text-[#1F2937]">{{ $p->keterangan }}</td>
                        <td class="px-4 py-3 text-xs text-gray-600">{{ $p->user?->nama }}</td>
                        <td class="px-4 py-3 text-right font-semibold">{{ Format::rupiah($p->jumlah) }}</td>
                        <td class="px-5 py-3 text-right">
                            <form method="POST" action="{{ route('pengeluaran.destroy', $p->id_pengeluaran) }}" onsubmit="return confirm('Hapus catatan pengeluaran ini?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-red-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="px-5 py-8 text-center text-gray-500">Belum ada catatan pengeluaran pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-3 border-t border-[#E5E7EB]">{{ $pengeluarans->links() }}</div>
    </div>
</div>
@endsection
