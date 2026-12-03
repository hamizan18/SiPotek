@extends('layouts.app')

@section('title', 'Ubah Kata Sandi')
@section('breadcrumb', 'Ubah Kata Sandi')

@section('content')
<div class="max-w-lg">
    <h1 class="text-[26px] font-semibold text-[#1F2937]">Ubah Kata Sandi</h1>
    <p class="text-sm text-gray-500 mt-1 mb-6">Perbarui kata sandi akun Anda secara berkala untuk menjaga keamanan operasional.</p>

    <div class="sp-card p-6">
        <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="sp-label" for="current_password">Kata Sandi Saat Ini *</label>
                <input id="current_password" name="current_password" type="password" required class="sp-input">
            </div>
            <div>
                <label class="sp-label" for="password">Kata Sandi Baru *</label>
                <input id="password" name="password" type="password" required minlength="6" class="sp-input">
            </div>
            <div>
                <label class="sp-label" for="password_confirmation">Konfirmasi Kata Sandi Baru *</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required minlength="6" class="sp-input">
            </div>
            <div class="pt-2 flex justify-end gap-2">
                <a href="{{ route('dashboard') }}" class="sp-btn-secondary">Batal</a>
                <button type="submit" class="sp-btn-primary">Simpan Kata Sandi</button>
            </div>
        </form>
    </div>
</div>
@endsection
