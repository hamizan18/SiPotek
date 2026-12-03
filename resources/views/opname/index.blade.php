@extends('layouts.app')

@section('title', 'Stok Opname')
@section('breadcrumb', 'Stok opname')

@section('content')
@php use App\Support\Format; @endphp

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <div>
        <h1 class="text-[26px] font-semibold text-[#1F2937]">Stok opname</h1>
        <p class="text-sm text-gray-500 mt-0.5">Cocokkan stok fisik dengan stok sistem per batch, deteksi obat kedaluwarsa, dan catat tindak lanjut (Retur / Musnah / Penyesuaian).</p>
    </div>
    <a href="{{ route('opname.create') }}" class="sp-btn-primary">+ Buat sesi stok opname</a>
</div>

<div class="sp-card overflow-hidden">
    <div class="px-5 py-4 border-b border-[#E5E7EB]">
        <h2 class="text-[17px] font-semibold text-[#1F2937]">Riwayat sesi stok opname</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-[#F9FAFB] text-left text-xs font-semibold text-gray-500 border-b border-[#E5E7EB]">
                    <th class="px-5 py-3">ID Opname</th>
                    <th class="px-5 py-3">Tanggal</th>
                    <th class="px-5 py-3">Petugas</th>
                    <th class="px-5 py-3">Keterangan</th>
                    <th class="px-5 py-3 text-center">Batch Dihitung</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($riwayat as $op)
                <tr class="hover:bg-gray-50/70">
                    <td class="px-5 py-3.5 font-semibold text-[#123B3A]">{{ $op->id_opname }}</td>
                    <td class="px-5 py-3.5 text-xs text-gray-600">{{ Format::tanggalWaktu($op->tanggal) }}</td>
                    <td class="px-5 py-3.5 text-xs">{{ $op->user?->nama }}</td>
                    <td class="px-5 py-3.5 text-xs text-gray-700">{{ $op->keterangan }}</td>
                    <td class="px-5 py-3.5 text-center text-xs font-semibold">{{ $op->details->count() }} batch</td>
                    <td class="px-5 py-3.5">
                        <span class="px-2.5 py-0.5 rounded-md text-xs font-semibold {{ $op->status === 'Disetujui' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-100 text-amber-800' }}">
                            {{ $op->status }}
                        </span>
                    </td>
                    <td class="px-5 py-3.5 text-right">
                        <a href="{{ route('opname.show', $op->id_opname) }}" class="text-xs font-semibold text-[#0D9488] hover:underline">
                            {{ $op->status === 'Disetujui' ? 'Lihat hasil' : 'Periksa / Setujui' }}
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-5 py-8 text-center text-gray-500">Belum ada sesi stok opname.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-5 py-3 border-t border-[#E5E7EB]">{{ $riwayat->links() }}</div>
</div>
@endsection
