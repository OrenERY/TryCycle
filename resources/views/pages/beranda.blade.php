@extends('layouts.app')
@section('title', 'Beranda')
@section('page-icon')
<svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
@endsection
@section('page-title-header', 'Home')

{{-- HALAMAN BERANDA
     Semua data user (nama, poin, saldo) masih hardcoded.
     Ganti dengan Auth::user()->name, Auth::user()->poin, dst. saat backend siap.
     Komponen kiri: Total Poin, TC Drop, Drop Tempat, Progress target
     Komponen kanan: Aktifitas Terakhir (tabel expandable)
     Sidebar kanan: Notifikasi + peta mini --}}
@section('content')
<div class="max-w-7xl mx-auto space-y-8">
    <div>
        <h1 class="text-3xl font-light text-gray-800">HALO, <span class="font-bold">Aris Fadilah</span></h1>
        <p class="text-gray-500 mt-1">Selamat datang</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 lg:gap-8">
        <div class="lg:col-span-2 space-y-6 lg:space-y-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Total Poin Card --}}
                <div class="hoverable bg-white rounded-2xl p-6 shadow-sm border border-gray-100 relative overflow-hidden flex flex-col justify-between">
                    <div class="relative z-10">
                        <div class="flex justify-between items-start mb-2">
                            <p class="text-sm text-gray-500 font-medium">Total Poin :</p>
                            <button class="w-8 h-8 rounded-full bg-green-50 text-green-600 flex items-center justify-center hover:bg-green-100 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </button>
                        </div>
                        <h2 class="text-3xl font-bold text-gray-900 mb-1">100.000 Poin</h2>
                        <p class="text-xs text-gray-400 max-w-[150px] leading-relaxed">Kumpulkan sampah dan dapatkan poin</p>
                    </div>
                    <div class="mt-8 relative z-10">
                        <a href="{{ route('rewards') }}" class="bg-green-brand bg-green-brand-hover text-white px-8 py-2.5 rounded-lg text-sm font-semibold transition-colors inline-block">Reward</a>
                    </div>
                    <div class="absolute bottom-0 right-0 w-32 h-32 opacity-80 flex items-end justify-end">
                        <svg width="120" height="100" viewBox="0 0 120 100" fill="none"><rect x="40" y="40" width="60" height="50" rx="4" fill="#c6f6d5"/><rect x="35" y="30" width="70" height="10" rx="2" fill="#86efac"/><circle cx="70" cy="65" r="12" fill="#ffffff"/><circle cx="70" cy="65" r="6" fill="#4ade80"/><path d="M60 20 L50 30 M70 15 L70 30 M80 20 L90 30" stroke="#fcd34d" stroke-width="3" stroke-linecap="round"/></svg>
                    </div>
                </div>

                {{-- Tc Drop Card --}}
                <div class="hoverable bg-white rounded-2xl p-6 shadow-sm border border-gray-100 relative overflow-hidden flex flex-col justify-between">
                    <div class="absolute inset-0 right-0 w-full h-full opacity-20 pointer-events-none">
                        <svg width="100%" height="100%"><path d="M150 20 L200 80 L280 40 L350 100 L300 180 L220 130 L180 190 L100 150 Z" stroke="#94a3b8" stroke-width="2" fill="none"/></svg>
                    </div>
                    <div class="relative z-10">
                        <p class="text-sm text-gray-800 font-bold mb-2">Tc Drop</p>
                        <h3 class="text-2xl font-bold text-gray-900 mb-2 leading-tight">Sudirman<br>City Plaza</h3>
                        <p class="text-sm font-bold text-gray-800 mb-1">450 m</p>
                        <p class="text-xs text-gray-500 max-w-[180px]">Rancakalong, Sumedang<br>Jawa Barat no 12</p>
                    </div>
                    <div class="mt-6 relative z-10">
                        <a href="{{ route('riwayat') }}" class="bg-green-brand bg-green-brand-hover text-white px-6 py-2.5 rounded-lg text-sm font-semibold transition-colors inline-block">Lacak Pesanan</a>
                    </div>
                    <div class="absolute top-8 right-8 w-6 h-6 text-green-500"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 010-5 2.5 2.5 0 010 5z"/></svg></div>
                </div>
            </div>

            {{-- Statistik --}}
            <div class="flex items-center justify-between mt-8 mb-2">
                <h2 class="text-2xl font-bold text-gray-800">Statistik TryCycle</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-5 gap-6">
                <div class="md:col-span-2 hoverable bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden flex flex-col">
                    <div class="bg-green-50 p-5 relative overflow-hidden flex-1">
                        <div class="relative z-10 flex items-start space-x-3">
                            <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center text-green-600 shadow-sm flex-shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900 text-sm">Total sampah terkumpul</h4>
                                <p class="text-xs text-gray-500 mt-1">Buat dunia menjadi lebih bersih!</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-5 bg-white border-t border-gray-50">
                        <div class="w-full bg-gray-100 rounded-full h-2.5 mb-2">
                            <div class="bg-green-brand h-2.5 rounded-full" style="width: 60%"></div>
                        </div>
                        <div class="flex items-center text-gray-700 font-bold text-sm">
                            <svg class="w-4 h-4 text-green-600 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                            60%
                        </div>
                    </div>
                </div>

                <div class="md:col-span-3 hoverable bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-bold text-gray-800">Drop Tempat</h3>
                        <div class="flex items-center text-sm font-bold text-gray-800">22 <svg class="w-4 h-4 ml-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg></div>
                    </div>
                    <div class="flex items-center justify-between mb-8 border-b border-gray-100 pb-6">
                        <div class="flex items-center w-1/2 pr-4 border-r border-gray-100">
                            <div class="w-10 h-10 bg-green-50 rounded-full flex items-center justify-center text-green-600 mr-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                            </div>
                            <div><p class="text-xs text-gray-500">Sampah Plastik</p><p class="font-bold text-gray-900 text-lg">25 <span class="text-xs text-green-600">kg</span></p></div>
                        </div>
                        <div class="flex items-center w-1/2 pl-4">
                            <div class="w-10 h-10 bg-green-50 rounded-full flex items-center justify-center text-green-600 mr-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                            </div>
                            <div><p class="text-xs text-gray-500">Kardus</p><p class="font-bold text-gray-900 text-lg">25 <span class="text-xs text-green-600">kg</span></p></div>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4">
                        <div class="w-10 h-10 bg-green-50 rounded-full flex items-center justify-center text-green-600 flex-shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                        </div>
                        <div class="flex-1">
                            <div class="flex justify-between items-end mb-2"><p class="font-bold text-gray-900 text-xl">30 KG</p><p class="text-xs font-bold text-gray-600">50%</p></div>
                            <div class="w-full bg-gray-100 rounded-full h-2.5"><div class="bg-green-brand h-2.5 rounded-full" style="width: 50%"></div></div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Aktifitas Terakhir --}}
            <div class="hoverable bg-white rounded-2xl p-6 shadow-sm border border-gray-100 overflow-x-auto">
                <h3 class="text-lg font-bold text-gray-800 mb-6">Aktifitas Terakhir</h3>
            {{-- ===== DATA AKTIFITAS (MOCK) =====
                 5 baris pertama (index 0-4) tampil default.
                 Baris index >= 5 punya class 'activity-extra hidden' — tampil via toggleExtraRows().
                 Setiap baris punya <tr class="hidden"> sebagai expand row detail.
                 Backend: ganti dengan Auth::user()->shipments()->latest()->take(8)->get() --}}
                @php
                $activities = [
                    ['no'=>1,'act'=>'Drop Sampah','loc'=>'Griya Sumedang','berat'=>'5kg','poin'=>'50 Poin','tgl'=>'13 Juli 2025, 09:30','status'=>'Selesai','statusClass'=>'bg-green-100 text-green-700','detail'=>'Plastik & Kardus — Kurir: Bpk. Jajang'],
                    ['no'=>2,'act'=>'PickUp Sampah','loc'=>'Plaza Asia Sumedang','berat'=>'7kg','poin'=>'70 Poin','tgl'=>'02 April 2026, 10:45','status'=>'Selesai','statusClass'=>'bg-green-100 text-green-700','detail'=>'Botol Plastik — Kurir: Asep M'],
                    ['no'=>3,'act'=>'Drop Sampah','loc'=>'Paris Van Java Bandung','berat'=>'10kg','poin'=>'100 Poin','tgl'=>'21 Mei 2026, 13:21','status'=>'Diproses','statusClass'=>'bg-yellow-50 text-yellow-700','detail'=>'Besi & Logam — Kurir sedang menuju lokasi'],
                    ['no'=>4,'act'=>'PickUp Sampah','loc'=>'BTC Bandung','berat'=>'3kg','poin'=>'30 Poin','tgl'=>'25 Mei 2026, 08:00','status'=>'Diproses','statusClass'=>'bg-yellow-50 text-yellow-700','detail'=>'Kertas — Menunggu konfirmasi kurir'],
                    ['no'=>5,'act'=>'Drop Sampah','loc'=>'Alun-Alun Sumedang','berat'=>'2kg','poin'=>'—','tgl'=>'28 Mei 2026, 15:10','status'=>'Dibatalkan','statusClass'=>'bg-red-50 text-red-600','detail'=>'Kurir tidak tersedia di area tersebut'],
                    ['no'=>6,'act'=>'PickUp Sampah','loc'=>'Kampus UNSAP','berat'=>'8kg','poin'=>'80 Poin','tgl'=>'30 Mei 2026, 11:00','status'=>'Selesai','statusClass'=>'bg-green-100 text-green-700','detail'=>'Plastik Campuran — Kurir: Yanto S'],
                    ['no'=>7,'act'=>'Drop Sampah','loc'=>'Taman Kota Sumedang','berat'=>'4kg','poin'=>'—','tgl'=>'01 Juni 2026, 09:15','status'=>'Dibatalkan','statusClass'=>'bg-red-50 text-red-600','detail'=>'Jenis sampah tidak sesuai ketentuan'],
                    ['no'=>8,'act'=>'PickUp Sampah','loc'=>'RS Sumedang','berat'=>'6kg','poin'=>'60 Poin','tgl'=>'05 Juni 2026, 14:30','status'=>'Diproses','statusClass'=>'bg-yellow-50 text-yellow-700','detail'=>'Kardus & Kertas — Estimasi pickup besok'],
                ];
                @endphp
                <table class="w-full text-sm text-left">
                    <thead class="text-xs text-gray-500 uppercase border-b border-gray-100">
                        <tr>
                            <th class="px-4 py-3 font-semibold">No.</th>
                            <th class="px-4 py-3 font-semibold">Aktivitas</th>
                            <th class="px-4 py-3 font-semibold">Lokasi</th>
                            <th class="px-4 py-3 font-semibold">Berat</th>
                            <th class="px-4 py-3 font-semibold">Poin</th>
                            <th class="px-4 py-3 font-semibold">Tanggal</th>
                            <th class="px-4 py-3 font-semibold">Status</th>
                            <th class="px-4 py-3 font-semibold"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($activities as $i => $a)
                        <tr class="border-b border-gray-50 hover:bg-gray-50/50 transition-colors {{ $i >= 5 ? 'activity-extra hidden' : '' }}">
                            <td class="px-4 py-4 font-medium text-gray-900">{{ $a['no'] }}</td>
                            <td class="px-4 py-4 font-medium text-gray-900">{{ $a['act'] }}</td>
                            <td class="px-4 py-4 font-medium text-gray-900">{{ $a['loc'] }}</td>
                            <td class="px-4 py-4 font-medium text-gray-900">{{ $a['berat'] }}</td>
                            <td class="px-4 py-4 font-medium text-gray-900">{{ $a['poin'] }}</td>
                            <td class="px-4 py-4 font-medium text-gray-900">{{ $a['tgl'] }}</td>
                            <td class="px-4 py-4"><span class="{{ $a['statusClass'] }} text-xs font-bold px-3 py-1 rounded-md">{{ $a['status'] }}</span></td>
                            <td class="px-4 py-4">
                                <button onclick="this.closest('tr').nextElementSibling.classList.toggle('hidden')" class="text-gray-400 hover:text-green-600 transition-colors" title="Detail">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </button>
                            </td>
                        </tr>
                        <tr class="hidden {{ $i >= 5 ? 'activity-extra' : '' }}">
                            <td colspan="8" class="px-4 py-3 bg-gray-50 text-xs text-gray-600 border-b border-gray-100">
                                <span class="font-semibold text-gray-700">Detail:</span> {{ $a['detail'] }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-4 flex items-center justify-between">
                    <button id="toggle-activity" onclick="toggleExtraRows()" class="text-green-brand text-sm font-semibold hover:underline inline-flex items-center">
                        Lihat Lebih Banyak <svg id="toggle-activity-icon" class="w-4 h-4 ml-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <a href="{{ route('riwayat') }}" class="text-green-brand text-sm font-semibold hover:underline inline-flex items-center">Lihat Semua <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg></a>
                </div>
            </div>

            @push('scripts')
            <script>
            function toggleExtraRows() {
                const extras = document.querySelectorAll('.activity-extra');
                const btn = document.getElementById('toggle-activity');
                const icon = document.getElementById('toggle-activity-icon');
                const isHidden = extras[0]?.classList.contains('hidden');
                extras.forEach(el => el.classList.toggle('hidden'));
                btn.firstChild.textContent = isHidden ? 'Tampilkan Sedikit ' : 'Lihat Lebih Banyak ';
                icon.style.transform = isHidden ? 'rotate(180deg)' : '';
            }
            </script>
            @endpush
        </div>

        {{-- Right Column --}}
        <div class="lg:col-span-1">
            <div class="hoverable bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden sticky top-6">
                <div class="p-5 flex justify-between items-center border-b border-gray-50">
                    <h3 class="font-bold text-gray-800">Notifikasi</h3>
                    <button class="text-gray-400 hover:text-gray-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                    </button>
                </div>
                <div class="p-5">
                    <div class="flex items-start mb-4">
                        <div class="mt-1 text-gray-500 mr-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </div>
                        <div class="flex-1">
                            <div class="flex justify-between items-center">
                                <p class="text-sm font-bold text-gray-900">lokasi <span class="font-normal text-gray-500 text-xs">• lokasi anda sekarang</span></p>
                                <span class="text-xs text-gray-400">09:30</span>
                            </div>
                            <p class="text-xs text-gray-500 mt-1 leading-relaxed">Rancakalong, Sumedang Jawa Barat indonesia no 12</p>
                        </div>
                    </div>

                    <div class="w-full h-40 bg-blue-50 rounded-xl relative overflow-hidden mb-5">
                        <svg width="100%" height="100%"><path d="M0 40 L300 120 M50 0 L150 200 M250 0 L150 200" stroke="#cbd5e1" stroke-width="3" fill="none"/><path d="M50 0 L150 200 M0 150 L300 50" stroke="#ffffff" stroke-width="8" fill="none"/></svg>
                        <div class="absolute top-8 left-1/2 ml-4 w-8 h-8 text-green-500 drop-shadow-md"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 010-5 2.5 2.5 0 010 5z"/></svg></div>
                    </div>

                    <div class="border-b border-gray-100 pb-4 mb-4">
                        <h4 class="font-bold text-gray-900 text-sm mb-1">Tc Drop - Sumedang, Rancakalong</h4>
                        <p class="text-xs text-gray-500">By Setiawan G31 G07</p>
                    </div>

                    <div class="flex items-center justify-between text-sm text-gray-800 font-medium mb-6">
                        <div class="flex items-center text-gray-500">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            10.00 - 12.25
                        </div>
                    </div>

                    <a href="{{ route('riwayat') }}" class="w-full bg-green-brand bg-green-brand-hover text-white py-2.5 rounded-lg text-sm font-semibold transition-colors shadow-sm block text-center">Lihat Semua</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
