@extends('layouts.app')
@section('title', 'Profil Saya')
@section('page-title-header', 'Profil Saya')
@section('page-icon')
<svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
@endsection

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- ===== Profile Header ===== --}}
    <div class="hoverable bg-white rounded-2xl shadow-sm border border-gray-100 p-6 lg:p-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-center">

            {{-- Left: Avatar + Info --}}
            <div class="lg:col-span-2 flex items-start space-x-6">
                {{-- Avatar --}}
                <div class="relative flex-shrink-0">
                    <div class="w-28 h-28 rounded-full bg-green-100 border-4 border-white shadow-lg overflow-hidden">
                        <img src="{{ asset('assets/images/profil_avatar.png') }}" alt="Aris Siganteng" class="w-full h-full object-cover">
                    </div>
                    <button class="absolute bottom-0 right-0 w-8 h-8 bg-green-brand rounded-full flex items-center justify-center text-white shadow-md hover:bg-green-700 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </button>
                </div>

                {{-- Info --}}
                <div class="flex-1">
                    <div class="flex items-center space-x-3 mb-2">
                        <h1 class="text-2xl font-extrabold text-gray-900">Akbar</h1>
                    </div>
                    <div class="flex items-center space-x-2 mb-3">
                        <span class="text-xs font-bold px-3 py-1 bg-green-100 text-green-700 rounded-full border border-green-200">Pengumpul Idaman</span>
                        <button class="text-gray-400 hover:text-gray-600 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                        </button>
                    </div>
                    <div class="space-y-1.5 text-sm text-gray-500">
                        <div class="flex items-center space-x-2">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span>Sumedang Utara, Indonesia</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span>Bergabung sejak Januari 2024</span>
                        </div>
                    </div>
                    <p class="text-sm text-gray-600 italic mt-3 max-w-md">"Bersama TryCycle, saya berkomitmen untuk menjaga lingkungan dan masa depan bumi."</p>
                    <button class="mt-4 flex items-center space-x-2 px-4 py-2 border border-gray-200 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                        <span>Edit Profil</span>
                    </button>
                </div>
            </div>

            {{-- Right: Level & Poin --}}
            <div class="bg-green-50 rounded-2xl p-5 text-center">
                <p class="text-sm font-semibold text-gray-600 mb-3">Level & Poin</p>
                <div class="w-16 h-16 bg-green-brand rounded-2xl flex items-center justify-center text-white text-3xl mx-auto mb-3 shadow-md">
                    🌿
                </div>
                <p class="text-xl font-extrabold text-gray-900">Level 3</p>
                <p class="text-sm font-semibold text-green-brand mb-3">Pelajar Aktif</p>
                <div class="w-full bg-gray-200 rounded-full h-2 mb-1">
                    <div class="bg-green-brand h-2 rounded-full" style="width: 52%"></div>
                </div>
                <p class="text-xs text-gray-500">520 / 1.000 Poin</p>
                <p class="text-xs text-gray-400 mt-0.5">480 poin lagi untuk Level 4</p>
            </div>
        </div>
    </div>

    {{-- ===== Row 2: Statistik + Pencapaian ===== --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Statistik Saya --}}
        <div class="hoverable bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-5">Statistik Saya</h2>
            <div class="grid grid-cols-4 gap-4">
                @php
                    $stats = [
                        ['icon' => '📖', 'value' => '12', 'label' => 'Materi Selesai'],
                        ['icon' => '⏱️', 'value' => '4j 15m', 'label' => 'Waktu Belajar'],
                        ['icon' => '🔥', 'value' => '7', 'label' => 'Streak Hari'],
                        ['icon' => '🏆', 'value' => '520', 'label' => 'Total Poin'],
                    ];
                @endphp
                @foreach($stats as $s)
                <div class="text-center bg-gray-50 rounded-xl p-3">
                    <span class="text-2xl">{{ $s['icon'] }}</span>
                    <p class="text-lg font-extrabold text-gray-900 mt-1">{{ $s['value'] }}</p>
                    <p class="text-xs text-gray-500">{{ $s['label'] }}</p>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Pencapaian (Badges) --}}
        <div class="hoverable bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="flex justify-between items-center mb-5">
                <h2 class="text-lg font-bold text-gray-800">Pencapaian (Badges)</h2>
                <a href="#" class="text-sm font-semibold text-green-brand hover:underline">Lihat Semua</a>
            </div>
            <div class="grid grid-cols-4 gap-3">
                @php
                    $badges = [
                        ['name' => 'Eco Starter', 'desc' => 'Selesaikan 5 materi', 'color' => 'bg-green-600', 'icon' => '🌿'],
                        ['name' => 'Pembelajaran Aktif', 'desc' => 'Selesaikan 10 materi', 'color' => 'bg-green-700', 'icon' => '📖'],
                        ['name' => 'Ramah Lingkungan', 'desc' => 'Pelajari 5 materi lingkungan', 'color' => 'bg-blue-600', 'icon' => '🌍'],
                        ['name' => 'Pengumpul Idaman', 'desc' => 'Capai 500 poin', 'color' => 'bg-yellow-500', 'icon' => '⭐'],
                    ];
                @endphp
                @foreach($badges as $b)
                <div class="flex flex-col items-center text-center">
                    <div class="w-14 h-14 {{ $b['color'] }} rounded-2xl flex items-center justify-center text-white text-2xl shadow-sm mb-2">
                        {{ $b['icon'] }}
                    </div>
                    <p class="text-xs font-bold text-gray-800">{{ $b['name'] }}</p>
                    <p class="text-xs text-gray-400">{{ $b['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ===== Row 3: Riwayat Belajar + Aktivitas Terbaru ===== --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Riwayat Belajar Terakhir --}}
        <div class="hoverable bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="flex justify-between items-center mb-5">
                <h2 class="text-lg font-bold text-gray-800">Riwayat Belajar Terakhir</h2>
                <a href="{{ route('edukasi') }}" class="text-sm font-semibold text-green-brand hover:underline">Lihat Semua</a>
            </div>
            <div class="space-y-3">
                @php
                    $riwayat = [
                        ['title' => 'Cara Menjadi Kurir Ramah Lingkungan', 'type' => 'Video', 'cat' => 'Lingkungan', 'date' => '10 Mei 2024'],
                        ['title' => 'Tipe Komunikasi Efektif dengan Pelanggan', 'type' => 'Video', 'cat' => 'Layanan', 'date' => '8 Mei 2024'],
                        ['title' => 'Memahami Program Daur Ulang TryCycle', 'type' => 'Artikel', 'cat' => 'Lingkungan', 'date' => '6 Mei 2024'],
                        ['title' => 'Pengemasan yang Aman', 'type' => 'Video', 'cat' => 'Produk', 'date' => '4 Mei 2024'],
                    ];
                @endphp
                @foreach($riwayat as $r)
                <div class="flex items-center space-x-4 p-3 rounded-xl hover:bg-gray-50 transition-colors">
                    <div class="w-12 h-12 bg-gradient-to-br from-green-100 to-green-200 rounded-xl flex items-center justify-center text-xl flex-shrink-0">
                        {{ $r['type'] === 'Video' ? '▶️' : '📄' }}
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-bold text-gray-800">{{ $r['title'] }}</p>
                        <p class="text-xs text-gray-500">{{ $r['type'] }} • {{ $r['cat'] }}</p>
                    </div>
                    <div class="text-right flex-shrink-0">
                        <p class="text-xs text-gray-400 mb-1">{{ $r['date'] }}</p>
                        <span class="text-xs font-bold px-2 py-0.5 bg-green-100 text-green-700 rounded-full">Selesai</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Aktivitas Terbaru --}}
        <div class="hoverable bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="flex justify-between items-center mb-5">
                <h2 class="text-lg font-bold text-gray-800">Aktivitas Terbaru</h2>
                <a href="#" class="text-sm font-semibold text-green-brand hover:underline">Lihat Semua</a>
            </div>
            <div class="space-y-4">
                @php
                    $aktivitas = [
                        ['icon' => '📖', 'text' => 'Menyelesaikan materi "Etika di Jalan"', 'time' => '9 Mei 2024, 14:30', 'poin' => '+50 poin', 'color' => 'text-green-600'],
                        ['icon' => '🔥', 'text' => 'Streak 7 hari berturut-turut!', 'time' => '9 Mei 2024, 09:00', 'poin' => '+20 poin', 'color' => 'text-green-600'],
                        ['icon' => '⭐', 'text' => 'Mendapatkan badge "Pembelajaran Aktif"', 'time' => '8 Mei 2024, 16:45', 'poin' => '+100 poin', 'color' => 'text-green-600'],
                        ['icon' => '▶️', 'text' => 'Menyelesaikan materi "Tipe Komunikasi Efektif dengan Pelanggan"', 'time' => '8 Mei 2024, 10:20', 'poin' => '+50 poin', 'color' => 'text-green-600'],
                    ];
                @endphp
                @foreach($aktivitas as $a)
                <div class="flex items-start space-x-3">
                    <div class="w-8 h-8 bg-gray-50 rounded-full flex items-center justify-center text-base flex-shrink-0">{{ $a['icon'] }}</div>
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-gray-800">{{ $a['text'] }}</p>
                        <p class="text-xs text-gray-400">{{ $a['time'] }}</p>
                    </div>
                    <span class="text-xs font-bold {{ $a['color'] }} flex-shrink-0">{{ $a['poin'] }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ===== Row 4: Pengaturan Akun + Hubungkan Akun ===== --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Pengaturan Akun --}}
        <div class="hoverable bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-4">Pengaturan Akun</h2>
            <div class="flex flex-wrap gap-2">
                @foreach(['Informasi Pribadi', 'Notifikasi', 'Privasi & Keamanan', 'Bantuan'] as $tab)
                <a href="{{ $tab === 'Informasi Pribadi' ? route('settings') : '#' }}"
                   class="flex items-center space-x-1.5 px-4 py-2 border border-gray-200 rounded-lg text-sm text-gray-700 hover:border-green-400 hover:text-green-700 hover:bg-green-50 transition-colors">
                    <span>{{ $tab }}</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
                @endforeach
            </div>
        </div>

        {{-- Hubungkan Akun --}}
        <div class="hoverable bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-2">Hubungkan Akun</h2>
            <p class="text-sm text-gray-500 mb-4">Hubungkan akun media sosial untuk pengalaman lebih baik.</p>
            <div class="flex space-x-3">
                <button class="flex items-center space-x-2 px-4 py-2.5 border border-gray-200 rounded-xl hover:bg-gray-50 transition-colors">
                    <svg class="w-5 h-5" viewBox="0 0 24 24"><path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/><path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/><path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/><path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/></svg>
                    <span class="text-sm font-medium text-gray-700">Google</span>
                </button>
                <button class="flex items-center space-x-2 px-4 py-2.5 border border-gray-200 rounded-xl hover:bg-gray-50 transition-colors">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="#1877F2"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    <span class="text-sm font-medium text-gray-700">Facebook</span>
                </button>
                <button class="flex items-center space-x-2 px-4 py-2.5 border border-gray-200 rounded-xl hover:bg-gray-50 transition-colors">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="#25D366"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                    <span class="text-sm font-medium text-gray-700">Whatsapp</span>
                </button>
            </div>
        </div>
    </div>

</div>
@endsection