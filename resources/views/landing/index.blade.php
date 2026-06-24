@extends('layouts.landing_new')

@section('title', 'Ubarpay - Aplikasi Management Apotek Modern')
@section('meta_description', 'Kelola stok obat, transaksi, supplier, laporan, dan operasional apotek dalam satu platform modern.')
@section('og_title', 'Ubarpay - Aplikasi Management Apotek Modern')
@section('og_description', 'Kelola stok obat, transaksi, supplier, laporan, dan operasional apotek dalam satu platform modern.')
@section('twitter_title', 'Ubarpay - Aplikasi Management Apotek Modern')
@section('twitter_description', 'Kelola stok obat, transaksi, supplier, laporan, dan operasional apotek dalam satu platform modern.')

@section('head')
<style>
    /* CSS Variables */
    :root {
        --hue-primary: 221;
        --primary: hsl(var(--hue-primary), 83%, 53%);
        --primary-hover: hsl(var(--hue-primary), 83%, 45%);
        --secondary: hsl(262, 83%, 58%);
        
        --bg-base: #f8fafc;
        --bg-surface: #ffffff;
        --bg-surface-hover: #f1f5f9;
        --text-main: #0f172a;
        --text-muted: #64748b;
        --border-color: #e2e8f0;
        --card-shadow: 0 20px 40px -15px rgba(0,0,0,0.05);
        --header-bg: rgba(255, 255, 255, 0.75);
        
        --transition-smooth: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    }

    [data-theme="dark"] {
        --bg-base: #0b1120;
        --bg-surface: #1e293b;
        --bg-surface-hover: #334155;
        --text-main: #f8fafc;
        --text-muted: #94a3b8;
        --border-color: #334155;
        --card-shadow: 0 20px 40px -15px rgba(0,0,0,0.5);
        --header-bg: rgba(11, 17, 32, 0.75);
    }

    * { margin: 0; padding: 0; box-sizing: border-box; }
    
    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background: var(--bg-base);
        color: var(--text-main);
        overflow-x: hidden;
        transition: background-color 0.3s ease, color 0.3s ease;
    }

    .container { width: 90%; max-width: 1240px; margin: auto; }

    /* Header */
    header {
        padding: 20px 0; position: fixed; width: 100%; top: 0;
        background: var(--header-bg); backdrop-filter: blur(20px);
        z-index: 1000; border-bottom: 1px solid var(--border-color);
        transition: var(--transition-smooth);
    }
    header.scrolled { padding: 12px 0; box-shadow: 0 10px 30px -10px rgba(0,0,0,0.1); }
    nav { display: flex; justify-content: space-between; align-items: center; }
    .logo { font-size: 26px; font-weight: 800; letter-spacing: -0.5px; text-decoration: none; color: var(--text-main); }
    .logo span { color: var(--primary); }
    .nav-links { display: flex; gap: 40px; align-items: center; }
    .nav-links a { text-decoration: none; color: var(--text-muted); font-weight: 600; font-size: 15px; position: relative; }
    .nav-links a:hover { color: var(--text-main); }
    .theme-toggle {
        background: var(--bg-surface-hover); border: 1px solid var(--border-color);
        width: 40px; height: 40px; border-radius: 50%; cursor: pointer;
        display: flex; align-items: center; justify-content: center;
    }

    /* Buttons */
    .btn {
        padding: 14px 28px; border: none; border-radius: 12px;
        cursor: pointer; font-size: 15px; font-weight: 700;
        transition: var(--transition-smooth); display: inline-flex; align-items: center;
        text-decoration: none;
    }
    .btn-primary { background: var(--primary); color: white; box-shadow: 0 8px 25px -5px rgba(37, 99, 235, 0.4); }
    .btn-primary:hover { transform: translateY(-3px); box-shadow: 0 12px 30px -5px rgba(37, 99, 235, 0.6); color: white; }
    .btn-secondary { background: var(--bg-surface); border: 1px solid var(--border-color); color: var(--text-main); }
    .btn-secondary:hover { border-color: var(--primary); transform: translateY(-3px); color: var(--text-main); }

    /* Hero */
    .hero { padding: 180px 0 120px; display: grid; grid-template-columns: 1.1fr 0.9fr; align-items: center; gap: 60px; position: relative; }
    .hero-glow {
        position: absolute; top: 10%; right: 10%; width: 50vw; height: 50vw;
        background: radial-gradient(circle, rgba(37,99,235,0.15) 0%, rgba(255,255,255,0) 70%);
        border-radius: 50%; z-index: -1; filter: blur(60px);
    }
    .hero h1 { font-size: 64px; line-height: 1.1; margin-bottom: 24px; letter-spacing: -2px; }
    .hero h1 .text-gradient { background: linear-gradient(135deg, var(--primary), var(--secondary)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
    .hero p { font-size: 18px; color: var(--text-muted); margin-bottom: 40px; line-height: 1.7; max-width: 90%; }
    
    /* Interactive Hero Card */
    .dashboard-wrapper { perspective: 1000px; }
    .dashboard {
        background: var(--bg-surface); padding: 40px; border-radius: 32px;
        box-shadow: var(--card-shadow); border: 1px solid var(--border-color);
        transform-style: preserve-3d; transition: transform 0.1s ease-out;
    }
    .stats { display: grid; grid-template-columns: repeat(2, 1fr); gap: 24px; margin-top: 30px; }
    .card {
        background: var(--bg-base); padding: 24px; border-radius: 20px;
        border: 1px solid var(--border-color); transform: translateZ(30px);
        transition: all 0.3s ease;
    }
    .card:hover { transform: translateZ(60px) scale(1.05); border-color: var(--primary); box-shadow: 0 10px 20px rgba(37, 99, 235, 0.1); }
    .card h3 { font-size: 32px; margin-bottom: 8px; color: var(--text-main); display: flex; align-items: baseline; gap: 4px;}
    .card p { font-size: 14px; color: var(--text-muted); font-weight: 500; }

    /* General Sections */
    .section { padding: 120px 0; }
    .section-title { text-align: center; font-size: 46px; margin-bottom: 16px; letter-spacing: -1.5px; }
    .section-subtitle { text-align: center; color: var(--text-muted); margin-bottom: 70px; font-size: 18px; }

    /* 3D Animated Feature Grid */
    .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 30px; perspective: 1500px; }
    
    .tilt-card {
        background: var(--bg-surface); padding: 40px; border-radius: 24px;
        border: 1px solid var(--border-color); position: relative;
        transform-style: preserve-3d; /* CRITICAL FOR 3D POP */
        will-change: transform;
        transition: box-shadow 0.3s ease, border-color 0.3s ease;
    }
    
    .tilt-card::before {
        content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 100%;
        background: linear-gradient(135deg, rgba(255,255,255,0.1), rgba(255,255,255,0));
        border-radius: 24px; pointer-events: none; z-index: 1;
    }

    .tilt-card:hover {
        box-shadow: 0 30px 60px -15px rgba(37, 99, 235, 0.2);
        border-color: rgba(37, 99, 235, 0.4);
    }

    .tilt-card .icon {
        width: 64px; height: 64px; background: var(--bg-base); border-radius: 18px;
        display: flex; align-items: center; justify-content: center; font-size: 30px;
        margin-bottom: 24px; border: 1px solid var(--border-color); 
        transform: translateZ(40px); /* Pushed out in 3D space */
        transition: all 0.3s ease;
    }
    
    .tilt-card:hover .icon {
        background: var(--primary); color: white;
        border-color: var(--primary);
        transform: translateZ(60px) rotate(-10deg) scale(1.1); /* Jumps out further on hover */
        box-shadow: 0 15px 30px rgba(37, 99, 235, 0.3);
    }

    .tilt-card h3 { margin-bottom: 12px; font-size: 22px; transform: translateZ(20px); transition: all 0.3s ease; }
    .tilt-card p { color: var(--text-muted); line-height: 1.6; transform: translateZ(10px); }
    .tilt-card:hover h3 { color: var(--primary); }

    /* Compare Section (Also Animated) */
    .compare { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; perspective: 1500px; }
    .compare-box { padding: 50px; border-radius: 32px; border: 1px solid var(--border-color); transform-style: preserve-3d; will-change: transform; }
    .before { background: var(--bg-surface); }
    .after { background: linear-gradient(145deg, var(--bg-surface), rgba(37,99,235,0.05)); border-color: rgba(37,99,235,0.2); }
    
    .compare-box h2 { transform: translateZ(30px); margin-bottom: 30px; }
    .compare-box li {
        margin-bottom: 20px; list-style: none; display: flex; align-items: center;
        gap: 16px; font-size: 16px; font-weight: 500;
        transform: translateZ(20px);
    }

    /* Continuous Pulse CTA */
    .cta {
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        color: white; padding: 100px 60px; border-radius: 40px; text-align: center;
        position: relative; overflow: hidden; 
        animation: glow-pulse 4s infinite alternate; /* Continuous Glow */
    }
    
    @keyframes glow-pulse {
        0% { box-shadow: 0 20px 40px -15px rgba(37, 99, 235, 0.3); transform: scale(1); }
        100% { box-shadow: 0 30px 60px -10px rgba(124, 58, 237, 0.6); transform: scale(1.01); }
    }

    .cta::before {
        content: ''; position: absolute; top: -50%; left: -50%; width: 200%; height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, rgba(255,255,255,0) 60%);
        animation: spin 20s linear infinite; pointer-events: none;
    }
    @keyframes spin { 100% { transform: rotate(360deg); } }

    .cta h2 { font-size: 56px; margin-bottom: 24px; position: relative; z-index: 1;}
    .cta p { font-size: 20px; margin-bottom: 40px; position: relative; z-index: 1;}

    footer { padding: 40px; text-align: center; color: var(--text-muted); border-top: 1px solid var(--border-color); font-weight: 500; }

    /* JS Animation Utility Classes */
    .reveal { opacity: 0; transform: translateY(50px) scale(0.9); transition: all 0.8s cubic-bezier(0.34, 1.56, 0.64, 1); }
    .reveal.active { opacity: 1; transform: translateY(0) scale(1); }

    /* Auth nav buttons */
    .nav-auth { display: flex; gap: 12px; align-items: center; }
    .btn-nav-login {
        padding: 10px 22px; border: 1px solid var(--border-color); border-radius: 10px;
        cursor: pointer; font-size: 14px; font-weight: 700;
        transition: var(--transition-smooth); display: inline-flex; align-items: center;
        text-decoration: none; color: var(--text-main); background: var(--bg-surface);
    }
    .btn-nav-login:hover { border-color: var(--primary); color: var(--primary); transform: translateY(-2px); }
    .btn-nav-cta {
        padding: 10px 22px; border: none; border-radius: 10px;
        cursor: pointer; font-size: 14px; font-weight: 700;
        transition: var(--transition-smooth); display: inline-flex; align-items: center;
        text-decoration: none; color: white; background: var(--primary);
        box-shadow: 0 4px 15px -3px rgba(37, 99, 235, 0.4);
    }
    .btn-nav-cta:hover { transform: translateY(-2px); box-shadow: 0 8px 20px -3px rgba(37, 99, 235, 0.6); color: white; }
    .btn-nav-dashboard {
        padding: 10px 22px; border: none; border-radius: 10px;
        cursor: pointer; font-size: 14px; font-weight: 700;
        transition: var(--transition-smooth); display: inline-flex; align-items: center; gap: 8px;
        text-decoration: none; color: white; background: var(--primary);
        box-shadow: 0 4px 15px -3px rgba(37, 99, 235, 0.4);
    }
    .btn-nav-dashboard:hover { transform: translateY(-2px); box-shadow: 0 8px 20px -3px rgba(37, 99, 235, 0.6); color: white; }

    .hero-buttons { display: flex; gap: 16px; flex-wrap: wrap; }

    @media(max-width: 992px) {
        .hero { grid-template-columns: 1fr; text-align: center; padding-top: 140px; }
        .hero-buttons { justify-content: center; }
        .compare { grid-template-columns: 1fr; }
        .nav-links { display: none; }
        .nav-auth .btn-nav-login { display: none; }
    }
</style>
@endsection

@section('content')

    <header id="main-header">
        <div class="container">
            <nav>
                <a href="{{ url('/') }}" class="logo">Ubar<span>pay</span></a>
                <div class="nav-links">
                    <a href="#fitur">Fitur Utama</a>
                    <a href="#solusi">Komparasi Solusi</a>
                </div>
                <div style="display: flex; gap: 16px; align-items: center;">
                    <button class="theme-toggle" id="theme-toggle" aria-label="Toggle dark mode">🌙</button>
                    <div class="nav-auth">
                        @auth
                            {{-- Authenticated: show Dashboard button --}}
                            <a href="{{ route('dashboard') }}" class="btn-nav-dashboard" id="nav-dashboard-btn">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/>
                                    <rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>
                                </svg>
                                Dashboard
                            </a>
                        @endauth
                        @guest
                            {{-- Guest: show Login + Start Free --}}
                            <a href="{{ route('login') }}" class="btn-nav-login" id="nav-login-btn">Masuk</a>
                            <a href="{{ route('login') }}" class="btn-nav-cta" id="nav-cta-btn">Mulai Gratis</a>
                        @endguest
                    </div>
                </div>
            </nav>
        </div>
    </header>

    <section class="hero container reveal" id="hero-section">
        <div class="hero-glow"></div>
        <div>
            <h1>Operasikan Apotek Modern <br><span class="text-gradient">Dalam Satu Platform</span></h1>
            <p>Kelola stok obat, transaksi POS, data supplier, laporan bisnis, dan operasional harian apotek secara real-time dari mana saja.</p>
            <div class="hero-buttons">
                @guest
                    <a href="{{ route('login') }}" class="btn btn-primary" id="hero-cta-btn">Mulai Gratis Sekarang</a>
                    <a href="{{ route('login') }}" class="btn btn-secondary" id="hero-demo-btn">Lihat Demo Live</a>
                @endguest
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-primary" id="hero-dashboard-btn">Buka Dashboard</a>
                @endauth
            </div>
        </div>
        
        <div class="dashboard-wrapper">
            <div class="dashboard tilt-card-element" id="parallax-card">
                <h2>Dashboard Apotek</h2>
                <div class="stats">
                    <div class="card">
                        <h3><span class="counter" data-target="2345">0</span></h3>
                        <p>Total Produk Obat</p>
                    </div>
                    <div class="card">
                        <h3>Rp<span class="counter-float" data-target="18.7">0</span>jt</h3>
                        <p>Penjualan Hari Ini</p>
                    </div>
                    <div class="card" style="border-color: rgba(239, 68, 68, 0.3);">
                        <h3 style="color: #ef4444;"><span class="counter" data-target="37">0</span></h3>
                        <p>Hampir Expired</p>
                    </div>
                    <div class="card" style="border-color: rgba(16, 185, 129, 0.3);">
                        <h3 style="color: #10b981;"><span class="counter" data-target="96">0</span>%</h3>
                        <p>Kesehatan Stok</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="fitur" class="section">
        <div class="container">
            <h2 class="section-title reveal">Semua Yang Dibutuhkan Apotek</h2>
            <p class="section-subtitle reveal">Arahkan kursor Anda ke kartu di bawah ini untuk melihat efek 3D.</p>
            
            <div class="grid">
                <div class="tilt-card reveal">
                    <div class="icon">💊</div>
                    <h3>Manajemen Obat</h3>
                    <p>Kelola ribuan produk obat, racikan, hingga pengaturan HNA dan margin harga jual bertingkat.</p>
                </div>
                <div class="tilt-card reveal" style="transition-delay: 0.1s;">
                    <div class="icon">📦</div>
                    <h3>Smart Inventory</h3>
                    <p>Sistem pencatatan realtime stock, histori kartu stok, dan notifikasi limit stok minimum.</p>
                </div>
                <div class="tilt-card reveal" style="transition-delay: 0.2s;">
                    <div class="icon">🛒</div>
                    <h3>POS Kasir</h3>
                    <p>Proses transaksi front-desk super cepat dan sederhana mendukung multi-metode pembayaran.</p>
                </div>
                <div class="tilt-card reveal" style="transition-delay: 0.3s;">
                    <div class="icon">🏭</div>
                    <h3>Manajemen Supplier</h3>
                    <p>Pusat pengelolaan faktur supplier, pembuatan Purchase Order (PO), dan utang dagang.</p>
                </div>
                <div class="tilt-card reveal" style="transition-delay: 0.4s;">
                    <div class="icon">📈</div>
                    <h3>Laporan Analitik</h3>
                    <p>Laporan neraca, laba rugi harian, performa shift kasir, dan analitik pergerakan barang cepat.</p>
                </div>
                <div class="tilt-card reveal" style="transition-delay: 0.5s;">
                    <div class="icon">👥</div>
                    <h3>Multi User & Peran</h3>
                    <p>Apoteker, admin pengadaan, kasir, dan owner dapat berkolaborasi dalam batasan sistem akses.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="solusi" class="section">
        <div class="container">
            <h2 class="section-title reveal">Kenapa Ubarpay?</h2>
            <div class="compare reveal">
                <div class="compare-box tilt-card before">
                    <h2 style="color: var(--text-muted);">Sistem Lama (Sebelum)</h2>
                    <ul>
                        <li>❌ Pencatatan Excel / Buku Manual rentan hilang</li>
                        <li>❌ Buku Kartu Stok yang rumit dicocokan</li>
                        <li>❌ Rekap harian menyita waktu berjam-jam</li>
                        <li>❌ Sulit memantau batch obat Expired</li>
                    </ul>
                </div>
                <div class="compare-box tilt-card after">
                    <h2 style="color: var(--primary);">Era Digital (Sesudah)</h2>
                    <ul>
                        <li>✅ Semua data terpusat dalam Cloud Database</li>
                        <li>✅ Stok bergerak secara Realtime</li>
                        <li>✅ Auto-Laporan Harian (Closing 1 Menit)</li>
                        <li>✅ Early Warning System (EWS) untuk Kadaluarsa</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container reveal">
            <div class="cta">
                <h2>Siap Memodernisasi Apotek Anda?</h2>
                <p>Digitalisasi operasional apotek hari ini. Bebaskan waktu Anda dari rutinitas administratif.</p>
                @guest
                    <a href="{{ route('login') }}" class="btn btn-secondary" style="font-size: 18px; padding: 18px 36px; border-radius: 100px; position: relative; z-index: 1;" id="cta-register-btn">
                        Mulai Gratis Sekarang
                    </a>
                @endguest
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-secondary" style="font-size: 18px; padding: 18px 36px; border-radius: 100px; position: relative; z-index: 1;" id="cta-dashboard-btn">
                        Buka Dashboard
                    </a>
                @endauth
            </div>
        </div>
    </section>

    <footer>
        <div class="container">© 2026 Ubarpay • Aplikasi Management Apotek Modern. Terhubung 24/7.</div>
    </footer>

@endsection

@section('scripts')
<script defer>
    document.addEventListener('DOMContentLoaded', () => {

        // 1. Header Scroll
        const header = document.getElementById('main-header');
        window.addEventListener('scroll', () => {
            if(window.scrollY > 50) header.classList.add('scrolled');
            else header.classList.remove('scrolled');
        });

        // 2. Dark Mode Toggle
        const themeToggle = document.getElementById('theme-toggle');
        const rootHtml = document.documentElement;
        const currentTheme = localStorage.getItem('theme') || 'light';
        rootHtml.setAttribute('data-theme', currentTheme);
        themeToggle.textContent = currentTheme === 'dark' ? '☀️' : '🌙';

        themeToggle.addEventListener('click', () => {
            const isDark = rootHtml.getAttribute('data-theme') === 'dark';
            const newTheme = isDark ? 'light' : 'dark';
            rootHtml.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            themeToggle.textContent = newTheme === 'dark' ? '☀️' : '🌙';
        });

        // 3. Scroll Reveal & Number Counter Trigger
        const revealElements = document.querySelectorAll('.reveal');
        const revealObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                    const counters = entry.target.querySelectorAll('.counter, .counter-float');
                    if(counters.length) animateCounters(counters);
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });
        revealElements.forEach(el => revealObserver.observe(el));

        // Number Counter Animation
        let countersAnimated = false;
        function animateCounters(elements) {
            if(countersAnimated) return;
            countersAnimated = true;
            elements.forEach(el => {
                const target = parseFloat(el.getAttribute('data-target'));
                const duration = 2000;
                const isFloat = el.classList.contains('counter-float');
                let start = null;

                const step = (timestamp) => {
                    if (!start) start = timestamp;
                    const progress = Math.min((timestamp - start) / duration, 1);
                    const easeOut = 1 - Math.pow(1 - progress, 3); // Cubic ease out
                    const current = target * easeOut;

                    el.innerText = isFloat ? current.toFixed(1) : Math.floor(current).toLocaleString('id-ID');
                    if (progress < 1) window.requestAnimationFrame(step);
                    else el.innerText = isFloat ? target.toFixed(1) : target.toLocaleString('id-ID');
                };
                window.requestAnimationFrame(step);
            });
        }

        // 4. THE 3D TILT ENGINE (Applied to Hero, Feature Cards, and Compare Cards)
        if(window.innerWidth > 992) { // Disable on mobile/touch screens
            const tiltCards = document.querySelectorAll('.tilt-card, .tilt-card-element');
            
            tiltCards.forEach(card => {
                card.addEventListener('mousemove', (e) => {
                    const rect = card.getBoundingClientRect();
                    const x = e.clientX - rect.left; 
                    const y = e.clientY - rect.top;  
                    
                    const centerX = rect.width / 2;
                    const centerY = rect.height / 2;
                    
                    // Calculate rotation amounts (change the '15' to adjust intensity)
                    const rotateX = ((y - centerY) / centerY) * -15; 
                    const rotateY = ((x - centerX) / centerX) * 15;
                    
                    // Remove transition during movement for snappy tracking
                    card.style.transition = 'none'; 
                    card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale3d(1.02, 1.02, 1.02)`;
                });

                card.addEventListener('mouseleave', () => {
                    // Restore transition for smooth snap-back
                    card.style.transition = 'transform 0.5s cubic-bezier(0.25, 1, 0.5, 1)';
                    card.style.transform = `perspective(1000px) rotateX(0deg) rotateY(0deg) scale3d(1, 1, 1)`;
                });
            });
        }
    });
</script>
@endsection
