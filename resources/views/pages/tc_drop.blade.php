@extends('layouts.app')
@section('title', 'Tc Drop')
@section('page-icon')
<svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
@endsection
@section('page-title-header', 'Tc Drop')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-8">
        <h1 class="text-3xl font-light text-gray-800 uppercase tracking-wide">KIRIM KE AGEN <span class="font-bold">KAMI!</span></h1>
        <p class="text-gray-800 font-medium mt-2">Kirim sampah yang banyak yak!!</p>
    </div>

    <div class="flex flex-col lg:flex-row gap-8">
        <div class="flex-1 space-y-8">
            {{-- Hero Card --}}
            <div class="hoverable bg-white rounded-2xl shadow-sm border border-gray-100 p-8 relative overflow-hidden flex flex-col md:flex-row items-center">
                <div class="flex-1 relative z-10">
                    <h2 class="text-3xl font-extrabold text-gray-900 mb-2 tracking-tight">Sampah yang kami terima</h2>
                    <h3 class="text-2xl font-bold text-green-brand mb-1">TC Drop</h3>
                    <p class="text-lg text-gray-700 mb-6 font-medium">Sampah yang<br>kami terima</p>
                    <ul class="space-y-2 mb-8">
                        @foreach(['Plastik', 'Kardus', 'Kering'] as $item)
                        <li class="flex items-center text-gray-700 font-medium text-sm">
                            <div class="w-5 h-5 rounded bg-green-brand text-white flex items-center justify-center mr-3 shadow-sm">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            {{ $item }}
                        </li>
                        @endforeach
                    </ul>
                    <a href="{{ route('edukasi') }}" class="bg-green-brand bg-green-brand-hover text-white px-6 py-2.5 rounded-lg text-sm font-semibold transition-colors shadow-md inline-block">Panduan lengkap</a>
                </div>
                <div class="w-full md:w-1/2 mt-8 md:mt-0 relative flex justify-center z-10">
                    <svg width="240" height="240" viewBox="0 0 200 200" fill="none"><path d="M100 20 L160 120 L40 120 Z" stroke="#93c5fd" stroke-width="12" stroke-linejoin="round" fill="none"/><rect x="85" y="45" width="30" height="40" rx="4" fill="#e2e8f0" stroke="#94a3b8" stroke-width="2"/><rect x="55" y="90" width="35" height="25" fill="#e2e8f0" stroke="#94a3b8" stroke-width="2"/><circle cx="130" cy="100" r="15" fill="#f1f5f9" stroke="#94a3b8" stroke-width="2"/></svg>
                </div>
            </div>

            {{-- Quick Actions --}}
            <div>
                <h3 class="text-xl font-bold text-gray-800 mb-4">Aksi Cepat</h3>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('pengiriman', ['type' => 'pickup']) }}" class="flex-1 min-w-[160px] bg-white border border-gray-200 hover:border-green-400 hover:shadow-md transition-all rounded-xl p-4 flex items-center justify-between group">
                        <div class="flex items-center text-gray-700 text-sm font-semibold">
                            <svg class="w-5 h-5 mr-3 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            Jadwalkan Pickup
                        </div>
                        <svg class="w-4 h-4 text-gray-400 group-hover:text-green-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                    <a href="{{ route('pengiriman', ['type' => 'dropoff']) }}" class="flex-1 min-w-[160px] bg-white border border-gray-200 hover:border-green-400 hover:shadow-md transition-all rounded-xl p-4 flex items-center justify-between group">
                        <div class="flex items-center text-gray-700 text-sm font-semibold">
                            <svg class="w-5 h-5 mr-3 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            Jadwalkan Drop Off
                        </div>
                        <svg class="w-4 h-4 text-gray-400 group-hover:text-green-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </div>
            </div>

            {{-- Tracking Banner --}}
            <div class="bg-[#c2d9c6] rounded-xl p-6 sm:p-8 flex flex-col md:flex-row items-center justify-between relative overflow-hidden mt-8 shadow-sm">
                <div class="relative z-10 mb-6 md:mb-0 max-w-sm">
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Lacak Pengiriman Sampahmu!</h3>
                    <p class="text-gray-700 text-sm font-medium mb-6">Lacak Pengiriman Sampahmu!</p>
                    <a href="{{ route('riwayat') }}" class="bg-green-brand bg-green-brand-hover text-white px-10 py-2.5 rounded-lg text-sm font-bold transition-colors shadow-md inline-block">Lacak</a>
                </div>
            </div>
        </div>

        {{-- Right Section: TC Box List --}}
        <div class="lg:w-80 flex-shrink-0">
            <h3 class="text-xl font-bold text-gray-800 mb-4">TC Box di area Anda!</h3>
            <div class="hoverable bg-white rounded-2xl shadow-sm border border-gray-100 p-2 overflow-hidden">
                @php
                $boxes = [
                    ['name' => 'Tc Box - Bank Sampah Unit Arga Jaya', 'loc' => 'Rancakalong, Sumedang', 'open' => false],
                    ['name' => 'Tc Box - Bank Sampah Unit Rienta', 'loc' => 'Ketib, Sumedang', 'open' => true],
                    ['name' => 'Tc Box - Bank Sampah Unit Fadilah', 'loc' => 'Cipamempeuk, Sumedang', 'open' => true],
                    ['name' => 'Tc Box - Bank Sampah Unit Audrey', 'loc' => 'Anggrek, Sumedang', 'open' => false],
                    ['name' => 'Tc Box - Bank Sampah Unit Tiara Jaya', 'loc' => 'Jatihurip, Sumedang', 'open' => true],
                    ['name' => 'Tc Box - Bank Sampah Unit Akbar', 'loc' => 'Rancapurut, Sumedang', 'open' => false],
                ];
                @endphp
                @foreach($boxes as $i => $box)
                <div class="p-4 {{ $i < count($boxes)-1 ? 'border-b border-gray-50' : '' }} hover:bg-gray-50 transition-colors rounded-xl mb-1">
                    <div class="flex items-center text-xs text-gray-500 mb-1">Tc Box <span class="ml-1 text-{{ $box['open'] ? 'gray' : 'yellow' }}-400 text-sm">⭐</span></div>
                    <h4 class="font-bold text-gray-900 text-sm mb-1 leading-snug">{{ $box['name'] }}</h4>
                    <p class="text-xs text-gray-500 mb-2">{{ $box['loc'] }}</p>
                    @if($box['open'])
                    <div class="inline-flex items-center px-2 py-0.5 rounded-full bg-green-50 text-green-600 text-[10px] font-bold border border-green-100"><span class="w-1.5 h-1.5 rounded-full bg-green-500 mr-1.5"></span> Buka</div>
                    @else
                    <div class="inline-flex items-center px-2 py-0.5 rounded-full bg-red-50 text-red-600 text-[10px] font-bold border border-red-100"><span class="w-1.5 h-1.5 rounded-full bg-red-500 mr-1.5"></span> Tutup</div>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
