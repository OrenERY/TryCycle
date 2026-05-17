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
            <div class="flex flex-col sm:flex-row gap-3">
                <a href="{{ route('rewards') }}" class="flex-1 text-center border border-gray-300 text-gray-700 font-bold py-3 rounded-xl hover:bg-gray-50 transition-colors text-sm">Kembali ke Rewards</a>
                <a href="{{ route('beranda') }}" class="flex-1 text-center bg-green-brand bg-green-brand-hover text-white font-bold py-3 rounded-xl shadow-md transition-colors text-sm">Ke Beranda</a>
            </div>
        </div>
    </div>
</div>
@endsection
