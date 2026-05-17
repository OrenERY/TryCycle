@extends('layouts.app')
@section('title', 'Chat')
@section('page-icon')
<svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
@endsection
@section('page-title-header', 'Chat')

@push('styles')
<style>
.chat-bubble-receive{background:#fff;border:1px solid #e2e8f0;border-radius:0 16px 16px 16px}
.chat-bubble-send{background:#c2d9c6;border:1px solid #a3cba9;border-radius:16px 0 16px 16px}
</style>
@endpush

@section('content')
<div class="flex gap-6 h-[calc(100vh-12rem)]">
    {{-- Chat List --}}
    <div class="w-full md:w-1/3 lg:w-[350px] hoverable bg-white rounded-3xl shadow-sm border border-gray-200 flex flex-col overflow-hidden shrink-0">
        <div class="p-6 pb-4 border-b border-gray-100">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-bold text-gray-900">Pesan</h2>
            </div>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none"><svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg></div>
                <input type="text" id="chat-search" placeholder="Cari percakapan ....." class="w-full pl-9 pr-3 py-2.5 rounded-xl border border-gray-200 bg-white focus:outline-none focus:border-green-400 transition-colors text-sm">
            </div>
        </div>
        <div class="flex-1 overflow-y-auto p-3 space-y-2">
            @php $chats = [['id'=>'admin','name'=>'Admin TryCycle','msg'=>'Pickup Anda diwajibkan pukul 11.00','active'=>true],['id'=>'kurir','name'=>'Kurir Pickup','msg'=>'Saya menuju lokasi','active'=>false],['id'=>'mitra','name'=>'Mitra Drop Point','msg'=>'Terima kasih telah melakukan drop','active'=>false]]; @endphp
            @foreach($chats as $c)
            <div data-chat="{{ $c['id'] }}" class="chat-list-item flex items-center p-3 rounded-2xl {{ $c['active'] ? 'bg-[#dcfce7] border-green-200' : 'bg-white border-gray-200 hover:bg-gray-50' }} border cursor-pointer transition-colors">
                <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center shrink-0 border border-gray-200 mr-3 overflow-hidden">
                    <img src="{{ asset('assets/images/maskot TryCycle.png') }}" alt="Avatar" class="w-8 h-8 object-contain">
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex justify-between items-center mb-0.5"><h4 class="font-bold text-sm text-gray-900 truncate">{{ $c['name'] }}</h4><span class="text-[10px] font-bold text-gray-600">09.00</span></div>
                    <div class="flex justify-between items-center"><p class="text-xs text-gray-700 truncate pr-2">{{ $c['msg'] }}</p><span class="bg-white border border-green-500 text-green-700 font-bold text-[10px] w-4 h-4 flex items-center justify-center rounded-sm">1</span></div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Chat Area --}}
    <div class="hidden md:flex flex-col flex-1 bg-white rounded-3xl shadow-sm border border-gray-200 overflow-hidden relative">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-white z-10">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center shrink-0 border border-gray-200 mr-4 overflow-hidden">
                    <img src="{{ asset('assets/images/maskot TryCycle.png') }}" alt="Avatar" class="w-8 h-8 object-contain">
                </div>
                <div>
                    <h3 id="active-chat-name" class="font-bold text-lg text-gray-900">Admin TryCycle</h3>
                    <div class="flex items-center text-xs text-gray-500"><span class="w-2 h-2 rounded-full bg-green-500 mr-1.5"></span>Online</div>
                </div>
            </div>
        </div>

        <div id="chat-messages" class="flex-1 overflow-y-auto p-6 space-y-6 bg-gray-50">
            <div class="flex items-end max-w-2xl">
                <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center shrink-0 border border-gray-200 mr-3 overflow-hidden mb-5"><img src="{{ asset('assets/images/maskot TryCycle.png') }}" alt="" class="w-6 h-6 object-contain"></div>
                <div><div class="chat-bubble-receive px-5 py-3 text-sm text-gray-700 shadow-sm inline-block">Halo, ada yang bisa kami bantu?</div><div class="text-[11px] text-gray-500 mt-1 ml-1">08.00</div></div>
            </div>
            <div class="flex items-end justify-end max-w-2xl ml-auto">
                <div class="flex flex-col items-end"><div class="chat-bubble-send px-5 py-3 text-sm text-gray-800 shadow-sm inline-block">Saya ingin menanyakan jadwal pickup sampah hari ini</div><div class="text-[11px] text-gray-500 mt-1 mr-1">08.01</div></div>
            </div>
            <div class="flex items-end max-w-2xl">
                <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center shrink-0 border border-gray-200 mr-3 overflow-hidden mb-5"><img src="{{ asset('assets/images/maskot TryCycle.png') }}" alt="" class="w-6 h-6 object-contain"></div>
                <div><div class="chat-bubble-receive px-5 py-3 text-sm text-gray-700 shadow-sm inline-block">Pickup Anda dijadwalkan pukul 11.00, kurir kami akan menghubungi sebelum menuju lokasi</div><div class="text-[11px] text-gray-500 mt-1 ml-1">08.03</div></div>
            </div>
        </div>

        <div class="p-4 bg-white border-t border-gray-100">
            <div class="flex items-center bg-white border border-gray-200 rounded-2xl px-2 py-2">
                <button class="p-2 text-gray-400 hover:text-gray-600 transition-colors"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg></button>
                <input type="text" placeholder="Tulis Pesan..." class="flex-1 px-3 py-2 text-sm focus:outline-none bg-transparent">
                <button class="w-10 h-10 bg-green-700 hover:bg-green-800 text-white rounded-xl flex items-center justify-center transition-colors"><svg class="w-4 h-4 ml-0.5" fill="currentColor" viewBox="0 0 20 20"><path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z"></path></svg></button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const items = document.querySelectorAll('.chat-list-item');
    const nameEl = document.getElementById('active-chat-name');
    items.forEach(item => {
        item.addEventListener('click', () => {
            items.forEach(i => { i.classList.remove('bg-[#dcfce7]','border-green-200'); i.classList.add('bg-white','border-gray-200','hover:bg-gray-50'); });
            item.classList.remove('bg-white','border-gray-200','hover:bg-gray-50');
            item.classList.add('bg-[#dcfce7]','border-green-200');
            if (nameEl) nameEl.textContent = item.querySelector('h4').textContent;
        });
    });
});
</script>
@endpush
@endsection
