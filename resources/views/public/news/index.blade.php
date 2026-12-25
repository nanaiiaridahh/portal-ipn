@extends('layouts.public')

@section('title', 'Berita Kampus — IPN')

@section('content')
<section class="max-w-7xl mx-auto px-4 sm:px-6 py-10 space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-[#14532D]">Berita Institut Pertanian Nusantara</h1>
            <p class="text-sm text-stone-600 mt-1">Liputan kegiatan akademik, panen raya, dan riset kebun percobaan.</p>
        </div>
        <form method="GET" action="{{ route('public.news.index') }}" class="flex gap-2">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari berita..." class="px-3.5 py-2 rounded-lg border border-stone-300 bg-white text-sm">
            <button type="submit" class="px-4 py-2 rounded-lg bg-[#14532D] text-white text-sm font-semibold">Cari</button>
        </form>
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($newsList as $item)
            <article class="bg-white rounded-2xl border border-stone-200 overflow-hidden shadow-sm flex flex-col">
                @if($item->image_path)
                    <img src="{{ \App\Support\ImageUploader::url($item->image_path) }}" alt="{{ $item->title }}" class="h-44 w-full object-cover">
                @endif
                <div class="p-5 space-y-2.5 flex-1 flex flex-col">
                    <p class="text-xs text-stone-500">{{ optional($item->published_at)->format('d M Y') }} &bull; {{ $item->author?->name }}</p>
                    <h2 class="font-bold text-lg text-stone-900">{{ $item->title }}</h2>
                    <p class="text-sm text-stone-600 line-clamp-3">{{ $item->excerpt }}</p>
                    <div class="pt-2 mt-auto">
                        <a href="{{ route('public.news.show', $item->slug) }}" class="text-sm font-semibold text-[#14532D] hover:underline">Baca Selengkapnya &rarr;</a>
                    </div>
                </div>
            </article>
        @empty
            <p class="text-sm text-stone-500 col-span-full">Belum ada berita ditemukan.</p>
        @endforelse
    </div>

    <div>{{ $newsList->links() }}</div>
</section>
@endsection
