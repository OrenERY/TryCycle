<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TryCycle - Berhasil!</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex items-center justify-center bg-[#f8fafc]" style="font-family:'Inter',sans-serif">
    <div class="text-center px-6 max-w-md">
        <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <svg class="w-12 h-12 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
        </div>
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Berhasil!</h1>
        <p class="text-gray-500 mb-8">Pengiriman sampah kamu telah berhasil dijadwalkan. Terima kasih telah berkontribusi untuk lingkungan!</p>
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 mb-8 text-left">
            <div class="flex justify-between items-center mb-3"><span class="text-sm text-gray-500">Kode Transaksi</span><span class="text-sm font-bold text-gray-900">TCD-230660121099</span></div>
            <div class="flex justify-between items-center mb-3"><span class="text-sm text-gray-500">Status</span><span class="text-sm font-bold text-green-600">Terjadwal</span></div>
            <div class="flex justify-between items-center"><span class="text-sm text-gray-500">Estimasi Poin</span><span class="text-sm font-bold text-gray-900">+10 Poin</span></div>
        </div>
        <div class="flex flex-col gap-3">
            <a href="{{ route('riwayat') }}" class="w-full bg-green-brand bg-green-brand-hover text-white font-bold py-3.5 rounded-xl shadow-md transition-colors">Lihat Riwayat</a>
            <a href="{{ route('beranda') }}" class="w-full border border-gray-300 text-gray-700 font-bold py-3.5 rounded-xl hover:bg-gray-50 transition-colors">Kembali ke Beranda</a>
        </div>
    </div>
</body>
</html>
