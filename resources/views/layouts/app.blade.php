<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CV Builder')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root { --accent: #4f6ef7; }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #f7f6f2;
            color: #1a1a1e;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ── Navbar ── */
        .navbar {
            background: #1a1a1e;
            padding: 0 0;
            position: sticky;
            top: 0;
            z-index: 100;
            border-bottom: 1px solid rgba(255,255,255,0.06);
        }
        .navbar-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 32px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .nav-brand {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 18px;
            font-weight: 700;
            color: #ffffff;
            text-decoration: none;
            letter-spacing: -0.2px;
        }
        .nav-brand span { color: var(--accent); }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 4px;
            list-style: none;
        }

        .nav-link {
            font-size: 13px;
            color: rgba(255,255,255,0.55);
            text-decoration: none;
            padding: 6px 12px;
            border-radius: 7px;
            transition: color 0.15s, background 0.15s;
            font-weight: 400;
        }
        .nav-link:hover {
            color: #fff;
            background: rgba(255,255,255,0.07);
        }

        .nav-username {
            font-size: 13px;
            color: rgba(255,255,255,0.35);
            padding: 6px 10px;
        }

        .nav-btn {
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            font-weight: 500;
            padding: 7px 16px;
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.15s;
            border: none;
        }
        .nav-btn-outline {
            background: transparent;
            border: 1px solid rgba(255,255,255,0.2);
            color: rgba(255,255,255,0.75);
        }
        .nav-btn-outline:hover {
            border-color: rgba(255,255,255,0.4);
            color: #fff;
            background: rgba(255,255,255,0.06);
        }
        .nav-btn-solid {
            background: var(--accent);
            color: #fff;
            border: 1px solid transparent;
        }
        .nav-btn-solid:hover {
            background: #3d5ce5;
        }

        /* Divider */
        .nav-divider {
            width: 1px;
            height: 20px;
            background: rgba(255,255,255,0.1);
            margin: 0 6px;
        }

        /* ── Main ── */
        main {
            flex: 1;
        }

        /* ── Footer ── */
        footer {
            background: #1a1a1e;
            padding: 20px 32px;
            border-top: 1px solid rgba(255,255,255,0.06);
        }
        .footer-inner {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .footer-brand {
            font-family: 'Playfair Display', serif;
            font-size: 14px;
            font-weight: 700;
            color: #fff;
        }
        .footer-brand span { color: var(--accent); }
        .footer-copy {
            font-size: 12px;
            color: rgba(255,255,255,0.25);
        }
    </style>
</head>
<body>

{{-- ── Navbar ── --}}
<nav class="navbar">
    <div class="navbar-inner">
        <a class="nav-brand" href="/">CV<span>Builder</span></a>

        <ul class="nav-links">
            @auth
                <li>
                    <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
                </li>
                <li><div class="nav-divider"></div></li>
                <li>
                    <span class="nav-username">{{ Auth::user()->name }}</span>
                </li>
                <li>
                    <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                        @csrf
                        <button type="submit" class="nav-btn nav-btn-outline">Logout</button>
                    </form>
                </li>
            @else
                <li>
                    <a class="nav-btn nav-btn-outline" href="{{ route('login') }}">Masuk</a>
                </li>
                <li>
                    <a class="nav-btn nav-btn-solid" href="{{ route('register') }}">Daftar</a>
                </li>
            @endauth
        </ul>
    </div>
</nav>

{{-- ── Content ── --}}
<main>
    @yield('content')
</main>

{{-- ── Footer ── --}}
<footer>
    <div class="footer-inner">
        <div class="footer-brand">CV<span>Builder</span></div>
        <div class="footer-copy">&copy; {{ date('Y') }} CVBuilder. All rights reserved.</div>
    </div>
</footer>

</body>
</html>