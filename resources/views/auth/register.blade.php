<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun — SiPotek Lhokseumawe</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F5F7FA] text-[#1F2937] antialiased">
<div class="min-h-screen grid lg:grid-cols-12">
    {{-- Left Brand Panel --}}
    <div class="lg:col-span-5 bg-[#123B3A] text-white p-8 lg:p-12 flex flex-col justify-between">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center shadow-xs">
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none">
                    <rect x="9.5" y="3" width="5" height="18" rx="1.5" fill="#0D9488"/>
                    <rect x="3" y="9.5" width="18" height="5" rx="1.5" fill="#16A34A"/>
                    <circle cx="12" cy="12" r="2.2" fill="#123B3A"/>
                </svg>
            </div>
            <div>
                <div class="text-base font-bold leading-tight">SiPotek</div>
                <div class="text-xs text-teal-200/80">Lhokseumawe</div>
            </div>
        </div>

        <div class="my-12">
            <div class="text-[11px] tracking-widest uppercase text-teal-300/90 font-semibold mb-3">Sistem Manajemen Apotek</div>
            <h1 class="text-3xl lg:text-[34px] font-bold leading-tight mb-4">Operasional tertata.<br>Pelayanan terjaga.</h1>
            <p class="text-sm text-teal-100/80 leading-relaxed max-w-md mb-8">
                Satu ruang kerja untuk pengelolaan obat, transaksi, dan persediaan apotek setiap hari.
            </p>

            <div class="border border-white/15 rounded-xl p-5 space-y-4 bg-white/[0.03] max-w-md">
                <div class="flex items-start gap-3">
                    <span class="text-teal-300 mt-0.5">●</span>
                    <div>
                        <div class="text-xs font-semibold">Data obat terpusat</div>
                        <div class="text-xs text-teal-100/70">Informasi obat, batch, dan kedaluwarsa.</div>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <span class="text-teal-300 mt-0.5">●</span>
                    <div>
                        <div class="text-xs font-semibold">Pelayanan yang aman</div>
                        <div class="text-xs text-teal-100/70">Kontrol resep dan akses sesuai peran.</div>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <span class="text-teal-300 mt-0.5">●</span>
                    <div>
                        <div class="text-xs font-semibold">Pemantauan real-time</div>
                        <div class="text-xs text-teal-100/70">Stok dan transaksi dalam satu sistem.</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-xs text-teal-200/60">Apotek Mandiri Lhokseumawe</div>
    </div>

    {{-- Right Register Form --}}
    <div class="lg:col-span-7 flex flex-col items-center justify-center p-6 lg:p-12">
        <div class="w-full max-w-[420px]">
            <div class="bg-white border border-[#E5E7EB] rounded-2xl p-8 shadow-xs">
                <h2 class="text-2xl font-bold text-[#1F2937]">Selamat datang</h2>
                <p class="text-xs text-gray-500 mt-1 mb-6">Silakan daftar akun petugas untuk memulai operasional apotek.</p>

                @if($errors->any())
                    <div class="mb-4 px-3 py-2.5 rounded-lg bg-red-50 border border-red-200 text-red-700 text-xs">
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
                            <input id="username" name="username" type="text" value="{{ old('username') }}" required placeholder="budi01" class="sp-input">
                        </div>
                        <div>
                            <label class="sp-label" for="no_hp">No. HP</label>
                            <input id="no_hp" name="no_hp" type="text" value="{{ old('no_hp') }}" placeholder="08xxxx" class="sp-input">
                        </div>
                    </div>

                    <div>
                        <label class="sp-label" for="password">Password</label>
                        <input id="password" name="password" type="password" required placeholder="Minimal 6 karakter" class="sp-input">
                    </div>

                    <div>
                        <label class="sp-label" for="password_confirmation">Konfirmasi Password</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required placeholder="Ulangi kata sandi" class="sp-input">
                    </div>

                    <button type="submit" class="sp-btn-primary w-full mt-2">
                        <span>Daftar</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14m-7-7 7 7-7 7"/></svg>
                    </button>
                </form>

                <div class="mt-4 pt-4 border-t border-gray-100 flex items-center gap-2 text-[11px] text-gray-400">
                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    <span>Pendaftaran mandiri mendapat peran Kasir. Perubahan peran dilakukan Admin.</span>
                </div>
            </div>

            <div class="text-center mt-5 text-xs text-gray-500">
                Sudah memiliki akun? <a href="{{ route('login') }}" class="text-[#0D9488] font-semibold hover:underline">Masuk di sini</a>.
            </div>
            <div class="text-center mt-3 text-[11px] text-gray-400">&copy; 2026 SiPotek Lhokseumawe</div>
        </div>
    </div>
</div>
</body>
</html>
