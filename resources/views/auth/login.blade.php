<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'CV Maker') }} — Login</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #f7f6f2;
            min-height: 100vh;
            display: flex;
            align-items: stretch;
        }

        /* ── Left Panel ── */
        .left-panel {
            width: 52%;
            background: #1a1a1e;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 48px 56px;
            position: relative;
            overflow: hidden;
        }

        /* Dekorasi lingkaran */
        .left-panel::before {
            content: '';
            position: absolute;
            top: -80px;
            right: -80px;
            width: 320px;
            height: 320px;
            border-radius: 50%;
            background: rgba(255,255,255,0.03);
        }
        .left-panel::after {
            content: '';
            position: absolute;
            bottom: -60px;
            left: -60px;
            width: 240px;
            height: 240px;
            border-radius: 50%;
            background: rgba(255,255,255,0.03);
        }

        .brand {
            position: relative;
            z-index: 1;
        }
        .brand-logo {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 22px;
            font-weight: 700;
            color: #ffffff;
            letter-spacing: -0.3px;
        }
        .brand-logo span {
            color: var(--accent);
        }

        .left-content {
            position: relative;
            z-index: 1;
        }
        .left-tagline {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 38px;
            font-weight: 700;
            color: #ffffff;
            line-height: 1.2;
            letter-spacing: -0.5px;
            margin-bottom: 20px;
        }
        .left-tagline em {
            font-style: italic;
            color: var(--accent);
        }
        .left-sub {
            font-size: 15px;
            color: rgba(255,255,255,0.45);
            line-height: 1.7;
            max-width: 340px;
        }

        /* Feature list */
        .features {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-top: 40px;
        }
        .feature-item {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 13px;
            color: rgba(255,255,255,0.6);
        }
        .feature-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--accent);
            flex-shrink: 0;
        }

        .left-footer {
            position: relative;
            z-index: 1;
            font-size: 12px;
            color: rgba(255,255,255,0.2);
        }

        /* ── Right Panel ── */
        .right-panel {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 48px 40px;
            background: #f7f6f2;
        }

        .login-box {
            width: 100%;
            max-width: 380px;
        }

        .login-heading {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 28px;
            font-weight: 700;
            color: #1a1a1e;
            margin-bottom: 6px;
            letter-spacing: -0.3px;
        }
        .login-sub {
            font-size: 14px;
            color: #888;
            margin-bottom: 36px;
        }

        /* Form */
        .form-group { margin-bottom: 20px; }

        .form-label {
            display: block;
            font-size: 12px;
            font-weight: 500;
            color: #555;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-bottom: 8px;
        }

        .form-input {
            width: 100%;
            height: 46px;
            padding: 0 16px;
            background: #fff;
            border: 1.5px solid #e8e7e3;
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            color: #1a1a1e;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .form-input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px color-mix(in srgb, var(--accent) 15%, transparent);
        }
        .form-input::placeholder { color: #bbb; }

        .form-error {
            font-size: 12px;
            color: #e05a5a;
            margin-top: 5px;
        }

        /* Remember & forgot */
        .form-extras {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
        }
        .remember-label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: #666;
            cursor: pointer;
            user-select: none;
        }
        .remember-label input[type="checkbox"] {
            width: 15px;
            height: 15px;
            accent-color: var(--accent);
            cursor: pointer;
        }
        .forgot-link {
            font-size: 13px;
            color: var(--accent);
            text-decoration: none;
            font-weight: 500;
        }
        .forgot-link:hover { text-decoration: underline; }

        /* Button */
        .btn-login {
            width: 100%;
            height: 48px;
            background: #1a1a1e;
            color: #fff;
            border: none;
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            font-weight: 500;
            letter-spacing: 0.3px;
            cursor: pointer;
            transition: background 0.2s, transform 0.1s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .btn-login:hover { background: #2a2a30; }
        .btn-login:active { transform: scale(0.99); }
        .btn-login svg {
            width: 16px;
            height: 16px;
            opacity: 0.6;
        }

        /* Alert status */
        .alert-status {
            background: #edf7f0;
            border: 1px solid #b6dfc5;
            color: #2d7a50;
            font-size: 13px;
            padding: 10px 14px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        /* Register link */
        .register-link {
            text-align: center;
            margin-top: 24px;
            font-size: 13px;
            color: #999;
        }
        .register-link a {
            color: var(--accent);
            text-decoration: none;
            font-weight: 500;
        }
        .register-link a:hover { text-decoration: underline; }

        /* Accent color — bisa dikustomisasi */
        :root { --accent: #4f6ef7; }

        /* Responsive */
        @media (max-width: 768px) {
            .left-panel { display: none; }
            body { background: #f7f6f2; }
            .right-panel { padding: 32px 24px; }
        }
    </style>
</head>
<body>

    {{-- ── Left Panel ── --}}
    <div class="left-panel">
        <div class="brand">
            <div class="brand-logo">CV<span>Maker</span></div>
        </div>

        <div class="left-content">
            <div class="left-tagline">
                Buat CV yang<br><em>berkesan.</em>
            </div>
            <p class="left-sub">
                Platform mudah untuk membuat CV profesional yang siap dibagikan dan didownload kapan saja.
            </p>

            <div class="features">
                <div class="feature-item">
                    <div class="feature-dot"></div>
                    <span>Template profesional & modern</span>
                </div>
                <div class="feature-item">
                    <div class="feature-dot"></div>
                    <span>Export PDF berkualitas tinggi</span>
                </div>
                <div class="feature-item">
                    <div class="feature-dot"></div>
                    <span>Bagikan CV publik dengan satu tautan</span>
                </div>
            </div>
        </div>

        <div class="left-footer">
            &copy; {{ date('Y') }} CVMaker. All rights reserved.
        </div>
    </div>

    {{-- ── Right Panel ── --}}
    <div class="right-panel">
        <div class="login-box">

            <h1 class="login-heading">Selamat datang</h1>
            <p class="login-sub">Masuk ke akun Anda untuk melanjutkan</p>

            {{-- Session Status --}}
            @if (session('status'))
                <div class="alert-status">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                {{-- Email --}}
                <div class="form-group">
                    <label class="form-label" for="email">Email</label>
                    <input
                        id="email"
                        class="form-input"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="nama@email.com"
                        required
                        autofocus
                        autocomplete="username"
                    >
                    @error('email')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <input
                        id="password"
                        class="form-input"
                        type="password"
                        name="password"
                        placeholder="••••••••"
                        required
                        autocomplete="current-password"
                    >
                    @error('password')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Remember & Forgot --}}
                <div class="form-extras">
                    <label class="remember-label">
                        <input type="checkbox" name="remember" id="remember_me">
                        Ingat saya
                    </label>
                    @if (Route::has('password.request'))
                        <a class="forgot-link" href="{{ route('password.request') }}">
                            Lupa password?
                        </a>
                    @endif
                </div>

                {{-- Submit --}}
                <button type="submit" class="btn-login">
                    Masuk
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </button>

                {{-- Register --}}
                @if (Route::has('register'))
                <div class="register-link">
                    Belum punya akun?
                    <a href="{{ route('register') }}">Daftar sekarang</a>
                </div>
                @endif
            </form>

        </div>
    </div>

</body>
</html>