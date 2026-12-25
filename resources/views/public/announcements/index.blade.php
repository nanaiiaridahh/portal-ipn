@extends('layouts.public')

@section('title', 'Pengumuman Resmi — IPN')

@section('content')
<section class="max-w-5xl mx-auto px-4 sm:px-6 py-10 space-y-8">
    <div>
        <h1 class="text-2xl sm:text-3xl font-bold text-[#14532D]">Pengumuman Resmi</h1>
        <p class="text-sm text-stone-600 mt-1">Informasi akademik dan agenda resmi Institut Pertanian Nusantara.</p>
    </div>

    <div class="space-y-4">
        @foreach($announcements as $item)
            <article class="bg-white rounded-2xl p-5 sm:p-6 border border-stone-200 shadow-sm space-y-2">
                <p class="text-xs font-semibold text-[#D97706]">{{ optional($item->published_at)->format('d M Y') }}</p>
                <h2 class="text-lg font-bold text-stone-900">
                    <a href="{{ route('public.announcements.show', $item->slug) }}" class="hover:text-[#14532D]">{{ $item->title }}</a>
                </h2>
                <p class="text-sm text-stone-600 line-clamp-2">{{ $item->content }}</p>
            </article>
        @endforeach
    </div>

    <div>{{ $announcements->links() }}</div>
</section>
@endsection
