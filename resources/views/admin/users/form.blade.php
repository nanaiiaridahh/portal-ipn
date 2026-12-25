@extends('layouts.admin')

@section('title', ($isEdit ? 'Edit' : 'Tambah') . ' Pengguna — Admin IPN')

@section('content')
<div class="max-w-2xl space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-[#14532D]">{{ $isEdit ? 'Edit Pengguna' : 'Tambah Pengguna' }}</h1>
        <a href="{{ route('admin.users.index') }}" class="text-sm font-semibold text-stone-600 hover:text-[#14532D]">&larr; Kembali</a>
    </div>

    <form method="POST" action="{{ $isEdit ? route('admin.users.update', $userItem) : route('admin.users.store') }}" class="bg-white rounded-xl border border-stone-200 p-6 space-y-4">
        @csrf
        @if($isEdit) @method('PUT') @endif

        <div>
            <label class="block text-xs font-semibold text-stone-700 mb-1">Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name', $userItem->name) }}" required class="w-full px-3.5 py-2 rounded-lg border border-stone-300 text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-stone-700 mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email', $userItem->email) }}" required class="w-full px-3.5 py-2 rounded-lg border border-stone-300 text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-stone-700 mb-1">Role</label>
            <select name="role" required class="w-full px-3.5 py-2 rounded-lg border border-stone-300 text-sm">
                <option value="admin" @selected(old('role', $userItem->role) === 'admin')>Admin</option>
                <option value="editor" @selected(old('role', $userItem->role) === 'editor')>Editor</option>
            </select>
        </div>
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">Password {{ $isEdit ? '(Kosongkan jika tidak diubah)' : '' }}</label>
                <input type="password" name="password" {{ $isEdit ? '' : 'required' }} class="w-full px-3.5 py-2 rounded-lg border border-stone-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" {{ $isEdit ? '' : 'required' }} class="w-full px-3.5 py-2 rounded-lg border border-stone-300 text-sm">
            </div>
        </div>
        <button type="submit" class="px-5 py-2.5 rounded-lg bg-[#14532D] text-white text-sm font-semibold">Simpan Pengguna</button>
    </form>
</div>
@endsection
