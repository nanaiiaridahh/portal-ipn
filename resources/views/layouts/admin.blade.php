<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel — IPN')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body x-data="{ sidebarOpen: false }" class="bg-[#FAFAF9] text-stone-900 antialiased min-h-screen flex flex-col md:flex-row overflow-x-hidden">
    {{-- Mobile Topbar --}}
    <header class="md:hidden bg-[#14532D] text-white px-4 h-14 flex items-center justify-between shadow-sm">
        <span class="font-bold text-sm">Admin IPN ({{ strtoupper(auth()->user()->role) }})</span>
        <button @click="sidebarOpen = !sidebarOpen" type="button" class="px-3 py-1.5 rounded-lg bg-[#166534] border border-emerald-500/40 text-xs font-semibold">Menu</button>
    </header>

    {{-- Sidebar --}}
    <aside :class="sidebarOpen ? 'block' : 'hidden md:flex'" class="w-full md:w-64 bg-[#14532D] text-white p-5 flex-col justify-between shrink-0 shadow-lg">
        <div class="space-y-6">
            <div class="hidden md:block pb-4 border-b border-emerald-800/80">
                <p class="font-extrabold text-lg tracking-tight">Portal Admin IPN</p>
                <p class="text-xs text-emerald-200 mt-0.5">{{ auth()->user()->name }}</p>
            </div>

            <nav class="space-y-1.5 text-sm">
                <a href="{{ route('admin.dashboard') }}" class="block px-3.5 py-2.5 rounded-lg transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#166534] border-l-4 border-[#D97706] font-bold text-white shadow-sm' : 'text-emerald-100 hover:bg-[#166534]/60' }}">Dashboard</a>
                <a href="{{ route('admin.commodities.index') }}" class="block px-3.5 py-2.5 rounded-lg transition {{ request()->routeIs('admin.commodities.*') ? 'bg-[#166534] border-l-4 border-[#D97706] font-bold text-white shadow-sm' : 'text-emerald-100 hover:bg-[#166534]/60' }}">Katalog Komoditas</a>
                <a href="{{ route('admin.news.index') }}" class="block px-3.5 py-2.5 rounded-lg transition {{ request()->routeIs('admin.news.*') ? 'bg-[#166534] border-l-4 border-[#D97706] font-bold text-white shadow-sm' : 'text-emerald-100 hover:bg-[#166534]/60' }}">Berita</a>
                <a href="{{ route('admin.announcements.index') }}" class="block px-3.5 py-2.5 rounded-lg transition {{ request()->routeIs('admin.announcements.*') ? 'bg-[#166534] border-l-4 border-[#D97706] font-bold text-white shadow-sm' : 'text-emerald-100 hover:bg-[#166534]/60' }}">Pengumuman</a>

                @if(auth()->user()->isAdmin())
                    <div class="pt-3 mt-3 border-t border-emerald-800 space-y-1.5">
                        <p class="px-3.5 text-[11px] uppercase tracking-wider text-amber-300 font-bold">Master Admin</p>
                        <a href="{{ route('admin.study-programs.index') }}" class="block px-3.5 py-2.5 rounded-lg transition {{ request()->routeIs('admin.study-programs.*') ? 'bg-[#166534] border-l-4 border-[#D97706] font-bold text-white shadow-sm' : 'text-emerald-100 hover:bg-[#166534]/60' }}">Program Studi</a>
                        <a href="{{ route('admin.facilities.index') }}" class="block px-3.5 py-2.5 rounded-lg transition {{ request()->routeIs('admin.facilities.*') ? 'bg-[#166534] border-l-4 border-[#D97706] font-bold text-white shadow-sm' : 'text-emerald-100 hover:bg-[#166534]/60' }}">Fasilitas</a>
                        <a href="{{ route('admin.users.index') }}" class="block px-3.5 py-2.5 rounded-lg transition {{ request()->routeIs('admin.users.*') ? 'bg-[#166534] border-l-4 border-[#D97706] font-bold text-white shadow-sm' : 'text-emerald-100 hover:bg-[#166534]/60' }}">Manajemen Pengguna</a>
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
