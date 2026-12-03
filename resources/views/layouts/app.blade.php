<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — SiPotek Lhokseumawe</title>
    <link rel="icon" type="image/png" href="{{ asset('images/sipotek-icon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/sipotek-icon.png') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-[#F5F7FA] text-[#1F2937] antialiased min-h-screen">
@php
    $user = auth()->user();
    $role = $user?->role ?? 'Kasir';
    $alerts = $globalAlerts ?? ['stok_menipis' => 0, 'segera_ed' => 0, 'kedaluwarsa' => 0, 'hutang_terlambat' => 0, 'total' => 0];

    $navLink = function (string $pattern) {
        return request()->routeIs($pattern)
            ? 'bg-[#E6F7F5] text-[#0D9488] font-semibold before:content-[""] before:absolute before:left-0 before:top-1.5 before:bottom-1.5 before:w-1 before:rounded-r-full before:bg-[#0D9488]'
            : 'text-[#4B5563] hover:bg-gray-50 hover:text-[#1F2937] font-medium';
    };
@endphp

<div class="flex min-h-screen">
    {{-- Mobile Backdrop --}}
    <div id="sidebarBackdrop" onclick="toggleMobileSidebar()" class="hidden fixed inset-0 z-30 bg-black/30 backdrop-blur-[1px] lg:hidden transition-opacity"></div>

    {{-- Sidebar --}}
    <aside id="sidebar" class="no-print fixed inset-y-0 left-0 z-40 w-[236px] bg-white border-r border-[#E5E7EB] flex flex-col justify-between transform -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-out">
        <div class="overflow-y-auto flex-1">
            {{-- Brand --}}
            <div class="px-5 py-4 flex items-center gap-3 border-b border-[#F3F4F6]">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 group">
                    <div class="w-9 h-9 rounded-xl bg-white border border-[#E5E7EB] shadow-xs flex items-center justify-center p-1 overflow-hidden transition-transform duration-200 group-hover:scale-105 group-hover:border-[#0D9488]/40">
                        <img src="{{ asset('images/sipotek-icon.png') }}" alt="Logo SiPotek" class="w-full h-full object-contain">
                    </div>
                    <div>
                        <div class="text-[15px] font-bold text-[#123B3A] leading-tight">SiPotek</div>
                        <div class="text-[11px] text-gray-500 leading-tight">Lhokseumawe</div>
                    </div>
                </a>
            </div>

            {{-- Nav Groups --}}
            <nav class="px-3 py-4 space-y-5 text-[13px]">
                {{-- RINGKASAN --}}
                <div>
                    <div class="px-3 mb-1.5 text-[10px] font-semibold tracking-wider uppercase text-gray-400">Ringkasan</div>
                    <a href="{{ route('dashboard') }}" class="sp-nav-item flex items-center gap-2.5 px-3 py-2 rounded-lg {{ $navLink('dashboard') }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
                        <span>Dashboard</span>
                    </a>
                </div>

                {{-- OPERASIONAL --}}
                <div>
                    <div class="px-3 mb-1.5 text-[10px] font-semibold tracking-wider uppercase text-gray-400">Operasional</div>
                    <div class="space-y-0.5">
                        <a href="{{ route('penjualan.index') }}" class="sp-nav-item flex items-center gap-2.5 px-3 py-2 rounded-lg {{ $navLink('penjualan.*') }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M3 7h18l-1.5 11a2 2 0 0 1-2 1.7H6.5a2 2 0 0 1-2-1.7L3 7Z"/><path d="M8 7V5a4 4 0 0 1 8 0v2"/></svg>
                            <span>Penjualan / Kasir</span>
                        </a>
                        <a href="{{ route('resep.index') }}" class="sp-nav-item flex items-center gap-2.5 px-3 py-2 rounded-lg {{ $navLink('resep.*') }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/><path d="M9 12h6M9 16h4"/></svg>
                            <span>Cek harga resep</span>
                        </a>

                        @if(in_array($role, ['Admin', 'Apoteker']))
                        <a href="{{ route('pembelian.index') }}" class="sp-nav-item flex items-center gap-2.5 px-3 py-2 rounded-lg {{ $navLink('pembelian.*') }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M3 6h13v11H3z"/><path d="M16 9h4l2 3v5h-6V9Z"/><circle cx="7.5" cy="18.5" r="1.5"/><circle cx="18.5" cy="18.5" r="1.5"/></svg>
                            <span>Pembelian</span>
                        </a>
                        @endif

                        @if($role === 'Admin')
                        <a href="{{ route('hutang.index') }}" class="sp-nav-item flex items-center justify-between px-3 py-2 rounded-lg {{ $navLink('hutang.*') }}">
                            <span class="flex items-center gap-2.5">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/></svg>
                                <span>Hutang distributor</span>
                            </span>
                            @if($alerts['hutang_terlambat'] > 0)
                                <span class="text-[10px] font-semibold px-1.5 py-0.5 rounded-full bg-red-100 text-red-700">{{ $alerts['hutang_terlambat'] }}</span>
                            @endif
                        </a>
                        @endif

                        @if(in_array($role, ['Admin', 'Apoteker']))
                        <a href="{{ route('persediaan.index') }}" class="sp-nav-item flex items-center justify-between px-3 py-2 rounded-lg {{ $navLink('persediaan.*') }}">
                            <span class="flex items-center gap-2.5">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M12 2 2 7l10 5 10-5-10-5Z"/><path d="m2 17 10 5 10-5"/><path d="m2 12 10 5 10-5"/></svg>
                                <span>Persediaan</span>
                            </span>
                            @if($alerts['kedaluwarsa'] > 0)
                                <span class="text-[10px] font-semibold px-1.5 py-0.5 rounded-full bg-amber-100 text-amber-800">{{ $alerts['kedaluwarsa'] }}</span>
                            @endif
                        </a>
                        <a href="{{ route('opname.index') }}" class="sp-nav-item flex items-center gap-2.5 px-3 py-2 rounded-lg {{ $navLink('opname.*') }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                            <span>Stok opname</span>
                        </a>
                        @endif
                    </div>
                </div>

                {{-- DATA MASTER --}}
                @if(in_array($role, ['Admin', 'Apoteker']))
                <div>
                    <div class="px-3 mb-1.5 text-[10px] font-semibold tracking-wider uppercase text-gray-400">Data Master</div>
                    <div class="space-y-0.5">
                        <a href="{{ route('obat.index') }}" class="sp-nav-item flex items-center gap-2.5 px-3 py-2 rounded-lg {{ $navLink('obat.*') }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"/><path d="m8.5 8.5 7 7"/></svg>
                            <span>Data Obat</span>
                        </a>
                        <a href="{{ route('kategori.index') }}" class="sp-nav-item flex items-center gap-2.5 px-3 py-2 rounded-lg {{ $navLink('kategori.*') }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M4 7h16M4 12h16M4 17h10"/></svg>
                            <span>Kategori &amp; Golongan</span>
                        </a>
                        <a href="{{ route('distributor.index') }}" class="sp-nav-item flex items-center gap-2.5 px-3 py-2 rounded-lg {{ $navLink('distributor.*') }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M3 21h18"/><path d="M5 21V7l8-4v18"/><path d="M19 21V11l-6-4"/></svg>
                            <span>Distributor</span>
                        </a>
                    </div>
                </div>
                @endif

                {{-- ADMINISTRASI --}}
                <div>
                    <div class="px-3 mb-1.5 text-[10px] font-semibold tracking-wider uppercase text-gray-400">Administrasi</div>
                    <div class="space-y-0.5">
                        <a href="{{ route('laporan.index') }}" class="sp-nav-item flex items-center gap-2.5 px-3 py-2 rounded-lg {{ $navLink('laporan.*') }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M3 3v18h18"/><path d="m7 14 4-4 4 4 5-6"/></svg>
                            <span>Laporan</span>
                        </a>
                        @if($role === 'Admin')
                        <a href="{{ route('pengeluaran.index') }}" class="sp-nav-item flex items-center gap-2.5 px-3 py-2 rounded-lg {{ $navLink('pengeluaran.*') }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                            <span>Pengeluaran</span>
                        </a>
                        <a href="{{ route('users.index') }}" class="sp-nav-item flex items-center gap-2.5 px-3 py-2 rounded-lg {{ $navLink('users.*') }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                            <span>Pengguna &amp; Hak Akses</span>
                        </a>
                        <a href="{{ route('pengaturan.index') }}" class="sp-nav-item flex items-center gap-2.5 px-3 py-2 rounded-lg {{ $navLink('pengaturan.*') }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9c.26.6.85 1 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1Z"/></svg>
                            <span>Pengaturan</span>
                        </a>
                        @endif
                    </div>
                </div>
            </nav>
        </div>

        {{-- Sidebar Footer --}}
        <div class="px-5 py-3.5 border-t border-[#F3F4F6] text-[11px] text-gray-500">
            <div class="flex items-center gap-1.5 font-medium text-gray-700">
                <span class="w-2 h-2 rounded-full bg-[#16A34A] animate-pulse"></span>
                <span>Sistem aktif</span>
            </div>
            <div class="mt-0.5 text-gray-400">SiPotek v1.0 · Apotek Mandiri</div>
        </div>
    </aside>

    {{-- Main Wrapper --}}
    <div class="flex-1 flex flex-col lg:pl-[236px] min-w-0">
        {{-- Topbar --}}
        <header class="no-print sticky top-0 z-30 h-14 bg-white/95 backdrop-blur-xs border-b border-[#E5E7EB] px-4 lg:px-7 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" onclick="toggleMobileSidebar()" class="lg:hidden p-1.5 rounded-lg border border-gray-200 text-gray-600 active:scale-95 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <div class="flex items-center gap-2 text-xs text-gray-500 truncate">
                    <span>Apotek Mandiri Lhokseumawe</span>
                    <span>/</span>
                    <span class="font-semibold text-[#1F2937] truncate">@yield('breadcrumb', 'Dashboard')</span>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <span class="hidden md:inline text-xs text-gray-500">{{ now()->locale('id')->translatedFormat('l, d F Y') }}</span>

                {{-- Notification Bell --}}
                <div class="relative">
                    <button type="button" onclick="spTogglePopover('notifPopover')" class="relative p-1.5 rounded-lg text-gray-500 hover:bg-gray-100 active:scale-95 transition" title="Peringatan Operasional">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                        @if($alerts['total'] > 0)
                            <span class="sp-pulse-dot absolute top-1 right-1 w-2 h-2 rounded-full bg-red-500"></span>
                        @endif
                    </button>
                    <div id="notifPopover" class="sp-popover sp-closed absolute right-0 mt-2 w-72 bg-white border border-[#E5E7EB] rounded-xl shadow-lg p-3 z-50">
                        <div class="text-xs font-semibold text-[#1F2937] pb-2 border-b border-gray-100">Peringatan Operasional</div>
                        <div class="py-2 space-y-2 text-xs">
                            <div class="flex items-center justify-between">
                                <span class="text-gray-600">Obat stok menipis</span>
                                <span class="font-semibold text-amber-600">{{ $alerts['stok_menipis'] }} obat</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-gray-600">Kedaluwarsa ≤ 90 hari</span>
                                <span class="font-semibold text-amber-600">{{ $alerts['segera_ed'] }} batch</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-gray-600">Batch kedaluwarsa (diblokir)</span>
                                <span class="font-semibold text-red-600">{{ $alerts['kedaluwarsa'] }} batch</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-gray-600">Hutang lewat jatuh tempo</span>
                                <span class="font-semibold text-red-600">{{ $alerts['hutang_terlambat'] }} faktur</span>
                            </div>
                        </div>
                        @if(in_array($role, ['Admin', 'Apoteker']))
                        <div class="pt-2 border-t border-gray-100 flex justify-between text-xs">
                            <a href="{{ route('persediaan.pemantauan') }}" class="text-[#0D9488] font-medium hover:underline">Tinjau stok →</a>
                            @if($role === 'Admin')
                            <a href="{{ route('hutang.index') }}" class="text-[#0D9488] font-medium hover:underline">Lihat hutang →</a>
                            @endif
                        </div>
                        @endif
                    </div>
                </div>

                {{-- User Profile Dropdown --}}
                <div class="relative">
                    <button type="button" onclick="spTogglePopover('userMenu')" class="flex items-center gap-2.5 text-left hover:bg-gray-50 active:scale-[0.98] px-2 py-1 rounded-lg transition">
                        <div class="w-8 h-8 rounded-full bg-[#E6F7F5] text-[#123B3A] font-semibold text-xs flex items-center justify-center ring-1 ring-[#0D9488]/20">
                            {{ $user->inisial }}
                        </div>
                        <div class="hidden sm:block leading-tight">
                            <div class="text-xs font-semibold text-[#1F2937] max-w-[155px] truncate">{{ $user->nama }}</div>
                            <div class="text-[11px] text-gray-500">{{ $user->role }}</div>
                        </div>
                        <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></svg>
                    </button>
                    <div id="userMenu" class="sp-popover sp-closed absolute right-0 mt-2 w-52 bg-white border border-[#E5E7EB] rounded-xl shadow-lg py-1.5 z-50 text-xs">
                        <div class="px-3 py-2 border-b border-gray-100">
                            <div class="font-semibold text-[#1F2937] truncate">{{ $user->nama }}</div>
                            <div class="text-gray-500">{{ $user->username }} · {{ $user->role }}</div>
                        </div>
                        <a href="{{ route('password.change') }}" class="block px-3 py-2 text-gray-700 hover:bg-gray-50 transition">Ubah Kata Sandi</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" data-no-spinner="1" class="w-full text-left px-3 py-2 text-red-600 hover:bg-red-50 font-medium transition cursor-pointer">Keluar dari Sistem</button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        {{-- Page Content --}}
        <main class="flex-1 p-4 lg:p-7 max-w-[1400px] w-full mx-auto sp-page-enter">
            {{-- Animated Flash Toasts --}}
            @if(session('success'))
                <div data-sp-toast class="no-print sp-toast mb-5 px-4 py-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center justify-between shadow-xs">
                    <div class="flex items-center gap-2.5">
                        <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center text-xs font-bold shrink-0">✓</span>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button type="button" data-toast-close class="text-emerald-600 hover:text-emerald-900 text-lg leading-none px-1">&times;</button>
                    <div class="sp-toast-bar bg-emerald-500/50"></div>
                </div>
            @endif

            @if(session('warning'))
                <div data-sp-toast class="no-print sp-toast mb-5 px-4 py-3.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-sm flex items-center justify-between shadow-xs">
                    <div class="flex items-center gap-2.5">
                        <span class="w-5 h-5 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center text-xs font-bold shrink-0">!</span>
                        <span>{{ session('warning') }}</span>
                    </div>
                    <button type="button" data-toast-close class="text-amber-600 hover:text-amber-900 text-lg leading-none px-1">&times;</button>
                    <div class="sp-toast-bar bg-amber-500/50"></div>
                </div>
            @endif

            @if($errors->any())
                <div class="no-print sp-toast mb-5 px-4 py-3.5 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm shadow-xs">
                    <div class="font-semibold mb-1">Periksa kembali data yang dimasukkan:</div>
                    <ul class="list-disc pl-5 space-y-0.5 text-xs">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script>
function toggleMobileSidebar() {
    document.getElementById('sidebar').classList.toggle('-translate-x-full');
    document.getElementById('sidebarBackdrop').classList.toggle('hidden');
}
</script>
@stack('scripts')
</body>
</html>
