@extends('layouts.app')
@section('title', 'Ringkasan Pembayaran')
@section('page-icon')
<svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
@endsection
@section('page-title-header', 'Ringkasan')

@section('content')
<div class="flex justify-center">
    <div class="w-full max-w-2xl">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900 mb-1">Ringkasan Pembayaran</h1>
            <p class="text-sm text-gray-500">Detail transaksi reward Anda</p>
        </div>
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 md:p-10">
            <div class="flex items-center justify-center mb-8">
                <div class="w-16 h-16 rounded-2xl bg-green-50 flex items-center justify-center border border-green-100"><svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></div>
            </div>
            <h2 class="text-center text-xl font-bold text-gray-900 mb-8">Pembayaran Berhasil!</h2>
            <div class="space-y-4 mb-8 border-t border-gray-100 pt-6">
                @php $details = [['Reward','Voucher KFC - Paket Combo Ayam'],['Metode Pembayaran','TC Poin'],['Total','10.000 Poin'],['Sisa Saldo','90.000 Poin'],['Tanggal','16 Mei 2026, 16:00'],['No. Transaksi','TRX-2026051600001']]; @endphp
                @foreach($details as $d)
                <div class="flex justify-between items-center"><span class="text-sm text-gray-500">{{ $d[0] }}</span><span class="text-sm font-bold text-gray-900">{{ $d[1] }}</span></div>
                @endforeach
            </div>

            {{-- ===== Voucher QR Code ===== --}}
            <div class="border-t border-gray-100 pt-6 mb-8">
                <div class="bg-gradient-to-br from-green-50 to-white rounded-2xl border border-green-100 p-6 text-center">
                    <h3 class="text-base font-bold text-gray-900 mb-1">🎫 Voucher Kamu</h3>
                    <p class="text-xs text-gray-500 mb-5">Tunjukkan QR code ini di kasir untuk redeem vouchermu</p>

                    {{-- QR Code (dummy SVG pattern) --}}
                    <div class="inline-block bg-white p-4 rounded-2xl border border-gray-200 shadow-sm mb-4">
                        <svg viewBox="0 0 170 170" width="160" height="160" xmlns="http://www.w3.org/2000/svg">
                            {{-- Finder patterns (3 corners) --}}
                            <rect x="10" y="10" width="40" height="40" rx="2" fill="#1a1a1a"/><rect x="14" y="14" width="32" height="32" rx="1" fill="#fff"/><rect x="20" y="20" width="20" height="20" rx="1" fill="#1a1a1a"/>
                            <rect x="120" y="10" width="40" height="40" rx="2" fill="#1a1a1a"/><rect x="124" y="14" width="32" height="32" rx="1" fill="#fff"/><rect x="130" y="20" width="20" height="20" rx="1" fill="#1a1a1a"/>
                            <rect x="10" y="120" width="40" height="40" rx="2" fill="#1a1a1a"/><rect x="14" y="124" width="32" height="32" rx="1" fill="#fff"/><rect x="20" y="130" width="20" height="20" rx="1" fill="#1a1a1a"/>
                            {{-- Data modules (random looking pattern) --}}
                            <rect x="60" y="10" width="8" height="8" fill="#1a1a1a"/><rect x="76" y="10" width="8" height="8" fill="#1a1a1a"/><rect x="100" y="10" width="8" height="8" fill="#1a1a1a"/>
                            <rect x="60" y="26" width="8" height="8" fill="#1a1a1a"/><rect x="84" y="26" width="8" height="8" fill="#1a1a1a"/><rect x="100" y="26" width="8" height="8" fill="#1a1a1a"/>
                            <rect x="68" y="18" width="8" height="8" fill="#1a1a1a"/><rect x="92" y="18" width="8" height="8" fill="#1a1a1a"/>
                            <rect x="60" y="42" width="8" height="8" fill="#1a1a1a"/><rect x="76" y="42" width="8" height="8" fill="#1a1a1a"/><rect x="92" y="42" width="8" height="8" fill="#1a1a1a"/><rect x="108" y="42" width="8" height="8" fill="#1a1a1a"/>
                            <rect x="10" y="60" width="8" height="8" fill="#1a1a1a"/><rect x="26" y="60" width="8" height="8" fill="#1a1a1a"/><rect x="42" y="60" width="8" height="8" fill="#1a1a1a"/><rect x="60" y="60" width="8" height="8" fill="#1a1a1a"/><rect x="76" y="60" width="8" height="8" fill="#1a1a1a"/><rect x="92" y="60" width="8" height="8" fill="#1a1a1a"/><rect x="108" y="60" width="8" height="8" fill="#1a1a1a"/><rect x="124" y="60" width="8" height="8" fill="#1a1a1a"/><rect x="140" y="60" width="8" height="8" fill="#1a1a1a"/><rect x="152" y="60" width="8" height="8" fill="#1a1a1a"/>
                            <rect x="10" y="76" width="8" height="8" fill="#1a1a1a"/><rect x="34" y="76" width="8" height="8" fill="#1a1a1a"/><rect x="60" y="76" width="8" height="8" fill="#1a1a1a"/><rect x="84" y="76" width="8" height="8" fill="#1a1a1a"/><rect x="108" y="76" width="8" height="8" fill="#1a1a1a"/><rect x="132" y="76" width="8" height="8" fill="#1a1a1a"/><rect x="152" y="76" width="8" height="8" fill="#1a1a1a"/>
                            <rect x="18" y="84" width="8" height="8" fill="#1a1a1a"/><rect x="42" y="84" width="8" height="8" fill="#1a1a1a"/><rect x="68" y="84" width="8" height="8" fill="#1a1a1a"/><rect x="92" y="84" width="8" height="8" fill="#1a1a1a"/><rect x="116" y="84" width="8" height="8" fill="#1a1a1a"/><rect x="140" y="84" width="8" height="8" fill="#1a1a1a"/>
                            <rect x="10" y="100" width="8" height="8" fill="#1a1a1a"/><rect x="26" y="100" width="8" height="8" fill="#1a1a1a"/><rect x="42" y="100" width="8" height="8" fill="#1a1a1a"/><rect x="60" y="100" width="8" height="8" fill="#1a1a1a"/><rect x="76" y="100" width="8" height="8" fill="#1a1a1a"/><rect x="92" y="100" width="8" height="8" fill="#1a1a1a"/><rect x="108" y="100" width="8" height="8" fill="#1a1a1a"/><rect x="124" y="100" width="8" height="8" fill="#1a1a1a"/><rect x="140" y="100" width="8" height="8" fill="#1a1a1a"/><rect x="152" y="100" width="8" height="8" fill="#1a1a1a"/>
                            <rect x="68" y="120" width="8" height="8" fill="#1a1a1a"/><rect x="84" y="120" width="8" height="8" fill="#1a1a1a"/><rect x="108" y="120" width="8" height="8" fill="#1a1a1a"/><rect x="132" y="120" width="8" height="8" fill="#1a1a1a"/><rect x="152" y="120" width="8" height="8" fill="#1a1a1a"/>
                            <rect x="60" y="136" width="8" height="8" fill="#1a1a1a"/><rect x="76" y="136" width="8" height="8" fill="#1a1a1a"/><rect x="100" y="136" width="8" height="8" fill="#1a1a1a"/><rect x="120" y="136" width="8" height="8" fill="#1a1a1a"/><rect x="140" y="136" width="8" height="8" fill="#1a1a1a"/>
                            <rect x="68" y="152" width="8" height="8" fill="#1a1a1a"/><rect x="92" y="152" width="8" height="8" fill="#1a1a1a"/><rect x="108" y="152" width="8" height="8" fill="#1a1a1a"/><rect x="124" y="152" width="8" height="8" fill="#1a1a1a"/><rect x="152" y="152" width="8" height="8" fill="#1a1a1a"/>
                            {{-- TryCycle logo center --}}
                            <rect x="65" y="65" width="40" height="40" rx="6" fill="#fff"/>
                            <rect x="69" y="69" width="32" height="32" rx="4" fill="#114224"/>
                            <text x="85" y="91" text-anchor="middle" font-family="Arial,sans-serif" font-weight="900" font-size="14" fill="#fff">TC</text>
                        </svg>
                    </div>

                    {{-- Voucher code --}}
                    <div class="bg-gray-50 border border-dashed border-gray-300 rounded-xl px-6 py-3 inline-block mb-4">
                        <p class="text-xs text-gray-500 mb-0.5">Kode Voucher</p>
                        <p class="text-lg font-black text-gray-900 tracking-widest font-mono">TC-KFC-7X9M2P</p>
                    </div>

                    {{-- Expiry & instructions --}}
                    <div class="flex items-center justify-center space-x-4 text-xs text-gray-500 mt-2">
                        <div class="flex items-center">
                            <svg class="w-3.5 h-3.5 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Berlaku sampai 16 Jun 2026
                        </div>
                        <div class="flex items-center">
                            <svg class="w-3.5 h-3.5 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            1x pakai
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row gap-3">
                <a href="{{ route('rewards') }}" class="flex-1 text-center border border-gray-300 text-gray-700 font-bold py-3 rounded-xl hover:bg-gray-50 transition-colors text-sm">Kembali ke Rewards</a>
                <a href="{{ route('beranda') }}" class="flex-1 text-center bg-green-brand bg-green-brand-hover text-white font-bold py-3 rounded-xl shadow-md transition-colors text-sm">Ke Beranda</a>
            </div>
        </div>
    </div>
</div>
@endsection
