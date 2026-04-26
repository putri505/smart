<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SmartSarpras - Sistem Cerdas')</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #1e3a5f;
            --primary-dark: #152c47;
            --primary-light: #2d5a9e;
            --accent: #3b6fd4;
            --accent-hover: #2d5ab8;
            --bg-cream: #fdf8ee;
            --bg-card: #ffffff;
            --sidebar-bg: #f0f0f0;
            --sidebar-active: #e2e8f0;
            --text-dark: #1a2332;
            --text-muted: #6b7280;
            --border: #e5e7eb;
            --success: #16a34a;
            --success-bg: #dcfce7;
            --danger: #dc2626;
            --danger-bg: #fee2e2;
            --warning: #d97706;
            --warning-bg: #fef3c7;
            --sidebar-width: 240px;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-cream);
            color: var(--text-dark);
            margin: 0;
        }

        /* ---- NAVBAR (public) ---- */
        .navbar-brand-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }
        .navbar-brand-logo img {
            height: 48px;
            width: auto;
        }
        .brand-text .brand-title {
            font-weight: 800;
            font-size: 1rem;
            color: var(--primary);
            line-height: 1.1;
            letter-spacing: -.3px;
        }
        .brand-text .brand-sub {
            font-size: 0.65rem;
            font-weight: 600;
            color: var(--primary);
            letter-spacing: 1.5px;
        }

        /* ---- SIDEBAR ---- */
        .app-wrapper {
            display: flex;
            min-height: 100vh;
        }
        .sidebar {
            width: var(--sidebar-width);
            background: var(--sidebar-bg);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            z-index: 100;
            border-right: 1px solid var(--border);
        }
        .sidebar-logo {
            padding: 16px 14px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .sidebar-logo img { height: 42px; }
        .sidebar-nav { flex: 1; padding: 12px 8px; overflow-y: auto; }
        .sidebar-nav .nav-item { margin-bottom: 2px; }
        .sidebar-nav .nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 8px;
            color: var(--text-dark);
            font-size: .875rem;
            font-weight: 500;
            text-decoration: none;
            transition: background .15s, color .15s;
        }
        .sidebar-nav .nav-link:hover { background: #dde3eb; }
        .sidebar-nav .nav-link.active {
            background: var(--primary);
            color: #fff;
        }
        .sidebar-nav .nav-link i { font-size: 1.1rem; width: 20px; text-align: center; }
        .sidebar-footer {
            padding: 10px 8px;
            border-top: 1px solid var(--border);
        }
        .sidebar-footer .nav-link {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 12px; border-radius: 8px;
            color: var(--text-dark); font-size: .875rem; font-weight: 500;
            text-decoration: none; cursor: pointer; border: none; background: none; width: 100%;
        }
        .sidebar-footer .nav-link:hover { background: #dde3eb; }

        /* ---- MAIN CONTENT ---- */
        .main-content {
            margin-left: var(--sidebar-width);
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        .content-header {
            background: var(--bg-cream);
            padding: 20px 28px 16px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
        }
        .content-header h1 { font-size: 1.6rem; font-weight: 800; margin: 0; }
        .content-header .subtitle { font-size: .875rem; color: var(--text-muted); margin: 2px 0 0; }
        .content-body { padding: 24px 28px; flex: 1; }

        /* ---- STAT CARDS ---- */
        .stat-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 16px 20px;
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .stat-card .stat-number { font-size: 2rem; font-weight: 800; line-height: 1; }
        .stat-card .stat-label { font-size: .8rem; color: var(--text-muted); font-weight: 500; margin-top: 2px; }
        .stat-card .stat-icon { font-size: 1.6rem; opacity: .6; }

        /* ---- BADGES ---- */
        .badge-status {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: .78rem;
            font-weight: 600;
            white-space: nowrap;
            display: inline-block;
        }
        .badge-proses { background: var(--warning-bg); color: var(--warning); }
        .badge-selesai { background: var(--success-bg); color: var(--success); }
        .badge-ditolak { background: var(--danger-bg); color: var(--danger); }

        /* ---- TABLES ---- */
        .table-custom { width: 100%; border-collapse: collapse; }
        .table-custom th {
            font-size: .78rem; font-weight: 700; color: var(--text-muted);
            text-transform: uppercase; letter-spacing: .5px;
            border-bottom: 2px solid var(--border); padding: 10px 14px;
        }
        .table-custom td { padding: 12px 14px; border-bottom: 1px solid var(--border); font-size: .875rem; vertical-align: middle; }
        .table-custom tr:last-child td { border-bottom: none; }
        .table-custom tr:hover td { background: #f9fafb; }

        /* ---- CARD ---- */
        .card-custom {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
        }
        .card-custom-header {
            padding: 16px 20px;
            border-bottom: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between;
            background: var(--bg-cream);
        }
        .card-custom-header h5 { font-weight: 700; margin: 0; font-size: 1rem; }
        .card-custom-body { padding: 20px; }

        /* ---- FORMS ---- */
        .form-label-custom { font-weight: 600; font-size: .875rem; margin-bottom: 6px; }
        .form-control-custom {
            border: 1.5px solid var(--border);
            border-radius: 8px;
            padding: 10px 14px;
            font-size: .875rem;
            font-family: 'Plus Jakarta Sans', sans-serif;
            transition: border-color .15s;
            width: 100%;
            background: #fafafa;
        }
        .form-control-custom:focus {
            outline: none;
            border-color: var(--accent);
            background: #fff;
            box-shadow: 0 0 0 3px rgba(59,111,212,.1);
        }
        select.form-control-custom { cursor: pointer; }

        /* ---- BUTTONS ---- */
        .btn-primary-custom {
            background: var(--accent);
            color: #fff; border: none;
            padding: 10px 22px; border-radius: 8px;
            font-weight: 600; font-size: .875rem;
            cursor: pointer; transition: background .15s;
            text-decoration: none; display: inline-flex; align-items: center; gap: 6px;
        }
        .btn-primary-custom:hover { background: var(--accent-hover); color: #fff; }
        .btn-outline-custom {
            background: transparent;
            color: var(--primary); border: 1.5px solid var(--primary);
            padding: 9px 20px; border-radius: 8px;
            font-weight: 600; font-size: .875rem;
            cursor: pointer; transition: all .15s;
            text-decoration: none; display: inline-flex; align-items: center; gap: 6px;
        }
        .btn-outline-custom:hover { background: var(--primary); color: #fff; }
        .btn-danger-custom {
            background: var(--danger); color: #fff; border: none;
            padding: 9px 18px; border-radius: 8px;
            font-weight: 600; font-size: .875rem;
            cursor: pointer; transition: background .15s;
        }
        .btn-danger-custom:hover { background: #b91c1c; color: #fff; }

        /* ---- FILTER TABS ---- */
        .filter-tabs { display: flex; gap: 6px; flex-wrap: wrap; }
        .filter-tab {
            padding: 7px 16px; border-radius: 20px;
            font-size: .8rem; font-weight: 600;
            border: 1.5px solid var(--border);
            background: var(--bg-card); color: var(--text-muted);
            cursor: pointer; text-decoration: none; transition: all .15s;
        }
        .filter-tab:hover, .filter-tab.active {
            background: var(--primary); color: #fff; border-color: var(--primary);
        }

        /* ---- ALERTS ---- */
        .alert-custom {
            padding: 12px 16px; border-radius: 8px;
            font-size: .875rem; font-weight: 500; margin-bottom: 16px;
            display: flex; align-items: center; gap: 8px;
        }
        .alert-success { background: var(--success-bg); color: var(--success); border: 1px solid #86efac; }
        .alert-danger  { background: var(--danger-bg);  color: var(--danger);  border: 1px solid #fca5a5; }

        /* ---- NOTIFICATION ITEMS ---- */
        .notif-item {
            display: flex; align-items: flex-start; gap: 14px;
            padding: 14px 0; border-bottom: 1px solid var(--border);
        }
        .notif-item:last-child { border-bottom: none; }
        .notif-icon { font-size: 1.5rem; min-width: 36px; text-align: center; }
        .notif-title { font-weight: 700; font-size: .9rem; }
        .notif-pesan { font-size: .825rem; color: var(--text-muted); margin-top: 2px; }
        .notif-time  { font-size: .75rem; color: var(--text-muted); margin-top: 4px; }

        /* ---- SEARCH ---- */
        .search-box {
            display: flex; align-items: center;
            border: 1.5px solid var(--border);
            border-radius: 8px; padding: 0 12px;
            background: var(--bg-card); gap: 8px;
        }
        .search-box input {
            border: none; outline: none;
            padding: 9px 0; font-size: .875rem; width: 100%;
            background: transparent; font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .search-box i { color: var(--text-muted); }

        /* ---- MODAL ---- */
        .modal-overlay {
            position: fixed; inset: 0;
            background: rgba(0,0,0,.4); z-index: 1000;
            display: flex; align-items: center; justify-content: center;
        }
        .modal-box {
            background: #fff; border-radius: 14px;
            padding: 32px 28px; max-width: 400px; width: 90%;
            text-align: center; box-shadow: 0 20px 40px rgba(0,0,0,.15);
        }
        .modal-box h5 { font-weight: 700; margin-bottom: 8px; }
        .modal-box p { color: var(--text-muted); font-size: .9rem; margin-bottom: 24px; }

        /* ---- RESPONSIVE ---- */
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); transition: transform .3s; }
            .sidebar.open { transform: translateX(0); }
            .main-content { margin-left: 0; }
        }

        /* ---- SCROLLBAR ---- */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #c1c1c1; border-radius: 3px; }
    </style>

    @stack('styles')
</head>
<body>
@yield('content')

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
