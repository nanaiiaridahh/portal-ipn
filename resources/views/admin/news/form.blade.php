@extends('layouts.admin')

@section('title', ($isEdit ? 'Edit' : 'Tambah') . ' Berita — Admin IPN')

@section('content')
<div class="max-w-3xl space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-[#14532D]">{{ $isEdit ? 'Edit Berita' : 'Tambah Berita' }}</h1>
        <a href="{{ route('admin.news.index') }}" class="text-sm font-semibold text-stone-600 hover:text-[#14532D]">&larr; Kembali</a>
    </div>

    <form method="POST" enctype="multipart/form-data"
          action="{{ $isEdit ? route('admin.news.update', $news) : route('admin.news.store') }}"
          class="bg-white rounded-xl border border-stone-200 p-6 space-y-4">
        @csrf
        @if($isEdit) @method('PUT') @endif

        <div>
            <label class="block text-xs font-semibold text-stone-700 mb-1">Judul Berita</label>
            <input type="text" name="title" value="{{ old('title', $news->title) }}" required class="w-full px-3.5 py-2 rounded-lg border border-stone-300 text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-stone-700 mb-1">Ringkasan</label>
            <textarea name="excerpt" rows="2" required class="w-full px-3.5 py-2 rounded-lg border border-stone-300 text-sm">{{ old('excerpt', $news->excerpt) }}</textarea>
        </div>
        <div>
            <label class="block text-xs font-semibold text-stone-700 mb-1">Isi Berita</label>
            <textarea name="content" rows="6" required class="w-full px-3.5 py-2 rounded-lg border border-stone-300 text-sm">{{ old('content', $news->content) }}</textarea>
        </div>
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">Tanggal Publikasi</label>
                <input type="date" name="published_at" value="{{ old('published_at', optional($news->published_at)->format('Y-m-d')) }}" class="w-full px-3.5 py-2 rounded-lg border border-stone-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">Gambar Utama (Opsional)</label>
                <input type="file" name="image" accept="image/*" class="text-sm">
            </div>
        </div>
        <button type="submit" class="px-5 py-2.5 rounded-lg bg-[#14532D] text-white text-sm font-semibold">Simpan Berita</button>
    </form>
</div>
@endsection
