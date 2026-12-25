@extends('layouts.admin')

@section('title', 'Dashboard Admin — IPN')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-[#14532D]">Dashboard Portal IPN</h1>
        <p class="text-sm text-stone-600">Ringkasan data konten publik dan Katalog Komoditas Kebun Percobaan.</p>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-3 gap-4">
        <div class="bg-white rounded-xl p-5 border border-stone-200">
            <p class="text-xs text-stone-500">Katalog Komoditas</p>
            <p class="text-2xl font-bold text-[#14532D] mt-1">{{ $stats['commodities'] }}</p>
        </div>
        <div class="bg-white rounded-xl p-5 border border-stone-200">
            <p class="text-xs text-stone-500">Berita Kampus</p>
            <p class="text-2xl font-bold text-[#14532D] mt-1">{{ $stats['news'] }}</p>
        </div>
        <div class="bg-white rounded-xl p-5 border border-stone-200">
            <p class="text-xs text-stone-500">Pengumuman</p>
            <p class="text-2xl font-bold text-[#14532D] mt-1">{{ $stats['announcements'] }}</p>
        </div>
        <div class="bg-white rounded-xl p-5 border border-stone-200">
            <p class="text-xs text-stone-500">Program Studi</p>
            <p class="text-2xl font-bold text-stone-800 mt-1">{{ $stats['study_programs'] }}</p>
        </div>
        <div class="bg-white rounded-xl p-5 border border-stone-200">
            <p class="text-xs text-stone-500">Fasilitas</p>
            <p class="text-2xl font-bold text-stone-800 mt-1">{{ $stats['facilities'] }}</p>
        </div>
        <div class="bg-white rounded-xl p-5 border border-stone-200">
            <p class="text-xs text-stone-500">Pengguna</p>
            <p class="text-2xl font-bold text-stone-800 mt-1">{{ $stats['users'] }}</p>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-stone-200 p-5 space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-lg text-[#14532D]">Komoditas Terbaru</h2>
            <a href="{{ route('admin.commodities.create') }}" class="px-3.5 py-2 rounded-lg bg-[#D97706] text-white text-xs font-semibold">+ Tambah Komoditas</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs uppercase text-stone-500 border-b border-stone-200">
                    <tr>
                        <th class="py-2 pr-4">Nama</th>
                        <th class="py-2 pr-4">Kategori</th>
                        <th class="py-2 pr-4">Lokasi Petak</th>
                        <th class="py-2">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @foreach($recentCommodities as $item)
                        <tr>
                            <td class="py-2.5 pr-4 font-medium">{{ $item->name }}</td>
                            <td class="py-2.5 pr-4">{{ $item->category }}</td>
                            <td class="py-2.5 pr-4">{{ $item->plot_location }}</td>
                            <td class="py-2.5 uppercase text-xs font-semibold text-amber-700">{{ str_replace('_', ' ', $item->status) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
