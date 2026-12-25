@extends('layouts.public')

@section('title', 'Program Studi — Institut Pertanian Nusantara (IPN)')

@section('content')
<section class="max-w-7xl mx-auto px-4 sm:px-6 py-10 space-y-8">
    <div class="space-y-2">
        <h1 class="text-2xl sm:text-3xl font-bold text-[#14532D]">Program Studi IPN</h1>
        <p class="text-sm text-stone-600">Pilihan program pendidikan sarjana dan vokasi di bidang pertanian modern.</p>
    </div>

    <div class="grid sm:grid-cols-2 gap-6">
        @foreach($studyPrograms as $program)
            <article class="bg-white rounded-2xl p-6 border border-stone-200 shadow-sm space-y-3">
                <div class="flex items-center justify-between gap-2">
                    <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-[#14532D] text-xs font-semibold">{{ $program->degree }}</span>
                    <span class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 text-xs font-semibold">Akreditasi {{ $program->accreditation }}</span>
                </div>
                <h2 class="text-xl font-bold text-stone-900">{{ $program->name }}</h2>
                <p class="text-sm text-stone-600 leading-relaxed">{{ $program->description }}</p>
                <a href="{{ route('public.study-programs.show', $program->slug) }}" class="inline-block text-sm font-semibold text-[#14532D] hover:underline">Detail Program Studi &rarr;</a>
            </article>
        @endforeach
    </div>

    <div>{{ $studyPrograms->links() }}</div>
</section>
@endsection
