<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — SmartSarpras</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --navy: #1a2b5e;
            --navy-dark: #111d42;
            --blue: #2e4db0;
            --cream: #f5f0e8;
            --cream-dark: #ede8dc;
            --sidebar-w: 240px;
        }
        * { box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', sans-serif;
            background: var(--cream);
            min-height: 100vh;
            display: flex;
        }

        /* SIDEBAR */
        .sidebar {
            width: var(--sidebar-w);
            background: var(--navy);
            min-height: 100vh;
            position: fixed;
            top: 0; left: 0;
            display: flex;
            flex-direction: column;
            z-index: 200;
        }
        .sidebar-brand {
            display: flex; align-items: center; gap: 10px;
            padding: 20px 18px 16px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }
        .brand-icon {
            width: 36px; height: 36px;
            background: white;
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-weight: 900; font-size: 18px; color: var(--navy);
        }
        .brand-text { color: white; font-size: 13px; font-weight: 700; line-height: 1.3; }
        .brand-sub { color: rgba(255,255,255,0.45); font-size: 10px; font-weight: 400; }

        .nav-section { padding: 10px 0; flex: 1; }
        .nav-item-link {
            display: flex; align-items: center; gap: 12px;
            padding: 11px 18px;
            color: rgba(255,255,255,0.65);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.15s;
            border-radius: 0;
        }
        .nav-item-link:hover {
            background: rgba(255,255,255,0.07);
            color: white;
        }
        .nav-item-link.active {
            background: rgba(255,255,255,0.12);
            color: white;
            border-left: 3px solid white;
        }
        .nav-item-link i { font-size: 16px; width: 20px; }
        .nav-badge {
            margin-left: auto;
            background: #e74c3c;
            color: white;
            font-size: 10px;
            padding: 2px 6px;
            border-radius: 10px;
            font-weight: 600;
        }
        .sidebar-footer {
            border-top: 1px solid rgba(255,255,255,0.08);
            padding: 6px 0;
        }

        /* MAIN */
        .main-wrap {
            margin-left: var(--sidebar-w);
            flex: 1;
            min-height: 100vh;
        }
        .topbar {
            background: white;
            border-bottom: 1px solid #e0dbd0;
            padding: 14px 28px;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 100;
        }
        .topbar-title { font-size: 20px; font-weight: 700; color: var(--navy); }
        .topbar-right { display: flex; align-items: center; gap: 12px; }
        .page-content { padding: 28px; }

        /* STATS CARDS */
        .stat-card {
            background: white;
            border: 1px solid #e0dbd0;
            border-radius: 14px;
            padding: 20px 22px;
            display: flex; align-items: center; gap: 16px;
        }
        .stat-icon {
            width: 52px; height: 52px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px;
        }
        .stat-icon.blue   { background: #dbeafe; color: #2563eb; }
        .stat-icon.yellow { background: #fef9c3; color: #ca8a04; }
        .stat-icon.green  { background: #dcfce7; color: #16a34a; }
        .stat-icon.red    { background: #fee2e2; color: #dc2626; }
        .stat-num  { font-size: 28px; font-weight: 800; color: var(--navy); line-height: 1; }
        .stat-label{ font-size: 12px; color: #6b7280; margin-top: 3px; }

        /* TABLE */
        .card-box {
            background: white;
            border: 1px solid #e0dbd0;
            border-radius: 14px;
            overflow: hidden;
        }
        .card-box-header {
            padding: 16px 22px;
            border-bottom: 1px solid #f0ebe0;
            display: flex; align-items: center; justify-content: space-between;
        }
        .card-box-title { font-size: 15px; font-weight: 700; color: var(--navy); }

        /* BADGES STATUS */
        .badge-proses  { background: #fef9c3; color: #92400e; font-size: 11px; padding: 4px 10px; border-radius: 20px; font-weight: 600; }
        .badge-selesai { background: #dcfce7; color: #15803d; font-size: 11px; padding: 4px 10px; border-radius: 20px; font-weight: 600; }
        .badge-ditolak { background: #fee2e2; color: #b91c1c; font-size: 11px; padding: 4px 10px; border-radius: 20px; font-weight: 600; }

        /* FILTER TABS */
        .filter-tabs { display: flex; gap: 6px; flex-wrap: wrap; }
        .filter-tab {
            padding: 6px 16px; border-radius: 20px;
            font-size: 13px; font-weight: 500;
            background: var(--cream-dark); color: #4b5563;
            border: 1px solid #d6d0c4;
            cursor: pointer; text-decoration: none;
            transition: all 0.15s;
        }
        .filter-tab:hover, .filter-tab.active {
            background: var(--navy); color: white; border-color: var(--navy);
        }

        /* FORMS */
        .form-control, .form-select {
            border: 1px solid #d6d0c4;
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 14px;
            background: white;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--navy);
            box-shadow: 0 0 0 3px rgba(26,43,94,0.1);
        }
        .btn-navy {
            background: var(--navy); color: white;
            border: none; border-radius: 10px;
            padding: 10px 20px; font-weight: 600; font-size: 14px;
            cursor: pointer; transition: background 0.15s;
        }
        .btn-navy:hover { background: var(--navy-dark); color: white; }
        .btn-outline-navy {
            background: transparent; color: var(--navy);
            border: 1.5px solid var(--navy); border-radius: 10px;
            padding: 9px 20px; font-weight: 600; font-size: 14px;
            cursor: pointer; transition: all 0.15s;
        }
        .btn-outline-navy:hover { background: var(--navy); color: white; }

        /* ALERT */
        .alert-success-custom {
            background: #dcfce7; color: #15803d;
            border: 1px solid #bbf7d0; border-radius: 10px;
            padding: 12px 16px; font-size: 14px; font-weight: 500;
        }
        .alert-error-custom {
            background: #fee2e2; color: #b91c1c;
            border: 1px solid #fecaca; border-radius: 10px;
            padding: 12px 16px; font-size: 14px; font-weight: 500;
        }

        /* LOGOUT MODAL */
        .logout-modal-backdrop {
            display: none; position: fixed; inset: 0;
            background: rgba(0,0,0,0.4); z-index: 9999;
            align-items: center; justify-content: center;
        }
        .logout-modal-backdrop.show { display: flex; }
        .logout-modal {
            background: white; border-radius: 18px;
            padding: 36px 32px; text-align: center;
            max-width: 380px; width: 90%;
            box-shadow: 0 20px 60px rgba(0,0,0,0.2);
        }
        .logout-modal h5 { font-weight: 700; color: var(--navy); margin-bottom: 8px; }
        .logout-modal p { color: #6b7280; font-size: 14px; margin-bottom: 28px; }
        .logout-modal .btn-ya {
            background: var(--navy); color: white; border: none;
            padding: 11px 32px; border-radius: 10px; font-weight: 600; cursor: pointer; width: 100%; margin-bottom: 10px;
        }
        .logout-modal .btn-tidak {
            background: white; color: var(--navy);
            border: 1.5px solid var(--navy);
            padding: 10px 32px; border-radius: 10px; font-weight: 600; cursor: pointer; width: 100%;
        }

        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); transition: transform 0.25s; }
            .sidebar.open { transform: translateX(0); }
            .main-wrap { margin-left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon">S</div>
        <div>
            <div class="brand-text">SmartSarpras</div>
            <div class="brand-sub">Sarana & Prasarana</div>
        </div>
    </div>

    <div class="nav-section">
        <a href="{{ route('siswa.dashboard') }}"
           class="nav-item-link {{ request()->routeIs('siswa.dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2"></i> Dashboard
        </a>
        <a href="{{ route('siswa.laporan') }}"
           class="nav-item-link {{ request()->routeIs('siswa.laporan*') ? 'active' : '' }}">
            <i class="bi bi-clipboard-data"></i> Laporan Saya
        </a>
        <a href="{{ route('siswa.laporan.tambah') }}"
           class="nav-item-link {{ request()->routeIs('siswa.laporan.tambah') ? 'active' : '' }}">
            <i class="bi bi-plus-circle"></i> Tambah Laporan
        </a>
        <a href="{{ route('siswa.notifikasi') }}"
           class="nav-item-link {{ request()->routeIs('siswa.notifikasi') ? 'active' : '' }}">
            <i class="bi bi-bell"></i> Notifikasi
            @if(($unreadCount ?? 0) > 0)
                <span class="nav-badge">{{ $unreadCount }}</span>
            @endif
        </a>
        <a href="{{ route('siswa.akun') }}"
           class="nav-item-link {{ request()->routeIs('siswa.akun') ? 'active' : '' }}">
            <i class="bi bi-person-circle"></i> Kelola Akun
        </a>
    </div>

    <div class="sidebar-footer">
        <a href="#" class="nav-item-link" onclick="document.getElementById('logoutModal').classList.add('show')">
            <i class="bi bi-box-arrow-left"></i> Logout
        </a>
    </div>
</div>

<!-- MAIN -->
<div class="main-wrap">
    <!-- TOPBAR -->
    <div class="topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm d-md-none" onclick="document.getElementById('sidebar').classList.toggle('open')">
                <i class="bi bi-list fs-5"></i>
            </button>
            <div class="topbar-title">@yield('page-title', 'Dashboard')</div>
        </div>
        <div class="topbar-right">
            @if(isset($unreadCount) && $unreadCount > 0)
                <a href="{{ route('siswa.notifikasi') }}" class="position-relative text-decoration-none" style="color:#4b5563;">
                    <i class="bi bi-bell fs-5"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:9px;">{{ $unreadCount }}</span>
                </a>
            @endif
            <div class="d-flex align-items-center gap-2">
                @if(Auth::user()->foto)
                    <img src="{{ Storage::url(Auth::user()->foto) }}" class="rounded-circle" width="34" height="34" style="object-fit:cover;">
                @else
                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                         style="width:34px;height:34px;background:var(--navy);color:white;font-size:14px;font-weight:700;">
                        {{ strtoupper(substr(Auth::user()->username, 0, 1)) }}
                    </div>
                @endif
                <span style="font-size:13px;font-weight:600;color:var(--navy);">{{ Auth::user()->username }}</span>
            </div>
        </div>
    </div>

    <!-- PAGE CONTENT -->
    <div class="page-content">
        @if(session('success'))
            <div class="alert-success-custom mb-4"><i class="bi bi-check-circle me-2"></i>{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert-error-custom mb-4"><i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}</div>
        @endif
        @yield('content')
    </div>
</div>

<!-- LOGOUT MODAL -->
<div class="logout-modal-backdrop" id="logoutModal">
    <div class="logout-modal">
        <h5>Logout Siswa</h5>
        <p>Apakah anda yakin ingin keluar?</p>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-ya">Ya</button>
        </form>
        <button class="btn-tidak" onclick="document.getElementById('logoutModal').classList.remove('show')">
            Tidak &nbsp; <i class="bi bi-x"></i>
        </button>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
