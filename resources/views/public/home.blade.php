@extends('layouts.public')

@section('title', 'Institut Pertanian Nusantara (IPN) — Beranda')

@section('content')
    {{-- Hero Section --}}
    <section class="bg-gradient-to-br from-[#14532D] via-[#166534] to-emerald-900 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-14 sm:py-20 grid lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-7 space-y-5">
                <span class="inline-block px-3 py-1 rounded-full bg-amber-400/20 text-amber-200 text-xs font-semibold tracking-wide uppercase">
                    Kampus Pertanian Modern &amp; Berkelanjutan
                </span>
                <h1 class="text-3xl sm:text-5xl font-extrabold leading-tight">
                    Mencetak Inovator Pertanian Berkelanjutan untuk Ketahanan Pangan
                </h1>
                <p class="text-emerald-100 text-sm sm:text-lg max-w-2xl leading-relaxed">
                    Mengintegrasikan riset agronomi, teknologi kebun percobaan presisi, dan pendidikan sarjana serta vokasi untuk membangun agroindustri Indonesia.
                </p>
                <div class="flex flex-wrap gap-3 pt-1">
                    <a href="{{ route('public.commodities.index') }}" class="px-5 py-3 rounded-lg bg-[#D97706] hover:bg-amber-700 text-white font-semibold text-sm transition">
                        Jelajahi Katalog Komoditas
                    </a>
                    <a href="{{ route('public.study-programs.index') }}" class="px-5 py-3 rounded-lg bg-white/10 hover:bg-white/20 border border-white/25 text-white font-semibold text-sm transition">
                        Lihat Program Studi
                    </a>
                </div>
            </div>
            <div class="lg:col-span-5 bg-white/10 border border-white/20 rounded-2xl p-6 space-y-4">
                <p class="text-xs uppercase tracking-wider text-amber-200 font-semibold">Sorotan Kebun Percobaan IPN</p>
                <div class="grid grid-cols-2 gap-3 sm:gap-4">
                    <div class="bg-white/10 rounded-xl p-4">
                        <p class="text-2xl font-bold">42 ha</p>
                        <p class="text-xs text-emerald-100 mt-1">Lahan Kebun Percobaan</p>
                    </div>
                    <div class="bg-white/10 rounded-xl p-4">
                        <p class="text-2xl font-bold">{{ $commodities->count() }}+</p>
                        <p class="text-xs text-emerald-100 mt-1">Komoditas Unggulan</p>
                    </div>
                    <div class="bg-white/10 rounded-xl p-4">
                        <p class="text-2xl font-bold">{{ $studyPrograms->count() }}</p>
                        <p class="text-xs text-emerald-100 mt-1">Program Studi Aktif</p>
                    </div>
                    <div class="bg-white/10 rounded-xl p-4">
                        <p class="text-2xl font-bold">A</p>
                        <p class="text-xs text-emerald-100 mt-1">Akreditasi Unggul</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Sambutan Rektor & Visi-Misi --}}
    <section id="visi-misi" class="max-w-7xl mx-auto px-4 sm:px-6 py-14 grid lg:grid-cols-12 gap-6 sm:gap-8">
        <div class="lg:col-span-6 bg-white rounded-2xl p-6 sm:p-8 border border-stone-200 shadow-sm space-y-4">
            <span class="text-xs font-semibold uppercase tracking-wider text-[#D97706]">Sambutan Rektor</span>
            <h2 class="text-2xl font-bold text-[#14532D]">Selamat Datang di Institut Pertanian Nusantara</h2>
            <p class="text-stone-600 text-sm leading-relaxed">
                Institut Pertanian Nusantara hadir menjawab tantangan ketahanan pangan dan perubahan iklim melalui pendidikan tinggi berbasis riset terapan. Melalui laboratorium terpadu dan kebun percobaan seluas 42 hektar, mahasiswa belajar langsung dari pembibitan hingga hilirisasi pascapanen.
            </p>
            <div class="pt-2 border-t border-stone-100">
                <p class="text-sm font-bold text-stone-900">Prof. Dr. Ir. Hendra Wijaya, M.Agr.</p>
                <p class="text-xs text-stone-500">Rektor Institut Pertanian Nusantara</p>
            </div>
        </div>

        <div class="lg:col-span-6 bg-[#ECFDF5] rounded-2xl p-6 sm:p-8 border border-emerald-200 space-y-4">
            <span class="text-xs font-semibold uppercase tracking-wider text-[#14532D]">Visi &amp; Misi Institusi</span>
            <div>
                <h3 class="text-xl font-bold text-[#14532D]">Visi 2030</h3>
                <p class="text-sm text-stone-700 mt-1">Menjadi pusat unggulan pendidikan dan riset pertanian tropis berkelanjutan di tingkat Asia Tenggara.</p>
            </div>
            <div>
                <h4 class="text-sm font-bold text-[#14532D] mb-2">Misi Strategis</h4>
                <ul class="text-sm text-stone-700 space-y-1.5 list-disc pl-5">
                    <li>Menyelenggarakan pendidikan agronomi, agribisnis, dan teknologi pangan berbasis praktik lapangan.</li>
                    <li>Mengembangkan varietas serta komoditas unggul melalui kebun percobaan kampus.</li>
                    <li>Mendorong hilirisasi inovasi pertanian bersama mitra industri dan kelompok tani.</li>
                </ul>
            </div>
        </div>
    </section>

    {{-- Modul Khusus: Katalog Komoditas Kebun Percobaan --}}
    <section class="bg-white border-y border-stone-200 py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 space-y-8">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <span class="text-xs font-semibold uppercase tracking-wider text-[#D97706]">Modul Khusus Kebun Percobaan</span>
                    <h2 class="text-2xl sm:text-3xl font-bold text-[#14532D] mt-1">Katalog Komoditas Unggulan</h2>
                </div>
                <a href="{{ route('public.commodities.index') }}" class="text-sm font-semibold text-[#14532D] hover:underline">
                    Lihat Semua Komoditas &rarr;
                </a>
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
                    <article class="rounded-2xl border border-stone-200 overflow-hidden bg-white shadow-sm hover:shadow-md transition flex flex-col">
                        <div class="h-48 bg-[#ECFDF5] flex items-center justify-center overflow-hidden">
                            @if($commodity->image_path)
                                <img src="{{ \App\Support\ImageUploader::url($commodity->image_path) }}" alt="{{ $commodity->name }}" class="w-full h-full object-cover">
                            @else
                                <span class="text-[#14532D] text-xs font-semibold px-4 text-center">{{ $commodity->name }}</span>
                            @endif
                        </div>
                        <div class="p-5 space-y-2.5 flex-1 flex flex-col">
                            <div class="flex items-center justify-between gap-2 text-xs">
                                <span class="px-2.5 py-1 rounded-full bg-[#ECFDF5] text-[#14532D] border border-emerald-300 font-bold">{{ $commodity->category }}</span>
                                <span class="px-2.5 py-1 rounded-full {{ $statusClasses }} font-bold uppercase tracking-wide">{{ $statusLabel }}</span>
                            </div>
                            <div>
                                <h3 class="font-extrabold text-lg text-[#14532D] leading-snug">{{ $commodity->name }}</h3>
                                <p class="text-sm italic text-stone-600 mt-0.5">{{ $commodity->scientific_name }}</p>
                            </div>
                            <p class="text-xs text-stone-600">{{ $commodity->plot_location }} &bull; {{ $commodity->harvest_season }}</p>
                            <div class="pt-2 mt-auto border-t border-stone-100">
                                <a href="{{ route('public.commodities.show', $commodity->slug) }}" class="text-sm font-bold text-[#14532D] hover:text-[#D97706] transition">Lihat Detail &rarr;</a>
                            </div>
                        </div>
                    </article>
                @empty
                    <p class="text-sm text-stone-500 col-span-full">Belum ada data komoditas.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Program Studi & Fasilitas --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 py-14 grid lg:grid-cols-2 gap-10">
        <div class="space-y-5">
            <div class="flex items-center justify-between">
                <h2 class="text-2xl font-bold text-[#14532D]">Program Studi</h2>
                <a href="{{ route('public.study-programs.index') }}" class="text-sm font-semibold text-[#14532D] hover:underline">Semua Prodi &rarr;</a>
            </div>
            <div class="space-y-3">
                @foreach($studyPrograms as $program)
                    <a href="{{ route('public.study-programs.show', $program->slug) }}" class="block bg-white rounded-xl p-4 border border-stone-200 hover:border-[#14532D] transition">
                        <div class="flex items-center justify-between gap-2">
                            <h3 class="font-bold text-stone-900">{{ $program->name }}</h3>
                            <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-[#14532D] text-xs font-semibold shrink-0">{{ $program->degree }} &bull; {{ $program->accreditation }}</span>
                        </div>
                        <p class="text-xs text-stone-600 mt-1.5 line-clamp-2">{{ $program->description }}</p>
                    </a>
                @endforeach
            </div>
        </div>

        <div class="space-y-5">
            <div class="flex items-center justify-between">
                <h2 class="text-2xl font-bold text-[#14532D]">Fasilitas Kampus</h2>
                <a href="{{ route('public.facilities.index') }}" class="text-sm font-semibold text-[#14532D] hover:underline">Semua Fasilitas &rarr;</a>
            </div>
            <div class="space-y-3">
                @foreach($facilities as $facility)
                    <div class="bg-white rounded-xl p-4 border border-stone-200">
                        <div class="flex items-center justify-between gap-2">
                            <h3 class="font-bold text-stone-900">{{ $facility->name }}</h3>
                            <span class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 text-xs font-semibold shrink-0">{{ $facility->category }}</span>
                        </div>
                        <p class="text-xs text-stone-500 mt-1">Lokasi: {{ $facility->location }}</p>
                        <p class="text-xs text-stone-600 mt-1.5">{{ $facility->description }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Berita & Pengumuman --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 pb-8 grid lg:grid-cols-12 gap-8">
        <div class="lg:col-span-7 space-y-5">
            <div class="flex items-center justify-between">
                <h2 class="text-2xl font-bold text-[#14532D]">Berita Terbaru</h2>
                <a href="{{ route('public.news.index') }}" class="text-sm font-semibold text-[#14532D] hover:underline">Semua Berita &rarr;</a>
            </div>
            <div class="space-y-4">
                @foreach($newsList as $item)
                    <article class="bg-white rounded-xl p-5 border border-stone-200 space-y-2">
                        <p class="text-xs text-stone-500">{{ optional($item->published_at)->format('d M Y') }}</p>
                        <h3 class="font-bold text-lg text-stone-900">
                            <a href="{{ route('public.news.show', $item->slug) }}" class="hover:text-[#14532D]">{{ $item->title }}</a>
                        </h3>
                        <p class="text-sm text-stone-600">{{ $item->excerpt }}</p>
                    </article>
                @endforeach
            </div>
        </div>

        <div class="lg:col-span-5 space-y-5">
            <div class="flex items-center justify-between">
                <h2 class="text-2xl font-bold text-[#14532D]">Pengumuman</h2>
                <a href="{{ route('public.announcements.index') }}" class="text-sm font-semibold text-[#14532D] hover:underline">Semua &rarr;</a>
            </div>
            <div class="bg-[#ECFDF5] rounded-2xl p-5 border border-emerald-200 divide-y divide-emerald-200">
                @foreach($announcements as $item)
                    <div class="py-3 first:pt-0 last:pb-0 space-y-1">
                        <p class="text-xs font-semibold text-[#D97706]">{{ optional($item->published_at)->format('d M Y') }}</p>
                        <a href="{{ route('public.announcements.show', $item->slug) }}" class="block font-semibold text-sm text-[#14532D] hover:underline">{{ $item->title }}</a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
