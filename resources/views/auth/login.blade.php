@extends('layouts.auth')
@section('title', 'Masuk')
@section('content')
<form action="{{ route('beranda') }}" method="GET">
    @csrf
    <div class="relative mb-5">
        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
        </div>
        <input type="email" required placeholder="contoh@email.com"
               class="w-full pl-12 pr-4 py-3.5 rounded-xl border border-gray-300 focus:border-green-600 focus:ring-4 focus:ring-green-100 outline-none transition-all text-sm font-medium text-gray-700 bg-white shadow-sm">
    </div>

    <div class="relative mb-4">
        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
        </div>
        <input type="password" id="password_input" required placeholder="••••••••"
               class="w-full pl-12 pr-12 py-3.5 rounded-xl border border-gray-300 focus:border-green-600 focus:ring-4 focus:ring-green-100 outline-none transition-all text-sm font-medium text-gray-700 bg-white shadow-sm">
        <button type="button" onclick="togglePassword('password_input', 'eye_icon')" class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-green-600 focus:outline-none">
            <svg id="eye_icon" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
            </svg>
        </button>
    </div>

    <div class="text-center mb-6">
        <a href="#" class="text-green-600 hover:text-green-800 text-sm font-medium transition-colors">Lupa kata sandi?</a>
    </div>

    <button type="submit"
            class="w-full bg-[#1e7b3e] hover:bg-[#165c2e] text-white font-semibold py-3.5 rounded-xl transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 active:translate-y-0 flex justify-center items-center">
        <span>Masuk</span>
    </button>
</form>

<p class="mt-8 text-center text-sm text-gray-600">
    Belum punya akun? <a href="{{ route('daftar') }}" class="text-[#1e7b3e] font-bold hover:underline">Daftar</a>
</p>
@endsection
