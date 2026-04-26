<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartSarpras — Sistem Cerdas Sarana & Prasarana Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root { --navy: #1a2b5e; --cream: #f5f0e8; }
        body { font-family: 'Segoe UI', sans-serif; background: var(--cream); margin: 0; }

        /* NAVBAR */
        .navbar-smart {
            background: white;
            border-bottom: 1px solid #e0dbd0;
            padding: 14px 40px;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 100;
        }
        .navbar-brand-wrap { display: flex; align-items: center; gap: 12px; text-decoration: none; }
        .navbar-logo {
            width: 42px; height: 42px; background: var(--navy); border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-weight: 900; font-size: 20px; color: white;
        }
        .navbar-brand-text { font-size: 14px; font-weight: 800; color: var(--navy); line-height: 1.2; }
        .navbar-brand-sub  { font-size: 10px; color: #9ca3af; font-weight: 400; }
        .navbar-links { display: flex; align-items: center; gap: 8px; }
        .nav-link-plain {
            padding: 9px 18px; font-size: 14px; font-weight: 500;
            color: #374151; text-decoration: none; border-radius: 8px;
            transition: background 0.15s;
        }
        .nav-link-plain:hover { background: #f3f4f6; color: var(--navy); }
        .btn-login {
            padding: 9px 22px; font-size: 14px; font-weight: 600;
            color: var(--navy); background: transparent;
            border: 1.5px solid var(--navy); border-radius: 8px;
            text-decoration: none; transition: all 0.15s;
        }
        .btn-login:hover { background: var(--navy); color: white; }
        .btn-daftar {
            padding: 9px 22px; font-size: 14px; font-weight: 600;
            color: white; background: var(--navy);
            border: 1.5px solid var(--navy); border-radius: 8px;
            text-decoration: none; transition: all 0.15s;
        }
        .btn-daftar:hover { background: #111d42; color: white; }

        /* HERO */
        .hero {
            background: var(--cream);
            min-height: calc(100vh - 72px);
            display: flex; align-items: center;
            padding: 60px 40px;
        }
        .hero-left { max-width: 560px; }
        .hero-title { font-size: 42px; font-weight: 800; color: var(--navy); line-height: 1.2; margin-bottom: 20px; }
        .hero-desc { font-size: 16px; color: #4b5563; line-height: 1.7; margin-bottom: 36px; }
        .hero-buttons { display: flex; gap: 12px; flex-wrap: wrap; }
        .hero-btn-primary {
            padding: 13px 28px; font-size: 15px; font-weight: 600;
            background: var(--navy); color: white; border-radius: 10px;
            text-decoration: none; border: 2px solid var(--navy);
            display: inline-flex; align-items: center; gap: 8px;
            transition: all 0.15s;
        }
        .hero-btn-primary:hover { background: #111d42; color: white; }
        .hero-btn-secondary {
            padding: 13px 28px; font-size: 15px; font-weight: 600;
            background: transparent; color: var(--navy);
            border: 2px solid var(--navy); border-radius: 10px;
            text-decoration: none; display: inline-flex; align-items: center; gap: 8px;
            transition: all 0.15s;
        }
        .hero-btn-secondary:hover { background: var(--navy); color: white; }
        .hero-right { flex: 1; display: flex; justify-content: center; align-items: center; }
        .hero-illustration {
            width: 320px; height: 320px; background: #cdd8f5;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
        }
        .hero-illustration i { font-size: 140px; color: var(--navy); }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar-smart">
    <a href="{{ route('home') }}" class="navbar-brand-wrap">
        <div class="navbar-logo">S</div>
        <div>
            <div class="navbar-brand-text">SmartSarpras Sistem Cerdas</div>
            <div class="navbar-brand-sub">SARANA & PRASARANA SEKOLAH</div>
        </div>
    </a>
    <div class="navbar-links">
        <a href="{{ route('home') }}" class="nav-link-plain">Beranda</a>
        <a href="{{ route('tentang') }}" class="nav-link-plain">Tentang</a>
        @auth
            @if(Auth::user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}" class="btn-daftar">Dashboard Admin</a>
            @else
                <a href="{{ route('siswa.dashboard') }}" class="btn-daftar">Dashboard</a>
            @endif
        @else
            <a href="{{ route('login') }}" class="btn-login">Login</a>
            <a href="{{ route('register') }}" class="btn-daftar">Daftar</a>
        @endauth
    </div>
</nav>

<!-- HERO -->
<section class="hero">
    <div class="container-fluid px-0">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-5">
            <div class="hero-left">
                <h1 class="hero-title">Selamat Datang di Sistem Layanan Pengaduan Sarana dan Prasarana</h1>
                <p class="hero-desc">Laporkan Sarana dan Prasarana Sekolah Secara Mudah untuk Mendukung Lingkungan Belajar yang Lebih Baik</p>
                <div class="hero-buttons">
                    <a href="{{ route('home') }}" class="hero-btn-secondary">
                        <i class="bi bi-house"></i> Beranda
                    </a>
                    <a href="{{ route('tentang') }}" class="hero-btn-secondary">
                        <i class="bi bi-info-circle"></i> Tentang
                    </a>
                </div>
            </div>
            <div class="hero-right">
                <div class="hero-illustration">
                    <i class="bi bi-building"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
