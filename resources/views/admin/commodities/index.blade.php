@extends('layouts.admin')

@section('title', 'Kelola Katalog Komoditas — Admin IPN')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-[#14532D]">Katalog Komoditas Kebun Percobaan</h1>
            <p class="text-sm text-stone-600">Kelola data komoditas yang tampil di halaman publik.</p>
        </div>
        <a href="{{ route('admin.commodities.create') }}" class="inline-flex justify-center px-4 py-2.5 rounded-lg bg-[#D97706] hover:bg-amber-700 text-white text-sm font-semibold">+ Tambah Komoditas</a>
    </div>

    <form method="GET" action="{{ route('admin.commodities.index') }}" class="flex gap-2 max-w-md">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari komoditas..." class="w-full px-3.5 py-2 rounded-lg border border-stone-300 bg-white text-sm">
        <button type="submit" class="px-4 py-2 rounded-lg bg-[#14532D] text-white text-sm font-semibold">Cari</button>
    </form>

    <div class="bg-white rounded-xl border border-stone-200 overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-stone-50 border-b border-stone-200 text-xs uppercase text-stone-500">
                <tr>
                    <th class="px-4 py-3">Komoditas</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Lokasi Petak</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-200">
                @forelse($commodities as $item)
                    <tr>
                        <td class="px-4 py-3">
                            <p class="font-semibold text-stone-900">{{ $item->name }}</p>
                            <p class="text-xs italic text-stone-500">{{ $item->scientific_name }}</p>
                        </td>
                        <td class="px-4 py-3">{{ $item->category }}</td>
                        <td class="px-4 py-3">{{ $item->plot_location }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 text-xs font-semibold uppercase">{{ str_replace('_', ' ', $item->status) }}</span>
                        </td>
                        <td class="px-4 py-3.5 text-right whitespace-nowrap space-x-2">
                            <a href="{{ route('admin.commodities.edit', $item) }}" class="inline-flex items-center px-3 py-1.5 rounded-lg bg-[#ECFDF5] text-[#14532D] border border-emerald-300 text-xs font-bold hover:bg-emerald-100 transition">Edit</a>
                            <form method="POST" action="{{ route('admin.commodities.destroy', $item) }}" class="inline" onsubmit="return confirm('Hapus komoditas ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="inline-flex items-center px-3 py-1.5 rounded-lg bg-red-50 text-red-700 border border-red-200 text-xs font-bold hover:bg-red-100 transition">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-6 text-center text-stone-500">Belum ada data komoditas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>{{ $commodities->links() }}</div>
</div>
@endsection
