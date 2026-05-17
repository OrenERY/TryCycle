@extends('layouts.app')
@section('title', 'Edukasi')
@section('page-title-header', 'Edukasi')
@section('page-icon')
<svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
@endsection

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- ===== ROW 1: Hero + Kategori ===== --}}
    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">

        {{-- Hero --}}
        <div class="lg:col-span-2 hoverable bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col justify-between overflow-hidden relative min-h-[200px]">
            <div class="relative z-10">
                <h1 class="text-3xl font-extrabold text-gray-900 mb-2">Edukasi</h1>
                <p class="text-sm text-gray-500 leading-relaxed max-w-[180px]">Belajar, berbagi, dan tumbuh bersama untuk lingkungan yang lebih baik.</p>
                <button class="mt-5 bg-green-brand bg-green-brand-hover text-white px-6 py-2.5 rounded-xl text-sm font-semibold transition-colors shadow-sm">
                    Mulai Belajar
                </button>
            </div>
            {{-- Illustration --}}
            <div class="absolute bottom-0 right-0 h-full flex items-end">
                <img src="{{ asset('assets/images/edukasi_hero.png') }}" alt="Edukasi Illustration" class="h-44 w-auto object-contain opacity-90 select-none">
            </div>
            {{-- Decorative circles --}}
            <div class="absolute top-4 right-16 w-8 h-8 bg-yellow-300 rounded-full opacity-60 flex items-center justify-center">
                <svg class="w-5 h-5 text-yellow-600" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2a7 7 0 00-7 7c0 2.7 1.53 5.05 3.78 6.28L9 17h6l.22-1.72C17.47 14.05 19 11.7 19 9a7 7 0 00-7-7zm-1 15h2v1h-2v-1zm0 2h2v1h-2v-1z"/></svg>
            </div>
        </div>

        {{-- Kategori Materi --}}
        <div class="lg:col-span-3 hoverable bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="flex justify-between items-center mb-5">
                <h2 class="text-lg font-bold text-gray-800">Kategori Materi</h2>
                <a href="#" class="text-sm font-semibold text-green-brand hover:underline">Lihat Semua</a>
            </div>
            <div class="grid grid-cols-4 gap-4">
                @php
                    $kategori = [
                        ['icon' => '🌿', 'name' => 'Lingkungan', 'desc' => 'Pelajari cara menjaga lingkungan sekitar.', 'count' => 15, 'color' => 'bg-green-50 text-green-700'],
                        ['icon' => '🛡️', 'name' => 'Keselamatan', 'desc' => 'Tips keselamatan kerja saat pengiriman.', 'count' => 10, 'color' => 'bg-blue-50 text-blue-700'],
                        ['icon' => '🤝', 'name' => 'Layanan', 'desc' => 'Tingkatkan kualitas layanan untuk pelanggan.', 'count' => 5, 'color' => 'bg-purple-50 text-purple-700'],
                        ['icon' => '📦', 'name' => 'Produk', 'desc' => 'Kenali produk dan layanan TryCycle.', 'count' => 12, 'color' => 'bg-orange-50 text-orange-700'],
                    ];
                @endphp
                @foreach($kategori as $k)
                <div class="flex flex-col items-center text-center p-3 rounded-xl hover:bg-gray-50 transition-colors cursor-pointer group">
                    <div class="w-14 h-14 rounded-full {{ $k['color'] }} flex items-center justify-center text-2xl mb-2 group-hover:scale-110 transition-transform">
                        {{ $k['icon'] }}
                    </div>
                    <p class="text-sm font-bold text-gray-800">{{ $k['name'] }}</p>
                    <p class="text-xs text-gray-400 leading-tight mt-1">{{ $k['desc'] }}</p>
                    <span class="mt-2 text-xs font-semibold text-green-brand">{{ $k['count'] }} Materi</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ===== ROW 2: Materi Terpopuler + Lanjutkan Belajar ===== --}}
    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">

        {{-- Materi Terpopuler --}}
        <div class="lg:col-span-3 hoverable bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="flex justify-between items-center mb-5">
                <h2 class="text-lg font-bold text-gray-800">Materi Terpopuler</h2>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                @php
                    $materi = [
                        ['type' => 'Video', 'title' => 'Cara Menjadi Kurir Ramah Lingkungan', 'desc' => 'Langkah sederhana menjadi kurir yang peduli lingkungan.', 'duration' => '10 Menit', 'rating' => '4.7', 'color' => 'bg-green-100 text-green-700', 'icon' => '▶'],
                        ['type' => 'Artikel', 'title' => 'Tips Komunikasi Efektif dengan Pelanggan', 'desc' => 'Bangun komunikasi yang baik dan profesional.', 'duration' => '7 Menit', 'rating' => '4.7', 'color' => 'bg-blue-100 text-blue-700', 'icon' => '📄'],
                        ['type' => 'Artikel', 'title' => 'Memahami Program Daur Ulang TryCycle', 'desc' => 'Kenali program daur ulang dan cara berkontribusi.', 'duration' => '9 Menit', 'rating' => '4.9', 'color' => 'bg-blue-100 text-blue-700', 'icon' => '📄'],
                    ];
                @endphp
                @foreach($materi as $m)
                <div class="rounded-xl border border-gray-100 overflow-hidden hover:shadow-md transition-shadow cursor-pointer group">
                    <div class="h-32 bg-gradient-to-br from-green-100 to-green-200 flex items-center justify-center relative">
                        <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center shadow-sm">
                            <span class="text-xl">{{ $m['icon'] }}</span>
                        </div>
                        <span class="absolute top-2 left-2 text-xs font-bold px-2 py-0.5 rounded-full {{ $m['color'] }}">{{ $m['type'] }}</span>
                    </div>
                    <div class="p-3">
                        <p class="text-sm font-bold text-gray-800 leading-snug mb-1">{{ $m['title'] }}</p>
                        <p class="text-xs text-gray-500 leading-relaxed">{{ $m['desc'] }}</p>
                        <div class="flex justify-between items-center mt-2">
                            <span class="text-xs text-gray-400">{{ $m['duration'] }}</span>
                            <span class="text-xs font-bold text-yellow-500">⭐ {{ $m['rating'] }}</span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Lanjutkan Belajar --}}
        <div class="lg:col-span-2 hoverable bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="flex justify-between items-center mb-5">
                <h2 class="text-lg font-bold text-gray-800">Lanjutkan Belajar</h2>
                <a href="#" class="text-sm font-semibold text-green-brand hover:underline">Lihat Semua</a>
            </div>
            <div class="space-y-4">
                @php
                    $lanjut = [
                        ['title' => 'Pengemasan yang Aman', 'desc' => 'Cara mengemas paket agar aman sampai tujuan.', 'progress' => 75, 'emoji' => '📦'],
                        ['title' => 'Etika di Jalan', 'desc' => 'Etika berkendara yang baik dan bertanggung jawab.', 'progress' => 50, 'emoji' => '🛵'],
                        ['title' => 'Dampak Positif Daur Ulang', 'desc' => 'Bagaimana daur ulang membantu bumi kita.', 'progress' => 25, 'emoji' => '♻️'],
                    ];
                @endphp
                @foreach($lanjut as $l)
                <div class="flex items-center space-x-3 p-3 rounded-xl hover:bg-gray-50 transition-colors cursor-pointer group">
                    <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center text-xl flex-shrink-0">
                        {{ $l['emoji'] }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-bold text-gray-800 truncate">{{ $l['title'] }}</p>
                        <p class="text-xs text-gray-500 leading-snug mb-1">{{ $l['desc'] }}</p>
                        <div class="flex items-center space-x-2">
                            <div class="flex-1 bg-gray-100 rounded-full h-1.5">
                                <div class="bg-green-brand h-1.5 rounded-full" style="width: {{ $l['progress'] }}%"></div>
                            </div>
                            <span class="text-xs text-gray-500 flex-shrink-0">{{ $l['progress'] }}% Selesai</span>
                        </div>
                    </div>
                    <div class="w-7 h-7 bg-green-brand rounded-full flex items-center justify-center text-white flex-shrink-0 group-hover:scale-110 transition-transform">
                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ===== ROW 3: Banner + Pencapaian ===== --}}
    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">

        {{-- Green Banner --}}
        <div class="lg:col-span-2 bg-gradient-to-br from-[#1b532f] to-[#114224] rounded-2xl p-6 text-white relative overflow-hidden flex flex-col justify-between min-h-[160px]">
            <div class="relative z-10">
                <h2 class="text-2xl font-extrabold leading-tight mb-2">Terus Belajar, Terus<br>Berkontribusi</h2>
                <p class="text-sm text-green-200 leading-relaxed max-w-[200px]">Setiap pengetahuan yang kamu dapatkan, membuat layanan dan lingkungan jadi lebih baik.</p>
            </div>
            <div class="absolute right-4 bottom-4 text-6xl opacity-30 select-none">🌍</div>
            <div class="absolute right-16 bottom-6 text-4xl opacity-20 select-none">♻️</div>
        </div>

        {{-- Pencapaian Belajar --}}
        <div class="lg:col-span-3 hoverable bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="flex justify-between items-center mb-5">
                <h2 class="text-lg font-bold text-gray-800">Pencapaian Belajar Anda</h2>
                <a href="{{ route('profil') }}" class="text-sm font-semibold text-green-brand hover:underline">Lihat Semua</a>
            </div>
            <div class="grid grid-cols-4 gap-4 mb-6">
                @php
                    $stats = [
                        ['icon' => '📖', 'value' => '12', 'label' => 'Materi Selesai'],
                        ['icon' => '⏱️', 'value' => '4j 15m', 'label' => 'Total'],
                        ['icon' => '🔥', 'value' => '7', 'label' => 'Hari'],
                        ['icon' => '🏆', 'value' => '520', 'label' => 'Poin Edukasi'],
                    ];
                @endphp
                @foreach($stats as $s)
                <div class="text-center">
                    <span class="text-2xl">{{ $s['icon'] }}</span>
                    <p class="text-lg font-extrabold text-gray-900 mt-1">{{ $s['value'] }}</p>
                    <p class="text-xs text-gray-500">{{ $s['label'] }}</p>
                </div>
                @endforeach
            </div>
            <div class="border-t border-gray-100 pt-4">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center space-x-2">
                        <span class="text-xs font-bold px-2 py-0.5 bg-green-100 text-green-700 rounded-full">Level 3</span>
                        <span class="text-xs font-semibold text-green-600">Pelajar Aktif</span>
                    </div>
                    <span class="text-xs font-semibold text-gray-500">520/1.000 Poin</span>
                </div>
                <div class="w-full bg-gray-100 rounded-full h-2.5">
                    <div class="bg-green-brand h-2.5 rounded-full" style="width: 52%"></div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
