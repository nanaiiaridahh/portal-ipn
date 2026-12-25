@extends('layouts.admin')

@section('title', ($isEdit ? 'Edit' : 'Tambah') . ' Program Studi — Admin IPN')

@section('content')
<div class="max-w-3xl space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-[#14532D]">{{ $isEdit ? 'Edit Program Studi' : 'Tambah Program Studi' }}</h1>
        <a href="{{ route('admin.study-programs.index') }}" class="text-sm font-semibold text-stone-600 hover:text-[#14532D]">&larr; Kembali</a>
    </div>

    <form method="POST" action="{{ $isEdit ? route('admin.study-programs.update', $program) : route('admin.study-programs.store') }}" class="bg-white rounded-xl border border-stone-200 p-6 space-y-4">
        @csrf
        @if($isEdit) @method('PUT') @endif

        <div>
            <label class="block text-xs font-semibold text-stone-700 mb-1">Nama Program Studi</label>
            <input type="text" name="name" value="{{ old('name', $program->name) }}" required class="w-full px-3.5 py-2 rounded-lg border border-stone-300 text-sm">
        </div>
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">Jenjang (D3/S1/S2)</label>
                <input type="text" name="degree" value="{{ old('degree', $program->degree) }}" required class="w-full px-3.5 py-2 rounded-lg border border-stone-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">Akreditasi</label>
                <input type="text" name="accreditation" value="{{ old('accreditation', $program->accreditation) }}" required class="w-full px-3.5 py-2 rounded-lg border border-stone-300 text-sm">
            </div>
        </div>
        <div>
            <label class="block text-xs font-semibold text-stone-700 mb-1">Deskripsi</label>
            <textarea name="description" rows="4" required class="w-full px-3.5 py-2 rounded-lg border border-stone-300 text-sm">{{ old('description', $program->description) }}</textarea>
        </div>
        <button type="submit" class="px-5 py-2.5 rounded-lg bg-[#14532D] text-white text-sm font-semibold">Simpan Program Studi</button>
    </form>
</div>
@endsection
