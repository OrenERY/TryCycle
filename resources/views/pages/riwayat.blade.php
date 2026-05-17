@extends('layouts.app')
@section('title', 'Riwayat')
@section('page-icon')
<svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
@endsection
@section('page-title-header', 'Riwayat')

@push('styles')
<style>.timeline-line{position:absolute;left:5px;top:20px;bottom:20px;width:2px;background-color:#e2e8f0;z-index:0}</style>
@endpush

@section('content')
<div class="flex flex-col lg:flex-row gap-8 max-w-7xl mx-auto">
    {{-- Left Column --}}
    <div class="w-full lg:w-[350px] shrink-0">
        <div class="bg-white rounded-3xl border border-gray-200 p-6 flex flex-col shadow-sm">
            <h2 class="text-xl font-bold text-gray-900 mb-2">Riwayat</h2>
            <p class="text-sm text-gray-500 mb-6 leading-relaxed">Lihat semua riwayat pengiriman paket kamu dengan mudah</p>
            <div class="w-full rounded-2xl mb-6 overflow-hidden border border-green-100">
                <img src="{{ asset('assets/images/Ilustrasi kurir.png') }}" alt="Ilustrasi Kurir" class="w-full h-auto object-cover">
            </div>
            <div class="bg-green-50 rounded-2xl p-4 border border-green-100">
                <h3 class="font-bold text-gray-900 text-sm mb-3">Ringkasan Pengiriman</h3>
                <div class="grid grid-cols-2 gap-3">
                    @php $stats = [['Total Pengiriman','128','orange'],['Selesai','110','green'],['Dalam Proses','8','blue'],['Dibatalkan','10','red']]; @endphp
                    @foreach($stats as $s)
                    <div class="bg-white rounded-xl p-3 border border-gray-200 shadow-sm flex items-center">
                        <div class="w-8 h-8 rounded-lg bg-{{ $s[2] }}-100 text-{{ $s[2] }}-500 flex items-center justify-center mr-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div><p class="text-[10px] text-gray-500 font-semibold mb-0.5">{{ $s[0] }}</p><p class="text-sm font-black text-gray-900 leading-none">{{ $s[1] }} <span class="font-medium text-xs">Paket</span></p></div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- Right Column --}}
    <div class="flex-1">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Riwayat Pengiriman</h2>
        <div class="flex space-x-6 border-b border-gray-200 mb-6 overflow-x-auto" id="riwayat-tabs">
            <button data-target="semua" class="pb-3 border-b-2 border-green-brand text-gray-900 font-bold text-base whitespace-nowrap">Semua</button>
            <button data-target="selesai" class="pb-3 border-b-2 border-transparent text-gray-500 hover:text-gray-800 font-semibold text-base whitespace-nowrap transition-colors">Selesai</button>
            <button data-target="dibatalkan" class="pb-3 border-b-2 border-transparent text-gray-500 hover:text-gray-800 font-semibold text-base whitespace-nowrap transition-colors">Dibatalkan</button>
            <button data-target="proses" class="pb-3 border-b-2 border-transparent text-gray-500 hover:text-gray-800 font-semibold text-base whitespace-nowrap transition-colors">Dalam Progres</button>
        </div>

        <div class="space-y-4 mb-8" id="riwayat-cards">
            @php
            $items = [
                ['code'=>'TCD-230660121090','status'=>'selesai','color'=>'green','label'=>'Selesai','price'=>'Rp 15.000','detail'=>'Kertas & Kardus, 1 Kg, Kurir: Bpk. Jajang, Reward: 15.000 Poin'],
                ['code'=>'TCD-230660121091','status'=>'proses','color'=>'yellow','label'=>'Dalam Proses','price'=>'Rp 15.000','detail'=>'Botol Plastik, 2 Kg, Kurir: Asep M, Reward: Menunggu'],
                ['code'=>'TCD-230660121088','status'=>'selesai','color'=>'green','label'=>'Selesai','price'=>'Rp 15.000','detail'=>'Besi / Logam, 5 Kg, Kurir: Yanto S, Reward: 50.000 Poin'],
                ['code'=>'TCD-230660121085','status'=>'dibatalkan','color'=>'red','label'=>'Dibatalkan','price'=>'Rp 15.000','detail'=>'Kurir tidak dapat menemukan lokasi penjemputan.'],
            ];
            @endphp
            @foreach($items as $item)
            <div class="relative z-10">
                <div data-category="{{ $item['status'] }}" class="bg-white rounded-2xl p-5 border border-gray-200 shadow-sm flex flex-col md:flex-row items-center hover:shadow-md transition-shadow relative z-10">
                    <div class="w-14 h-14 bg-{{ $item['color'] }}-{{ $item['color']==='yellow'?'50':'100' }} text-{{ $item['color'] }}-{{ $item['color']==='yellow'?'500':'600' }} rounded-xl flex items-center justify-center shrink-0 mb-4 md:mb-0 md:mr-5">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    </div>
                    <div class="flex-1 w-full grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-8">
                        <div>
                            <h4 class="font-bold text-sm text-gray-900 mb-1">{{ $item['code'] }}</h4>
                            <p class="text-xs text-gray-500 mb-2">01 Mei 2024, 10.00</p>
                            <p class="font-bold text-sm text-gray-800">Angkrek Unsap</p>
                            <p class="text-xs text-gray-500">Jl.Agkrek Situ No.19</p>
                        </div>
                        <div class="relative pl-6">
                            <div class="timeline-line"></div>
                            <div class="mb-4 relative"><div class="w-2.5 h-2.5 bg-green-500 rounded-full absolute -left-[27px] top-1 z-10 outline outline-4 outline-white"></div><p class="text-xs text-gray-800">Jl.Agkrek Situ No.19</p></div>
                            <div class="mb-2 relative"><div class="w-2.5 h-2.5 bg-white border-2 border-gray-300 rounded-full absolute -left-[27px] top-1 z-10"></div><p class="text-xs text-gray-800">Sumedang Utara</p></div>
                            <div class="flex items-center text-xs text-gray-600 mt-3 font-medium">
                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                                1 Kg 30×30×30 cm
                            </div>
                        </div>
                    </div>
                    <div class="shrink-0 flex flex-col items-center md:items-end w-full md:w-auto mt-4 md:mt-0 pl-0 md:pl-4">
                        <span class="bg-{{ $item['color'] }}-50 text-{{ $item['color'] }}-{{ $item['color']==='yellow'?'700':'600' }} border border-{{ $item['color'] }}-200 px-3 py-1 rounded-full text-[10px] font-bold mb-4">{{ $item['label'] }}</span>
                        <p class="font-black text-gray-900 text-lg mb-3">{{ $item['price'] }}</p>
                        <button onclick="toggleDetail(this)" class="w-full md:w-auto border border-gray-300 hover:border-gray-400 text-gray-700 text-xs font-bold py-2 px-4 rounded-lg transition-colors bg-white">Lihat Detail &gt;</button>
                    </div>
                </div>
                <div class="detail-content hidden bg-gray-50 border border-gray-200 border-t-0 rounded-b-2xl p-5 -mt-6 pt-8 text-sm text-gray-700 shadow-inner relative z-0">
                    <p class="font-bold mb-2">{{ $item['detail'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

@push('scripts')
<script>
function toggleDetail(btn) {
    const card = btn.closest('.relative.z-10');
    const detail = card.querySelector('.detail-content');
    if (detail) detail.classList.toggle('hidden');
}
document.addEventListener('DOMContentLoaded', () => {
    const tabsContainer = document.getElementById('riwayat-tabs');
    const cardsContainer = document.getElementById('riwayat-cards');
    if (tabsContainer && cardsContainer) {
        const tabs = tabsContainer.querySelectorAll('button');
        const cards = cardsContainer.querySelectorAll('[data-category]');
        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                tabs.forEach(t => { t.className = 'pb-3 border-b-2 border-transparent text-gray-500 hover:text-gray-800 font-semibold text-base whitespace-nowrap transition-colors'; });
                tab.className = 'pb-3 border-b-2 border-green-brand text-gray-900 font-bold text-base whitespace-nowrap';
                const target = tab.getAttribute('data-target');
                cards.forEach(card => { card.parentElement.style.display = (target === 'semua' || card.getAttribute('data-category') === target) ? 'block' : 'none'; });
            });
        });
    }
});
</script>
@endpush
@endsection
