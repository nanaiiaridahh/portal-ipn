@extends('layouts.public')

@section('title', $commodity->name . ' — Katalog Komoditas IPN')

@section('content')
<section class="max-w-5xl mx-auto px-4 sm:px-6 py-10 space-y-8">
    <nav class="text-xs text-stone-500 flex flex-wrap gap-1.5">
        <a href="{{ route('home') }}" class="hover:text-[#14532D]">Beranda</a>
        <span>/</span>
        <a href="{{ route('public.commodities.index') }}" class="hover:text-[#14532D]">Katalog Komoditas</a>
        <span>/</span>
        <span class="text-[#14532D] font-semibold">{{ $commodity->name }}</span>
    </nav>

    <div class="bg-white rounded-2xl border border-stone-200 p-6 sm:p-8 grid lg:grid-cols-12 gap-8 shadow-sm">
        <div class="lg:col-span-5 h-64 sm:h-80 rounded-xl bg-emerald-100 flex items-center justify-center overflow-hidden">
            @if($commodity->image_path)
                <img src="{{ \App\Support\ImageUploader::url($commodity->image_path) }}" alt="{{ $commodity->name }}" class="w-full h-full object-cover">
            @else
                <span class="text-emerald-800 text-sm font-semibold px-4 text-center">{{ $commodity->name }}</span>
            @endif
        </div>

        <div class="lg:col-span-7 space-y-4">
            <div class="flex flex-wrap items-center gap-2">
                <span class="px-3 py-1 rounded-full bg-emerald-100 text-[#14532D] text-xs font-semibold">{{ $commodity->category }}</span>
                <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-800 text-xs font-semibold uppercase">{{ str_replace('_', ' ', $commodity->status) }}</span>
            </div>

            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-[#14532D]">{{ $commodity->name }}</h1>
                <p class="text-sm italic text-stone-500 mt-1">{{ $commodity->scientific_name }}</p>
            </div>

            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm bg-[#FAFAF9] p-4 rounded-xl border border-stone-200">
                <div>
                    <dt class="text-xs text-stone-500">Lokasi Petak Kebun</dt>
                    <dd class="font-semibold text-stone-900">{{ $commodity->plot_location }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-stone-500">Musim / Siklus Panen</dt>
                    <dd class="font-semibold text-stone-900">{{ $commodity->harvest_season }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-stone-500">Status Budidaya</dt>
                    <dd class="font-semibold text-amber-700 uppercase">{{ str_replace('_', ' ', $commodity->status) }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-stone-500">Kode Slug</dt>
                    <dd class="font-mono text-xs text-stone-700">{{ $commodity->slug }}</dd>
                </div>
            </dl>

            <div class="space-y-1.5">
                <h2 class="text-sm font-bold text-stone-800">Deskripsi Agronomis</h2>
                <p class="text-sm text-stone-700 leading-relaxed whitespace-pre-line">{{ $commodity->description }}</p>
            </div>
        </div>
    </div>

    @if($related->isNotEmpty())
        <div class="space-y-4">
            <h2 class="text-xl font-bold text-[#14532D]">Komoditas Sejenis</h2>
            <div class="grid sm:grid-cols-3 gap-4">
                @foreach($related as $item)
                    <a href="{{ route('public.commodities.show', $item->slug) }}" class="bg-white rounded-xl p-4 border border-stone-200 hover:border-[#14532D] transition">
                        <h3 class="font-bold text-stone-900">{{ $item->name }}</h3>
                        <p class="text-xs italic text-stone-500">{{ $item->scientific_name }}</p>
                        <p class="text-xs text-stone-600 mt-1">{{ $item->plot_location }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</section>
@endsection
