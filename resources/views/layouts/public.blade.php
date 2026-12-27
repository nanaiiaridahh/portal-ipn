<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Institut Pertanian Nusantara (IPN)')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FAFAF9] text-stone-900 antialiased min-h-screen flex flex-col overflow-x-hidden">
    <header x-data="{ open: false }" class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-stone-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0">
                <span class="w-9 h-9 rounded-lg bg-[#14532D] text-white font-bold text-sm flex items-center justify-center shadow-sm">IPN</span>
                <div>
                    <p class="font-bold text-sm sm:text-base text-[#14532D] leading-tight">Institut Pertanian Nusantara</p>
                    <p class="text-[11px] text-stone-500 hidden sm:block">Inovasi Agronomi &amp; Ketahanan Pangan</p>
                </div>
            </a>

            <nav class="hidden lg:flex items-center gap-5 text-sm font-medium text-stone-700">
                <a href="{{ route('home') }}" class="hover:text-[#14532D] {{ request()->routeIs('home') ? 'text-[#14532D] font-semibold' : '' }}">Beranda</a>
                <a href="{{ route('home') }}#visi-misi" class="hover:text-[#14532D]">Profil</a>
                <a href="{{ route('public.study-programs.index') }}" class="hover:text-[#14532D] {{ request()->routeIs('public.study-programs.*') ? 'text-[#14532D] font-semibold' : '' }}">Program Studi</a>
                <a href="{{ route('public.facilities.index') }}" class="hover:text-[#14532D] {{ request()->routeIs('public.facilities.*') ? 'text-[#14532D] font-semibold' : '' }}">Fasilitas</a>
                <a href="{{ route('public.commodities.index') }}" class="hover:text-[#14532D] {{ request()->routeIs('public.commodities.*') ? 'text-[#14532D] font-semibold' : '' }}">Katalog Komoditas</a>
                <a href="{{ route('public.news.index') }}" class="hover:text-[#14532D] {{ request()->routeIs('public.news.*') ? 'text-[#14532D] font-semibold' : '' }}">Berita</a>
                <a href="{{ route('public.announcements.index') }}" class="hover:text-[#14532D] {{ request()->routeIs('public.announcements.*') ? 'text-[#14532D] font-semibold' : '' }}">Pengumuman</a>
            </nav>

            <div class="flex items-center gap-2">
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="hidden sm:inline-flex px-4 py-2 rounded-lg bg-[#14532D] hover:bg-[#166534] text-white text-sm font-semibold transition">Panel Admin</a>
                @else
                    <a href="{{ route('login') }}" class="hidden sm:inline-flex px-4 py-2 rounded-lg bg-[#14532D] hover:bg-[#166534] text-white text-sm font-semibold transition">Masuk Admin</a>
                @endauth

                <button @click="open = !open" type="button" aria-label="Toggle Menu" class="lg:hidden p-2 rounded-lg border border-stone-200 text-stone-700 hover:bg-stone-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path x-show="open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <div x-show="open" x-cloak x-transition class="lg:hidden border-t border-stone-200 bg-white px-4 py-4 space-y-2 text-sm font-medium">
            <a href="{{ route('home') }}" @click="open = false" class="block py-2 {{ request()->routeIs('home') ? 'text-[#14532D] font-semibold' : 'text-stone-700 hover:text-[#14532D]' }}">Beranda</a>
            <a href="{{ route('home') }}#visi-misi" @click="open = false" class="block py-2 text-stone-700 hover:text-[#14532D]">Profil &amp; Visi Misi</a>
            <a href="{{ route('public.study-programs.index') }}" @click="open = false" class="block py-2 {{ request()->routeIs('public.study-programs.*') ? 'text-[#14532D] font-semibold' : 'text-stone-700 hover:text-[#14532D]' }}">Program Studi</a>
            <a href="{{ route('public.facilities.index') }}" @click="open = false" class="block py-2 {{ request()->routeIs('public.facilities.*') ? 'text-[#14532D] font-semibold' : 'text-stone-700 hover:text-[#14532D]' }}">Fasilitas</a>
            <a href="{{ route('public.commodities.index') }}" @click="open = false" class="block py-2 {{ request()->routeIs('public.commodities.*') ? 'text-[#14532D] font-semibold' : 'text-stone-700 hover:text-[#14532D]' }}">Katalog Komoditas</a>
            <a href="{{ route('public.news.index') }}" @click="open = false" class="block py-2 {{ request()->routeIs('public.news.*') ? 'text-[#14532D] font-semibold' : 'text-stone-700 hover:text-[#14532D]' }}">Berita</a>
            <a href="{{ route('public.announcements.index') }}" @click="open = false" class="block py-2 {{ request()->routeIs('public.announcements.*') ? 'text-[#14532D] font-semibold' : 'text-stone-700 hover:text-[#14532D]' }}">Pengumuman</a>
            <div class="pt-2 border-t border-stone-100">
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="block w-full text-center px-4 py-2.5 rounded-lg bg-[#14532D] text-white font-semibold">Panel Admin</a>
                @else
                    <a href="{{ route('login') }}" class="block w-full text-center px-4 py-2.5 rounded-lg bg-[#14532D] text-white font-semibold">Masuk Admin</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="bg-[#14532D] text-emerald-100 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-12 grid sm:grid-cols-2 lg:grid-cols-4 gap-8 text-sm">
            <div class="sm:col-span-2 space-y-3">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-lg bg-white text-[#14532D] font-bold text-xs flex items-center justify-center">IPN</span>
                    <span class="font-bold text-white text-base">Institut Pertanian Nusantara</span>
                </div>
                <p class="text-emerald-200 text-xs leading-relaxed max-w-md">
                    Perguruan tinggi pertanian modern yang mengembangkan riset agronomi tropis, teknologi pangan berkelanjutan, dan kebun percobaan terpadu.
                </p>
                <p class="text-xs text-emerald-200">Jl. Agroteknologi No. 8, Kawasan Kebun Raya Nusantara &bull; Email: info@ipn.ac.id</p>
            </div>
            <div class="space-y-2">
                <p class="font-semibold text-white">Tautan Akademik</p>
                <ul class="space-y-1.5 text-xs text-emerald-200">
                    <li><a href="{{ route('public.study-programs.index') }}" class="hover:text-white">Program Studi</a></li>
                    <li><a href="{{ route('public.facilities.index') }}" class="hover:text-white">Fasilitas &amp; Lab</a></li>
                    <li><a href="{{ route('public.commodities.index') }}" class="hover:text-white">Katalog Komoditas</a></li>
                </ul>
            </div>
            <div class="space-y-2">
                <p class="font-semibold text-white">Informasi Kampus</p>
                <ul class="space-y-1.5 text-xs text-emerald-200">
                    <li><a href="{{ route('public.news.index') }}" class="hover:text-white">Berita Kampus</a></li>
                    <li><a href="{{ route('public.announcements.index') }}" class="hover:text-white">Pengumuman Resmi</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-white">Portal Admin</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-emerald-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 py-4 flex flex-col sm:flex-row justify-between gap-2 text-xs text-emerald-200">
                <p>&copy; {{ date('Y') }} Institut Pertanian Nusantara (IPN). Hak Cipta Dilindungi.</p>
                <p>Portal Akademik &amp; Katalog Komoditas Kebun Percobaan</p>
            </div>
        </div>
    </footer>
</body>
</html>
