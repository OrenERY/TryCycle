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
    <style>
        /* ===== Cursor Follower ===== */
        .cursor-blob {
            position: fixed;
            border-radius: 50%;
            pointer-events: none;
            z-index: 9999;
            mix-blend-mode: multiply;
            opacity: 0;                          /* hidden by default */
            transition: opacity 0.4s ease;
        }
        /* Show blobs whenever mouse is anywhere on the page */
        body:hover .cursor-blob {
            opacity: 1;
        }
        .cursor-blob-main {
            width: 280px;
            height: 280px;
            background: radial-gradient(circle, rgba(17,66,36,0.15) 0%, rgba(46,134,75,0.08) 50%, transparent 70%);
            transform: translate(-50%, -50%);
            will-change: left, top;
        }
        .cursor-blob-small {
            width: 56px;
            height: 56px;
            background: radial-gradient(circle, rgba(46,134,75,0.40) 0%, rgba(17,66,36,0.18) 60%, transparent 80%);
            transform: translate(-50%, -50%);
            will-change: left, top;
        }
        /* Dark mode blobs */
        html.dark .cursor-blob { mix-blend-mode: screen; }
        html.dark .cursor-blob-main {
            background: radial-gradient(circle, rgba(74,222,128,0.12) 0%, rgba(34,197,94,0.06) 50%, transparent 70%);
        }
        html.dark .cursor-blob-small {
            background: radial-gradient(circle, rgba(74,222,128,0.35) 0%, rgba(34,197,94,0.14) 60%, transparent 80%);
        }
        /* Hide on touch devices */
        @media (pointer: coarse) {
            .cursor-blob { display: none !important; }
        }
        /* Copy link toast */
        #invite-toast {
            position: fixed;
            bottom: 24px;
            left: 50%;
            transform: translateX(-50%) translateY(80px);
            background: #114224;
            color: #fff;
            padding: 10px 22px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 600;
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
            z-index: 99999;
            transition: transform 0.35s cubic-bezier(.34,1.56,.64,1), opacity 0.3s ease;
            opacity: 0;
            white-space: nowrap;
        }
        #invite-toast.show {
            transform: translateX(-50%) translateY(0);
            opacity: 1;
        }
        /* ===== Invite Modal ===== */
        #invite-modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.45);
            z-index: 10000;
            display: none;
            align-items: flex-end;
            justify-content: center;
            padding: 0 0 32px;
        }
        #invite-modal-overlay.open {
            display: flex;
        }
        #invite-modal {
            background: #fff;
            border-radius: 24px 24px 16px 16px;
            width: 100%;
            max-width: 420px;
            padding: 28px 24px 24px;
            box-shadow: 0 -8px 40px rgba(0,0,0,0.18);
            transform: translateY(100%);
            transition: transform 0.35s cubic-bezier(.34,1.56,.64,1);
        }
        #invite-modal-overlay.open #invite-modal {
            transform: translateY(0);
        }
        html.dark #invite-modal {
            background: #1e293b;
        }
    </style>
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
        <!-- Logo → link ke beranda -->
        <div class="h-20 flex items-center px-6">
            <a href="{{ route('beranda') }}" class="flex items-center space-x-3 hover:opacity-80 transition-opacity">
                <img src="{{ asset('assets/images/Logo TryCycle.png') }}" alt="Logo TryCycle" class="h-10 w-auto object-contain">
                <span class="text-xl font-bold tracking-wide">TryCycle</span>
            </a>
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
                <button onclick="openInviteModal()"
                    class="bg-green-brand bg-green-brand-hover w-full py-2.5 rounded-lg text-sm font-semibold text-white transition-colors shadow-sm">
                    🎁 Undang Teman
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
                <a href="{{ route('profil') }}" class="flex items-center hover:opacity-80 transition-opacity" title="Profil Saya">
                    <div class="hidden sm:block text-right mr-3">
                        <p class="text-sm font-bold text-gray-800">Aris Siganteng</p>
                        <p class="text-xs text-gray-500">Pengumpul Idaman</p>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-gray-300 flex-shrink-0 border-2 border-white shadow-sm overflow-hidden">
                        <div class="w-full h-full bg-gradient-to-br from-green-400 to-green-600 flex items-center justify-center text-white font-bold text-sm">A</div>
                    </div>
                </a>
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

    {{-- ===== Cursor Follower Blobs ===== --}}
    <div class="cursor-blob cursor-blob-main" id="cursorBlobMain"></div>
    <div class="cursor-blob cursor-blob-small" id="cursorBlobSmall"></div>
    <div id="invite-toast">✅ Link berhasil disalin!</div>
    <script>
        // ── Cursor follower ──────────────────────────────────────────────
        (function () {
            const main  = document.getElementById('cursorBlobMain');
            const small = document.getElementById('cursorBlobSmall');
            let mouseX = window.innerWidth  / 2, mouseY = window.innerHeight / 2;
            let mainX  = mouseX, mainY  = mouseY;
            let smallX = mouseX, smallY = mouseY;

            document.addEventListener('mousemove', (e) => {
                mouseX = e.clientX;
                mouseY = e.clientY;
            });

            function animate() {
                mainX  += (mouseX - mainX)  * 0.06;
                mainY  += (mouseY - mainY)  * 0.06;
                smallX += (mouseX - smallX) * 0.20;
                smallY += (mouseY - smallY) * 0.20;
                main.style.left  = mainX  + 'px';
                main.style.top   = mainY  + 'px';
                small.style.left = smallX + 'px';
                small.style.top  = smallY + 'px';
                requestAnimationFrame(animate);
            }
            animate();
        })();

        // ── Copy invite link ─────────────────────────────────────────────
        function openInviteModal() {
            document.getElementById('invite-modal-overlay').classList.add('open');
        }
        function closeInviteModal() {
            document.getElementById('invite-modal-overlay').classList.remove('open');
        }
        async function copyInviteLink() {
            const link  = document.getElementById('modal-invite-link').textContent.trim();
            const btn   = document.getElementById('modal-copy-btn');
            const toast = document.getElementById('invite-toast');
            try {
                await navigator.clipboard.writeText(link);
            } catch (_) {
                const ta = document.createElement('textarea');
                ta.value = link;
                document.body.appendChild(ta);
                ta.select();
                document.execCommand('copy');
                document.body.removeChild(ta);
            }
            btn.textContent = '✓ Tersalin!';
            btn.style.background = '#16a34a';
            setTimeout(() => { btn.textContent = 'Salin Link'; btn.style.background = ''; }, 2000);
            toast.classList.add('show');
            setTimeout(() => toast.classList.remove('show'), 2500);
        }
    </script>
    {{-- ===== Invite Modal ===== --}}
    <div id="invite-modal-overlay" onclick="if(event.target===this)closeInviteModal()">
        <div id="invite-modal">
            {{-- Handle bar --}}
            <div class="w-10 h-1 bg-gray-200 rounded-full mx-auto mb-5"></div>

            {{-- Header --}}
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-lg font-extrabold text-gray-900">🎁 Undang Teman</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Dapatkan poin ekstra untuk setiap teman yang bergabung!</p>
                </div>
                <button onclick="closeInviteModal()" class="w-8 h-8 flex items-center justify-center rounded-full bg-gray-100 hover:bg-gray-200 transition-colors text-gray-500 font-bold text-sm">✕</button>
            </div>

            {{-- Poin bonus badge --}}
            <div class="flex items-center space-x-3 bg-green-50 border border-green-200 rounded-xl p-3 mb-4">
                <span class="text-2xl">⭐</span>
                <div>
                    <p class="text-sm font-bold text-green-800">+150 poin per referral</p>
                    <p class="text-xs text-green-600">Kamu & temanmu masing-masing dapat bonus poin!</p>
                </div>
            </div>

            {{-- Link referral --}}
            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">Link Referralmu</p>
            <div class="flex items-center border border-gray-200 rounded-xl overflow-hidden mb-3 bg-gray-50">
                <span id="modal-invite-link" class="flex-1 text-sm text-gray-700 px-4 py-3 truncate font-mono">
                    {{ url('/') }}/daftar?ref=ARIS123
                </span>
                <button id="modal-copy-btn"
                    onclick="copyInviteLink()"
                    class="flex-shrink-0 bg-green-brand text-white px-4 py-3 text-sm font-bold hover:bg-[#23693a] transition-colors">
                    Salin Link
                </button>
            </div>

            {{-- Share WhatsApp --}}
            <a href="https://wa.me/?text={{ urlencode('Hei! Gabung bareng aku di TryCycle dan dapatkan bonus poin! Daftar di sini: ' . url('/') . '/daftar?ref=ARIS123') }}"
               target="_blank"
               class="flex items-center justify-center space-x-2 w-full py-3 rounded-xl bg-[#25D366] hover:bg-[#1ebe5d] text-white text-sm font-semibold transition-colors">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                <span>Share via WhatsApp</span>
            </a>
        </div>
    </div>

</body>
</html>
