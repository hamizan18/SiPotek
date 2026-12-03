<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun — SiPotek Lhokseumawe</title>
    <link rel="icon" type="image/png" href="{{ asset('images/sipotek-icon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/sipotek-icon.png') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F5F7FA] text-[#1F2937] antialiased">
<div class="min-h-screen grid lg:grid-cols-12">
    {{-- Left Brand Panel --}}
    <div class="lg:col-span-5 bg-[#123B3A] text-white p-8 lg:p-12 flex flex-col justify-between relative overflow-hidden">
        <div class="absolute -top-24 -right-24 w-72 h-72 rounded-full bg-[#0D9488]/15 blur-2xl pointer-events-none"></div>

        <div class="relative flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-white p-1.5 flex items-center justify-center shadow-xs overflow-hidden">
                <img src="{{ asset('images/sipotek-icon.png') }}" alt="Logo SiPotek" class="w-full h-full object-contain">
            </div>
            <div>
                <div class="text-base font-bold leading-tight">SiPotek</div>
                <div class="text-xs text-teal-200/80">Lhokseumawe</div>
            </div>
        </div>

        <div class="relative my-12 sp-stagger">
            <div class="text-[11px] tracking-widest uppercase text-teal-300/90 font-semibold mb-3">Sistem Manajemen Apotek</div>
            <h1 class="text-3xl lg:text-[34px] font-bold leading-tight mb-4">Operasional tertata.<br>Pelayanan terjaga.</h1>
            <p class="text-sm text-teal-100/80 leading-relaxed max-w-md mb-8">
                Satu ruang kerja untuk pengelolaan obat, transaksi, dan persediaan Apotek Mandiri Lhokseumawe setiap hari.
            </p>

            <div class="border border-white/15 rounded-xl p-5 space-y-4 bg-white/[0.04] max-w-md">
                <div class="flex items-start gap-3">
                    <span class="text-teal-300 mt-0.5">●</span>
                    <div>
                        <div class="text-xs font-semibold">Data obat terpusat</div>
                        <div class="text-xs text-teal-100/70">Informasi obat, batch, dan tanggal kedaluwarsa.</div>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <span class="text-teal-300 mt-0.5">●</span>
                    <div>
                        <div class="text-xs font-semibold">Pelayanan yang aman</div>
                        <div class="text-xs text-teal-100/70">Kontrol resep dan hak akses sesuai peran petugas.</div>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <span class="text-teal-300 mt-0.5">●</span>
                    <div>
                        <div class="text-xs font-semibold">Pemantauan real-time</div>
                        <div class="text-xs text-teal-100/70">Stok dan transaksi tersinkronisasi dalam satu sistem.</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="relative text-xs text-teal-200/60">Apotek Mandiri Lhokseumawe</div>
    </div>

    {{-- Right Register Form --}}
    <div class="lg:col-span-7 flex flex-col items-center justify-center p-6 lg:p-12">
        <div class="w-full max-w-[420px] sp-page-enter">
            <div class="bg-white border border-[#E5E7EB] rounded-2xl p-8 shadow-sm">
                <h2 class="text-2xl font-bold text-[#1F2937]">Buat akun petugas</h2>
                <p class="text-xs text-gray-500 mt-1 mb-6">Daftarkan akun petugas baru untuk memulai operasional apotek.</p>

                @if($errors->any())
                    <div class="sp-toast mb-4 px-3 py-2.5 rounded-lg bg-red-50 border border-red-200 text-red-700 text-xs">
                        <ul class="list-disc pl-4 space-y-0.5">
                            @foreach($errors->all() as $e)
                                <li>{{ $e }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register.post') }}" class="space-y-3.5">
                    @csrf
                    <div>
                        <label class="sp-label" for="nama">Nama Lengkap</label>
                        <input id="nama" name="nama" type="text" value="{{ old('nama') }}" required placeholder="Nama lengkap petugas" class="sp-input">
                    </div>

                    <div>
                        <label class="sp-label" for="email">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required placeholder="nama@sipotek.id" class="sp-input">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="sp-label" for="username">Username</label>
                            <input id="username" name="username" type="text" value="{{ old('username') }}" required placeholder="username" class="sp-input">
                        </div>
                        <div>
                            <label class="sp-label" for="no_hp">No. HP</label>
                            <input id="no_hp" name="no_hp" type="text" value="{{ old('no_hp') }}" placeholder="08xxxxxxxxxx" class="sp-input">
                        </div>
                    </div>

                    <div>
                        <label class="sp-label" for="password">Kata Sandi</label>
                        <div class="relative">
                            <input id="password" name="password" type="password" required placeholder="Minimal 6 karakter" class="sp-input pr-10">
                            <button type="button" data-toggle-password="password" aria-label="Tampilkan kata sandi" class="absolute inset-y-0 right-0 px-3 flex items-center text-gray-400 hover:text-gray-600 transition cursor-pointer">
                                <svg class="icon-eye-open w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                                <svg class="icon-eye-off hidden w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M17.94 17.94A10.94 10.94 0 0 1 12 19c-6.4 0-10-7-10-7a21.77 21.77 0 0 1 5.06-5.94"/><path d="M9.9 4.24A10.94 10.94 0 0 1 12 5c6.4 0 10 7 10 7a21.77 21.77 0 0 1-3.17 4.49"/><path d="M1 1l22 22"/></svg>
                            </button>
                        </div>
                    </div>

                    <div>
                        <label class="sp-label" for="password_confirmation">Konfirmasi Kata Sandi</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required placeholder="Ulangi kata sandi" class="sp-input">
                    </div>

                    <button type="submit" class="sp-btn-primary w-full mt-2">
                        <span>Daftar</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14m-7-7 7 7-7 7"/></svg>
                    </button>
                </form>

                <div class="mt-4 pt-4 border-t border-gray-100 flex items-center gap-2 text-[11px] text-gray-400">
                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    <span>Pendaftaran mandiri mendapat peran Kasir. Penyesuaian peran dilakukan oleh Admin.</span>
                </div>
            </div>

            <div class="text-center mt-5 text-xs text-gray-500">
                Sudah memiliki akun? <a href="{{ route('login') }}" class="text-[#0D9488] font-semibold hover:underline">Masuk di sini</a>.
            </div>
            <div class="text-center mt-3 text-[11px] text-gray-400">&copy; 2026 SiPotek · Apotek Mandiri Lhokseumawe</div>
        </div>
    </div>
</div>
</body>
</html>
