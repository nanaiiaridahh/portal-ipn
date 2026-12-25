@extends('layouts.public')

@section('title', 'Katalog Komoditas Kebun Percobaan — IPN')

@section('content')
<section class="max-w-7xl mx-auto px-4 sm:px-6 py-10 space-y-8">
    <div class="bg-[#14532D] text-white rounded-2xl p-6 sm:p-8 space-y-4">
        <span class="text-xs font-semibold uppercase tracking-wider text-amber-300">Modul Khusus Kebun Percobaan</span>
        <h1 class="text-2xl sm:text-3xl font-bold">Katalog Komoditas Kebun Percobaan</h1>
        <p class="text-sm text-emerald-100 max-w-2xl">
            Eksplorasi varietas tanaman pangan, hortikultura, perkebunan, dan biofarmaka yang dikembangkan di lahan percobaan Institut Pertanian Nusantara.
        </p>

        <form method="GET" action="{{ route('public.commodities.index') }}" class="flex flex-col sm:flex-row gap-3 pt-2">
            @if($selectedCategory !== '')
                <input type="hidden" name="category" value="{{ $selectedCategory }}">
            @endif
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama komoditas, nama ilmiah, atau lokasi petak..." class="w-full sm:max-w-md px-4 py-2.5 rounded-lg text-stone-900 bg-white text-sm focus:outline-none">
            <button type="submit" class="px-5 py-2.5 rounded-lg bg-[#D97706] hover:bg-amber-700 text-white text-sm font-semibold">Cari Komoditas</button>
        </form>

        <div class="flex flex-wrap gap-2 pt-1 text-xs font-semibold">
            <a href="{{ route('public.commodities.index', ['q' => $search ?: null]) }}"
               class="px-3.5 py-1.5 rounded-full {{ $selectedCategory === '' ? 'bg-white text-[#14532D]' : 'bg-white/15 text-white hover:bg-white/25' }}">
                Semua
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('public.commodities.index', ['category' => $cat, 'q' => $search ?: null]) }}"
                   class="px-3.5 py-1.5 rounded-full {{ $selectedCategory === $cat ? 'bg-white text-[#14532D]' : 'bg-white/15 text-white hover:bg-white/25' }}">
                    {{ $cat }}
                </a>
            @endforeach
        </div>
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($commodities as $commodity)
            <article class="bg-white rounded-2xl border border-stone-200 overflow-hidden shadow-sm flex flex-col">
                <div class="h-44 bg-emerald-100 flex items-center justify-center overflow-hidden">
                    @if($commodity->image_path)
                        <img src="{{ \App\Support\ImageUploader::url($commodity->image_path) }}" alt="{{ $commodity->name }}" class="w-full h-full object-cover">
                    @else
                        <span class="text-emerald-800 text-xs font-semibold px-4 text-center">{{ $commodity->name }}</span>
                    @endif
                </div>
                <div class="p-5 space-y-2.5 flex-1 flex flex-col">
                    <div class="flex items-center justify-between gap-2 text-xs">
                        <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-[#14532D] font-semibold">{{ $commodity->category }}</span>
                        <span class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 font-semibold uppercase">{{ str_replace('_', ' ', $commodity->status) }}</span>
                    </div>
                    <h2 class="font-bold text-lg text-stone-900">{{ $commodity->name }}</h2>
                    <p class="text-xs italic text-stone-500">{{ $commodity->scientific_name }}</p>
                    <p class="text-xs text-stone-600">{{ $commodity->plot_location }} &bull; {{ $commodity->harvest_season }}</p>
                    <p class="text-xs text-stone-600 line-clamp-2">{{ $commodity->description }}</p>
                    <div class="pt-2 mt-auto">
                        <a href="{{ route('public.commodities.show', $commodity->slug) }}" class="text-sm font-semibold text-[#14532D] hover:underline">Lihat Detail &rarr;</a>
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
