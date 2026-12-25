@extends('layouts.admin')

@section('title', 'Kelola Pengumuman — Admin IPN')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <h1 class="text-2xl font-bold text-[#14532D]">Pengumuman Resmi</h1>
        <a href="{{ route('admin.announcements.create') }}" class="inline-flex justify-center px-4 py-2.5 rounded-lg bg-[#D97706] text-white text-sm font-semibold">+ Tambah Pengumuman</a>
    </div>

    <div class="bg-white rounded-xl border border-stone-200 overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-stone-50 border-b border-stone-200 text-xs uppercase text-stone-500">
                <tr>
                    <th class="px-4 py-3">Judul</th>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-200">
                @foreach($announcements as $item)
                    <tr>
                        <td class="px-4 py-3 font-semibold">{{ $item->title }}</td>
                        <td class="px-4 py-3">{{ optional($item->published_at)->format('d M Y') }}</td>
                        <td class="px-4 py-3 text-right whitespace-nowrap space-x-3">
                            <a href="{{ route('admin.announcements.edit', $item) }}" class="text-[#14532D] font-semibold hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.announcements.destroy', $item) }}" class="inline" onsubmit="return confirm('Hapus pengumuman ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 font-semibold hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div>{{ $announcements->links() }}</div>
</div>
@endsection
