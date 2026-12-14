<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Ekspedisi — Ruang Lemari</title>
    <meta name="robots" content="noindex, nofollow">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', 'Plus Jakarta Sans', sans-serif;
            background-color: #F1F5F9;
            color: #0F172A;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, h3, h4, h5 {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        }

        /* Expedition Navbar */
        .exp-navbar {
            background: #0F172A;
            border-bottom: 2px solid #1E293B;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .exp-nav-inner {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 2rem;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1.5rem;
        }

        .exp-nav-brand {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            text-decoration: none;
        }

        .exp-nav-brand-icon {
            width: 36px;
            height: 36px;
            background: #22C55E;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #0F172A;
            font-size: 1rem;
            font-weight: 900;
        }

        .exp-nav-brand-text {
            color: #FFFFFF;
            font-weight: 800;
            font-size: 0.95rem;
        }

        .exp-nav-brand-sub {
            color: #64748B;
            font-size: 0.72rem;
            font-weight: 600;
        }

        .exp-nav-right {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .exp-nav-user {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            color: #FFFFFF;
            font-size: 0.85rem;
            font-weight: 700;
        }

        .exp-nav-avatar {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            background: #334155;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #22C55E;
            font-weight: 900;
            font-size: 0.85rem;
        }

        .exp-logout-btn {
            background: #1E293B;
            color: #F87171;
            border: 1px solid #334155;
            border-radius: 8px;
            padding: 0.4rem 0.85rem;
            font-size: 0.78rem;
            font-weight: 700;
            cursor: pointer;
            font-family: inherit;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            transition: all 0.2s;
        }

        .exp-logout-btn:hover {
            background: #EF4444;
            color: #FFFFFF;
            border-color: #EF4444;
        }

        /* Main Content */
        .exp-main {
            flex: 1;
            max-width: 1280px;
            width: 100%;
            margin: 0 auto;
            padding: 2rem;
        }

        /* Footer */
        .exp-footer {
            background: #0F172A;
            border-top: 2px solid #1E293B;
            padding: 1.25rem 2rem;
            text-align: center;
            color: #475569;
            font-size: 0.78rem;
            font-weight: 600;
        }
    </style>

    @stack('styles')
</head>
<body>

    <!-- Expedition Navbar -->
    <header class="exp-navbar">
        <div class="exp-nav-inner">
            <a href="{{ route('expedition.dashboard') }}" class="exp-nav-brand">
                <div class="exp-nav-brand-icon">
                    <i class="fa-solid fa-truck-fast"></i>
                </div>
                <div>
                    <div class="exp-nav-brand-text">Portal Ekspedisi</div>
                    <div class="exp-nav-brand-sub">Ruang Lemari Logistics</div>
                </div>
            </a>

            <div class="exp-nav-right">
                @if(Auth::guard('expedition')->check())
                    <div class="exp-nav-user">
                        <div class="exp-nav-avatar">
                            {{ strtoupper(substr(Auth::guard('expedition')->user()->name, 0, 1)) }}
                        </div>
                        <div>
                            <div style="font-size: 0.82rem;">{{ Auth::guard('expedition')->user()->name }}</div>
                            <div style="color: #22C55E; font-size: 0.72rem;">{{ Auth::guard('expedition')->user()->email }}</div>
                        </div>
                    </div>

                    <form action="{{ route('expedition.logout') }}" method="POST" style="margin: 0;">
                        @csrf
                        <button type="submit" class="exp-logout-btn">
                            <i class="fa-solid fa-right-from-bracket"></i> Keluar
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="exp-main">
        @if(session('success'))
            <div style="background: #DCFCE7; border: 1.5px solid #86EFAC; color: #166534; padding: 1rem 1.25rem; border-radius: 14px; font-size: 0.9rem; font-weight: 700; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.65rem;">
                <i class="fa-solid fa-circle-check" style="font-size: 1.2rem;"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div style="background: #FEE2E2; border: 1.5px solid #FCA5A5; color: #991B1B; padding: 1rem 1.25rem; border-radius: 14px; font-size: 0.9rem; font-weight: 700; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.65rem;">
                <i class="fa-solid fa-triangle-exclamation" style="font-size: 1.2rem;"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="exp-footer">
        © 2026 <strong style="color: #94A3B8;">Portal Ekspedisi Ruang Lemari</strong> — Sistem Manajemen Pengiriman Mitra
    </footer>

    @stack('scripts')
</body>
</html>
