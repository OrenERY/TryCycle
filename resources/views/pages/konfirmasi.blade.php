@extends('layouts.app')
@section('title', 'Konfirmasi Pembayaran')
@section('page-icon')
<svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"></path></svg>
@endsection
@section('page-title-header', 'Rewards')

@section('content')
<div class="flex justify-center">
    <div class="w-full max-w-3xl">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900 mb-1">Konfirmasi Pembayaran</h1>
            <p class="text-sm text-gray-500">Periksa detail pembayaran sebelum melanjutkan</p>
        </div>
        <form action="{{ route('ringkasan') }}" method="GET" class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 md:p-10">
            <div class="flex items-center justify-center mb-10 text-center">
                <div class="flex flex-col items-center">
                    <div class="w-16 h-16 rounded-2xl bg-red-50 flex items-center justify-center mb-4 border border-red-100 shadow-sm overflow-hidden">
                        <img src="{{ asset('assets/images/KFC_logo.png') }}" alt="KFC" class="w-10 h-10 object-contain">
                    </div>
                    <h2 class="font-bold text-lg text-gray-900 leading-tight">Trycycle Reward</h2>
                    <p class="text-sm text-gray-600 mt-1 font-medium">Voucher KFC</p>
                    <p class="text-sm text-gray-500">Paket Combo Ayam</p>
                </div>
            </div>
            <div class="mb-8">
                <h3 class="font-bold text-gray-800 mb-4 text-sm">Metode Pembayaran</h3>
                <div class="space-y-3">
                    @php $methods = [
                        ['tc_poin','TC Poin','Saldo: 100.000','bg-green-50 text-green-600 border-green-100','checked','TryCycle_Poin.png'],
                        ['linkaja','LinkAja','Saldo: Rp 20.000','bg-red-50 text-red-600 border-red-100','','Linkaja_logo.png'],
                        ['dana','Dana','Saldo: Rp 10.000','bg-blue-50 text-blue-600 border-blue-100','','Dana_logo.png'],
                        ['ovo','OVO','Saldo: Rp 20.000','bg-purple-50 text-purple-600 border-purple-100','','Ovo_logo.png'],
                        ['bank','Transfer Bank','Semua Bank','bg-gray-50 text-gray-600 border-gray-100','','transferbank_logo.png']
                    ]; @endphp
                    @foreach($methods as $m)
                    <label class="block relative cursor-pointer group">
                        <input type="radio" name="payment_method" value="{{ $m[0] }}" class="peer sr-only" {{ $m[4] }}>
                        <div class="flex items-center p-4 border border-gray-200 bg-white rounded-xl transition-all peer-checked:border-green-500 peer-checked:bg-green-50 hover:bg-gray-50">
                            <div class="w-8 h-8 rounded-full {{ $m[3] }} border flex items-center justify-center mr-4 shrink-0 overflow-hidden">
                                <img src="{{ asset('assets/images/' . $m[5]) }}" alt="{{ $m[1] }}" class="w-5 h-5 object-contain">
                            </div>
                            <div class="flex-1"><h4 class="font-bold text-sm text-gray-900">{{ $m[1] }}</h4><p class="text-xs text-gray-500 mt-0.5">{{ $m[2] }}</p></div>
                        </div>
                    </label>
                    @endforeach
                </div>
            </div>
            <div class="border-t border-gray-100 pt-6 mt-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div><p class="text-sm font-bold text-gray-500 mb-1">Total Pembayaran</p><p class="text-xl font-black text-gray-900">10.000 Point</p></div>
                <button type="submit" class="bg-green-brand bg-green-brand-hover text-white px-8 py-3.5 rounded-xl font-bold shadow-md transition-colors whitespace-nowrap">Bayar dengan TC Poin</button>
            </div>
            <div class="text-center mt-6"><p class="text-[11px] text-gray-400 flex items-center justify-center"><svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>Transaksi dienkripsi dan aman</p></div>
        </form>
    </div>
</div>
@endsection
