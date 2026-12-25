@extends('layouts.public')

@section('title', $announcement->title . ' — Pengumuman IPN')

@section('content')
<article class="max-w-4xl mx-auto px-4 sm:px-6 py-10 space-y-6">
    <a href="{{ route('public.announcements.index') }}" class="text-xs font-semibold text-[#14532D] hover:underline">&larr; Kembali ke Pengumuman</a>
    <div class="bg-white rounded-2xl p-6 sm:p-8 border border-stone-200 shadow-sm space-y-4">
        <p class="text-xs font-semibold text-[#D97706]">Diterbitkan {{ optional($announcement->published_at)->format('d M Y') }}</p>
        <h1 class="text-2xl sm:text-3xl font-bold text-[#14532D]">{{ $announcement->title }}</h1>
        <div class="text-sm text-stone-700 leading-relaxed whitespace-pre-line">{{ $announcement->content }}</div>
    </div>
</article>
@endsection
