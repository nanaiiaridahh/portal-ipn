@extends('layouts.admin')

@section('title', 'Manajemen Pengguna — Admin IPN')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <h1 class="text-2xl font-bold text-[#14532D]">Manajemen Pengguna</h1>
        <a href="{{ route('admin.users.create') }}" class="inline-flex justify-center px-4 py-2.5 rounded-lg bg-[#D97706] text-white text-sm font-semibold">+ Tambah Pengguna</a>
    </div>

    <div class="bg-white rounded-xl border border-stone-200 overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-stone-50 border-b border-stone-200 text-xs uppercase text-stone-500">
                <tr>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">Email</th>
                    <th class="px-4 py-3">Role</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-200">
                @foreach($users as $item)
                    <tr>
                        <td class="px-4 py-3 font-semibold">{{ $item->name }}</td>
                        <td class="px-4 py-3">{{ $item->email }}</td>
                        <td class="px-4 py-3"><span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-[#14532D] text-xs font-semibold uppercase">{{ $item->role }}</span></td>
                        <td class="px-4 py-3 text-right whitespace-nowrap space-x-3">
                            <a href="{{ route('admin.users.edit', $item) }}" class="text-[#14532D] font-semibold hover:underline">Edit</a>
                            @if(auth()->id() !== $item->id)
                                <form method="POST" action="{{ route('admin.users.destroy', $item) }}" class="inline" onsubmit="return confirm('Hapus pengguna ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 font-semibold hover:underline">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div>{{ $users->links() }}</div>
</div>
@endsection
