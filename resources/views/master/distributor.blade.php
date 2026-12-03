@extends('layouts.app')

@section('title', 'Manajemen Distributor')
@section('breadcrumb', 'Distributor')

@section('content')
@php use App\Support\Format; @endphp

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <div>
        <h1 class="text-[26px] font-semibold text-[#1F2937]">Distributor</h1>
        <p class="text-sm text-gray-500 mt-0.5">Kelola mitra distributor obat (misalnya Kimia Farma), kontak, termin kredit, dan rekening pembayaran.</p>
    </div>
    <button type="button" onclick="openDistModal()" class="sp-btn-primary">+ Tambah distributor</button>
</div>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="sp-card p-5">
        <div class="text-xs text-gray-500 font-medium">Distributor terdaftar</div>
        <div class="text-2xl font-bold text-[#1F2937] mt-1.5">{{ $totalDistributor }}</div>
    </div>
    <div class="sp-card p-5">
        <div class="text-xs text-gray-500 font-medium">Distributor aktif</div>
        <div class="text-2xl font-bold text-[#1F2937] mt-1.5">{{ $distributorAktif }}</div>
    </div>
    <div class="sp-card p-5">
        <div class="text-xs text-gray-500 font-medium">Total hutang belum lunas</div>
        <div class="text-2xl font-bold text-[#1F2937] mt-1.5">{{ Format::rupiah($totalHutangAktif) }}</div>
    </div>
</div>

<div class="sp-card overflow-hidden">
    <div class="p-5 border-b border-[#E5E7EB] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <h2 class="text-[17px] font-semibold text-[#1F2937]">Daftar distributor</h2>
        <form method="GET" class="flex items-center gap-2">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama atau kontak..." class="sp-input w-56">
            <select name="status" class="sp-input w-36">
                <option value="">Semua status</option>
                <option value="Aktif" @selected($status === 'Aktif')>Aktif</option>
                <option value="Nonaktif" @selected($status === 'Nonaktif')>Nonaktif</option>
            </select>
            <button type="submit" class="sp-btn-secondary">Filter</button>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-[#F9FAFB] text-left text-xs font-semibold text-gray-500 border-b border-[#E5E7EB]">
                    <th class="px-5 py-3">Distributor</th>
                    <th class="px-5 py-3">Kontak / Telepon</th>
                    <th class="px-5 py-3">Kota &amp; Rekening</th>
                    <th class="px-5 py-3">Termin</th>
                    <th class="px-5 py-3 text-right">Sisa Hutang</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($distributors as $d)
                <tr class="hover:bg-gray-50/70">
                    <td class="px-5 py-3.5">
                        <div class="font-semibold text-[#1F2937]">{{ $d->nama_distributor }}</div>
                        <div class="text-xs text-gray-500">{{ $d->id_distributor }} · {{ $d->email ?: '—' }}</div>
                    </td>
                    <td class="px-5 py-3.5 text-xs">
                        <div class="font-medium text-gray-800">{{ $d->kontak_person ?: '—' }}</div>
                        <div class="text-gray-500">{{ $d->no_telepon ?: '—' }}</div>
                    </td>
                    <td class="px-5 py-3.5 text-xs">
                        <div class="text-gray-800">{{ $d->kota ?: '—' }}</div>
                        <div class="text-gray-500">{{ $d->rekening_bank ?: '—' }}</div>
                    </td>
                    <td class="px-5 py-3.5 text-xs text-gray-700">{{ $d->termin_hari > 0 ? $d->termin_hari.' hari' : 'Tunai' }}</td>
                    <td class="px-5 py-3.5 text-right font-semibold {{ ($d->sisa_hutang_aktif ?? 0) > 0 ? 'text-amber-700' : 'text-gray-500' }}">
                        {{ Format::rupiah($d->sisa_hutang_aktif ?? 0) }}
                    </td>
                    <td class="px-5 py-3.5">
                        <span class="px-2 py-0.5 rounded-md text-xs font-semibold {{ $d->status === 'Aktif' ? 'bg-emerald-50 text-emerald-700' : 'bg-gray-100 text-gray-600' }}">{{ $d->status }}</span>
                    </td>
                    <td class="px-5 py-3.5 text-right space-x-2">
                        <button type="button" onclick='editDist(@json($d))' class="text-xs font-semibold text-[#0D9488] hover:underline">Edit</button>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-5 py-8 text-center text-gray-500">Belum ada distributor terdaftar.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-5 py-3 border-t border-[#E5E7EB]">{{ $distributors->links() }}</div>
</div>

{{-- Modal Tambah/Edit Distributor --}}
<div id="distModal" onclick="if(event.target===this) closeDistModal()" class="sp-modal-backdrop hidden opacity-0 fixed inset-0 z-50 bg-black/40 backdrop-blur-[2px] flex items-center justify-center p-4">
    <div class="sp-modal-panel bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl border border-[#E5E7EB]">
        <div class="flex items-center justify-between mb-4">
            <h3 id="distModalTitle" class="text-lg font-semibold text-[#1F2937]">Tambah Distributor</h3>
            <button type="button" onclick="closeDistModal()" class="text-gray-400 hover:text-gray-700 text-xl">&times;</button>
        </div>
        <form id="distForm" method="POST" action="{{ route('distributor.store') }}" class="space-y-3.5">
            @csrf
            <input type="hidden" name="_method" id="distMethod" value="POST">
            <div>
                <label class="sp-label">Nama Distributor *</label>
                <input name="nama_distributor" id="d_nama" type="text" required placeholder="PT Kimia Farma Trading" class="sp-input">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="sp-label">Penanggung Jawab / Kontak</label>
                    <input name="kontak_person" id="d_kontak" type="text" class="sp-input">
                </div>
                <div>
                    <label class="sp-label">Nomor Telepon</label>
                    <input name="no_telepon" id="d_telp" type="text" class="sp-input">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="sp-label">Email</label>
                    <input name="email" id="d_email" type="email" class="sp-input">
                </div>
                <div>
                    <label class="sp-label">Kota</label>
                    <input name="kota" id="d_kota" type="text" class="sp-input">
                </div>
            </div>
            <div>
                <label class="sp-label">Alamat Lengkap</label>
                <input name="alamat" id="d_alamat" type="text" class="sp-input">
            </div>
            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="sp-label">Termin (hari) *</label>
                    <input name="termin_hari" id="d_termin" type="number" min="0" value="30" required class="sp-input">
                </div>
                <div>
                    <label class="sp-label">Rekening Bank</label>
                    <input name="rekening_bank" id="d_rek" type="text" placeholder="BSI · 7123..." class="sp-input">
                </div>
                <div>
                    <label class="sp-label">Status *</label>
                    <select name="status" id="d_status" class="sp-input">
                        <option value="Aktif">Aktif</option>
                        <option value="Nonaktif">Nonaktif</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="sp-label">Atas Nama Rekening</label>
                <input name="atas_nama_rekening" id="d_an" type="text" class="sp-input">
            </div>
            <div class="pt-2 flex justify-end gap-2">
                <button type="button" onclick="closeDistModal()" class="sp-btn-secondary">Batal</button>
                <button type="submit" class="sp-btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function openDistModal() {
    document.getElementById('distModalTitle').textContent = 'Tambah Distributor';
    document.getElementById('distForm').action = '{{ route("distributor.store") }}';
    document.getElementById('distMethod').value = 'POST';
    ['d_nama','d_kontak','d_telp','d_email','d_kota','d_alamat','d_rek','d_an'].forEach(id => document.getElementById(id).value = '');
    document.getElementById('d_termin').value = 30;
    document.getElementById('d_status').value = 'Aktif';
    spOpenModal('distModal');
}
function editDist(d) {
    document.getElementById('distModalTitle').textContent = 'Edit Distributor';
    document.getElementById('distForm').action = '{{ url("/distributor") }}/' + d.id_distributor;
    document.getElementById('distMethod').value = 'PUT';
    document.getElementById('d_nama').value = d.nama_distributor || '';
    document.getElementById('d_kontak').value = d.kontak_person || '';
    document.getElementById('d_telp').value = d.no_telepon || '';
    document.getElementById('d_email').value = d.email || '';
    document.getElementById('d_kota').value = d.kota || '';
    document.getElementById('d_alamat').value = d.alamat || '';
    document.getElementById('d_termin').value = d.termin_hari ?? 30;
    document.getElementById('d_rek').value = d.rekening_bank || '';
    document.getElementById('d_an').value = d.atas_nama_rekening || '';
    document.getElementById('d_status').value = d.status || 'Aktif';
    spOpenModal('distModal');
}
function closeDistModal() {
    spCloseModal('distModal');
}
</script>
@endpush
@endsection
