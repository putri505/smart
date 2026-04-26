<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Siswa — SmartSarpras</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root { --navy: #1a2b5e; --cream: #f5f0e8; }
        body { font-family: 'Segoe UI', sans-serif; background: var(--cream); min-height: 100vh; display: flex; flex-direction: column; }
        .top-bar {
            background: white; border-bottom: 1px solid #e0dbd0;
            padding: 14px 40px;
            display: flex; align-items: center; justify-content: space-between;
        }
        .brand-wrap { display: flex; align-items: center; gap: 12px; text-decoration: none; }
        .brand-icon { width: 40px; height: 40px; background: var(--navy); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-weight: 900; font-size: 18px; color: white; }
        .brand-text { font-size: 13px; font-weight: 800; color: var(--navy); }
        .brand-sub  { font-size: 10px; color: #9ca3af; }
        .main-area { flex: 1; display: flex; align-items: center; justify-content: center; padding: 40px 20px; }
        .auth-card {
            background: #ede8dc; border-radius: 20px; padding: 40px 44px;
            width: 100%; max-width: 480px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.06);
        }
        .auth-title { font-size: 22px; font-weight: 800; color: var(--navy); text-align: center; margin-bottom: 6px; }
        .auth-divider { border: none; border-top: 1.5px solid #c8c2b5; margin: 16px 0 24px; }
        .input-wrap {
            background: white; border: 1px solid #d6d0c4; border-radius: 12px;
            display: flex; align-items: center; gap: 10px;
            padding: 13px 16px; margin-bottom: 14px;
        }
        .input-wrap i { font-size: 18px; color: #374151; flex-shrink: 0; }
        .input-wrap input {
            border: none; outline: none; flex: 1;
            font-size: 15px; color: #374151; background: transparent;
        }
        .input-wrap input::placeholder { color: #9ca3af; }
        .btn-submit {
            width: 100%; background: #2e4db0; color: white; border: none;
            border-radius: 12px; padding: 14px; font-size: 16px; font-weight: 600;
            cursor: pointer; margin-top: 8px; transition: background 0.15s;
        }
        .btn-submit:hover { background: var(--navy); }
        .error-text { color: #dc2626; font-size: 12px; margin-top: -8px; margin-bottom: 10px; padding-left: 4px; }
        .auth-footer { text-align: center; margin-top: 16px; font-size: 14px; color: #6b7280; }
        .auth-footer a { color: var(--navy); font-weight: 600; text-decoration: none; }
        .alert-err { background: #fee2e2; color: #b91c1c; border-radius: 10px; padding: 10px 14px; font-size: 13px; margin-bottom: 16px; }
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
        <div class="auth-title">DAFTAR SISWA</div>
        <hr class="auth-divider">

        @if($errors->any())
            <div class="alert-err"><i class="bi bi-exclamation-circle me-1"></i>
                @foreach($errors->all() as $err) {{ $err }}<br> @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('register.post') }}">
            @csrf
            <div class="input-wrap">
                <i class="bi bi-person"></i>
                <input type="text" name="username" placeholder="Username" value="{{ old('username') }}" required>
            </div>
            @error('username')<div class="error-text">{{ $message }}</div>@enderror

            <div class="input-wrap">
                <i class="bi bi-lock"></i>
                <input type="password" name="password" placeholder="Password" required>
            </div>
            @error('password')<div class="error-text">{{ $message }}</div>@enderror

            <div class="input-wrap">
                <i class="bi bi-lock-fill"></i>
                <input type="password" name="password_confirmation" placeholder="Konfirmasi Password" required>
            </div>

            <div class="input-wrap">
                <i class="bi bi-envelope"></i>
                <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
            </div>
            @error('email')<div class="error-text">{{ $message }}</div>@enderror

            <button type="submit" class="btn-submit">Daftar</button>
        </form>

        <div class="auth-footer">
            Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
