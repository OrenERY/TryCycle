@extends('layouts.app')
@section('title', 'Setoran Berhasil!')
@section('page-icon')
<svg class="w-5 h-5 mr-2 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
@endsection
@section('page-title-header', 'Konfirmasi Setoran')

{{-- HALAMAN SUKSES
     Data ditampilkan dari GET params yang dikirim form pengiriman.
     Saat backend siap, ganti request()->get() dengan data dari DB (Transaction model).
     Params yang dibaca: jenis_sampah, berat, tc_box, metode, catatan --}}

@section('content')
@php
    // ===== BACA INPUT DARI FORM PENGIRIMAN =====
    // Semua data diambil dari GET params (form action="route('sukses')" method="GET").
    // Saat backend: ganti dengan $transaction = Transaction::find($id)

    $jenisMap = [
        'plastik'    => ['label' => 'Botol Plastik',     'rate' => 8],
        'kardus'     => ['label' => 'Kardus / Kertas',   'rate' => 10],
        'besi'       => ['label' => 'Besi / Logam',      'rate' => 15],
        'kaca'       => ['label' => 'Kaca',              'rate' => 6],
        'karet'      => ['label' => 'Karet / Ban Bekas', 'rate' => 5],
        'elektronik' => ['label' => 'Elektronik Bekas',  'rate' => 20],
    ];

    $boxMap = [
        '1' => ['name' => 'Tc Box - Bank Sampah Unit Arga Jaya',  'addr' => 'Rancakalong, Sumedang'],
        '2' => ['name' => 'Tc Box - Bank Sampah Unit Rienta',     'addr' => 'Ketib, Sumedang'],
        '3' => ['name' => 'Tc Box - Bank Sampah Unit Fadilah',    'addr' => 'Cipamempeuk, Sumedang'],
        '4' => ['name' => 'Tc Box - Bank Sampah Unit Audrey',     'addr' => 'Anggrek, Sumedang'],
        '5' => ['name' => 'Tc Box - Bank Sampah Unit Tiara Jaya', 'addr' => 'Jatihurip, Sumedang'],
        '6' => ['name' => 'Tc Box - Bank Sampah Unit Akbar',      'addr' => 'Rancapurut, Sumedang'],
    ];

    $jenisKey   = request()->get('jenis_sampah', '');
    $berat      = (float) request()->get('berat', 1);
    $tcBoxId    = request()->get('tc_box', '6');
    $metode     = request()->get('metode', 'drop');
    $catatan    = request()->get('catatan', '');

    $jenis      = $jenisMap[$jenisKey] ?? ['label' => 'Tidak dipilih', 'rate' => 0];
    $box        = $boxMap[$tcBoxId]    ?? $boxMap['6'];
    $estimasiPoin = round($jenis['rate'] * $berat);
    $metodeLabel  = $metode === 'pickup' ? 'Pick Up oleh Kurir' : 'Drop Sendiri';

    // Kode transaksi pseudo-random (ganti dengan ID dari DB saat backend siap)
    $kodeTransaksi = 'TCD-' . strtoupper(substr(md5(microtime()), 0, 12));
@endphp

<div class="max-w-lg mx-auto">

    {{-- Success Icon --}}
    <div class="text-center mb-8">
        <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-5 shadow-sm">
            <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Setoran Berhasil!</h1>
        <p class="text-gray-500 text-sm">Terima kasih telah berkontribusi untuk lingkungan 🌿</p>
    </div>

    {{-- Ringkasan Setoran --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-5">
        <h2 class="text-sm font-bold text-gray-500 uppercase tracking-wide mb-4">Ringkasan Setoran</h2>

        <div class="space-y-3">
            <div class="flex justify-between items-center">
                <span class="text-sm text-gray-500">Kode Transaksi</span>
                <span class="text-sm font-bold text-gray-900 font-mono">{{ $kodeTransaksi }}</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-sm text-gray-500">Jenis Sampah</span>
                <span class="text-sm font-semibold text-gray-800">{{ $jenis['label'] }}</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-sm text-gray-500">Berat</span>
                <span class="text-sm font-semibold text-gray-800">{{ $berat }} Kg</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-sm text-gray-500">Lokasi TC Box</span>
                <span class="text-sm font-semibold text-gray-800 text-right max-w-[55%]">{{ $box['name'] }}</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-sm text-gray-500">Metode</span>
                <span class="text-sm font-semibold text-gray-800">{{ $metodeLabel }}</span>
            </div>
            @if($catatan)
            <div class="flex justify-between items-start">
                <span class="text-sm text-gray-500 shrink-0">Catatan</span>
                <span class="text-sm text-gray-700 text-right max-w-[60%] italic">{{ $catatan }}</span>
            </div>
            @endif
            <div class="border-t border-gray-100 pt-3 flex justify-between items-center">
                <span class="text-sm text-gray-500">Status</span>
                <span class="text-sm font-bold text-green-600 bg-green-50 border border-green-100 px-3 py-0.5 rounded-full">Terjadwal</span>
            </div>
        </div>
    </div>

    {{-- Estimasi Poin --}}
    @if($estimasiPoin > 0)
    <div class="bg-gradient-to-r from-green-600 to-green-500 rounded-2xl p-5 mb-5 flex items-center justify-between text-white shadow-md">
        <div>
            <p class="text-green-100 text-xs font-semibold mb-1">Estimasi Poin Didapat</p>
            <p class="text-3xl font-black">+{{ number_format($estimasiPoin, 0, ',', '.') }} <span class="text-lg font-bold text-green-200">Poin</span></p>
            <p class="text-green-200 text-xs mt-1">{{ $jenis['rate'] }} poin/kg × {{ $berat }} kg — diberikan setelah verifikasi</p>
        </div>
        <div class="text-5xl opacity-30 select-none">🏆</div>
    </div>
    @endif

    {{-- Action Buttons --}}
    <div class="flex flex-col gap-3">
        <a href="{{ route('riwayat') }}" class="w-full bg-green-brand bg-green-brand-hover text-white font-bold py-3.5 rounded-xl shadow-md transition-colors text-center text-sm">
            Lihat Riwayat Setoran
        </a>
        <a href="{{ route('beranda') }}" class="w-full border border-gray-300 text-gray-700 font-bold py-3.5 rounded-xl hover:bg-gray-50 transition-colors text-center text-sm">
            Kembali ke Beranda
        </a>
    </div>

</div>
@endsection
