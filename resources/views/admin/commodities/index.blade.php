@extends('layouts.admin')

@section('title', 'Manajemen Komoditas — Admin IPN')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-[#14532D]">Manajemen Komoditas</h1>
            <p class="text-sm text-stone-600">Kelola katalog komoditas, status panen, dan lokasi petak kebun percobaan IPN.</p>
        </div>
        <a href="{{ route('admin.commodities.create') }}" class="inline-flex justify-center px-5 py-2.5 rounded-xl bg-[#14532D] hover:bg-[#166534] text-white text-sm font-bold shadow-sm transition">+ Tambah Komoditas</a>
    </div>

    {{-- 4 KPI Summary Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl p-4 border border-stone-200 shadow-sm">
            <p class="text-xs font-semibold text-stone-500">Total Komoditas</p>
            <p class="text-2xl font-extrabold text-[#14532D] mt-1">{{ $kpi['total'] }}</p>
        </div>
        <div class="bg-white rounded-xl p-4 border border-stone-200 shadow-sm">
            <p class="text-xs font-semibold text-stone-500">Siap Panen</p>
            <p class="text-2xl font-extrabold text-[#D97706] mt-1">{{ $kpi['panen'] }}</p>
        </div>
        <div class="bg-white rounded-xl p-4 border border-stone-200 shadow-sm">
            <p class="text-xs font-semibold text-stone-500">Aktif Budidaya</p>
            <p class="text-2xl font-extrabold text-[#166534] mt-1">{{ $kpi['aktif'] }}</p>
        </div>
        <div class="bg-white rounded-xl p-4 border border-stone-200 shadow-sm">
            <p class="text-xs font-semibold text-stone-500">Uji Coba Riset</p>
            <p class="text-2xl font-extrabold text-stone-700 mt-1">{{ $kpi['uji_coba'] }}</p>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-stone-200 p-4 shadow-sm">
        <form method="GET" action="{{ route('admin.commodities.index') }}" class="flex flex-col sm:flex-row gap-2 max-w-lg">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari komoditas atau nama ilmiah..." class="w-full px-3.5 py-2 rounded-lg border border-stone-300 bg-[#FAFAF9] text-sm focus:outline-none focus:border-[#14532D]">
            <button type="submit" class="px-5 py-2 rounded-lg bg-[#14532D] hover:bg-[#166534] text-white text-sm font-bold">Cari</button>
        </form>
    </div>

    <div class="bg-white rounded-xl border border-stone-200 overflow-x-auto shadow-sm">
        <table class="w-full text-sm text-left">
            <thead class="bg-[#FAFAF9] border-b border-stone-200 text-xs uppercase text-stone-500">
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
                    @php
                        $statusLabel = match ($item->status) {
                            'panen' => 'Siap Panen',
                            'uji_coba' => 'Uji Coba',
                            default => 'Aktif',
                        };
                        $statusClasses = match ($item->status) {
                            'panen' => 'bg-[#D97706] text-white',
                            'uji_coba' => 'bg-stone-700 text-white',
                            default => 'bg-[#166534] text-white',
                        };
                    @endphp
                    <tr class="hover:bg-stone-50/60">
                        <td class="px-4 py-3.5">
                            <p class="font-bold text-[#14532D]">{{ $item->name }}</p>
                            <p class="text-xs italic text-stone-500">{{ $item->scientific_name }}</p>
                        </td>
                        <td class="px-4 py-3.5">
                            <span class="px-2.5 py-1 rounded-full bg-[#ECFDF5] text-[#14532D] border border-emerald-200 text-xs font-bold">{{ $item->category }}</span>
                        </td>
                        <td class="px-4 py-3.5 text-stone-700">{{ $item->plot_location }}</td>
                        <td class="px-4 py-3.5">
                            <span class="px-2.5 py-1 rounded-full {{ $statusClasses }} text-xs font-bold uppercase">{{ $statusLabel }}</span>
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
