@extends('layouts.public')

@section('title', 'Katalog Komoditas Kebun Percobaan — IPN')

@section('content')
<section class="max-w-7xl mx-auto px-4 sm:px-6 py-8 sm:py-12 space-y-8">
    <div class="bg-gradient-to-br from-[#14532D] to-[#166534] text-white rounded-2xl p-6 sm:p-8 space-y-5 shadow-sm">
        <div class="space-y-2">
            <span class="inline-block px-3 py-1 rounded-full bg-amber-400/20 text-amber-200 text-xs font-bold uppercase tracking-wider">Modul Khusus Kebun Percobaan</span>
            <h1 class="text-2xl sm:text-4xl font-extrabold leading-tight">Katalog Komoditas Kebun Percobaan</h1>
            <p class="text-sm sm:text-base text-emerald-100 max-w-2xl">
                Eksplorasi varietas tanaman pangan, hortikultura, perkebunan, dan biofarmaka yang dikembangkan di lahan percobaan Institut Pertanian Nusantara.
            </p>
        </div>

        <form method="GET" action="{{ route('public.commodities.index') }}" class="bg-white/10 p-3 sm:p-4 rounded-xl border border-white/20 flex flex-col sm:flex-row gap-3">
            @if($selectedCategory !== '')
                <input type="hidden" name="category" value="{{ $selectedCategory }}">
            @endif
            <div class="relative flex-1">
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama komoditas, nama ilmiah, atau lokasi petak..." class="w-full px-4 py-3 rounded-lg text-stone-900 bg-white text-sm font-medium shadow-sm focus:outline-none focus:ring-2 focus:ring-[#D97706]">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 sm:flex-none px-6 py-3 rounded-lg bg-[#D97706] hover:bg-amber-700 text-white text-sm font-bold shadow-sm transition">Cari Komoditas</button>
                @if($search !== '' || $selectedCategory !== '')
                    <a href="{{ route('public.commodities.index') }}" class="px-4 py-3 rounded-lg bg-white/15 hover:bg-white/25 text-white text-sm font-semibold">Reset</a>
                @endif
            </div>
        </form>

        <div class="flex flex-wrap items-center gap-2 pt-1 text-xs font-bold">
            <span class="text-emerald-200 mr-1">Kategori:</span>
            <a href="{{ route('public.commodities.index', ['q' => $search ?: null]) }}"
               class="px-4 py-2 rounded-full transition {{ $selectedCategory === '' ? 'bg-[#D97706] text-white ring-2 ring-amber-300 shadow-sm' : 'bg-white/15 text-white border border-white/20 hover:bg-white/25' }}">
                Semua
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('public.commodities.index', ['category' => $cat, 'q' => $search ?: null]) }}"
                   class="px-4 py-2 rounded-full transition {{ $selectedCategory === $cat ? 'bg-[#D97706] text-white ring-2 ring-amber-300 shadow-sm' : 'bg-white/15 text-white border border-white/20 hover:bg-white/25' }}">
                    {{ $cat }}
                </a>
            @endforeach
        </div>
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($commodities as $commodity)
            @php
                $statusLabel = match ($commodity->status) {
                    'panen' => 'Siap Panen',
                    'uji_coba' => 'Uji Coba',
                    default => 'Aktif',
                };
                $statusClasses = match ($commodity->status) {
                    'panen' => 'bg-[#D97706] text-white',
                    'uji_coba' => 'bg-stone-700 text-white',
                    default => 'bg-[#166534] text-white',
                };
            @endphp
            <article class="bg-white rounded-2xl border border-stone-200 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
                <div class="h-48 bg-[#ECFDF5] flex items-center justify-center overflow-hidden">
                    @if($commodity->image_path)
                        <img src="{{ \App\Support\ImageUploader::url($commodity->image_path) }}" alt="{{ $commodity->name }}" class="w-full h-full object-cover">
                    @else
                        <span class="text-[#14532D] text-xs font-semibold px-4 text-center">{{ $commodity->name }}</span>
                    @endif
                </div>
                <div class="p-5 space-y-2.5 flex-1 flex flex-col">
                    <div class="flex items-center justify-between gap-2 text-xs">
                        <span class="px-2.5 py-1 rounded-full bg-[#ECFDF5] text-[#14532D] border border-emerald-300 font-bold">{{ $commodity->category }}</span>
                        <span class="px-2.5 py-1 rounded-full {{ $statusClasses }} font-bold uppercase tracking-wide">{{ $statusLabel }}</span>
                    </div>
                    <div>
                        <h2 class="font-extrabold text-lg text-[#14532D] leading-snug">{{ $commodity->name }}</h2>
                        <p class="text-sm italic text-stone-600 mt-0.5">{{ $commodity->scientific_name }}</p>
                    </div>
                    <p class="text-xs text-stone-600 font-medium">{{ $commodity->plot_location }} &bull; {{ $commodity->harvest_season }}</p>
                    <p class="text-xs text-stone-600 line-clamp-2 leading-relaxed">{{ $commodity->description }}</p>
                    <div class="pt-2 mt-auto border-t border-stone-100">
                        <a href="{{ route('public.commodities.show', $commodity->slug) }}" class="text-sm font-bold text-[#14532D] hover:text-[#D97706] transition">Lihat Detail &rarr;</a>
                    </div>
                </div>
            </article>
        @empty
            <div class="col-span-full bg-white rounded-2xl p-8 border border-stone-200 text-center text-sm text-stone-500">
                Tidak ada komoditas yang sesuai dengan pencarian Anda.
            </div>
        @endforelse
    </div>

    <div>
        {{ $commodities->links() }}
    </div>
</section>
@endsection
