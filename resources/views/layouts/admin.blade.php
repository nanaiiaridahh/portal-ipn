<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel — IPN')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body x-data="{ sidebarOpen: false }" class="bg-stone-100 text-stone-900 antialiased min-h-screen flex flex-col md:flex-row">
    {{-- Mobile Topbar --}}
    <header class="md:hidden bg-[#14532D] text-white px-4 h-14 flex items-center justify-between">
        <span class="font-bold text-sm">Admin IPN ({{ strtoupper(auth()->user()->role) }})</span>
        <button @click="sidebarOpen = !sidebarOpen" type="button" class="px-3 py-1.5 rounded bg-white/15 text-xs font-semibold">Menu</button>
    </header>

    {{-- Sidebar --}}
    <aside :class="sidebarOpen ? 'block' : 'hidden md:flex'" class="w-full md:w-64 bg-[#14532D] text-white p-5 flex-col justify-between shrink-0">
        <div class="space-y-6">
            <div class="hidden md:block">
                <p class="font-bold text-lg">Portal Admin IPN</p>
                <p class="text-xs text-emerald-200 mt-0.5">{{ auth()->user()->name }}</p>
            </div>

            <nav class="space-y-1 text-sm">
                <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-white/20 font-semibold' : 'hover:bg-white/10' }}">Dashboard</a>
                <a href="{{ route('admin.commodities.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.commodities.*') ? 'bg-white/20 font-semibold' : 'hover:bg-white/10' }}">Katalog Komoditas</a>
                <a href="{{ route('admin.news.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.news.*') ? 'bg-white/20 font-semibold' : 'hover:bg-white/10' }}">Berita</a>
                <a href="{{ route('admin.announcements.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.announcements.*') ? 'bg-white/20 font-semibold' : 'hover:bg-white/10' }}">Pengumuman</a>

                @if(auth()->user()->isAdmin())
                    <div class="pt-3 mt-3 border-t border-emerald-800 space-y-1">
                        <p class="px-3 text-[11px] uppercase tracking-wider text-emerald-300 font-semibold">Master Admin</p>
                        <a href="{{ route('admin.study-programs.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.study-programs.*') ? 'bg-white/20 font-semibold' : 'hover:bg-white/10' }}">Program Studi</a>
                        <a href="{{ route('admin.facilities.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.facilities.*') ? 'bg-white/20 font-semibold' : 'hover:bg-white/10' }}">Fasilitas</a>
                        <a href="{{ route('admin.users.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.users.*') ? 'bg-white/20 font-semibold' : 'hover:bg-white/10' }}">Manajemen Pengguna</a>
                    </div>
                @endif
            </nav>
        </div>

        <div class="pt-6 border-t border-emerald-800 space-y-3 text-xs">
            <div class="flex items-center justify-between">
                <span class="text-emerald-200">Role:</span>
                <span class="px-2 py-0.5 rounded bg-amber-400/20 text-amber-200 font-semibold uppercase">{{ auth()->user()->role }}</span>
            </div>
            <a href="{{ route('home') }}" class="block text-emerald-200 hover:text-white">&larr; Lihat Portal Publik</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left px-3 py-2 rounded-lg bg-white/10 hover:bg-white/20 text-white font-semibold">Keluar</button>
            </form>
        </div>
    </aside>

    {{-- Main Content --}}
    <main class="flex-1 p-4 sm:p-8 space-y-6 overflow-x-hidden">
        @if(session('success'))
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm font-medium">
                {{ session('error') }}
            </div>
        @endif
        @if($errors->any())
            <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
