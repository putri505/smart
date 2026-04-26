<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — SmartSarpras</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root { --navy: #1a2b5e; --cream: #f5f0e8; }
        body { font-family: 'Segoe UI', sans-serif; background: var(--navy); min-height: 100vh; display: flex; flex-direction: column; }
        .top-bar { background: rgba(255,255,255,0.05); border-bottom: 1px solid rgba(255,255,255,0.1); padding: 14px 40px; display: flex; align-items: center; }
        .brand-wrap { display: flex; align-items: center; gap: 12px; text-decoration: none; }
        .brand-icon { width: 40px; height: 40px; background: white; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-weight: 900; font-size: 18px; color: var(--navy); }
        .brand-text { font-size: 13px; font-weight: 800; color: white; }
        .brand-sub { font-size: 10px; color: rgba(255,255,255,0.5); }
        .main-area { flex: 1; display: flex; align-items: center; justify-content: center; padding: 40px 20px; }
        .auth-card { background: rgba(255,255,255,0.07); border: 1px solid rgba(255,255,255,0.12); backdrop-filter: blur(10px); border-radius: 20px; padding: 40px 44px; width: 100%; max-width: 480px; }
        .auth-title { font-size: 22px; font-weight: 800; color: white; text-align: center; margin-bottom: 6px; }
        .auth-badge { text-align: center; margin-bottom: 10px; }
        .auth-badge span { background: rgba(255,255,255,0.1); color: rgba(255,255,255,0.7); font-size: 11px; padding: 4px 12px; border-radius: 20px; }
        .auth-divider { border: none; border-top: 1px solid rgba(255,255,255,0.15); margin: 16px 0 24px; }
        .input-wrap { background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.15); border-radius: 12px; display: flex; align-items: center; gap: 10px; padding: 13px 16px; margin-bottom: 14px; }
        .input-wrap i { font-size: 18px; color: rgba(255,255,255,0.6); flex-shrink: 0; }
        .input-wrap input { border: none; outline: none; flex: 1; font-size: 15px; color: white; background: transparent; }
        .input-wrap input::placeholder { color: rgba(255,255,255,0.4); }
        .btn-submit { width: 100%; background: white; color: var(--navy); border: none; border-radius: 12px; padding: 14px; font-size: 16px; font-weight: 700; cursor: pointer; margin-top: 8px; transition: background 0.15s; }
        .btn-submit:hover { background: #e8e8e8; }
        .error-text { color: #fca5a5; font-size: 12px; margin-top: -8px; margin-bottom: 10px; padding-left: 4px; }
        .auth-footer { text-align: center; margin-top: 16px; font-size: 14px; color: rgba(255,255,255,0.5); }
        .auth-footer a { color: white; font-weight: 600; text-decoration: none; }
        .alert-err { background: rgba(220,38,38,0.2); color: #fca5a5; border: 1px solid rgba(220,38,38,0.3); border-radius: 10px; padding: 10px 14px; font-size: 13px; margin-bottom: 16px; }
    </style>
</head>
<body>
<div class="top-bar">
    <a href="{{ route('home') }}" class="brand-wrap">
        <div class="brand-icon">S</div>
        <div>
            <div class="brand-text">SmartSarpras Sistem Cerdas</div>
            <div class="brand-sub">SARANA & PRASARANA SEKOLAH</div>
        </div>
    </a>
</div>
<div class="main-area">
    <div class="auth-card">
        <div class="auth-badge"><span><i class="bi bi-shield-lock me-1"></i>Administrator</span></div>
        <div class="auth-title">LOGIN ADMIN</div>
        <hr class="auth-divider">

        @if($errors->any())
            <div class="alert-err">
                <i class="bi bi-exclamation-circle me-1"></i>
                @foreach($errors->all() as $err) {{ $err }}<br> @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.post') }}">
            @csrf
            <div class="input-wrap">
                <i class="bi bi-envelope"></i>
                <input type="email" name="email" placeholder="Email Admin" value="{{ old('email') }}" required>
            </div>
            @error('email')<div class="error-text">{{ $message }}</div>@enderror

            <div class="input-wrap">
                <i class="bi bi-lock"></i>
                <input type="password" name="password" placeholder="Password" required>
            </div>
            @error('password')<div class="error-text">{{ $message }}</div>@enderror

            <button type="submit" class="btn-submit">Login</button>
        </form>

        <div class="auth-footer">
            Login sebagai siswa? <a href="{{ route('login') }}">Login Siswa</a>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
