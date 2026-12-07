<div>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">

<style>
    :root {
        --accent: #4f6ef7;
    }

    /* =========================
       RESET & FILAMENT OVERRIDE
    ========================== */

    html,
    body {
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        height: 100% !important;
        overflow: hidden !important;
        background: #1a1a1e;
    }

    body::-webkit-scrollbar {
        display: none;
    }

    .fi-body,
    .fi-simple-layout,
    .fi-simple-main,
    .fi-simple-main-ctn,
    .fi-simple-page {
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        max-width: 100% !important;
        min-height: 100vh !important;
        height: 100vh !important;
    }

    .fi-simple-main {
        display: block !important;
    }

    /* =========================
       WRAPPER
    ========================== */

    .admin-login-wrap {
        display: flex;
        width: 100%;
        height: 100vh;
        min-height: 100vh;
        overflow: hidden;
        font-family: 'DM Sans', sans-serif;
    }

    /* =========================
       LEFT PANEL
    ========================== */

    .admin-left {
        width: 50%;
        background: #1a1a1e;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 56px;
        position: relative;
        overflow: hidden;
    }

    .admin-left::before {
        content: '';
        position: absolute;
        top: -100px;
        right: -100px;
        width: 320px;
        height: 320px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.03);
    }

    .admin-left::after {
        content: '';
        position: absolute;
        bottom: -80px;
        left: -80px;
        width: 260px;
        height: 260px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.03);
    }

    .al-brand {
        position: relative;
        z-index: 2;
        font-family: 'Playfair Display', serif;
        font-size: 38px;
        font-weight: 700;
        color: #fff;
    }

    .al-brand span {
        color: var(--accent);
    }

    .al-content {
        position: relative;
        z-index: 2;
        max-width: 460px;
    }

    .al-tagline {
        font-family: 'Playfair Display', serif;
        font-size: 76px;
        line-height: 0.95;
        font-weight: 700;
        color: #fff;
        margin-bottom: 24px;
        letter-spacing: -2px;
    }

    .al-tagline em {
        color: var(--accent);
        font-style: italic;
    }

    .al-sub {
        font-size: 18px;
        line-height: 1.9;
        color: rgba(255, 255, 255, 0.5);
        margin-bottom: 40px;
    }

    .al-features {
        display: flex;
        flex-direction: column;
        gap: 18px;
    }

    .al-feature {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 15px;
        color: rgba(255, 255, 255, 0.7);
    }

    .al-dot {
        width: 6px;
        height: 6px;
        border-radius: 999px;
        background: var(--accent);
        flex-shrink: 0;
    }

    .al-footer {
        position: relative;
        z-index: 2;
        font-size: 13px;
        color: rgba(255, 255, 255, 0.25);
    }

    /* =========================
       RIGHT PANEL
    ========================== */

    .admin-right {
        width: 50%;
        background: #f7f6f2;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 60px;
    }

    .admin-box {
        width: 100%;
        max-width: 430px;
    }

    .admin-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #1a1a1e;
        color: rgba(255, 255, 255, 0.65);
        padding: 6px 14px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.7px;
        margin-bottom: 28px;
    }

    .admin-badge-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: var(--accent);
    }

    .admin-heading {
        font-family: 'Playfair Display', serif;
        font-size: 52px;
        font-weight: 700;
        color: #1a1a1e;
        line-height: 1.1;
        margin-bottom: 12px;
        letter-spacing: -1px;
    }

    .admin-sub {
        font-size: 16px;
        color: #8d8d8d;
        margin-bottom: 42px;
    }

    /* =========================
       FILAMENT FORM
    ========================== */

    .admin-box .fi-fo-wrp,
    .admin-box .fi-form-component-ctn,
    .admin-box form {
        display: flex;
        flex-direction: column;
        gap: 0;
    }

    .admin-box .fi-fo-field-wrp {
        margin-bottom: 24px !important;
    }

    .admin-box label,
    .admin-box .fi-fo-field-wrp-label span {
        font-size: 11px !important;
        font-weight: 600 !important;
        text-transform: uppercase !important;
        letter-spacing: 1px !important;
        color: #666 !important;
    }

    .admin-box input[type="email"],
    .admin-box input[type="password"],
    .admin-box input[type="text"] {
        width: 100% !important;
        height: 54px !important;
        border-radius: 12px !important;
        border: 1.5px solid #e4e3df !important;
        background: #fff !important;
        padding: 0 18px !important;
        font-size: 15px !important;
        color: #1a1a1e !important;
        box-shadow: none !important;
        transition: all 0.2s ease !important;
    }

    .admin-box input[type="email"]:focus,
    .admin-box input[type="password"]:focus,
    .admin-box input[type="text"]:focus {
        border-color: var(--accent) !important;
        box-shadow: 0 0 0 4px rgba(79, 110, 247, 0.12) !important;
    }

    .admin-box input[type="checkbox"] {
        width: 16px !important;
        height: 16px !important;
        accent-color: var(--accent);
    }

    .admin-box .fi-fo-field-wrp-label {
        text-transform: none !important;
        letter-spacing: 0 !important;
    }

    .admin-box a {
        color: var(--accent) !important;
        text-decoration: none !important;
        font-size: 14px !important;
        font-weight: 500 !important;
    }

    .admin-box a:hover {
        text-decoration: underline !important;
    }

    /* =========================
       BUTTON
    ========================== */

    .admin-box button[type="submit"],
    .admin-box .fi-btn {
        width: 100% !important;
        height: 56px !important;
        border: none !important;
        border-radius: 14px !important;
        background: #1a1a1e !important;
        color: #fff !important;
        font-size: 15px !important;
        font-weight: 600 !important;
        cursor: pointer !important;
        transition: all 0.2s ease !important;
        justify-content: center !important;
        box-shadow: none !important;
    }

    .admin-box button[type="submit"]:hover,
    .admin-box .fi-btn:hover {
        background: #2b2b31 !important;
        transform: translateY(-1px);
    }

    /* =========================
       ERROR
    ========================== */

    .admin-box .fi-fo-field-wrp-error-message,
    .admin-box p.text-danger {
        color: #e05a5a !important;
        font-size: 12px !important;
        margin-top: 6px !important;
    }

    /* =========================
       MOBILE
    ========================== */

    @media (max-width: 992px) {

        .admin-login-wrap {
            flex-direction: column;
        }

        .admin-left {
            display: none;
        }

        .admin-right {
            width: 100%;
            min-height: 100vh;
            padding: 40px 24px;
        }

        .admin-heading {
            font-size: 42px;
        }
    }
</style>

    <div class="admin-login-wrap">

        {{-- Left Panel --}}
        <div class="admin-left">
            <div class="al-brand">CV<span>Builder</span></div>

            <div class="al-content">
                <div class="al-tagline">
                    Panel<br><em>Admin</em>
                </div>
                <p class="al-sub">
                    Kelola semua data CV pengguna dari satu tempat yang aman dan terpusat.
                </p>
                <div class="al-features">
                    <div class="al-feature">
                        <div class="al-dot"></div>
                        <span>Manajemen data pengguna</span>
                    </div>
                    <div class="al-feature">
                        <div class="al-dot"></div>
                        <span>Monitor CV yang dipublish</span>
                    </div>
                    <div class="al-feature">
                        <div class="al-dot"></div>
                        <span>Akses penuh ke semua resource</span>
                    </div>
                </div>
            </div>

            <div class="al-footer">
                &copy; {{ date('Y') }} CVBuilder Admin Panel.
            </div>
        </div>

        {{-- Right Panel --}}
        <div class="admin-right">
            <div class="admin-box">

                <div class="admin-badge">
                    <div class="admin-badge-dot"></div>
                    ADMIN PANEL
                </div>

                <h1 class="admin-heading">Selamat datang</h1>
                <p class="admin-sub">Masuk untuk mengakses panel admin</p>

                {{ $this->form }}

                <x-filament-actions::modals />

            </div>
        </div>

    </div>
</div>