@extends('layouts.public')

@section('title', $program->name . ' — Program Studi IPN')

@section('content')
<section class="max-w-4xl mx-auto px-4 sm:px-6 py-10 space-y-6">
    <a href="{{ route('public.study-programs.index') }}" class="text-xs font-semibold text-[#14532D] hover:underline">&larr; Kembali ke Program Studi</a>
    <div class="bg-white rounded-2xl p-6 sm:p-8 border border-stone-200 shadow-sm space-y-4">
        <div class="flex flex-wrap gap-2">
            <span class="px-3 py-1 rounded-full bg-emerald-100 text-[#14532D] text-xs font-semibold">Jenjang {{ $program->degree }}</span>
            <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-800 text-xs font-semibold">Akreditasi {{ $program->accreditation }}</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-bold text-[#14532D]">{{ $program->name }}</h1>
        <p class="text-sm text-stone-700 leading-relaxed whitespace-pre-line">{{ $program->description }}</p>
    </div>
</section>
@endsection
