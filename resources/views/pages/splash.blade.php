<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TryCycle - Selamat Datang</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { font-family: 'Inter', sans-serif; box-sizing: border-box; margin: 0; padding: 0; }

        html, body {
            height: 100%;
            width: 100%;
            overflow: hidden;
        }

        .splash-bg {
            position: fixed;
            inset: 0;
            background-image: url('{{ asset("assets/images/background login dan splash art.png") }}');
            background-size: cover;
            background-position: center center;
            background-repeat: no-repeat;
            z-index: 0;
        }

        .splash-content {
            position: relative;
            z-index: 10;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            padding: 40px 6vw;
            gap: 6vw;
        }

        /* LEFT: Logo */
        .splash-left {
            display: flex;
            flex-direction: column;
            align-items: center;
            flex: 0 0 auto;
        }

        .splash-left img {
            width: clamp(140px, 20vw, 230px);
            height: auto;
            object-fit: contain;
            filter: drop-shadow(0 8px 24px rgba(0,0,0,0.12));
        }

        .splash-brand {
            font-size: clamp(26px, 3.5vw, 44px);
            font-weight: 900;
            color: #1a5c2a;
            letter-spacing: -0.5px;
            margin-top: 10px;
            text-shadow: 0 2px 8px rgba(255,255,255,0.6);
        }

        /* DIVIDER */
        .splash-divider {
            width: 2px;
            height: clamp(120px, 18vw, 220px);
            background: linear-gradient(to bottom, transparent, #16a34a55, transparent);
            flex-shrink: 0;
        }

        /* RIGHT: CTA */
        .splash-right {
            flex: 0 0 auto;
            max-width: 380px;
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }

        .splash-title {
            font-size: clamp(20px, 2.5vw, 34px);
            font-weight: 800;
            color: #1a1a1a;
            line-height: 1.25;
            margin-bottom: 10px;
        }

        .splash-title span {
            color: #16a34a;
        }

        .splash-subtitle {
            font-size: clamp(12px, 1.1vw, 15px);
            color: #4b5563;
            line-height: 1.65;
            margin-bottom: 32px;
        }

        .btn-daftar {
            display: block;
            width: 100%;
            background: #16a34a;
            color: #fff;
            font-weight: 700;
            font-size: 15px;
            letter-spacing: 0.12em;
            text-align: center;
            padding: 15px 24px;
            border-radius: 8px;
            text-decoration: none;
            margin-bottom: 14px;
            transition: background 0.18s, transform 0.12s;
            border: 2px solid #16a34a;
        }

        .btn-daftar:hover {
            background: #15803d;
            border-color: #15803d;
            transform: translateY(-1px);
        }

        .btn-masuk {
            display: block;
            width: 100%;
            background: transparent;
            color: #1a1a1a;
            font-weight: 700;
            font-size: 15px;
            letter-spacing: 0.12em;
            text-align: center;
            padding: 14px 24px;
            border-radius: 8px;
            text-decoration: none;
            border: 2px solid #374151;
            transition: background 0.18s, color 0.18s, border-color 0.18s;
        }

        .btn-masuk:hover {
            background: #f9fafb;
            border-color: #16a34a;
            color: #16a34a;
        }

        /* Responsive — stacked on mobile */
        @media (max-width: 700px) {
            .splash-content {
                flex-direction: column;
                justify-content: center;
                align-items: center;
                text-align: center;
                padding: 40px 6vw;
                gap: 28px;
            }
            .splash-right { align-items: center; }
            .splash-divider { width: clamp(80px, 30vw, 160px); height: 2px;
                background: linear-gradient(to right, transparent, #16a34a55, transparent); }
        }
    </style>
</head>
<body>

    <!-- Background illustration -->
    <div class="splash-bg"></div>

    <!-- Foreground content -->
    <div class="splash-content">

        <!-- LEFT: Logo + Brand — klik logo langsung ke beranda -->
        <div class="splash-left">
            <!-- DEV NOTE: logo + brand name bisa diklik → langsung ke /beranda -->
            <a href="{{ route('beranda') }}" title="Langsung ke Beranda" style="display:flex;flex-direction:column;align-items:center;text-decoration:none;transition:opacity 0.2s" onmouseover="this.style.opacity='0.8'" onmouseout="this.style.opacity='1'">
                <img src="{{ asset('assets/images/Logo TryCycle.png') }}" alt="Logo TryCycle">
                <span class="splash-brand">Try<span style="color:#22c55e">Cycle</span></span>
            </a>
        </div>

        <!-- VERTICAL DIVIDER -->
        <div class="splash-divider"></div>

        <!-- RIGHT: Welcome + Buttons -->
        <div class="splash-right">
            <h1 class="splash-title">
                Selamat Datang di <span>TryCycle</span>
            </h1>
            <p class="splash-subtitle">
                Bersama kita wujudkan lingkungan<br>
                lebih hijau dengan semangat daur ulang sampah
            </p>
            <a href="{{ route('daftar') }}" class="btn-daftar">DAFTAR</a>
            <a href="{{ route('login') }}" class="btn-masuk">MASUK</a>
        </div>

    </div>

</body>
</html>
