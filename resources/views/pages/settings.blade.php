@extends('layouts.app')
@section('title', 'Pengaturan')
@section('page-title-header', 'Pengaturan')
@section('page-icon')
<svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
@endsection

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="hoverable bg-white rounded-2xl shadow-sm border border-gray-100 p-6 lg:p-8" style="transition: background 0.3s, border-color 0.3s;">
        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold text-gray-800">Pengaturan Akun & Aplikasi</h2>
            <button onclick="window.history.back()"
                class="w-8 h-8 flex items-center justify-center rounded-full text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-colors"
                title="Kembali">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div class="space-y-1">
            <!-- Dark Mode Row -->
            <div class="flex items-center justify-between py-4 border-b border-gray-100">
                <div class="flex items-center space-x-3">
                    <div class="w-9 h-9 rounded-full bg-gray-100 flex items-center justify-center text-gray-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-800">Mode Gelap</h3>
                        <p class="text-sm text-gray-500">Ubah tampilan seluruh aplikasi</p>
                    </div>
                </div>
                <!-- Custom Toggle -->
                <label class="toggle-switch" title="Toggle Dark Mode">
                    <input type="checkbox" id="dark-mode-toggle" />
                    <span class="toggle-track"></span>
                </label>
            </div>

            <!-- Sign Out Row -->
            <div class="pt-4">
                <form method="POST" action="{{ route('signout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full sm:w-auto px-6 py-2.5 bg-red-50 hover:bg-red-100 text-red-600 font-semibold rounded-lg transition-colors border border-red-100 flex items-center justify-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        Keluar & Kembali ke Onboarding
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const html = document.documentElement;
    const toggle = document.getElementById('dark-mode-toggle');

    // --- Initialise state from localStorage ---
    const stored = localStorage.getItem('dark-mode');
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    const isDark = stored !== null ? stored === 'true' : prefersDark;

    if (isDark) {
        html.classList.add('dark');
    } else {
        html.classList.remove('dark');
    }
    if (toggle) toggle.checked = isDark;

    // --- Toggle handler ---
    if (toggle) {
        toggle.addEventListener('change', function () {
            if (this.checked) {
                html.classList.add('dark');
                localStorage.setItem('dark-mode', 'true');
            } else {
                html.classList.remove('dark');
                localStorage.setItem('dark-mode', 'false');
            }
        });
    }
})();
</script>
@endpush
