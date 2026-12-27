@extends('layouts.public')

@section('title', 'Katalog Komoditas Kebun Percobaan — IPN')

@section('content')
<section class="max-w-7xl mx-auto px-4 sm:px-6 py-8 sm:py-10 space-y-7">
    <div class="space-y-2">
        <span class="inline-block px-3 py-1 rounded-full bg-[#ECFDF5] text-[#14532D] border border-emerald-200 text-xs font-bold uppercase tracking-wider">Modul Khusus Kebun Percobaan</span>
        <h1 class="text-2xl sm:text-4xl font-extrabold text-[#14532D] leading-tight">Katalog Komoditas Kebun Percobaan</h1>
        <p class="text-sm text-stone-600 max-w-2xl">
            Telusuri varietas tanaman pangan, hortikultura, perkebunan, dan biofarmaka yang sedang dibudidayakan serta diteliti di kebun percobaan Institut Pertanian Nusantara.
        </p>
    </div>

    {{-- Card Pencarian & Filter Menonjol --}}
    <div class="bg-white rounded-2xl border border-stone-200 p-4 sm:p-6 shadow-sm space-y-4">
        <form method="GET" action="{{ route('public.commodities.index') }}" class="flex flex-col sm:flex-row gap-3">
            @if($selectedCategory !== '')
                <input type="hidden" name="category" value="{{ $selectedCategory }}">
            @endif
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama komoditas, nama ilmiah, atau lokasi petak..." class="w-full flex-1 px-4 py-2.5 rounded-xl border border-stone-300 bg-[#FAFAF9] text-stone-900 text-sm focus:outline-none focus:border-[#14532D] focus:ring-2 focus:ring-emerald-200">
            <div class="flex gap-2">
                <button type="submit" class="flex-1 sm:flex-none px-6 py-2.5 rounded-xl bg-[#D97706] hover:bg-amber-700 text-white text-sm font-bold transition">Cari</button>
                @if($search !== '' || $selectedCategory !== '')
                    <a href="{{ route('public.commodities.index') }}" class="px-4 py-2.5 rounded-xl border border-stone-300 text-stone-700 hover:bg-stone-100 text-sm font-semibold">Reset</a>
                @endif
            </div>
        </form>

        <div class="flex flex-wrap items-center gap-2 text-xs font-bold">
            <span class="text-stone-500 mr-1">Filter Kategori:</span>
            <a href="{{ route('public.commodities.index', ['q' => $search ?: null]) }}"
               class="px-4 py-2 rounded-full transition {{ $selectedCategory === '' ? 'bg-[#14532D] text-white shadow-sm' : 'bg-[#ECFDF5] text-[#14532D] border border-emerald-200 hover:bg-emerald-100' }}">
                Semua
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('public.commodities.index', ['category' => $cat, 'q' => $search ?: null]) }}"
                   class="px-4 py-2 rounded-full transition {{ $selectedCategory === $cat ? 'bg-[#14532D] text-white shadow-sm' : 'bg-[#ECFDF5] text-[#14532D] border border-emerald-200 hover:bg-emerald-100' }}">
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
                <div class="relative h-48 bg-[#ECFDF5] flex items-center justify-center overflow-hidden">
                    @if($commodity->image_path)
                        <img src="{{ \App\Support\ImageUploader::url($commodity->image_path) }}" alt="{{ $commodity->name }}" class="w-full h-full object-cover">
                    @else
                        <span class="text-[#14532D] text-xs font-semibold px-4 text-center">{{ $commodity->name }}</span>
                    @endif
                    <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-white/95 text-[#14532D] border border-emerald-200 text-[11px] font-bold shadow-sm">
                        {{ $commodity->category }}
                    </span>
                </div>
                <div class="p-5 space-y-2.5 flex-1 flex flex-col">
                    <div>
                        <h2 class="font-extrabold text-lg text-[#14532D] leading-snug">{{ $commodity->name }}</h2>
                        <p class="text-sm italic text-stone-600 mt-0.5">{{ $commodity->scientific_name }}</p>
                    </div>
                    <p class="text-xs text-stone-600 line-clamp-2 leading-relaxed">{{ $commodity->description }}</p>
                    <div class="pt-3 mt-auto border-t border-stone-100 flex items-center justify-between gap-2 text-xs">
                        <span class="text-stone-600 font-medium truncate">{{ $commodity->plot_location }}</span>
                        <span class="px-2.5 py-1 rounded-full {{ $statusClasses }} font-bold shrink-0">{{ $statusLabel }}</span>
                    </div>
                    <a href="{{ route('public.commodities.show', $commodity->slug) }}" class="text-xs font-bold text-[#14532D] hover:text-[#D97706] transition">Lihat Detail &rarr;</a>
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
