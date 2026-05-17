@extends('layouts.auth')
@section('title', 'Daftar')
@section('content')
<form action="{{ route('beranda') }}" method="GET">
    @csrf
    <div class="relative mb-5">
        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
        </div>
        <input type="text" required placeholder="Nama Lengkap" class="w-full pl-12 pr-4 py-3.5 rounded-xl border border-gray-300 focus:border-green-600 focus:ring-4 focus:ring-green-100 outline-none transition-all text-sm font-medium text-gray-700 bg-white shadow-sm">
    </div>
    <div class="relative mb-5">
        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
        </div>
        <input type="email" required placeholder="contoh@email.com" class="w-full pl-12 pr-4 py-3.5 rounded-xl border border-gray-300 focus:border-green-600 focus:ring-4 focus:ring-green-100 outline-none transition-all text-sm font-medium text-gray-700 bg-white shadow-sm">
    </div>
    <div class="relative mb-4">
        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
        </div>
        <input type="password" required placeholder="Password" class="w-full pl-12 pr-4 py-3.5 rounded-xl border border-gray-300 focus:border-green-600 focus:ring-4 focus:ring-green-100 outline-none transition-all text-sm font-medium text-gray-700 bg-white shadow-sm">
    </div>
    <button type="submit" class="w-full bg-[#1e7b3e] hover:bg-[#165c2e] text-white font-semibold py-3.5 rounded-xl transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 active:translate-y-0 mt-6">
        <span>Daftar Sekarang</span>
    </button>
</form>
<p class="mt-8 text-center text-sm text-gray-600">
    Sudah punya akun? <a href="{{ route('login') }}" class="text-[#1e7b3e] font-bold hover:underline">Masuk</a>
</p>
@endsection
