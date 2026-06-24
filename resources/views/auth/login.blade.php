<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Ubarpay</title>
    <meta name="description" content="Masuk ke Ubarpay dan kelola operasional apotek Anda.">
    <meta name="robots" content="noindex, nofollow">

    {{-- Favicon --}}
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">

    {{-- Google Fonts — same as landing --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        /* ─── Design Tokens (mirrored from landing page) ─────────────────── */
        :root {
            --hue-primary: 221;
            --primary:       hsl(var(--hue-primary), 83%, 53%);
            --primary-hover: hsl(var(--hue-primary), 83%, 45%);
            --secondary:     hsl(262, 83%, 58%);

            --bg-base:         #f8fafc;
            --bg-surface:      #ffffff;
            --bg-surface-hover:#f1f5f9;
            --text-main:       #0f172a;
            --text-muted:      #64748b;
            --border-color:    #e2e8f0;
            --input-bg:        #f8fafc;
            --card-shadow:     0 32px 64px -20px rgba(37, 99, 235, 0.12), 0 0 0 1px rgba(37,99,235,0.06);

            --transition-smooth: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            --font: 'Plus Jakarta Sans', sans-serif;
        }

        [data-theme="dark"] {
            --bg-base:         #0b1120;
            --bg-surface:      #1e293b;
            --bg-surface-hover:#334155;
            --text-main:       #f8fafc;
            --text-muted:      #94a3b8;
            --border-color:    #334155;
            --input-bg:        #0f172a;
            --card-shadow:     0 32px 64px -20px rgba(0,0,0,0.5), 0 0 0 1px rgba(255,255,255,0.04);
        }

        /* ─── Reset ──────────────────────────────────────────────────────── */
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: var(--font);
            background: var(--bg-base);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            transition: background-color 0.3s ease, color 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        /* ─── Background ambient orbs ────────────────────────────────────── */
        .bg-orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(80px);
            pointer-events: none;
            z-index: 0;
            animation: drift 12s ease-in-out infinite alternate;
        }
        .bg-orb-1 {
            width: 500px; height: 500px;
            top: -120px; right: -100px;
            background: radial-gradient(circle, rgba(37,99,235,0.18) 0%, transparent 70%);
            animation-duration: 14s;
        }
        .bg-orb-2 {
            width: 400px; height: 400px;
            bottom: -80px; left: -80px;
            background: radial-gradient(circle, rgba(124,58,237,0.14) 0%, transparent 70%);
            animation-duration: 10s;
            animation-direction: alternate-reverse;
        }
        @keyframes drift {
            0%   { transform: translate(0, 0) scale(1); }
            100% { transform: translate(30px, 20px) scale(1.08); }
        }

        /* ─── Page layout ────────────────────────────────────────────────── */
        .login-wrapper {
            position: relative;
            z-index: 1;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 80px;
        }

        /* ─── Left panel (branding) ──────────────────────────────────────── */
        .login-brand {
            flex: 1;
            max-width: 420px;
            display: none;
        }
        @media (min-width: 1024px) {
            .login-brand { display: block; }
        }

        .brand-logo {
            font-size: 32px;
            font-weight: 800;
            letter-spacing: -1px;
            color: var(--text-main);
            margin-bottom: 32px;
            display: inline-block;
        }
        .brand-logo span { color: var(--primary); }

        .brand-headline {
            font-size: 42px;
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: -1.5px;
            margin-bottom: 20px;
        }
        .brand-headline .gradient {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .brand-desc {
            font-size: 16px;
            color: var(--text-muted);
            line-height: 1.7;
            margin-bottom: 40px;
        }

        .brand-stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }
        .brand-stat {
            background: var(--bg-surface);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 20px;
            transition: var(--transition-smooth);
        }
        .brand-stat:hover {
            border-color: var(--primary);
            transform: translateY(-2px);
        }
        .brand-stat .stat-value {
            font-size: 26px;
            font-weight: 800;
            color: var(--primary);
            letter-spacing: -1px;
            line-height: 1;
            margin-bottom: 4px;
        }
        .brand-stat .stat-label {
            font-size: 13px;
            color: var(--text-muted);
            font-weight: 500;
        }

        /* ─── Login card ─────────────────────────────────────────────────── */
        .login-card {
            width: 100%;
            max-width: 440px;
            background: var(--bg-surface);
            border: 1px solid var(--border-color);
            border-radius: 28px;
            padding: 44px 40px;
            box-shadow: var(--card-shadow);
            animation: slideUp 0.7s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
            opacity: 0;
            transform: translateY(30px);
        }

        @keyframes slideUp {
            to { opacity: 1; transform: translateY(0); }
        }

        /* ─── Card header ────────────────────────────────────────────────── */
        .card-header {
            text-align: center;
            margin-bottom: 32px;
        }
        .card-logo {
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -0.5px;
            color: var(--text-main);
            margin-bottom: 20px;
            display: inline-block;
        }
        .card-logo span { color: var(--primary); }

        .card-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            box-shadow: 0 10px 25px -5px rgba(37,99,235,0.4);
        }
        .card-icon svg { color: white; }

        .card-title {
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -0.8px;
            color: var(--text-main);
            margin-bottom: 6px;
        }
        .card-subtitle {
            font-size: 15px;
            color: var(--text-muted);
            font-weight: 500;
        }

        /* ─── Alert ──────────────────────────────────────────────────────── */
        .alert-error {
            background: rgba(239, 68, 68, 0.08);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #dc2626;
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        [data-theme="dark"] .alert-error {
            background: rgba(239, 68, 68, 0.12);
            color: #f87171;
        }

        /* ─── Form elements ──────────────────────────────────────────────── */
        .form-group {
            margin-bottom: 18px;
        }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 8px;
            letter-spacing: 0.02em;
            text-transform: uppercase;
        }

        .form-input {
            width: 100%;
            padding: 14px 16px;
            font-family: var(--font);
            font-size: 15px;
            font-weight: 500;
            color: var(--text-main);
            background: var(--input-bg);
            border: 1.5px solid var(--border-color);
            border-radius: 12px;
            outline: none;
            transition: border-color 0.25s ease, box-shadow 0.25s ease, background 0.25s ease;
        }
        .form-input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
            background: var(--bg-surface);
        }
        .form-input::placeholder { color: var(--text-muted); opacity: 0.8; }

        /* Password wrapper */
        .input-wrap {
            position: relative;
        }
        .input-wrap .form-input {
            padding-right: 48px;
        }
        .toggle-eye {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: var(--text-muted);
            padding: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            transition: color 0.2s ease;
        }
        .toggle-eye:hover { color: var(--primary); }

        /* ─── Divider ────────────────────────────────────────────────────── */
        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 20px 0;
        }
        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--border-color);
        }
        .divider span {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-muted);
            white-space: nowrap;
        }

        /* ─── Buttons ────────────────────────────────────────────────────── */
        /* Primary — full-width login submit */
        .btn-submit {
            width: 100%;
            padding: 15px 24px;
            font-family: var(--font);
            font-size: 15px;
            font-weight: 700;
            color: white;
            background: linear-gradient(135deg, var(--primary), hsl(var(--hue-primary), 83%, 47%));
            border: none;
            border-radius: 12px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 8px 24px -6px rgba(37, 99, 235, 0.45);
            transition: var(--transition-smooth);
            letter-spacing: 0.01em;
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 32px -6px rgba(37, 99, 235, 0.6);
        }
        .btn-submit:active { transform: translateY(0); }

        /* Google OAuth button */
        .btn-google {
            width: 100%;
            padding: 14px 24px;
            font-family: var(--font);
            font-size: 15px;
            font-weight: 700;
            color: var(--text-main);
            background: var(--bg-surface);
            border: 1.5px solid var(--border-color);
            border-radius: 12px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            text-decoration: none;
            transition: var(--transition-smooth);
        }
        .btn-google:hover {
            border-color: var(--primary);
            color: var(--text-main);
            transform: translateY(-2px);
            box-shadow: 0 8px 24px -6px rgba(37, 99, 235, 0.15);
        }
        .btn-google:active { transform: translateY(0); }

        .google-icon {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
        }

        /* ─── Footer links ───────────────────────────────────────────────── */
        .card-footer {
            margin-top: 24px;
            text-align: center;
        }
        .card-footer a {
            font-size: 14px;
            font-weight: 600;
            color: var(--text-muted);
            text-decoration: none;
            transition: color 0.2s ease;
        }
        .card-footer a:hover { color: var(--primary); }
        .card-footer .dot { margin: 0 8px; color: var(--border-color); }

        .copyright {
            margin-top: 12px;
            font-size: 12px;
            color: var(--text-muted);
            font-weight: 500;
        }

        /* ─── Theme toggle (top-right) ───────────────────────────────────── */
        .theme-toggle-btn {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 100;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 1px solid var(--border-color);
            background: var(--bg-surface);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            transition: var(--transition-smooth);
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        .theme-toggle-btn:hover {
            border-color: var(--primary);
            transform: scale(1.1);
        }

        /* ─── Back to landing link ───────────────────────────────────────── */
        .back-link {
            position: fixed;
            top: 22px;
            left: 24px;
            z-index: 100;
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 14px;
            font-weight: 600;
            color: var(--text-muted);
            text-decoration: none;
            transition: color 0.2s ease;
            font-family: var(--font);
        }
        .back-link:hover { color: var(--primary); }

        /* ─── Responsive ─────────────────────────────────────────────────── */
        @media (max-width: 640px) {
            .login-card {
                padding: 32px 24px;
                border-radius: 20px;
            }
            .card-title { font-size: 22px; }
        }
    </style>
</head>
<body>

    {{-- Ambient background orbs --}}
    <div class="bg-orb bg-orb-1"></div>
    <div class="bg-orb bg-orb-2"></div>

    {{-- Theme toggle --}}
    <button class="theme-toggle-btn" id="theme-toggle" aria-label="Toggle dark mode">🌙</button>

    {{-- Back to landing --}}
    <a href="{{ url('/') }}" class="back-link">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M19 12H5M12 5l-7 7 7 7"/>
        </svg>
        Beranda
    </a>

    <div class="login-wrapper">

        {{-- ── Left branding panel (desktop only) ── --}}
        <div class="login-brand">
            <a href="{{ url('/') }}" class="brand-logo">Ubar<span>pay</span></a>

            <h1 class="brand-headline">
                Kelola Apotek<br>
                <span class="gradient">Lebih Cerdas</span>
            </h1>
            <p class="brand-desc">
                Satu platform modern untuk semua kebutuhan manajemen apotek Anda — stok, transaksi, supplier, laporan, dan lebih banyak lagi.
            </p>

            <div class="brand-stats">
                <div class="brand-stat">
                    <div class="stat-value">2.3K+</div>
                    <div class="stat-label">Produk Obat Terkelola</div>
                </div>
                <div class="brand-stat">
                    <div class="stat-value">96%</div>
                    <div class="stat-label">Akurasi Stok Real-time</div>
                </div>
                <div class="brand-stat">
                    <div class="stat-value">1 mnt</div>
                    <div class="stat-label">Auto Closing Harian</div>
                </div>
                <div class="brand-stat">
                    <div class="stat-value">24/7</div>
                    <div class="stat-label">Akses Cloud Database</div>
                </div>
            </div>
        </div>

        {{-- ── Login card ── --}}
        <div class="login-card" role="main">

            {{-- Card header --}}
            <div class="card-header">
                <div class="card-icon">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
                        <polyline points="10 17 15 12 10 7"/>
                        <line x1="15" y1="12" x2="3" y2="12"/>
                    </svg>
                </div>
                <h2 class="card-title">Masuk ke Ubarpay</h2>
                <p class="card-subtitle">Kelola operasional apotek Anda dengan lebih mudah</p>
            </div>

            {{-- Error alerts --}}
            @if ($errors->any())
                <div class="alert-error" role="alert">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0">
                        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                    </svg>
                    {{ $errors->first() }}
                </div>
            @endif

            {{-- Login form --}}
            <form method="POST" action="{{ route('masuk.aplikasi') }}" id="login-form" novalidate>
                @csrf
                <input type="hidden" name="g-recaptcha-response" id="g-recaptcha-response">

                <div class="form-group">
                    <label class="form-label" for="email">Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        class="form-input"
                        placeholder="admin@apotek.com"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="email"
                    >
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <div class="input-wrap">
                        <input
                            id="password"
                            type="password"
                            name="password"
                            class="form-input"
                            placeholder="••••••••"
                            required
                            autocomplete="current-password"
                        >
                        <button type="button" class="toggle-eye" id="toggle-eye-btn" aria-label="Toggle password visibility">
                            {{-- Eye open --}}
                            <svg id="eyeOpen" xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"/><circle cx="12" cy="12" r="3"/>
                            </svg>
                            {{-- Eye closed --}}
                            <svg id="eyeClosed" xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none">
                                <path d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8a21.77 21.77 0 0 1 5.06-5.94"/>
                                <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/>
                                <path d="M1 1l22 22"/>
                            </svg>
                        </button>
                    </div>
                </div>

                {{-- Submit --}}
                <button type="submit" class="btn-submit" id="submit-btn">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
                        <polyline points="10 17 15 12 10 7"/>
                        <line x1="15" y1="12" x2="3" y2="12"/>
                    </svg>
                    Masuk ke Sistem
                </button>
            </form>

            {{-- Divider --}}
            <div class="divider">
                <span>atau lanjutkan dengan</span>
            </div>

            {{-- Google OAuth --}}
            <a href="{{ route('google.login') }}" class="btn-google" id="google-btn">
                <svg class="google-icon" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                    <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                    <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                    <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                </svg>
                Lanjutkan dengan Google
            </a>

            {{-- Footer links --}}
            <div class="card-footer">
                <a href="{{ url('/') }}">← Kembali ke Beranda</a>
                <div class="copyright">© 2026 Ubarpay • Aplikasi Management Apotek</div>
            </div>

        </div>{{-- /.login-card --}}
    </div>{{-- /.login-wrapper --}}

{{-- reCAPTCHA --}}
<script src="https://www.google.com/recaptcha/api.js?render={{ config('services.recaptcha.site_key') }}"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // ── Theme toggle ──────────────────────────────────────────────────────
    const themeBtn  = document.getElementById('theme-toggle');
    const rootHtml  = document.documentElement;
    const savedTheme = localStorage.getItem('theme') || 'light';
    rootHtml.setAttribute('data-theme', savedTheme);
    themeBtn.textContent = savedTheme === 'dark' ? '☀️' : '🌙';

    themeBtn.addEventListener('click', () => {
        const isDark   = rootHtml.getAttribute('data-theme') === 'dark';
        const newTheme = isDark ? 'light' : 'dark';
        rootHtml.setAttribute('data-theme', newTheme);
        localStorage.setItem('theme', newTheme);
        themeBtn.textContent = newTheme === 'dark' ? '☀️' : '🌙';
    });

    // ── Password visibility toggle ────────────────────────────────────────
    const passInput = document.getElementById('password');
    const eyeOpen   = document.getElementById('eyeOpen');
    const eyeClosed = document.getElementById('eyeClosed');
    const eyeBtn    = document.getElementById('toggle-eye-btn');

    eyeBtn.addEventListener('click', () => {
        const isPassword = passInput.type === 'password';
        passInput.type        = isPassword ? 'text' : 'password';
        eyeOpen.style.display  = isPassword ? 'none' : '';
        eyeClosed.style.display = isPassword ? '' : 'none';
    });

    // ── Submit loading state ──────────────────────────────────────────────
    const form      = document.getElementById('login-form');
    const submitBtn = document.getElementById('submit-btn');

    form.addEventListener('submit', () => {
        submitBtn.disabled = true;
        submitBtn.innerHTML = `
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="animation:spin 0.8s linear infinite">
                <path d="M21 12a9 9 0 1 1-6.219-8.56"/>
            </svg>
            Memproses...
        `;
        submitBtn.style.opacity = '0.8';
    });

    // ── reCAPTCHA ─────────────────────────────────────────────────────────
    if (typeof grecaptcha !== 'undefined') {
        grecaptcha.ready(function () {
            grecaptcha.execute('{{ config('services.recaptcha.site_key') }}', { action: 'login' })
                .then(function (token) {
                    document.getElementById('g-recaptcha-response').value = token;
                });
        });
    }
});
</script>

<style>
    @keyframes spin { to { transform: rotate(360deg); } }
</style>

</body>
</html>
