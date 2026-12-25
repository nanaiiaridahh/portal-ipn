@extends('layouts.public')

@section('title', 'Fasilitas Kampus — IPN')

@section('content')
<section class="max-w-7xl mx-auto px-4 sm:px-6 py-10 space-y-8">
    <div class="space-y-3">
        <h1 class="text-2xl sm:text-3xl font-bold text-[#14532D]">Fasilitas &amp; Kebun Percobaan</h1>
        <p class="text-sm text-stone-600">Sarana penunjang praktikum, riset agronomi, dan inovasi pertanian terpadu.</p>
        <div class="flex flex-wrap gap-2 text-xs font-semibold">
            <a href="{{ route('public.facilities.index') }}" class="px-3.5 py-1.5 rounded-full {{ $selectedCategory === '' ? 'bg-[#14532D] text-white' : 'bg-white border border-stone-200 text-stone-700' }}">Semua</a>
            @foreach($categories as $cat)
                <a href="{{ route('public.facilities.index', ['category' => $cat]) }}" class="px-3.5 py-1.5 rounded-full {{ $selectedCategory === $cat ? 'bg-[#14532D] text-white' : 'bg-white border border-stone-200 text-stone-700' }}">{{ $cat }}</a>
            @endforeach
        </div>
    </div>

    <div class="grid sm:grid-cols-2 gap-6">
        @foreach($facilities as $facility)
            <article class="bg-white rounded-2xl p-6 border border-stone-200 shadow-sm space-y-2.5">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-lg font-bold text-stone-900">{{ $facility->name }}</h2>
                    <span class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 text-xs font-semibold">{{ $facility->category }}</span>
                </div>
                <p class="text-xs text-stone-500">Lokasi: {{ $facility->location }}</p>
                <p class="text-sm text-stone-600 leading-relaxed">{{ $facility->description }}</p>
            </article>
        @endforeach
    </div>

    <div>{{ $facilities->links() }}</div>
</section>
@endsection
