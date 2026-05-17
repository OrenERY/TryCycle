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
        <div class="hoverable bg-white rounded-3xl border border-gray-200 p-6 flex flex-col shadow-sm">
            <h2 class="text-xl font-bold text-gray-900 mb-2">Riwayat</h2>
            <p class="text-sm text-gray-500 mb-6 leading-relaxed">Lihat semua riwayat penyetoran sampah kamu dengan mudah</p>
            <div class="w-full rounded-2xl mb-6 overflow-hidden border border-green-100">
                <img src="{{ asset('assets/images/Ilustrasi kurir.png') }}" alt="Ilustrasi Kurir" class="w-full h-auto object-cover">
            </div>
            <div class="bg-green-50 rounded-2xl p-4 border border-green-100">
                <h3 class="font-bold text-gray-900 text-sm mb-3">Ringkasan Pengiriman</h3>
                <div class="grid grid-cols-2 gap-3">
                    {{-- DATA MOCK: ganti dengan query DB saat backend siap --}}
                    @php $stats = [
                        ['Total Setoran','128','bg-orange-100 text-orange-500'],
                        ['Selesai','110','bg-green-100 text-green-500'],
                        ['Dalam Proses','8','bg-blue-100 text-blue-500'],
                        ['Dibatalkan','10','bg-red-100 text-red-500']
                    ]; @endphp
                    @foreach($stats as $s)
                    <div class="bg-white rounded-xl p-3 border border-gray-200 shadow-sm flex items-center">
                        <div class="w-8 h-8 rounded-lg {{ $s[2] }} flex items-center justify-center mr-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div><p class="text-[10px] text-gray-500 font-semibold mb-0.5">{{ $s[0] }}</p><p class="text-sm font-black text-gray-900 leading-none">{{ $s[1] }} <span class="font-medium text-xs">Setoran</span></p></div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- Right Column --}}
    <div class="flex-1">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Riwayat Pengiriman</h2>
        {{-- ===== TAB FILTER =====
             data-target pada setiap button harus cocok dengan data-category di card.
             Tab filtering dihandle oleh JS di @push('scripts') bawah. --}}
        <div class="flex space-x-6 border-b border-gray-200 mb-6 overflow-x-auto" id="riwayat-tabs">
            <button data-target="semua" class="pb-3 border-b-2 border-green-brand text-gray-900 font-bold text-base whitespace-nowrap">Semua</button>
            <button data-target="selesai" class="pb-3 border-b-2 border-transparent text-gray-500 hover:text-gray-800 font-semibold text-base whitespace-nowrap transition-colors">Selesai</button>
            <button data-target="dibatalkan" class="pb-3 border-b-2 border-transparent text-gray-500 hover:text-gray-800 font-semibold text-base whitespace-nowrap transition-colors">Dibatalkan</button>
            <button data-target="proses" class="pb-3 border-b-2 border-transparent text-gray-500 hover:text-gray-800 font-semibold text-base whitespace-nowrap transition-colors">Dalam Progres</button>
        </div>

        <div class="space-y-4 mb-8" id="riwayat-cards">
            {{-- ===== DATA RIWAYAT (MOCK) =====
                 Setiap item WAJIB punya key berikut untuk detail panel berfungsi:
                 status   → 'selesai' | 'proses' | 'dibatalkan'  (untuk tab filter)
                 place    → nama TC Box (muncul di timeline)
                 trash    → jenis sampah
                 weight   → berat
                 dim      → dimensi
                 courier  → nama kurir
                 courierPhone → nomor kurir
                 reward   → poin yang didapat
                 note     → catatan status

                 Backend: ganti $items = [] dengan:
                 $items = Auth::user()->shipments()->with('courier','tcBox')->latest()->get(); --}}
            @php
            $items = [
                ['code'=>'TCD-230660121090','status'=>'selesai','iconClass'=>'bg-green-100 text-green-600','badgeClass'=>'bg-green-50 text-green-600 border-green-200','label'=>'Selesai','price'=>'Rp 15.000',
                 'date'=>'01 Mei 2024, 10:00','place'=>'Tc Box - Bank Sampah Unit Audrey','addr'=>'Anggrek, Sumedang','from'=>'Jl. Angkrek Situ No.19','to'=>'Sumedang Utara','weight'=>'1 Kg','dim'=>'30×30×30 cm',
                 'trash'=>'Kertas & Kardus','courier'=>'Bpk. Jajang','courierPhone'=>'0812-xxxx-1234','reward'=>'15.000 Poin','note'=>'Sampah diterima dalam kondisi baik'],
                ['code'=>'TCD-230660121091','status'=>'proses','iconClass'=>'bg-yellow-50 text-yellow-500','badgeClass'=>'bg-yellow-50 text-yellow-700 border-yellow-200','label'=>'Dalam Proses','price'=>'Rp 20.000',
                 'date'=>'10 Mei 2026, 14:30','place'=>'Tc Box - Bank Sampah Unit Rienta','addr'=>'Ketib, Sumedang','from'=>'Jl. Mayor Abdurachman No.1','to'=>'Jatinangor','weight'=>'2 Kg','dim'=>'40×25×20 cm',
                 'trash'=>'Botol Plastik','courier'=>'Asep M','courierPhone'=>'0813-xxxx-5678','reward'=>'Menunggu verifikasi','note'=>'Kurir sedang menuju lokasi penjemputan'],
                ['code'=>'TCD-230660121088','status'=>'selesai','iconClass'=>'bg-green-100 text-green-600','badgeClass'=>'bg-green-50 text-green-600 border-green-200','label'=>'Selesai','price'=>'Rp 50.000',
                 'date'=>'25 April 2026, 08:15','place'=>'Tc Box - Bank Sampah Unit Fadilah','addr'=>'Cipamempeuk, Sumedang','from'=>'Jl. Tamansari No.8','to'=>'Cimalaka','weight'=>'5 Kg','dim'=>'50×40×30 cm',
                 'trash'=>'Besi / Logam','courier'=>'Yanto S','courierPhone'=>'0857-xxxx-9012','reward'=>'50.000 Poin','note'=>'Sampah sudah diproses di pusat daur ulang'],
                ['code'=>'TCD-230660121085','status'=>'dibatalkan','iconClass'=>'bg-red-100 text-red-600','badgeClass'=>'bg-red-50 text-red-600 border-red-200','label'=>'Dibatalkan','price'=>'Rp 10.000',
                 'date'=>'03 Mei 2026, 16:45','place'=>'Tc Box - Bank Sampah Unit Arga Jaya','addr'=>'Rancakalong, Sumedang','from'=>'Jl. Rancakalong No.5','to'=>'Tanjungsari','weight'=>'3 Kg','dim'=>'35×25×15 cm',
                 'trash'=>'Plastik Campuran','courier'=>'-','courierPhone'=>'-','reward'=>'Dibatalkan','note'=>'Kurir tidak dapat menemukan lokasi penjemputan'],
                ['code'=>'TCD-230660121083','status'=>'selesai','iconClass'=>'bg-green-100 text-green-600','badgeClass'=>'bg-green-50 text-green-600 border-green-200','label'=>'Selesai','price'=>'Rp 30.000',
                 'date'=>'18 Maret 2026, 09:00','place'=>'Tc Box - Bank Sampah Unit Tiara Jaya','addr'=>'Jatihurip, Sumedang','from'=>'Jl. Prabu Geusan Ulun No.12','to'=>'Conggeang','weight'=>'3 Kg','dim'=>'45×30×25 cm',
                 'trash'=>'Plastik Campuran','courier'=>'Dedi K','courierPhone'=>'0821-xxxx-3456','reward'=>'30.000 Poin','note'=>'Sampah telah ditimbang dan diverifikasi'],
                ['code'=>'TCD-230660121080','status'=>'proses','iconClass'=>'bg-yellow-50 text-yellow-500','badgeClass'=>'bg-yellow-50 text-yellow-700 border-yellow-200','label'=>'Dalam Proses','price'=>'Rp 25.000',
                 'date'=>'15 Mei 2026, 11:20','place'=>'Tc Box - Bank Sampah Unit Akbar','addr'=>'Rancapurut, Sumedang','from'=>'Jl. P. Kornel No.3','to'=>'Sumedang Selatan','weight'=>'2.5 Kg','dim'=>'30×20×20 cm',
                 'trash'=>'Kardus & Kertas','courier'=>'Iman R','courierPhone'=>'0856-xxxx-7890','reward'=>'Menunggu verifikasi','note'=>'Estimasi pickup besok pagi'],
            ];
            @endphp
            @foreach($items as $item)
            <div class="relative z-10">
                <div data-category="{{ $item['status'] }}" class="bg-white rounded-2xl p-5 border border-gray-200 shadow-sm flex flex-col md:flex-row items-center hover:shadow-md transition-shadow relative z-10">
                    <div class="w-14 h-14 {{ $item['iconClass'] }} rounded-xl flex items-center justify-center shrink-0 mb-4 md:mb-0 md:mr-5">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    </div>
                    <div class="flex-1 w-full grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-8">
                        <div>
                            <h4 class="font-bold text-sm text-gray-900 mb-1">{{ $item['code'] }}</h4>
                            <p class="text-xs text-gray-500 mb-2">{{ $item['date'] }}</p>
                            <p class="font-bold text-sm text-gray-800">{{ $item['place'] }}</p>
                            <p class="text-xs text-gray-500">{{ $item['addr'] }}</p>
                        </div>
                        <div class="relative pl-6 border-l-2 border-gray-200 ml-1">
                            <div class="mb-4 relative">
                                <div class="w-2.5 h-2.5 bg-green-500 rounded-full absolute -left-[17px] top-1 z-10 outline outline-4 outline-white"></div>
                                <p class="text-xs text-gray-800">{{ $item['from'] }}</p>
                            </div>
                            <div class="mb-2 relative">
                                <div class="w-2.5 h-2.5 bg-white border-2 border-gray-300 rounded-full absolute -left-[17px] top-1 z-10"></div>
                                <p class="text-xs text-gray-800">{{ $item['to'] }}</p>
                            </div>
                            <div class="flex items-center text-xs text-gray-600 mt-3 font-medium">
                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path></svg>
                                {{ $item['weight'] }}
                            </div>
                        </div>
                    </div>
                    <div class="shrink-0 flex flex-col items-center md:items-end w-full md:w-auto mt-4 md:mt-0 pl-0 md:pl-4">
                        <span class="{{ $item['badgeClass'] }} border px-3 py-1 rounded-full text-[10px] font-bold mb-4">{{ $item['label'] }}</span>
                        <button onclick="toggleDetail(this)" class="w-full md:w-auto border border-gray-300 hover:border-gray-400 text-gray-700 text-xs font-bold py-2 px-4 rounded-lg transition-colors bg-white">Lihat Detail &gt;</button>
                    </div>
                </div>
                <div class="detail-content hidden bg-gray-50 border border-gray-200 border-t-0 rounded-b-2xl p-5 -mt-6 pt-8 text-sm text-gray-700 shadow-inner relative z-0">
                    {{-- Info Sampah --}}
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-5">
                        <div class="bg-white rounded-xl p-3 border border-gray-100">
                            <p class="text-[10px] text-gray-400 font-semibold uppercase mb-1">Jenis Sampah</p>
                            <p class="text-sm font-bold text-gray-900">{{ $item['trash'] }}</p>
                            <p class="text-xs text-gray-500 mt-0.5">{{ $item['weight'] }} · {{ $item['dim'] }}</p>
                        </div>
                        <div class="bg-white rounded-xl p-3 border border-gray-100">
                            <p class="text-[10px] text-gray-400 font-semibold uppercase mb-1">Kurir</p>
                            <p class="text-sm font-bold text-gray-900">{{ $item['courier'] }}</p>
                            <p class="text-xs text-gray-500 mt-0.5">{{ $item['courierPhone'] }}</p>
                        </div>
                        <div class="bg-white rounded-xl p-3 border border-gray-100">
                            <p class="text-[10px] text-gray-400 font-semibold uppercase mb-1">Reward</p>
                            <p class="text-sm font-bold {{ $item['status']==='dibatalkan' ? 'text-red-600' : 'text-green-600' }}">{{ $item['reward'] }}</p>
                            <p class="text-xs text-gray-500 mt-0.5">No. {{ $item['code'] }}</p>
                        </div>
                    </div>

                    {{-- Rute Pengiriman --}}
                    <div class="bg-white rounded-xl p-4 border border-gray-100">
                        <p class="text-[10px] text-gray-400 font-semibold uppercase mb-3">Rute Pengiriman</p>
                        <div class="relative pl-5 border-l-2 border-gray-200 ml-1">
                            <div class="mb-4 relative">
                                <div class="w-2.5 h-2.5 bg-green-500 rounded-full absolute -left-[17px] top-0.5 z-10 outline outline-3 outline-white"></div>
                                <p class="text-xs font-bold text-gray-900">{{ $item['place'] }}</p>
                                <p class="text-[11px] text-gray-500">{{ $item['addr'] }}</p>
                            </div>
                            <div class="relative">
                                <div class="w-2.5 h-2.5 bg-blue-500 rounded-full absolute -left-[17px] top-0.5 z-10 outline outline-3 outline-white"></div>
                                <p class="text-xs font-bold text-gray-900">Pusat TC Box TryCycle</p>
                                <p class="text-[11px] text-gray-500">Sumedang, Jawa Barat</p>
                            </div>
                        </div>
                    </div>

                    {{-- Catatan --}}
                    <div class="mt-3 flex items-start bg-white rounded-xl p-3 border border-gray-100">
                        <svg class="w-4 h-4 text-gray-400 mr-2 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <p class="text-xs text-gray-600"><span class="font-semibold">Catatan:</span> {{ $item['note'] }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

@push('scripts')
<script>
function toggleDetail(btn) {
    const wrapper = btn.closest('[data-category]').parentElement;
    const detail = wrapper.querySelector('.detail-content');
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
