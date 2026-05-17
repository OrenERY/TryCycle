<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TryCycle - @yield('title', 'Dashboard')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
    <script>
        const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        const stored = localStorage.getItem('dark-mode');
        const isDark = stored ? JSON.parse(stored) : prefersDark;
        if (isDark) {
            document.documentElement.classList.add('dark');
        }
    </script>
</head>
<body class="flex h-screen overflow-hidden text-gray-800">

    <!-- Sidebar -->
    <aside class="sidebar-bg w-64 flex-shrink-0 hidden md:flex flex-col text-white transition-all duration-300 relative z-20">
        <!-- Logo -->
        <div class="h-20 flex items-center px-6">
            <div class="flex items-center space-x-3">
                <img src="{{ asset('assets/images/Logo TryCycle.png') }}" alt="Logo TryCycle" class="h-10 w-auto object-contain">
                <span class="text-xl font-bold tracking-wide">TryCycle</span>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 px-4 py-4 space-y-2 overflow-y-auto">
            <a href="{{ route('beranda') }}" class="{{ request()->routeIs('beranda') ? 'sidebar-active' : 'text-gray-300 hover:bg-white/10 hover:text-white' }} flex items-center px-4 py-3 rounded-xl text-sm font-medium transition-colors">
                <svg class="w-5 h-5 mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                Home
            </a>
            <a href="{{ route('tc_drop') }}" class="{{ request()->routeIs('tc_drop') ? 'sidebar-active' : 'text-gray-300 hover:bg-white/10 hover:text-white' }} flex items-center px-4 py-3 rounded-xl text-sm font-medium transition-colors">
                <svg class="w-5 h-5 mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                Tc Drop
            </a>
            <a href="{{ route('rewards') }}" class="{{ request()->routeIs('rewards') ? 'sidebar-active' : 'text-gray-300 hover:bg-white/10 hover:text-white' }} flex items-center px-4 py-3 rounded-xl text-sm font-medium transition-colors">
                <svg class="w-5 h-5 mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"></path></svg>
                Rewards
            </a>
            <a href="{{ route('riwayat') }}" class="{{ request()->routeIs('riwayat') ? 'sidebar-active' : 'text-gray-300 hover:bg-white/10 hover:text-white' }} flex items-center px-4 py-3 rounded-xl text-sm font-medium transition-colors">
                <svg class="w-5 h-5 mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Riwayat
            </a>
            <a href="{{ route('edukasi') }}" class="{{ request()->routeIs('edukasi') ? 'sidebar-active' : 'text-gray-300 hover:bg-white/10 hover:text-white' }} flex items-center px-4 py-3 rounded-xl text-sm font-medium transition-colors">
                <svg class="w-5 h-5 mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                Edukasi
            </a>
            <a href="{{ route('chat') }}" class="{{ request()->routeIs('chat') ? 'sidebar-active' : 'text-gray-300 hover:bg-white/10 hover:text-white' }} flex items-center px-4 py-3 rounded-xl text-sm font-medium transition-colors">
                <svg class="w-5 h-5 mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                Chat
            </a>
            <a href="{{ route('profil') }}" class="{{ request()->routeIs('profil') ? 'sidebar-active' : 'text-gray-300 hover:bg-white/10 hover:text-white' }} flex items-center px-4 py-3 rounded-xl text-sm font-medium transition-colors">
                <svg class="w-5 h-5 mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                Profil Saya
            </a>
        </nav>

        <!-- Invite Banner -->
        <div class="p-6">
            <div class="bg-[#1b532f] rounded-2xl p-5 text-center relative overflow-hidden">
                <h4 class="font-bold mb-2 text-sm text-white">Ajak teman dapatkan poin!</h4>
                <p class="text-xs text-gray-300 mb-4 px-2">Undang temanmu untuk bergabung dan dapatkan poin tambahan.</p>
                <button class="bg-green-brand bg-green-brand-hover w-full py-2.5 rounded-lg text-sm font-semibold transition-colors shadow-sm">
                    Undang Teman
                </button>
                <div class="mt-4 flex justify-center">
                    <img src="{{ asset('assets/images/undang teman.png') }}" alt="Undang Teman" class="w-full h-auto object-contain rounded-xl">
                </div>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col h-full relative z-10 w-full">
        <!-- Header -->
        <header class="h-20 bg-white shadow-sm flex items-center justify-between px-6 lg:px-10 z-20 sticky top-0">
            <div class="flex items-center">
                <button id="sidebar-toggle" class="md:hidden mr-4 text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
                <div class="hidden sm:flex items-center text-gray-600 font-medium">
                    @yield('page-icon')
                    @yield('page-title-header')
                </div>
            </div>

            <div class="flex-1 max-w-xl mx-4 lg:mx-12">
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <input type="text" id="global-search" placeholder="Search... (Coba 'drop off', 'pickup', 'reward')" class="w-full pl-11 pr-4 py-2.5 rounded-full border border-gray-200 bg-gray-50 focus:bg-white focus:border-green-400 focus:ring-2 focus:ring-green-100 outline-none transition-all text-sm">
                </div>
            </div>

            <div class="flex items-center space-x-4">
                <a href="{{ route('settings') }}" class="text-gray-400 hover:text-green-600 transition-colors" title="Pengaturan">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                </a>
                <div class="flex items-center">
                    <div class="hidden sm:block text-right mr-3">
                        <p class="text-sm font-bold text-gray-800">Aris Siganteng</p>
                        <p class="text-xs text-gray-500">Pengumpul Idaman</p>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-gray-300 flex-shrink-0 border-2 border-white shadow-sm overflow-hidden">
                        <div class="w-full h-full bg-gradient-to-br from-green-400 to-green-600 flex items-center justify-center text-white font-bold text-sm">A</div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main class="flex-1 overflow-y-auto p-6 lg:p-8">
            @yield('content')
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const globalSearch = document.getElementById('global-search');
            if (globalSearch) {
                globalSearch.addEventListener('keypress', (e) => {
                    if (e.key === 'Enter') {
                        const query = e.target.value.toLowerCase();
                        if (query.includes('drop')) {
                            window.location.href = '{{ route("tc_drop") }}';
                        } else if (query.includes('pick') || query.includes('pickup')) {
                            window.location.href = '{{ route("pengiriman", ["type" => "pickup"]) }}';
                        } else if (query.includes('reward') || query.includes('poin')) {
                            window.location.href = '{{ route("rewards") }}';
                        } else if (query.includes('riwayat') || query.includes('history')) {
                            window.location.href = '{{ route("riwayat") }}';
                        } else if (query.includes('chat') || query.includes('pesan')) {
                            window.location.href = '{{ route("chat") }}';
                        } else {
                            alert('Fitur "' + query + '" tidak ditemukan.');
                        }
                    }
                });
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
