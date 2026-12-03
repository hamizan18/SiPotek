<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\IdGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $roleFilter = $request->query('role', '');

        $users = User::query()
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('nama', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($roleFilter !== '', fn ($q) => $q->where('role', $roleFilter))
            ->orderBy('id_user')
            ->get();

        return view('users.index', compact('users', 'search', 'roleFilter'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50', 'alpha_dash', 'unique:user,username'],
            'email' => ['nullable', 'email', 'max:100', 'unique:user,email'],
            'role' => ['required', 'in:Admin,Apoteker,Kasir'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'status' => ['required', 'in:Aktif,Nonaktif'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        User::create([
            'id_user' => IdGenerator::sequential('user', 'id_user', 'USR', 3),
            'nama' => $validated['nama'],
            'username' => $validated['username'],
            'email' => ($validated['email'] ?? null) ?: null,
            'role' => $validated['role'],
            'no_hp' => ($validated['no_hp'] ?? null) ?: null,
            'status' => $validated['status'],
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50', 'alpha_dash', 'unique:user,username,'.$user->id_user.',id_user'],
            'email' => ['nullable', 'email', 'max:100', 'unique:user,email,'.$user->id_user.',id_user'],
            'role' => ['required', 'in:Admin,Apoteker,Kasir'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'status' => ['required', 'in:Aktif,Nonaktif'],
        ]);

        if ($user->id_user === $request->user()->id_user && $validated['status'] !== 'Aktif') {
            return back()->withErrors(['user' => 'Anda tidak dapat menonaktifkan akun Anda sendiri.']);
        }

        $user->update($validated);

        return back()->with('success', "Data pengguna {$user->nama} berhasil diperbarui.");
    }

    public function resetPassword(Request $request, User $user)
    {
        $validated = $request->validate([
            'new_password' => ['required', 'string', 'min:6'],
        ]);

        $user->update(['password' => Hash::make($validated['new_password'])]);

        return back()->with('success', "Kata sandi untuk {$user->nama} berhasil direset.");
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->id_user === $request->user()->id_user) {
            return back()->withErrors(['user' => 'Anda tidak dapat menghapus akun yang sedang digunakan.']);
        }

        if ($user->penjualan()->exists() || $user->pembelian()->exists() || $user->riwayatStok()->exists() || $user->stokOpname()->exists()) {
            return back()->withErrors(['user' => 'Pengguna yang memiliki riwayat transaksi/audit tidak dapat dihapus. Ubah status menjadi Nonaktif.']);
        }

        $user->delete();

        return back()->with('success', 'Pengguna berhasil dihapus.');
    }
}
