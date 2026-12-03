@extends('layouts.app')

@section('title', 'Pengguna & Hak Akses')
@section('breadcrumb', 'Pengguna & Hak Akses')

@section('content')
@php use App\Support\Format; @endphp

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <div>
        <h1 class="text-[26px] font-semibold text-[#1F2937]">Pengguna &amp; Hak Akses</h1>
        <p class="text-sm text-gray-500 mt-0.5">Kelola akun petugas (Admin, Apoteker, Kasir) dan pembagian tanggung jawab operasional.</p>
    </div>
    <button type="button" onclick="openUserModal()" class="sp-btn-primary">+ Tambah pengguna</button>
</div>

<div class="sp-card overflow-hidden mb-6">
    <div class="p-5 border-b border-[#E5E7EB] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <h2 class="text-[17px] font-semibold text-[#1F2937]">Daftar pengguna · {{ $users->count() }} akun</h2>
        <form method="GET" class="flex gap-2">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama / username / email..." class="sp-input w-56">
            <select name="role" class="sp-input w-36">
                <option value="">Semua peran</option>
                @foreach(['Admin', 'Apoteker', 'Kasir'] as $r)
                    <option value="{{ $r }}" @selected($roleFilter === $r)>{{ $r }}</option>
                @endforeach
            </select>
            <button type="submit" class="sp-btn-secondary">Filter</button>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-[#F9FAFB] text-left text-xs font-semibold text-gray-500 border-b border-[#E5E7EB]">
                    <th class="px-5 py-3">Nama / Email &amp; Username</th>
                    <th class="px-4 py-3">Peran</th>
                    <th class="px-4 py-3">No. HP</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Terakhir masuk</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($users as $u)
                <tr class="hover:bg-gray-50/70">
                    <td class="px-5 py-3.5">
                        <div class="font-semibold text-[#1F2937]">{{ $u->nama }}</div>
                        <div class="text-xs text-gray-500">{{ $u->id_user }} · {{ $u->username }} · {{ $u->email ?: '—' }}</div>
                    </td>
                    <td class="px-4 py-3.5">
                        <span class="px-2.5 py-0.5 rounded-md text-xs font-semibold {{ $u->role === 'Admin' ? 'bg-[#E6F7F5] text-[#0D9488]' : ($u->role === 'Apoteker' ? 'bg-emerald-50 text-emerald-700' : 'bg-gray-100 text-gray-700') }}">
                            {{ $u->role }}
                        </span>
                    </td>
                    <td class="px-4 py-3.5 text-xs text-gray-600">{{ $u->no_hp ?: '—' }}</td>
                    <td class="px-4 py-3.5">
                        <span class="px-2 py-0.5 rounded text-xs font-semibold {{ $u->status === 'Aktif' ? 'bg-emerald-50 text-emerald-700' : 'bg-gray-100 text-gray-500' }}">{{ $u->status }}</span>
                    </td>
                    <td class="px-4 py-3.5 text-xs text-gray-600">{{ Format::tanggalWaktu($u->last_login_at) }}</td>
                    <td class="px-5 py-3.5 text-right space-x-2 whitespace-nowrap text-xs">
                        <button type="button" onclick='editUser(@json($u))' class="font-semibold text-[#0D9488] hover:underline">Edit</button>
                        <button type="button" onclick="openResetModal('{{ $u->id_user }}', '{{ addslashes($u->nama) }}')" class="font-semibold text-gray-600 hover:underline">Reset sandi</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Matriks Hak Akses --}}
<div class="sp-card p-5">
    <h2 class="text-[17px] font-semibold text-[#1F2937] mb-3">Matriks hak akses</h2>
    <div class="overflow-x-auto">
        <table class="w-full text-xs">
            <thead>
                <tr class="bg-[#F9FAFB] text-left text-gray-500 border-b border-[#E5E7EB]">
                    <th class="px-4 py-3">Fitur / Tindakan</th>
                    <th class="px-4 py-3">Admin</th>
                    <th class="px-4 py-3">Apoteker</th>
                    <th class="px-4 py-3">Kasir</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <tr><td class="px-4 py-3 font-medium">Kelola data obat, kategori &amp; distributor</td><td class="px-4 py-3 text-emerald-700 font-semibold">✓ Diizinkan</td><td class="px-4 py-3 text-emerald-700 font-semibold">✓ Diizinkan</td><td class="px-4 py-3 text-gray-400">— Tidak diizinkan</td></tr>
                <tr><td class="px-4 py-3 font-medium">Penjualan kasir, cek harga resep &amp; cetak nota</td><td class="px-4 py-3 text-emerald-700 font-semibold">✓ Diizinkan</td><td class="px-4 py-3 text-emerald-700 font-semibold">✓ Diizinkan</td><td class="px-4 py-3 text-emerald-700 font-semibold">✓ Diizinkan</td></tr>
                <tr><td class="px-4 py-3 font-medium">Penerimaan faktur barang masuk &amp; stok opname</td><td class="px-4 py-3 text-emerald-700 font-semibold">✓ Diizinkan</td><td class="px-4 py-3 text-emerald-700 font-semibold">✓ Diizinkan</td><td class="px-4 py-3 text-gray-400">— Tidak diizinkan</td></tr>
                <tr><td class="px-4 py-3 font-medium">Kelola hutang distributor &amp; pengeluaran operasional</td><td class="px-4 py-3 text-emerald-700 font-semibold">✓ Diizinkan</td><td class="px-4 py-3 text-gray-400">— Tidak diizinkan</td><td class="px-4 py-3 text-gray-400">— Tidak diizinkan</td></tr>
                <tr><td class="px-4 py-3 font-medium">Laporan rugi/laba, zakat, pengguna &amp; pengaturan</td><td class="px-4 py-3 text-emerald-700 font-semibold">✓ Diizinkan</td><td class="px-4 py-3 text-amber-700 font-medium">Sesuai lingkup</td><td class="px-4 py-3 text-gray-600">Transaksi sendiri</td></tr>
            </tbody>
        </table>
    </div>
</div>

{{-- Modal Tambah / Edit User --}}
<div id="userModal" onclick="if(event.target===this) spCloseModal('userModal')" class="sp-modal-backdrop hidden opacity-0 fixed inset-0 z-50 bg-black/40 backdrop-blur-[2px] flex items-center justify-center p-4">
    <div class="sp-modal-panel bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-[#E5E7EB]">
        <div class="flex items-center justify-between mb-4">
            <h3 id="userModalTitle" class="text-lg font-semibold">Tambah Pengguna</h3>
            <button type="button" onclick="spCloseModal('userModal')" class="text-xl text-gray-400 hover:text-gray-700 cursor-pointer">&times;</button>
        </div>
        <form id="userForm" method="POST" action="{{ route('users.store') }}" class="space-y-3">
            @csrf
            <input type="hidden" name="_method" id="userMethod" value="POST">
            <div><label class="sp-label">Nama Lengkap *</label><input id="u_nama" name="nama" type="text" required class="sp-input"></div>
            <div class="grid grid-cols-2 gap-3">
                <div><label class="sp-label">Username *</label><input id="u_username" name="username" type="text" required class="sp-input"></div>
                <div><label class="sp-label">No. HP</label><input id="u_hp" name="no_hp" type="text" class="sp-input"></div>
            </div>
            <div><label class="sp-label">Email</label><input id="u_email" name="email" type="email" class="sp-input"></div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="sp-label">Peran *</label>
                    <select id="u_role" name="role" class="sp-input">
                        <option value="Admin">Admin</option>
                        <option value="Apoteker">Apoteker</option>
                        <option value="Kasir">Kasir</option>
                    </select>
                </div>
                <div>
                    <label class="sp-label">Status *</label>
                    <select id="u_status" name="status" class="sp-input">
                        <option value="Aktif">Aktif</option>
                        <option value="Nonaktif">Nonaktif</option>
                    </select>
                </div>
            </div>
            <div id="u_passWrap">
                <label class="sp-label">Kata Sandi Awal *</label>
                <input id="u_password" name="password" type="password" minlength="6" class="sp-input">
            </div>
            <div class="pt-2 flex justify-end gap-2">
                <button type="button" onclick="spCloseModal('userModal')" class="sp-btn-secondary">Batal</button>
                <button type="submit" class="sp-btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Reset Sandi --}}
<div id="resetModal" onclick="if(event.target===this) spCloseModal('resetModal')" class="sp-modal-backdrop hidden opacity-0 fixed inset-0 z-50 bg-black/40 backdrop-blur-[2px] flex items-center justify-center p-4">
    <div class="sp-modal-panel bg-white rounded-2xl max-w-sm w-full p-6 shadow-xl border border-[#E5E7EB]">
        <h3 class="text-lg font-semibold mb-1">Reset Kata Sandi</h3>
        <p id="resetUserLabel" class="text-xs text-gray-500 mb-4"></p>
        <form id="resetForm" method="POST" class="space-y-3">
            @csrf @method('PUT')
            <div><label class="sp-label">Kata Sandi Baru *</label><input name="new_password" type="password" required minlength="6" class="sp-input"></div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="spCloseModal('resetModal')" class="sp-btn-secondary">Batal</button>
                <button type="submit" class="sp-btn-primary">Reset sandi</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function openUserModal() {
    document.getElementById('userModalTitle').textContent = 'Tambah Pengguna';
    document.getElementById('userForm').action = '{{ route("users.store") }}';
    document.getElementById('userMethod').value = 'POST';
    ['u_nama','u_username','u_hp','u_email','u_password'].forEach(id => document.getElementById(id).value = '');
    document.getElementById('u_role').value = 'Kasir';
    document.getElementById('u_status').value = 'Aktif';
    document.getElementById('u_passWrap').classList.remove('hidden');
    document.getElementById('u_password').required = true;
    spOpenModal('userModal');
}
function editUser(u) {
    document.getElementById('userModalTitle').textContent = 'Edit Pengguna';
    document.getElementById('userForm').action = '{{ url("/pengguna") }}/' + u.id_user;
    document.getElementById('userMethod').value = 'PUT';
    document.getElementById('u_nama').value = u.nama || '';
    document.getElementById('u_username').value = u.username || '';
    document.getElementById('u_hp').value = u.no_hp || '';
    document.getElementById('u_email').value = u.email || '';
    document.getElementById('u_role').value = u.role || 'Kasir';
    document.getElementById('u_status').value = u.status || 'Aktif';
    document.getElementById('u_passWrap').classList.add('hidden');
    document.getElementById('u_password').required = false;
    spOpenModal('userModal');
}
function openResetModal(id, nama) {
    document.getElementById('resetUserLabel').textContent = 'Atur ulang sandi akun: ' + nama;
    document.getElementById('resetForm').action = '{{ url("/pengguna") }}/' + id + '/reset-password';
    spOpenModal('resetModal');
}
</script>
@endpush
@endsection
