@extends('layouts.app')
@section('title', 'Rewards')
@section('page-title-header', 'Rewards')
@section('page-icon')
<svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/></svg>
@endsection

{{-- text-vertical and ticket-edge are defined in app.css --}}

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- ===== Reward Banner / Header Card ===== --}}
    <div class="bg-gradient-to-br from-[#1b532f] to-[#114224] rounded-2xl p-6 lg:p-8 text-white relative overflow-hidden min-h-[160px] flex items-center">
        <div class="relative z-10 flex-1">
            <p class="text-green-300 text-sm font-semibold mb-1">Total Poin Kamu</p>
            <h1 class="text-4xl font-black tracking-tight mb-1">100.000 <span class="text-green-300">Poin</span></h1>
            <p class="text-green-200 text-sm">Tukarkan poin dengan hadiah menarik!</p>
            <button onclick="document.getElementById('reward-section').scrollIntoView({behavior:'smooth',block:'start'})" class="mt-4 bg-white text-green-800 font-bold px-6 py-2.5 rounded-xl text-sm hover:bg-green-50 transition-colors">
                Tukar Poin Sekarang
            </button>
        </div>
        <div class="absolute right-8 top-1/2 -translate-y-1/2 text-8xl opacity-20 select-none">🏆</div>
        <div class="absolute right-28 bottom-4 text-5xl opacity-15 select-none">⭐</div>
    </div>

    {{-- ===== Statistik + Pencapaian ===== --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Statistik Saya --}}
        <div class="hoverable bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-5">Statistik Saya</h2>
            <div class="grid grid-cols-4 gap-3">
                @php
                    $stats = [
                        ['icon' => '📖', 'value' => '12', 'label' => 'materi selesai'],
                        ['icon' => '⏱️', 'value' => '4j 15m', 'label' => 'waktu belajar'],
                        ['icon' => '🔥', 'value' => '7', 'label' => 'streak hari'],
                        ['icon' => '🏆', 'value' => '520', 'label' => 'total poin'],
                    ];
                @endphp
                @foreach($stats as $s)
                <div class="text-center bg-gray-50 rounded-xl p-3">
                    <span class="text-2xl">{{ $s['icon'] }}</span>
                    <p class="text-base font-extrabold text-gray-900 mt-1">{{ $s['value'] }}</p>
                    <p class="text-xs text-gray-500">{{ $s['label'] }}</p>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Pencapaian (Badges) --}}
        <div class="hoverable bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="flex justify-between items-center mb-5">
                <h2 class="text-lg font-bold text-gray-800">Pencapaian (Badges)</h2>
                <a href="{{ route('profil') }}" class="text-sm font-semibold text-green-brand hover:underline">Lihat Semua</a>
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
                    <p class="text-xs text-gray-400 leading-tight">{{ $b['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ===== Daftar Reward / Tukar Poin ===== --}}
    <div id="reward-section" class="hoverable bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <div class="flex justify-between items-center mb-5">
            <h2 class="text-lg font-bold text-gray-800">Tukar Poinmu</h2>
        </div>
        <div class="flex space-x-4 border-b border-gray-100 mb-6 overflow-x-auto" id="reward-tabs">
            @foreach(['Semua' => 'semua', 'Voucher' => 'voucher', 'Diskon' => 'diskon', 'Saldo' => 'saldo', 'Pulsa' => 'pulsa'] as $label => $val)
            <button data-target="{{ $val }}" class="pb-3 {{ $val === 'semua' ? 'border-b-2 border-green-brand text-green-brand font-bold' : 'border-b-2 border-transparent text-gray-500 hover:text-gray-800 font-semibold' }} text-sm whitespace-nowrap transition-colors">
                {{ $label }}
            </button>
            @endforeach
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4" id="reward-cards">
            @php
            $rewards = [
                ['cat'=>'saldo','barClass'=>'bg-orange-400','badgeBg'=>'bg-orange-50','badgeBorder'=>'border-orange-100','label'=>'SALDO','title'=>'Rp. 50.000','brand'=>'Shopee','poin'=>'50.000 Poin','logo'=>'Shopee_logo.png'],
                ['cat'=>'voucher','barClass'=>'bg-red-500','badgeBg'=>'bg-red-50','badgeBorder'=>'border-red-100','label'=>'VOUCHER','title'=>'Paket Combo Ayam','brand'=>'KFC','poin'=>'10.000 Poin','logo'=>'KFC_logo.png'],
                ['cat'=>'diskon','barClass'=>'bg-blue-400','badgeBg'=>'bg-blue-50','badgeBorder'=>'border-blue-100','label'=>'DISKON','title'=>'30% OFF','brand'=>'Gramedia','poin'=>'5.000 Poin','logo'=>'Gramedia_logo.png'],
                ['cat'=>'pulsa','barClass'=>'bg-pink-500','badgeBg'=>'bg-pink-50','badgeBorder'=>'border-pink-100','label'=>'PULSA','title'=>'Rp. 20.000','brand'=>'Telkomsel','poin'=>'15.000 Poin','logo'=>'Telkomsel_logo.png'],
            ];
            @endphp
            @foreach($rewards as $r)
            <div data-category="{{ $r['cat'] }}" class="bg-white rounded-2xl border border-gray-100 flex overflow-hidden hover:shadow-md transition-shadow">
                <div class="w-14 {{ $r['barClass'] }} text-white flex items-center justify-center shrink-0">
                    <span class="text-vertical font-bold tracking-widest text-xs py-4">{{ $r['label'] }}</span>
                </div>
                <div class="flex-1 p-4 ticket-edge">
                    <div class="flex justify-between items-start mb-3">
                        <div>
                            <h3 class="font-bold text-gray-900 leading-tight">{{ $r['title'] }}</h3>
                            <p class="font-semibold text-gray-600 text-sm">{{ $r['brand'] }}</p>
                            <p class="text-sm font-bold text-green-600 mt-1">{{ $r['poin'] }}</p>
                        </div>
                        <div class="w-10 h-10 rounded-full {{ $r['badgeBg'] }} {{ $r['badgeBorder'] }} border flex items-center justify-center shrink-0 overflow-hidden">
                            <img src="{{ asset('assets/images/' . $r['logo']) }}" alt="{{ $r['brand'] }}" class="w-7 h-7 object-contain">
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <a href="#" class="text-xs text-blue-500 hover:underline">*Syarat & Ketentuan</a>
                        <a href="{{ route('konfirmasi') }}" class="bg-green-brand bg-green-brand-hover text-white px-5 py-1.5 rounded-lg text-sm font-bold transition-colors">Redeem</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- ===== Pengaturan + Hubungkan ===== --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="hoverable bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h2 class="text-base font-bold text-gray-800 mb-3">Pengaturan akun</h2>
            <div class="flex flex-wrap gap-2">
                @foreach(['Informasi Pribadi', 'Notifikasi', 'Privasi & Keamanan', 'Bantuan'] as $tab)
                <a href="{{ $tab === 'Informasi Pribadi' ? route('settings') : '#' }}"
                   class="px-3 py-1.5 border border-gray-200 rounded-lg text-sm text-gray-600 hover:border-green-400 hover:text-green-700 hover:bg-green-50 transition-colors">
                    {{ $tab }}
                </a>
                @endforeach
            </div>
        </div>
        <div class="hoverable bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h2 class="text-base font-bold text-gray-800 mb-1">Hubungkan akun</h2>
            <p class="text-xs text-gray-500 mb-3">Hubungkan akun media sosial untuk pengalaman lebih baik.</p>
            <div class="flex space-x-3">
                <button class="px-3 py-2 border border-gray-200 rounded-xl hover:bg-gray-50 transition-colors">
                    <svg class="w-5 h-5" viewBox="0 0 24 24"><path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/><path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/><path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/><path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/></svg>
                </button>
                <button class="px-3 py-2 border border-gray-200 rounded-xl hover:bg-gray-50 transition-colors">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="#1877F2"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                </button>
                <button class="px-3 py-2 border border-gray-200 rounded-xl hover:bg-gray-50 transition-colors">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="#25D366"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                </button>
            </div>
        </div>
    </div>

</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const tabsContainer = document.getElementById('reward-tabs');
    const cardsContainer = document.getElementById('reward-cards');
    if (tabsContainer && cardsContainer) {
        const tabs = tabsContainer.querySelectorAll('button');
        const cards = cardsContainer.querySelectorAll('[data-category]');
        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                tabs.forEach(t => { t.className = 'pb-3 border-b-2 border-transparent text-gray-500 hover:text-gray-800 font-semibold text-sm whitespace-nowrap transition-colors'; });
                tab.className = 'pb-3 border-b-2 border-green-brand text-green-brand font-bold text-sm whitespace-nowrap';
                const target = tab.getAttribute('data-target');
                cards.forEach(card => { card.style.display = (target === 'semua' || card.getAttribute('data-category') === target) ? 'flex' : 'none'; });
            });
        });
    }
});
</script>
@endpush
@endsection
