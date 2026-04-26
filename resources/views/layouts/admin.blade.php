<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') — SmartSarpras Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --navy: #1a2b5e;
            --navy-dark: #111d42;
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
            background: white; border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-weight: 900; font-size: 18px; color: var(--navy);
        }
        .brand-text { color: white; font-size: 13px; font-weight: 700; line-height: 1.3; }
        .brand-sub { color: rgba(255,255,255,0.45); font-size: 10px; }
        .nav-section { padding: 10px 0; flex: 1; }
        .nav-item-link {
            display: flex; align-items: center; gap: 12px;
            padding: 11px 18px; color: rgba(255,255,255,0.65);
            text-decoration: none; font-size: 14px; font-weight: 500;
            transition: all 0.15s;
        }
        .nav-item-link:hover { background: rgba(255,255,255,0.07); color: white; }
        .nav-item-link.active {
            background: rgba(255,255,255,0.12); color: white;
            border-left: 3px solid white;
        }
        .nav-item-link i { font-size: 16px; width: 20px; }
        .sidebar-footer { border-top: 1px solid rgba(255,255,255,0.08); padding: 6px 0; }
        .main-wrap { margin-left: var(--sidebar-w); flex: 1; min-height: 100vh; }
        .topbar {
            background: white; border-bottom: 1px solid #e0dbd0;
            padding: 14px 28px;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 100;
        }
        .topbar-title { font-size: 20px; font-weight: 700; color: var(--navy); }
        .page-content { padding: 28px; }
        .stat-card {
            background: white; border: 1px solid #e0dbd0; border-radius: 14px;
            padding: 20px 22px; display: flex; align-items: center; gap: 16px;
        }
        .stat-icon {
            width: 52px; height: 52px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center; font-size: 22px;
        }
        .stat-icon.blue   { background: #dbeafe; color: #2563eb; }
        .stat-icon.yellow { background: #fef9c3; color: #ca8a04; }
        .stat-icon.green  { background: #dcfce7; color: #16a34a; }
        .stat-icon.red    { background: #fee2e2; color: #dc2626; }
        .stat-icon.purple { background: #f3e8ff; color: #7c3aed; }
        .stat-num  { font-size: 28px; font-weight: 800; color: var(--navy); line-height: 1; }
        .stat-label{ font-size: 12px; color: #6b7280; margin-top: 3px; }
        .card-box {
            background: white; border: 1px solid #e0dbd0;
            border-radius: 14px; overflow: hidden;
        }
        .card-box-header {
            padding: 16px 22px; border-bottom: 1px solid #f0ebe0;
            display: flex; align-items: center; justify-content: space-between;
        }
        .card-box-title { font-size: 15px; font-weight: 700; color: var(--navy); }
        .badge-proses  { background: #fef9c3; color: #92400e; font-size: 11px; padding: 4px 10px; border-radius: 20px; font-weight: 600; }
        .badge-selesai { background: #dcfce7; color: #15803d; font-size: 11px; padding: 4px 10px; border-radius: 20px; font-weight: 600; }
        .badge-ditolak { background: #fee2e2; color: #b91c1c; font-size: 11px; padding: 4px 10px; border-radius: 20px; font-weight: 600; }
        .filter-tabs { display: flex; gap: 6px; flex-wrap: wrap; }
        .filter-tab {
            padding: 6px 16px; border-radius: 20px; font-size: 13px; font-weight: 500;
            background: var(--cream-dark); color: #4b5563; border: 1px solid #d6d0c4;
            cursor: pointer; text-decoration: none; transition: all 0.15s;
        }
        .filter-tab:hover, .filter-tab.active { background: var(--navy); color: white; border-color: var(--navy); }
        .form-control, .form-select {
            border: 1px solid #d6d0c4; border-radius: 10px;
            padding: 10px 14px; font-size: 14px; background: white;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--navy);
            box-shadow: 0 0 0 3px rgba(26,43,94,0.1);
        }
        .btn-navy {
            background: var(--navy); color: white; border: none;
            border-radius: 10px; padding: 10px 20px; font-weight: 600; font-size: 14px;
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
        .logout-modal-backdrop {
            display: none; position: fixed; inset: 0;
            background: rgba(0,0,0,0.4); z-index: 9999;
            align-items: center; justify-content: center;
        }
        .logout-modal-backdrop.show { display: flex; }
        .logout-modal {
            background: white; border-radius: 18px; padding: 36px 32px; text-align: center;
            max-width: 380px; width: 90%; box-shadow: 0 20px 60px rgba(0,0,0,0.2);
        }
        .logout-modal h5 { font-weight: 700; color: var(--navy); margin-bottom: 8px; }
        .logout-modal p { color: #6b7280; font-size: 14px; margin-bottom: 28px; }
        .logout-modal .btn-ya {
            background: var(--navy); color: white; border: none;
            padding: 11px 32px; border-radius: 10px; font-weight: 600;
            cursor: pointer; width: 100%; margin-bottom: 10px;
        }
        .logout-modal .btn-tidak {
            background: white; color: var(--navy);
            border: 1.5px solid var(--navy);
            padding: 10px 32px; border-radius: 10px; font-weight: 600; cursor: pointer; width: 100%;
        }
    </style>
    @stack('styles')
</head>
<body>

<div class="sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon">S</div>
        <div>
            <div class="brand-text">SmartSarpras</div>
            <div class="brand-sub">Admin Panel</div>
        </div>
    </div>
    <div class="nav-section">
        <a href="{{ route('admin.dashboard') }}"
           class="nav-item-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2"></i> Dashboard Admin
        </a>
        <a href="{{ route('admin.laporan-siswa') }}"
           class="nav-item-link {{ request()->routeIs('admin.laporan-siswa') ? 'active' : '' }}">
            <i class="bi bi-clipboard-data"></i> Laporan Siswa
        </a>
        <a href="{{ route('admin.kelola-laporan') }}"
           class="nav-item-link {{ request()->routeIs('admin.kelola-laporan*') ? 'active' : '' }}">
            <i class="bi bi-check2-square"></i> Kelola Laporan
        </a>
        <a href="{{ route('admin.notifikasi') }}"
           class="nav-item-link {{ request()->routeIs('admin.notifikasi') ? 'active' : '' }}">
            <i class="bi bi-bell"></i> Notifikasi
        </a>
    </div>
    <div class="sidebar-footer">
        <a href="#" class="nav-item-link" onclick="document.getElementById('logoutModal').classList.add('show')">
            <i class="bi bi-box-arrow-left"></i> Keluar
        </a>
    </div>
</div>

<div class="main-wrap">
    <div class="topbar">
        <div class="topbar-title">@yield('page-title', 'Dashboard')</div>
        <div style="font-size:13px;color:#6b7280;">
            <i class="bi bi-person-circle me-1"></i> Admin
        </div>
    </div>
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

<div class="logout-modal-backdrop" id="logoutModal">
    <div class="logout-modal">
        <h5>Logout Admin</h5>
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
