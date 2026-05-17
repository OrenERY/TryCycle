@extends('layouts.app')
@section('title', 'Detail Pengiriman')
@section('page-icon')
<svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
@endsection
@section('page-title-header', 'Detail Pengiriman')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('tc_drop') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-green-600 transition-colors font-medium">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke TC Drop
        </a>
    </div>

    <form action="{{ route('sukses') }}" method="GET">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8">

            {{-- Left: Main Form --}}
            <div class="md:col-span-2 space-y-6">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8">
                    <h2 class="text-xl font-bold text-gray-900 mb-6">Detail Setoran Sampah</h2>

                    {{-- ===== JENIS SAMPAH =====
                         Tarif poin per kg didefinisikan di JS (hitungPoin()):
                         Plastik=8, Kardus=10, Besi=15, Kaca=6, Karet=5, Elektronik=20
                         Untuk tambah jenis baru: tambah <option> di sini DAN entry di poinRates{} di JS --}}
                    <div class="mb-5">
                        <label class="block text-xs font-semibold text-gray-500 uppercase mb-2">Jenis Sampah</label>
                        <div class="relative">
                            <select id="jenis-sampah" name="jenis_sampah" onchange="hitungPoin()"
                                class="w-full pl-4 pr-10 py-3.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 font-medium focus:outline-none focus:ring-2 focus:ring-green-100 focus:border-green-400 appearance-none shadow-sm cursor-pointer">
                                <option value="" disabled selected>Pilih jenis sampah...</option>
                                <option value="plastik"    data-poin="8">Botol Plastik — 8 poin/kg</option>
                                <option value="kardus"     data-poin="10">Kardus / Kertas — 10 poin/kg</option>
                                <option value="besi"       data-poin="15">Besi / Logam — 15 poin/kg</option>
                                <option value="kaca"       data-poin="6">Kaca — 6 poin/kg</option>
                                <option value="karet"      data-poin="5">Karet / Ban Bekas — 5 poin/kg</option>
                                <option value="elektronik" data-poin="20">Elektronik Bekas — 20 poin/kg</option>
                            </select>
                            <div class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-gray-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </div>
                        </div>
                    </div>

                    {{-- Berat --}}
                    <div class="mb-5">
                        <label class="block text-xs font-semibold text-gray-500 uppercase mb-2">Berat Sampah</label>
                        <div class="flex items-center space-x-4">
                            <div class="w-36 border border-gray-200 rounded-xl overflow-hidden shadow-sm bg-gray-50">
                                <input type="number" id="berat-sampah" name="berat" value="1" min="1" max="500"
                                    oninput="hitungPoin()"
                                    class="w-full px-4 py-3.5 text-center text-sm font-semibold text-gray-800 bg-transparent focus:outline-none">
                            </div>
                            <span class="text-sm text-gray-500 font-medium">Kg</span>
                            <div class="flex-1 text-right">
                                <p class="text-[10px] text-gray-400 font-semibold uppercase mb-0.5">Estimasi Poin</p>
                                <span id="estimasi-poin" class="font-black text-green-600 text-xl">—</span>
                                <span class="text-xs text-gray-400 ml-1">poin</span>
                            </div>
                        </div>
                        <p id="poin-hint" class="text-xs text-gray-400 mt-2 hidden">
                            <span id="poin-rate-text"></span>
                        </p>
                    </div>

                    {{-- ===== SECTION TCBOX (tampil saat metode=drop) --}}
                    <div id="section-tcbox">
                        {{-- PILIH TC BOX — lihat komentar di atas tentang div vs label+radio --}}
                        <div class="mb-5">
                            <label class="block text-xs font-semibold text-gray-500 uppercase mb-2">Lokasi TC Box</label>
                            @php
                            $boxes = [
                                ['id'=>1,'name'=>'Tc Box - Bank Sampah Unit Arga Jaya','addr'=>'Rancakalong, Sumedang','open'=>false],
                                ['id'=>2,'name'=>'Tc Box - Bank Sampah Unit Rienta','addr'=>'Ketib, Sumedang','open'=>true],
                                ['id'=>3,'name'=>'Tc Box - Bank Sampah Unit Fadilah','addr'=>'Cipamempeuk, Sumedang','open'=>true],
                                ['id'=>4,'name'=>'Tc Box - Bank Sampah Unit Audrey','addr'=>'Anggrek, Sumedang','open'=>false],
                                ['id'=>5,'name'=>'Tc Box - Bank Sampah Unit Tiara Jaya','addr'=>'Jatihurip, Sumedang','open'=>true],
                                ['id'=>6,'name'=>'Tc Box - Bank Sampah Unit Akbar','addr'=>'Rancapurut, Sumedang','open'=>false,'default'=>true],
                            ];
                            @endphp
                            <input type="hidden" name="tc_box" id="tc_box_value" value="6">
                            <div class="space-y-2">
                                @foreach($boxes as $box)
                                <div class="flex items-center justify-between p-4 border rounded-xl cursor-pointer transition-colors hover:border-green-300
                                    {{ isset($box['default']) ? 'border-green-400 bg-green-50' : 'border-gray-200 bg-gray-50' }}"
                                    id="label_box_{{ $box['id'] }}"
                                    onclick="selectBox('{{ $box['id'] }}', '{{ $box['name'] }}')">
                                    <div class="flex items-center flex-1 min-w-0">
                                        <div class="w-8 h-8 rounded-lg bg-white border border-gray-200 flex items-center justify-center mr-3 shrink-0 text-green-600">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        </div>
                                        <div class="min-w-0">
                                            <h4 class="font-bold text-sm text-gray-900 leading-snug truncate">{{ $box['name'] }}</h4>
                                            <p class="text-xs text-gray-500">{{ $box['addr'] }}</p>
                                        </div>
                                    </div>
                                    @if($box['open'])
                                    <div class="inline-flex items-center px-2 py-1 rounded-md bg-green-50 text-green-700 text-[10px] font-bold border border-green-100 ml-3 shrink-0">
                                        <span class="w-1.5 h-1.5 rounded-full bg-green-500 mr-1.5"></span> Buka
                                    </div>
                                    @else
                                    <div class="inline-flex items-center px-2 py-1 rounded-md bg-red-50 text-red-600 text-[10px] font-bold border border-red-100 ml-3 shrink-0">
                                        <span class="w-1.5 h-1.5 rounded-full bg-red-500 mr-1.5"></span> Tutup
                                    </div>
                                    @endif
                                </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- Map Placeholder --}}
                        <div class="w-full h-36 bg-blue-50 rounded-xl relative overflow-hidden mb-5 border border-gray-100 flex items-center justify-center">
                            <svg class="absolute inset-0 w-full h-full opacity-30" preserveAspectRatio="none">
                                <path d="M0 20 L200 80 L400 40 L600 120" stroke="#94a3b8" stroke-width="3" fill="none"/>
                                <path d="M0 60 L150 30 L350 90 L600 50" stroke="#94a3b8" stroke-width="2" fill="none"/>
                                <path d="M50 0 L50 144" stroke="#e2e8f0" stroke-width="1.5" fill="none"/>
                                <path d="M150 0 L150 144" stroke="#e2e8f0" stroke-width="1.5" fill="none"/>
                                <path d="M300 0 L300 144" stroke="#e2e8f0" stroke-width="1.5" fill="none"/>
                                <path d="M500 0 L500 144" stroke="#e2e8f0" stroke-width="1.5" fill="none"/>
                            </svg>
                            <div class="relative z-10 flex flex-col items-center">
                                <div class="text-green-500 drop-shadow-md mb-1">
                                    <svg class="w-8 h-8" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 010-5 2.5 2.5 0 010 5z"/></svg>
                                </div>
                                <span id="map-label" class="text-[11px] font-semibold text-gray-500 bg-white/80 px-2 py-0.5 rounded-full shadow-sm">Tc Box - Bank Sampah Unit Akbar</span>
                            </div>
                            <p class="absolute bottom-2 right-3 text-[10px] text-gray-400">Lokasi TC Box</p>
                        </div>
                    </div>

                    {{-- ===== SECTION PICKUP (tampil saat metode=pickup, hidden by default) --}}
                    <div id="section-pickup" class="hidden mb-5">
                        <label class="block text-xs font-semibold text-gray-500 uppercase mb-2">Alamat Penjemputan</label>
                        <div class="space-y-3">
                            <input type="text" name="alamat_jalan"
                                placeholder="Nama jalan / nomor rumah..."
                                class="w-full px-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 font-medium focus:outline-none focus:ring-2 focus:ring-green-100 focus:border-green-400 shadow-sm">
                            <div class="grid grid-cols-2 gap-3">
                                <input type="text" name="kelurahan" placeholder="Kelurahan / Desa"
                                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 font-medium focus:outline-none focus:ring-2 focus:ring-green-100 focus:border-green-400 shadow-sm">
                                <input type="text" name="kecamatan" placeholder="Kecamatan"
                                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 font-medium focus:outline-none focus:ring-2 focus:ring-green-100 focus:border-green-400 shadow-sm">
                            </div>
                            <input type="text" name="catatan_alamat" placeholder="Patokan lokasi (opsional)..."
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 font-medium focus:outline-none focus:ring-2 focus:ring-green-100 focus:border-green-400 shadow-sm">
                        </div>
                        {{-- Map placeholder pickup --}}
                        <div class="w-full h-36 bg-blue-50 rounded-xl relative overflow-hidden mt-4 border border-gray-100 flex items-center justify-center">
                            <svg class="absolute inset-0 w-full h-full opacity-30" preserveAspectRatio="none">
                                <path d="M0 20 L200 80 L400 40 L600 120" stroke="#94a3b8" stroke-width="3" fill="none"/>
                                <path d="M0 60 L150 30 L350 90 L600 50" stroke="#94a3b8" stroke-width="2" fill="none"/>
                            </svg>
                            <div class="relative z-10 flex flex-col items-center">
                                <div class="text-blue-400 drop-shadow-md mb-1">
                                    <svg class="w-8 h-8" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 010-5 2.5 2.5 0 010 5z"/></svg>
                                </div>
                                <span class="text-[11px] font-semibold text-gray-500 bg-white/80 px-2 py-0.5 rounded-full shadow-sm">Lokasi Penjemputan Kamu</span>
                            </div>
                            <p class="absolute bottom-2 right-3 text-[10px] text-gray-400">Titik Pickup Kurir</p>
                        </div>
                    </div>

                    {{-- Catatan --}}
                    <div class="mb-6">
                        <label class="block text-xs font-semibold text-gray-500 uppercase mb-2">Catatan Tambahan</label>
                        <textarea name="catatan" placeholder="Kondisi sampah, informasi tambahan..."
                            class="w-full p-4 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 font-medium focus:outline-none focus:ring-2 focus:ring-green-100 focus:border-green-400 shadow-sm h-28 resize-none"></textarea>
                    </div>

                    <button type="submit" class="w-full bg-green-brand bg-green-brand-hover text-white font-bold py-4 rounded-xl shadow-md transition-colors text-[15px]">
                        Konfirmasi Setoran
                    </button>
                </div>
            </div>

            {{-- Right: Metode & Ringkasan --}}
            <div class="md:col-span-1 space-y-6">
                {{-- Metode Setor --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h3 class="font-bold text-gray-900 mb-4 text-sm tracking-wide">Metode Setor</h3>
                    <div class="space-y-3">
                        <label class="flex items-center p-4 border border-gray-200 rounded-xl cursor-pointer hover:bg-gray-50 transition-colors">
                            <input type="radio" name="metode" value="drop" class="w-4 h-4 text-green-600" checked id="radio_drop" onchange="toggleMetode('drop')">
                            <span class="ml-3 text-sm font-semibold text-gray-700">Drop Sendiri</span>
                        </label>
                        <label class="flex items-center p-4 border border-gray-200 rounded-xl cursor-pointer hover:bg-gray-50 transition-colors">
                            <input type="radio" name="metode" value="pickup" class="w-4 h-4 text-green-600" id="radio_pickup" onchange="toggleMetode('pickup')">
                            <span class="ml-3 text-sm font-semibold text-gray-700">Pick Up <span class="text-gray-400 font-normal">(+Rp 10.000)</span></span>
                        </label>
                    </div>
                </div>

                {{-- Ringkasan Poin --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h3 class="font-bold text-gray-900 mb-4 text-sm tracking-wide">Ringkasan Poin</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-gray-500">Jenis Sampah</span>
                            <span id="summary-jenis" class="font-semibold text-gray-800">—</span>
                        </div>
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-gray-500">Berat</span>
                            <span id="summary-berat" class="font-semibold text-gray-800">1 Kg</span>
                        </div>
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-gray-500">Tarif</span>
                            <span id="summary-tarif" class="font-semibold text-gray-800">— poin/kg</span>
                        </div>
                        <div class="border-t border-gray-100 pt-3 flex justify-between items-center">
                            <span class="text-sm font-bold text-gray-900">Total Estimasi</span>
                            <span id="summary-total" class="text-lg font-black text-green-600">— poin</span>
                        </div>
                    </div>
                </div>

                {{-- Info Box --}}
                <div class="bg-green-50 rounded-xl p-4 border border-green-100">
                    <p class="text-xs text-green-700 font-semibold mb-1">💡 Info Poin</p>
                    <p class="text-xs text-green-600 leading-relaxed">Poin diberikan setelah sampah ditimbang dan diverifikasi oleh petugas TC Box.</p>
                </div>
            </div>

        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
const poinRates = {
    plastik:    { label: 'Botol Plastik',     rate: 8  },
    kardus:     { label: 'Kardus / Kertas',   rate: 10 },
    besi:       { label: 'Besi / Logam',      rate: 15 },
    kaca:       { label: 'Kaca',              rate: 6  },
    karet:      { label: 'Karet / Ban Bekas', rate: 5  },
    elektronik: { label: 'Elektronik Bekas',  rate: 20 },
};

function hitungPoin() {
    const jenis = document.getElementById('jenis-sampah').value;
    const berat = parseFloat(document.getElementById('berat-sampah').value) || 0;
    const poinEl   = document.getElementById('estimasi-poin');
    const hintEl   = document.getElementById('poin-hint');
    const rateText = document.getElementById('poin-rate-text');

    if (!jenis || berat <= 0) {
        poinEl.textContent = '—';
        document.getElementById('summary-total').textContent = '— poin';
        return;
    }

    const data  = poinRates[jenis];
    const total = Math.round(data.rate * berat);

    poinEl.textContent = total.toLocaleString('id-ID');
    hintEl.classList.remove('hidden');
    rateText.textContent = data.rate + ' poin × ' + berat + ' kg = ' + total.toLocaleString('id-ID') + ' poin';

    document.getElementById('summary-jenis').textContent = data.label;
    document.getElementById('summary-berat').textContent = berat + ' Kg';
    document.getElementById('summary-tarif').textContent = data.rate + ' poin/kg';
    document.getElementById('summary-total').textContent = total.toLocaleString('id-ID') + ' poin';
}

function selectBox(id, name) {
    // Update hidden input untuk form submission
    document.getElementById('tc_box_value').value = id;

    // Update visual highlight
    document.querySelectorAll('[id^="label_box_"]').forEach(function(el) {
        el.classList.remove('border-green-400', 'bg-green-50');
        el.classList.add('border-gray-200', 'bg-gray-50');
    });
    var selected = document.getElementById('label_box_' + id);
    if (selected) {
        selected.classList.remove('border-gray-200', 'bg-gray-50');
        selected.classList.add('border-green-400', 'bg-green-50');
    }

    // Update map label
    var mapLabel = document.getElementById('map-label');
    if (mapLabel && name) mapLabel.textContent = name;
}

// Toggle antara section TC Box (metode=drop) dan Alamat Pickup (metode=pickup)
function toggleMetode(metode) {
    var secBox    = document.getElementById('section-tcbox');
    var secPickup = document.getElementById('section-pickup');
    if (metode === 'pickup') {
        secBox.classList.add('hidden');
        secPickup.classList.remove('hidden');
    } else {
        secBox.classList.remove('hidden');
        secPickup.classList.add('hidden');
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const type = new URLSearchParams(window.location.search).get('type');
    if (type === 'pickup') {
        document.getElementById('radio_pickup').checked = true;
        toggleMetode('pickup');
    }
    hitungPoin();
});
</script>
@endpush
