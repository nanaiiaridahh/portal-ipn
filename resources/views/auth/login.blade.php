@extends('layouts.public')

@section('title', 'Masuk Panel Admin — IPN')

@section('content')
<section class="max-w-md mx-auto px-4 py-14">
    <div class="bg-white rounded-2xl p-6 sm:p-8 border border-stone-200 shadow-sm space-y-6">
        <div class="space-y-1 text-center">
            <span class="inline-flex w-11 h-11 rounded-xl bg-[#14532D] text-white font-bold items-center justify-center">IPN</span>
            <h1 class="text-2xl font-bold text-[#14532D] pt-2">Masuk Panel Admin</h1>
            <p class="text-xs text-stone-500">Gunakan akun Admin atau Editor Institut Pertanian Nusantara.</p>
        </div>

        @if($errors->any())
            <div class="p-3 rounded-lg bg-red-50 border border-red-200 text-xs text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.submit') }}" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-xs font-semibold text-stone-700 mb-1">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="w-full px-3.5 py-2.5 rounded-lg border border-stone-300 text-sm focus:outline-none focus:border-[#14532D]">
            </div>
            <div>
                <label for="password" class="block text-xs font-semibold text-stone-700 mb-1">Kata Sandi</label>
                <input id="password" type="password" name="password" required class="w-full px-3.5 py-2.5 rounded-lg border border-stone-300 text-sm focus:outline-none focus:border-[#14532D]">
            </div>
            <label class="flex items-center gap-2 text-xs text-stone-600">
                <input type="checkbox" name="remember" class="rounded border-stone-300 text-[#14532D]">
                Ingat sesi saya
            </label>
            <button type="submit" class="w-full py-2.5 rounded-lg bg-[#14532D] hover:bg-[#166534] text-white font-semibold text-sm transition">
                Masuk
            </button>
        </form>
    </div>
</section>
@endsection
