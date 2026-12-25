@extends('layouts.admin')

@section('title', ($isEdit ? 'Edit' : 'Tambah') . ' Pengumuman — Admin IPN')

@section('content')
<div class="max-w-3xl space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-[#14532D]">{{ $isEdit ? 'Edit Pengumuman' : 'Tambah Pengumuman' }}</h1>
        <a href="{{ route('admin.announcements.index') }}" class="text-sm font-semibold text-stone-600 hover:text-[#14532D]">&larr; Kembali</a>
    </div>

    <form method="POST" action="{{ $isEdit ? route('admin.announcements.update', $announcement) : route('admin.announcements.store') }}" class="bg-white rounded-xl border border-stone-200 p-6 space-y-4">
        @csrf
        @if($isEdit) @method('PUT') @endif

        <div>
            <label class="block text-xs font-semibold text-stone-700 mb-1">Judul Pengumuman</label>
            <input type="text" name="title" value="{{ old('title', $announcement->title) }}" required class="w-full px-3.5 py-2 rounded-lg border border-stone-300 text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-stone-700 mb-1">Isi Pengumuman</label>
            <textarea name="content" rows="5" required class="w-full px-3.5 py-2 rounded-lg border border-stone-300 text-sm">{{ old('content', $announcement->content) }}</textarea>
        </div>
        <div>
            <label class="block text-xs font-semibold text-stone-700 mb-1">Tanggal Publikasi</label>
            <input type="date" name="published_at" value="{{ old('published_at', optional($announcement->published_at)->format('Y-m-d')) }}" class="w-full px-3.5 py-2 rounded-lg border border-stone-300 text-sm">
        </div>
        <button type="submit" class="px-5 py-2.5 rounded-lg bg-[#14532D] text-white text-sm font-semibold">Simpan Pengumuman</button>
    </form>
</div>
@endsection
