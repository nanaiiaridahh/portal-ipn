@extends('layouts.public')

@section('title', $news->title . ' — Berita IPN')

@section('content')
<article class="max-w-4xl mx-auto px-4 sm:px-6 py-10 space-y-6">
    <a href="{{ route('public.news.index') }}" class="text-xs font-semibold text-[#14532D] hover:underline">&larr; Kembali ke Berita</a>
    <div class="bg-white rounded-2xl p-6 sm:p-8 border border-stone-200 shadow-sm space-y-5">
        <p class="text-xs text-stone-500">{{ optional($news->published_at)->format('d M Y') }} &bull; Oleh {{ $news->author?->name ?? 'Redaksi IPN' }}</p>
        <h1 class="text-2xl sm:text-3xl font-bold text-[#14532D]">{{ $news->title }}</h1>
        @if($news->image_path)
            <img src="{{ \App\Support\ImageUploader::url($news->image_path) }}" alt="{{ $news->title }}" class="w-full max-h-96 object-cover rounded-xl">
        @endif
        <p class="text-sm font-medium text-stone-700 bg-[#ECFDF5] p-4 rounded-xl border border-emerald-200">{{ $news->excerpt }}</p>
        <div class="text-sm text-stone-700 leading-relaxed whitespace-pre-line">{{ $news->content }}</div>
    </div>
</article>
@endsection
