<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TryCycle - @yield('title', 'Masuk')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Inter', sans-serif; }
        .auth-left {
            background-image: url('{{ asset("assets/images/background login dan splash art.png") }}');
            background-size: cover;
            background-position: center center;
            background-repeat: no-repeat;
            position: relative;
            overflow: hidden;
        }
        .auth-left::after {
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(255,255,255,0.15);
            pointer-events: none;
        }
        .form-input {
            width: 100%;
            padding: 11px 14px 11px 42px;
            border: 1.5px solid #e5e7eb;
            border-radius: 10px;
            font-size: 13.5px;
            color: #374151;
            background: #fff;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .form-input:focus {
            border-color: #22c55e;
            box-shadow: 0 0 0 3px rgba(34,197,94,0.12);
        }
        .form-input-pw {
            padding-right: 44px;
        }
        .btn-primary {
            width: 100%;
            background: #16a34a;
            color: #fff;
            font-weight: 700;
            font-size: 15px;
            padding: 12px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            letter-spacing: 0.02em;
            transition: background 0.18s, transform 0.1s;
        }
        .btn-primary:hover { background: #15803d; transform: translateY(-1px); }
        .btn-primary:active { transform: none; }
    </style>
</head>
<body class="min-h-screen flex" style="background:#f8fafb;">

    <!-- ========================= SPLIT LAYOUT ========================= -->
    <div class="flex w-full min-h-screen">

        <!-- ===== LEFT: Illustration ===== -->
        <div class="auth-left hidden md:flex flex-col items-center justify-between md:w-[46%] lg:w-[42%] p-10 relative">
            <!-- Logo + Brand at top -->
            <div class="flex items-center space-x-3 z-10 self-start">
                <img src="{{ asset('assets/images/Logo TryCycle.png') }}" alt="Logo TryCycle" class="h-12 w-auto">
                <span class="text-2xl font-extrabold text-green-800 tracking-wide">TryCycle</span>
            </div>

            <!-- Tagline Center -->
            <div class="z-10 text-center px-4">
                <h2 class="text-xl font-bold text-green-900 mb-2 leading-snug">
                    Selamat Datang di <span class="text-green-600">TryCycle</span>
                </h2>
                <p class="text-green-700/80 text-sm leading-relaxed max-w-xs mx-auto">
                    Platform daur ulang sampah yang mudah, cepat, dan menguntungkan. Bergabunglah dan jadikan lingkungan lebih bersih!
                </p>
            </div>

            <!-- Splash Art / Illustration Image -->
            <div class="z-10 w-full flex justify-center pb-4">
                <img src="{{ asset('assets/images/login_illustration.png') }}"
                     alt="Ilustrasi TryCycle"
                     class="w-full max-w-sm object-contain drop-shadow-xl select-none">
            </div>
        </div>

        <!-- ===== RIGHT: Form ===== -->
        <div class="flex-1 flex items-center justify-center bg-white p-6 sm:p-10 relative">
            <!-- Mobile logo (only visible on small screens) -->
            <div class="absolute top-6 left-6 flex items-center space-x-2 md:hidden">
                <img src="{{ asset('assets/images/Logo TryCycle.png') }}" alt="Logo" class="h-8 w-auto">
                <span class="text-lg font-bold text-green-800">TryCycle</span>
            </div>

            <div class="w-full max-w-sm">
                <!-- Form Header -->
                <div class="mb-7">
                    <h1 class="text-2xl font-extrabold text-gray-900 mb-1">@yield('title', 'Masuk')</h1>
                    @yield('form-subtitle')
                </div>

                @yield('content')
            </div>
        </div>

    </div>

    <script>
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon  = document.getElementById(iconId);
            if (input.type === 'password') {
                input.type = 'text';
                icon.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7
                       a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243
                       M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29
                       m7.532 7.532l3.29 3.29M3 3l3.59 3.59
                       m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7
                       a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />`;
            } else {
                input.type = 'password';
                icon.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M2.458 12C3.732 7.943 7.523 5 12 5
                       c4.478 0 8.268 2.943 9.542 7
                       -1.274 4.057-5.064 7-9.542 7
                       -4.477 0-8.268-2.943-9.542-7z" />`;
            }
        }
    </script>
</body>
</html>
