@extends('layouts.admin')

@section('title', ($isEdit ? 'Edit' : 'Tambah') . ' Komoditas — Admin IPN')

@section('content')
<div class="max-w-3xl space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-[#14532D]">{{ $isEdit ? 'Edit Komoditas' : 'Tambah Komoditas' }}</h1>
        <a href="{{ route('admin.commodities.index') }}" class="text-sm font-semibold text-stone-600 hover:text-[#14532D]">&larr; Kembali</a>
    </div>

    <form method="POST" enctype="multipart/form-data"
          action="{{ $isEdit ? route('admin.commodities.update', $commodity) : route('admin.commodities.store') }}"
          class="bg-white rounded-xl border border-stone-200 p-6 space-y-4">
        @csrf
        @if($isEdit) @method('PUT') @endif

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">Nama Komoditas</label>
                <input type="text" name="name" value="{{ old('name', $commodity->name) }}" required class="w-full px-3.5 py-2 rounded-lg border border-stone-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">Nama Ilmiah</label>
                <input type="text" name="scientific_name" value="{{ old('scientific_name', $commodity->scientific_name) }}" required class="w-full px-3.5 py-2 rounded-lg border border-stone-300 text-sm">
            </div>
        </div>

        <div class="grid sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">Kategori</label>
                <select name="category" required class="w-full px-3.5 py-2 rounded-lg border border-stone-300 text-sm">
                    @foreach(['Pangan', 'Hortikultura', 'Perkebunan', 'Tanaman Obat'] as $cat)
                        <option value="{{ $cat }}" @selected(old('category', $commodity->category) === $cat)>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">Lokasi Petak</label>
                <input type="text" name="plot_location" value="{{ old('plot_location', $commodity->plot_location) }}" required class="w-full px-3.5 py-2 rounded-lg border border-stone-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">Status</label>
                <select name="status" required class="w-full px-3.5 py-2 rounded-lg border border-stone-300 text-sm">
                    @foreach(['aktif' => 'Aktif', 'panen' => 'Siap Panen', 'uji_coba' => 'Uji Coba'] as $val => $label)
                        <option value="{{ $val }}" @selected(old('status', $commodity->status) === $val)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-stone-700 mb-1">Musim / Siklus Panen</label>
            <input type="text" name="harvest_season" value="{{ old('harvest_season', $commodity->harvest_season) }}" required class="w-full px-3.5 py-2 rounded-lg border border-stone-300 text-sm">
        </div>

        <div>
            <label class="block text-xs font-semibold text-stone-700 mb-1">Deskripsi Agronomis</label>
            <textarea name="description" rows="4" required class="w-full px-3.5 py-2 rounded-lg border border-stone-300 text-sm">{{ old('description', $commodity->description) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold text-stone-700 mb-1">Foto Komoditas (Opsional, max 2MB)</label>
            <input type="file" name="image" accept="image/*" class="text-sm">
        </div>

        <label class="flex items-center gap-2 text-sm text-stone-700">
            <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $commodity->is_featured))>
            Tampilkan sebagai komoditas unggulan di Beranda
        </label>

        <div class="pt-2">
            <button type="submit" class="px-5 py-2.5 rounded-lg bg-[#14532D] hover:bg-[#166534] text-white text-sm font-semibold">
                {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Komoditas' }}
            </button>
        </div>
    </form>
</div>
@endsection
