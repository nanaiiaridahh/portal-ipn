@extends('layouts.public')

@section('title', 'Institut Pertanian Nusantara (IPN) — Beranda')

@section('content')
    {{-- Hero Section (Rounded Emerald Card + Foto Kebun Percobaan) --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 pt-6 sm:pt-8">
        <div class="bg-gradient-to-br from-[#14532D] via-[#166534] to-emerald-950 text-white rounded-3xl p-6 sm:p-10 lg:p-12 grid lg:grid-cols-12 gap-8 items-center shadow-md">
            <div class="lg:col-span-7 space-y-5">
                <span class="inline-block px-3.5 py-1 rounded-full bg-amber-400/20 text-amber-200 text-xs font-bold tracking-wide">
                    Kampus Pertanian Berkelanjutan Unggul
                </span>
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold leading-tight">
                    Mencetak Inovator Pertanian Berkelanjutan untuk Ketahanan Pangan
                </h1>
                <p class="text-emerald-100 text-sm sm:text-base max-w-xl leading-relaxed">
                    Institut Pertanian Nusantara (IPN) memadukan riset agronomi tropis, teknologi pertanian presisi, dan pengembangan komoditas kebun percobaan untuk kemandirian pangan Indonesia.
                </p>
                <div class="flex flex-wrap gap-3 pt-1">
                    <a href="{{ route('public.commodities.index') }}" class="px-5 py-3 rounded-xl bg-[#D97706] hover:bg-amber-700 text-white font-bold text-sm transition shadow-sm">
                        Jelajahi Komoditas &rarr;
                    </a>
                    <a href="{{ route('public.study-programs.index') }}" class="px-5 py-3 rounded-xl bg-white/10 hover:bg-white/20 border border-white/25 text-white font-semibold text-sm transition">
                        Lihat Program Studi
                    </a>
                </div>
            </div>
            <div class="lg:col-span-5">
                <div class="relative rounded-2xl overflow-hidden border border-white/20 shadow-lg aspect-[4/3] bg-emerald-900">
                    <img src="{{ asset('images/hero-ipn.jpg') }}" alt="Kebun Percobaan Institut Pertanian Nusantara" class="w-full h-full object-cover">
                    <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/70 via-black/25 to-transparent p-4 flex items-center justify-between text-xs">
                        <span class="font-semibold text-white">Kebun Percobaan Terpadu IPN</span>
                        <span class="px-2.5 py-0.5 rounded-full bg-[#D97706] text-white font-bold">42 Ha</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3-Column Section: Sambutan Rektor | Visi IPN | Misi Utama --}}
    <section id="visi-misi" class="max-w-7xl mx-auto px-4 sm:px-6 py-12 grid md:grid-cols-2 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-4 bg-white rounded-2xl p-6 border border-stone-200 shadow-sm space-y-4">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-full bg-[#14532D] text-white font-bold flex items-center justify-center shrink-0">HW</div>
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#D97706]">Sambutan Rektor</span>
                    <h2 class="text-base font-bold text-stone-900 leading-tight">Prof. Dr. Ir. Hendra Wijaya, M.Agr.</h2>
                    <p class="text-xs text-stone-500">Rektor Institut Pertanian Nusantara</p>
                </div>
            </div>
            <p class="text-stone-600 text-sm leading-relaxed italic">
                &ldquo;Transformasi pertanian Indonesia bertumpu pada riset lapangan yang teruji. Melalui kebun percobaan terpadu, mahasiswa dan peneliti IPN mengembangkan varietas unggul yang adaptif terhadap perubahan iklim dan berdaya saing tinggi.&rdquo;
            </p>
        </div>

        <div class="lg:col-span-4 bg-[#ECFDF5] rounded-2xl p-6 border border-emerald-200 space-y-3">
            <span class="inline-flex w-9 h-9 rounded-lg bg-[#14532D] text-white items-center justify-center text-sm font-bold">V</span>
            <h2 class="text-xl font-extrabold text-[#14532D]">Visi IPN</h2>
            <p class="text-sm text-stone-700 leading-relaxed">
                Menjadi perguruan tinggi pertanian terkemuka di Asia Tenggara dalam riset agronomi berkelanjutan, inovasi teknologi kebun percobaan, dan ketahanan pangan pada tahun 2035.
            </p>
        </div>

        <div class="md:col-span-2 lg:col-span-4 bg-white rounded-2xl p-6 border border-stone-200 shadow-sm space-y-3">
            <span class="inline-flex w-9 h-9 rounded-lg bg-amber-100 text-[#D97706] items-center justify-center text-sm font-bold">M</span>
            <h2 class="text-xl font-extrabold text-[#14532D]">Misi Utama</h2>
            <ol class="text-sm text-stone-700 space-y-2 list-decimal pl-5">
                <li>Menyelenggarakan pendidikan &amp; penelitian varietas serta komoditas lokal bernilai tinggi.</li>
                <li>Mengembangkan teknologi budidaya organik dan lahan presisi berbasis kebun percobaan.</li>
                <li>Bermitra aktif dengan petani dan industri agroindustri nasional.</li>
            </ol>
        </div>
    </section>

    {{-- Program Studi & Fasilitas Riset --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 pb-12 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
            <div>
                <h2 class="text-2xl font-extrabold text-[#14532D]">Program Studi &amp; Fasilitas Riset</h2>
                <p class="text-xs sm:text-sm text-stone-500 mt-0.5">Kurikulum terintegrasi langsung dengan laboratorium dan kebun percobaan aktif.</p>
            </div>
            <div class="flex gap-4 text-xs sm:text-sm font-bold">
                <a href="{{ route('public.study-programs.index') }}" class="text-[#14532D] hover:text-[#D97706]">Semua Prodi &rarr;</a>
                <a href="{{ route('public.facilities.index') }}" class="text-[#14532D] hover:text-[#D97706]">Semua Fasilitas &rarr;</a>
            </div>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($studyPrograms as $program)
                <a href="{{ route('public.study-programs.show', $program->slug) }}" class="bg-white rounded-2xl p-5 border border-stone-200 hover:border-[#14532D] hover:shadow-sm transition flex flex-col justify-between space-y-3">
                    <div class="space-y-2">
                        <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#ECFDF5] text-[#14532D] text-[11px] font-bold">{{ $program->degree }}</span>
                        <h3 class="font-bold text-stone-900">{{ $program->name }}</h3>
                        <p class="text-xs text-stone-600 line-clamp-2">{{ $program->description }}</p>
                    </div>
                    <p class="text-[11px] font-semibold text-[#166534] pt-2 border-t border-stone-100">Akreditasi {{ $program->accreditation }}</p>
                </a>
            @endforeach
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($facilities as $facility)
                <div class="bg-[#FAFAF9] rounded-2xl p-5 border border-stone-200 space-y-1.5">
                    <span class="inline-block px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[11px] font-bold">{{ $facility->category }}</span>
                    <h3 class="font-bold text-sm text-stone-900">{{ $facility->name }}</h3>
                    <p class="text-xs text-stone-500">{{ $facility->location }}</p>
                    <p class="text-xs text-stone-600 line-clamp-2">{{ $facility->description }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Modul Khusus: Katalog Komoditas Kebun Percobaan --}}
    <section class="bg-[#ECFDF5]/60 border-y border-emerald-200/70 py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 space-y-8">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-[#D97706]">Modul Khusus Kebun Percobaan</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-[#14532D] mt-1">Katalog Komoditas Kebun Percobaan</h2>
                    <p class="text-xs sm:text-sm text-stone-600 mt-1">Pantau perkembangan komoditas pertanian yang dibudidayakan dan diteliti di IPN.</p>
                </div>
                <a href="{{ route('public.commodities.index') }}" class="px-4 py-2.5 rounded-xl bg-[#14532D] hover:bg-[#166534] text-white text-xs sm:text-sm font-bold transition">
                    Semua Komoditas &rarr;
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
                        <div class="relative h-48 bg-[#ECFDF5] flex items-center justify-center overflow-hidden">
                            @if($commodity->image_path)
                                <img src="{{ \App\Support\ImageUploader::url($commodity->image_path) }}" alt="{{ $commodity->name }}" class="w-full h-full object-cover">
                            @else
                                <span class="text-[#14532D] text-xs font-semibold px-4 text-center">{{ $commodity->name }}</span>
                            @endif
                            <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-white/95 text-[#14532D] border border-emerald-200 text-[11px] font-bold shadow-sm">
                                {{ $commodity->category }}
                            </span>
                        </div>
                        <div class="p-5 space-y-2.5 flex-1 flex flex-col">
                            <div>
                                <h3 class="font-extrabold text-lg text-[#14532D] leading-snug">{{ $commodity->name }}</h3>
                                <p class="text-sm italic text-stone-600 mt-0.5">{{ $commodity->scientific_name }}</p>
                            </div>
                            <p class="text-xs text-stone-600 line-clamp-2 leading-relaxed">{{ $commodity->description }}</p>
                            <div class="pt-3 mt-auto border-t border-stone-100 flex items-center justify-between gap-2 text-xs">
                                <span class="text-stone-600 font-medium truncate">{{ $commodity->plot_location }}</span>
                                <span class="px-2.5 py-1 rounded-full {{ $statusClasses }} font-bold shrink-0">{{ $statusLabel }}</span>
                            </div>
                            <a href="{{ route('public.commodities.show', $commodity->slug) }}" class="text-xs font-bold text-[#14532D] hover:text-[#D97706] transition">Lihat Detail &rarr;</a>
                        </div>
                    </article>
                @empty
                    <p class="text-sm text-stone-500 col-span-full">Belum ada data komoditas.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Berita Terbaru & Pengumuman --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 py-12 grid lg:grid-cols-12 gap-8">
        <div class="lg:col-span-7 space-y-5">
            <div class="flex items-center justify-between">
                <h2 class="text-2xl font-extrabold text-[#14532D]">Berita Terbaru</h2>
                <a href="{{ route('public.news.index') }}" class="text-sm font-bold text-[#14532D] hover:text-[#D97706]">Semua Berita &rarr;</a>
            </div>
            <div class="space-y-4">
                @foreach($newsList as $item)
                    <article class="bg-white rounded-2xl p-5 border border-stone-200 shadow-sm space-y-2">
                        <div class="flex items-center gap-2 text-xs">
                            <span class="px-2 py-0.5 rounded bg-amber-100 text-[#D97706] font-bold">Berita</span>
                            <span class="text-stone-500">{{ optional($item->published_at)->format('d M Y') }}</span>
                        </div>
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
                <h2 class="text-2xl font-extrabold text-[#14532D]">Pengumuman</h2>
                <a href="{{ route('public.announcements.index') }}" class="text-sm font-bold text-[#14532D] hover:text-[#D97706]">Semua &rarr;</a>
            </div>
            <div class="bg-white rounded-2xl p-5 border border-stone-200 shadow-sm divide-y divide-stone-100">
                @foreach($announcements as $item)
                    <div class="py-3.5 first:pt-0 last:pb-0 space-y-1">
                        <p class="text-xs font-bold text-[#D97706]">{{ optional($item->published_at)->format('d M Y') }}</p>
                        <a href="{{ route('public.announcements.show', $item->slug) }}" class="block font-bold text-sm text-[#14532D] hover:underline">{{ $item->title }}</a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
