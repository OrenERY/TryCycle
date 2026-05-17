<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TryCycle - Detail Pengiriman</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col text-gray-800 bg-[#f8fafc]" style="font-family:'Inter',sans-serif">
    <header class="bg-white px-6 h-16 flex items-center shadow-sm sticky top-0 z-50">
        <a href="javascript:history.back()" class="text-gray-500 hover:text-green-700 transition-colors mr-4 p-2 -ml-2 rounded-full hover:bg-gray-50">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <a href="{{ route('tc_drop') }}" class="flex items-center">
            <img src="{{ asset('assets/images/Logo TryCycle.png') }}" alt="Logo TryCycle" class="h-8 w-auto object-contain">
        </a>
    </header>
    <main class="flex-1 w-full max-w-5xl mx-auto p-6 md:p-10">
        <form action="{{ route('sukses') }}" method="GET">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8">
                <div class="md:col-span-2 space-y-6">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8">
                        <h2 class="text-xl font-bold text-gray-900 mb-6">Detail Pengiriman</h2>
                        <div class="mb-5 relative">
                            <select class="w-full pl-4 pr-10 py-3.5 bg-white border border-gray-200 rounded-xl text-sm text-gray-700 font-medium focus:outline-none focus:ring-2 focus:ring-green-100 focus:border-green-400 appearance-none shadow-sm cursor-pointer">
                                <option value="" disabled selected>Jenis Sampah...</option>
                                <option value="botol">Botol Plastik</option>
                                <option value="kardus">Kardus Bekas</option>
                                <option value="besi">Besi / Logam</option>
                            </select>
                        </div>
                        <div class="flex items-center space-x-4 mb-5">
                            <div class="relative w-32 flex items-center border border-gray-200 rounded-xl overflow-hidden shadow-sm bg-white">
                                <input type="number" value="1" min="1" class="w-full px-4 py-3.5 text-center text-sm font-semibold text-gray-800 focus:outline-none">
                            </div>
                            <span class="text-sm text-gray-500 font-medium">Kg</span>
                            <div class="flex-1 text-right"><span class="font-bold text-gray-800 text-lg">Rp 2.000</span></div>
                        </div>
                        <div class="mb-5 relative">
                            <select class="w-full pl-4 pr-10 py-3.5 bg-white border border-gray-200 rounded-xl text-sm text-gray-700 font-medium focus:outline-none focus:ring-2 focus:ring-green-100 focus:border-green-400 appearance-none shadow-sm cursor-pointer">
                                <option value="1" selected>Tc Box - Bank Sampah Unit Arga Jaya</option>
                                <option value="2">Tc Box - Bank Sampah Unit Rienta</option>
                            </select>
                        </div>
                        <div class="w-full h-36 bg-blue-50 rounded-xl relative overflow-hidden mb-5 border border-gray-100">
                            <svg width="100%" height="100%"><path d="M0 20 L200 80 L400 40 L600 120" stroke="#cbd5e1" stroke-width="4" fill="none"/></svg>
                            <div class="absolute top-1/2 left-1/2 -mt-4 -ml-4 w-8 h-8 text-green-500 drop-shadow-md"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 010-5 2.5 2.5 0 010 5z"/></svg></div>
                        </div>
                        <div class="bg-gray-50 border border-gray-100 p-4 rounded-xl mb-6 flex items-start justify-between">
                            <div><h4 class="font-bold text-sm text-gray-900 mb-1">Tc Box - Bank Sampah Unit Arga Jaya</h4><p class="text-xs text-gray-500">Rancakalong, Sumedang</p></div>
                            <div class="inline-flex items-center px-2 py-1 rounded-md bg-green-50 text-green-700 text-[10px] font-bold border border-green-100 ml-3 shrink-0"><span class="w-1.5 h-1.5 rounded-full bg-green-500 mr-1.5"></span> Buka</div>
                        </div>
                        <textarea placeholder="Catatan Tambahan..." class="w-full p-4 bg-white border border-gray-200 rounded-xl text-sm text-gray-700 font-medium focus:outline-none focus:ring-2 focus:ring-green-100 focus:border-green-400 shadow-sm h-28 mb-8 resize-none"></textarea>
                        <button type="submit" class="w-full bg-green-brand bg-green-brand-hover text-white font-bold py-4 rounded-xl shadow-md transition-colors text-[15px]">Pesan</button>
                    </div>
                </div>
                <div class="md:col-span-1 space-y-6">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                        <h3 class="font-bold text-gray-900 mb-4 text-sm tracking-wide">Metode Setor</h3>
                        <div class="space-y-3">
                            <label class="flex items-center p-4 border border-gray-200 rounded-xl cursor-pointer hover:bg-gray-50 transition-colors" id="label_drop"><input type="radio" id="radio_drop" name="metode" value="drop" class="w-4 h-4 text-green-600" checked><span class="ml-3 text-sm font-semibold text-gray-700">Drop Sendiri</span></label>
                            <label class="flex items-center p-4 border border-gray-200 rounded-xl cursor-pointer hover:bg-gray-50 transition-colors" id="label_pickup"><input type="radio" id="radio_pickup" name="metode" value="pickup" class="w-4 h-4 text-green-600"><span class="ml-3 text-sm font-semibold text-gray-700">Pick up (Rp 10.000)</span></label>
                        </div>
                    </div>
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                        <h3 class="font-bold text-gray-900 mb-4 text-sm tracking-wide">Pembayaran Sampah</h3>
                        <div class="space-y-3">
                            <label class="flex items-center p-4 border border-green-200 bg-green-50 rounded-xl cursor-pointer"><input type="radio" name="bayar" value="saldo" class="w-4 h-4 text-green-600" checked><span class="ml-3 text-sm font-semibold text-green-800">Saldo</span></label>
                            <label class="flex items-center p-4 border border-gray-200 rounded-xl cursor-pointer hover:bg-gray-50"><input type="radio" name="bayar" value="bank" class="w-4 h-4 text-green-600"><span class="ml-3 text-sm font-semibold text-gray-700">Bank</span></label>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </main>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const urlParams = new URLSearchParams(window.location.search);
        const type = urlParams.get('type');
        if (type === 'pickup') { document.getElementById('radio_pickup').checked = true; }
    });
    </script>
</body>
</html>
