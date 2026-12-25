@extends('layouts.admin')

@section('title', 'Kelola Fasilitas — Admin IPN')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <h1 class="text-2xl font-bold text-[#14532D]">Fasilitas Kampus</h1>
        <a href="{{ route('admin.facilities.create') }}" class="inline-flex justify-center px-4 py-2.5 rounded-lg bg-[#D97706] text-white text-sm font-semibold">+ Tambah Fasilitas</a>
    </div>

    <div class="bg-white rounded-xl border border-stone-200 overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-stone-50 border-b border-stone-200 text-xs uppercase text-stone-500">
                <tr>
                    <th class="px-4 py-3">Nama Fasilitas</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Lokasi</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-200">
                @foreach($facilities as $item)
                    <tr>
                        <td class="px-4 py-3 font-semibold">{{ $item->name }}</td>
                        <td class="px-4 py-3">{{ $item->category }}</td>
                        <td class="px-4 py-3">{{ $item->location }}</td>
                        <td class="px-4 py-3 text-right whitespace-nowrap space-x-3">
                            <a href="{{ route('admin.facilities.edit', $item) }}" class="text-[#14532D] font-semibold hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.facilities.destroy', $item) }}" class="inline" onsubmit="return confirm('Hapus fasilitas ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 font-semibold hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div>{{ $facilities->links() }}</div>
</div>
@endsection
