<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giriş — Teknik Servis Yönetim Sistemi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', sans-serif;
            background: #f1f5f9;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        .login-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.08);
            padding: 40px;
            width: 100%;
            max-width: 420px;
        }
        .logo { margin-bottom: 32px; }
        .logo h1 { font-size: 20px; font-weight: 700; color: #111827; }
        .logo p  { font-size: 13px; color: #6b7280; margin-top: 4px; }
        .form-group { margin-bottom: 18px; }
        label { display: block; font-size: 13px; font-weight: 500; color: #374151; margin-bottom: 6px; }
        input {
            width: 100%;
            padding: 10px 14px;
            border: 1.5px solid #d1d5db;
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
            color: #111827;
            transition: border-color 0.15s;
        }
        input:focus { outline: none; border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37,99,235,0.1); }
        .input-error { border-color: #dc2626; }
        .error-msg { font-size: 12px; color: #dc2626; margin-top: 4px; }
        .remember-row { display: flex; align-items: center; gap: 8px; margin-bottom: 24px; }
        .remember-row input { width: auto; }
        .remember-row label { margin: 0; font-size: 13px; cursor: pointer; }
        .btn-login {
            width: 100%;
            padding: 11px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            font-family: inherit;
            transition: background 0.15s;
        }
        .btn-login:hover { background: #1d4ed8; }
        .footer-note { text-align: center; font-size: 12px; color: #9ca3af; margin-top: 24px; }
        .demo-box { margin-bottom: 20px; padding: 12px 14px; border: 1px solid #bfdbfe; background: #eff6ff; border-radius: 8px; font-size: 13px; color: #374151; }
        .demo-box strong { color: #1d4ed8; font-size: 11px; letter-spacing: .06em; text-transform: uppercase; }
        .demo-box code { font-family: ui-monospace, monospace; font-weight: 600; color: #111827; user-select: all; }
        .demo-box button { margin-top: 8px; padding: 6px 10px; font-size: 12px; font-weight: 600; color: #1d4ed8; background: #fff; border: 1px solid #bfdbfe; border-radius: 6px; cursor: pointer; }
        .demo-box button:hover { background: #dbeafe; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="logo">
            <h1>Teknik Servis<br>Yönetim Sistemi</h1>
            <p>Hesabınıza giriş yapın</p>
        </div>

        @if (config('app.demo_login'))
            <div class="demo-box">
                <strong>Demo hesaplar · şifre <code>Demo1234!</code></strong><br>
                Yönetici: <code>admin@teknikservis.test</code><br>
                Operasyon: <code>operasyon@teknikservis.test</code><br>
                Depo: <code>depo@teknikservis.test</code><br>
                <button type="button" onclick="document.getElementById('email').value='admin@teknikservis.test';document.getElementById('password').value='Demo1234!';">Yönetici olarak doldur</button>
                <div style="margin-top:6px;font-size:11px;color:#6b7280;">Demo veriler her gece sıfırlanır.</div>
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="email">E-posta</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    autocomplete="email"
                    autofocus
                    class="{{ $errors->has('email') ? 'input-error' : '' }}"
                    placeholder="ornek@firma.com"
                >
                @error('email')
                    <p class="error-msg">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Şifre</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    autocomplete="current-password"
                    placeholder="••••••••"
                >
            </div>

            <div class="remember-row">
                <input type="checkbox" id="remember" name="remember">
                <label for="remember">Beni hatırla</label>
            </div>

            <button type="submit" class="btn-login">Giriş Yap</button>
        </form>

        <p class="footer-note">Teknik Servis Operasyon Platformu &copy; {{ date('Y') }}</p>
    </div>
</body>
</html>
