@extends('layouts.app')

@section('title', 'Kategori & Golongan Obat')
@section('breadcrumb', 'Kategori & Golongan')

@section('content')
@php use App\Support\Format; @endphp

<div class="mb-6">
    <h1 class="text-[26px] font-semibold text-[#1F2937]">Kategori &amp; Golongan Obat</h1>
    <p class="text-sm text-gray-500 mt-0.5">Atur klasifikasi obat dan ketentuan pelayanan berdasarkan 5 golongan baku apotek.</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
    {{-- Daftar Kategori --}}
    <div class="lg:col-span-7 space-y-4">
        <div class="sp-card overflow-hidden">
            <div class="p-5 border-b border-[#E5E7EB]">
                <div class="flex items-center justify-between mb-3">
                    <div>
                        <h2 class="text-[17px] font-semibold text-[#1F2937]">Kategori obat</h2>
                        <p class="text-xs text-gray-500">{{ $kategoris->count() }} kategori · Pengelompokan berdasarkan fungsi terapi</p>
                    </div>
                </div>
                <form method="GET" class="flex gap-2">
                    <input type="text" name="q" value="{{ $search }}" placeholder="Cari kategori..." class="sp-input">
                    <button type="submit" class="sp-btn-secondary">Cari</button>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-[#F9FAFB] text-left text-xs font-semibold text-gray-500 border-b border-[#E5E7EB]">
                            <th class="px-5 py-3">Nama kategori</th>
                            <th class="px-5 py-3">Jumlah obat</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($kategoris as $k)
                        <tr class="hover:bg-gray-50/70">
                            <td class="px-5 py-3.5">
                                <div class="font-semibold text-[#1F2937]">{{ $k->nama_kategori }}</div>
                                @if($k->deskripsi)
                                    <div class="text-xs text-gray-500">{{ $k->deskripsi }}</div>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-xs text-gray-600 font-medium">{{ $k->obat_count }} obat</td>
                            <td class="px-5 py-3.5 text-right space-x-2 whitespace-nowrap">
                                <button type="button" onclick="editKategori('{{ $k->id_kategori }}', '{{ addslashes($k->nama_kategori) }}', '{{ addslashes($k->deskripsi ?? '') }}')" class="text-xs font-semibold text-[#0D9488] hover:underline">Edit</button>
                                @if($k->obat_count === 0)
                                    <form method="POST" action="{{ route('kategori.destroy', $k->id_kategori) }}" class="inline" onsubmit="return confirm('Hapus kategori ini?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-xs font-semibold text-red-600 hover:underline">Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="p-4 rounded-xl bg-[#ECFDF5] border border-teal-200 text-xs text-[#123B3A]">
            <strong>Kategori yang digunakan tidak dapat dihapus.</strong> Pindahkan obat ke kategori lain terlebih dahulu untuk menjaga konsistensi data.
        </div>
    </div>

    {{-- Golongan Obat & Tambah/Edit Form --}}
    <div class="lg:col-span-5 space-y-5">
        <div class="sp-card p-5">
            <h2 class="text-[17px] font-semibold text-[#1F2937]">Golongan obat</h2>
            <p class="text-xs text-gray-500 mt-0.5 mb-4">5 golongan baku · Kebijakan pelayanan resep</p>

            <div class="divide-y divide-gray-100 text-xs">
                @foreach($golonganList as $gol => $aturan)
                <div class="py-2.5 flex items-center justify-between gap-3">
                    <span class="px-2.5 py-0.5 rounded-md font-semibold {{ Format::golonganBadgeClass($gol) }}">{{ $gol }}</span>
                    <span class="text-gray-600 text-right">{{ $aturan }}</span>
                </div>
                @endforeach
            </div>
            <p class="text-[11px] text-gray-400 mt-3">Golongan baku tidak dapat dihapus. Pengeluaran obat Keras, Psikotropika, dan Narkotika wajib otorisasi Apoteker.</p>
        </div>

        <div class="sp-card p-5">
            <h2 id="formKategoriTitle" class="text-[17px] font-semibold text-[#1F2937] mb-3">Tambah kategori baru</h2>
            <form id="formKategori" method="POST" action="{{ route('kategori.store') }}" class="space-y-3.5">
                @csrf
                <input type="hidden" name="_method" id="formKategoriMethod" value="POST">
                <div>
                    <label class="sp-label" for="nama_kategori">Nama kategori *</label>
                    <input id="nama_kategori" name="nama_kategori" type="text" required placeholder="Contoh: Salep & obat luar" class="sp-input">
                </div>
                <div>
                    <label class="sp-label" for="deskripsi">Deskripsi</label>
                    <input id="deskripsi" name="deskripsi" type="text" placeholder="Sediaan untuk pemakaian luar" class="sp-input">
                </div>
                <div class="flex items-center justify-between pt-1">
                    <button type="button" id="btnCancelEdit" onclick="resetKategori()" class="hidden sp-btn-secondary h-9 text-xs">Batal edit</button>
                    <button type="submit" class="sp-btn-primary ml-auto">Simpan kategori</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function editKategori(id, nama, desk) {
    document.getElementById('formKategoriTitle').textContent = 'Edit kategori';
    document.getElementById('formKategori').action = '{{ url("/kategori") }}/' + id;
    document.getElementById('formKategoriMethod').value = 'PUT';
    document.getElementById('nama_kategori').value = nama;
    document.getElementById('deskripsi').value = desk;
    document.getElementById('btnCancelEdit').classList.remove('hidden');
}
function resetKategori() {
    document.getElementById('formKategoriTitle').textContent = 'Tambah kategori baru';
    document.getElementById('formKategori').action = '{{ route("kategori.store") }}';
    document.getElementById('formKategoriMethod').value = 'POST';
    document.getElementById('nama_kategori').value = '';
    document.getElementById('deskripsi').value = '';
    document.getElementById('btnCancelEdit').classList.add('hidden');
}
</script>
@endpush
@endsection
