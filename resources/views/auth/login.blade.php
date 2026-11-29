<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Warung Bu Neneng</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 24px;
            background: #f0f4f2;
            color: #24332b;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background: white;
            border-radius: 12px;
            padding: 32px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
            border: 1px solid #dce5e0;
        }
        .header {
            text-align: center;
            margin-bottom: 24px;
        }
        .header h1 {
            margin: 0 0 6px;
            color: #176b45;
            font-size: 24px;
        }
        .header p {
            margin: 0;
            color: #64736a;
            font-size: 14px;
        }
        .form-group {
            margin-bottom: 18px;
        }
        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 6px;
            color: #333;
        }
        .form-group input[type="email"],
        .form-group input[type="password"] {
            width: 100%;
            padding: 11px 13px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }
        .form-group input:focus {
            outline: none;
            border-color: #176b45;
            box-shadow: 0 0 0 3px rgba(23, 107, 69, 0.15);
        }
        .remember-group {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 22px;
            font-size: 13px;
            color: #444;
            cursor: pointer;
        }
        .btn-submit {
            width: 100%;
            padding: 12px;
            background: #176b45;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.2s;
        }
        .btn-submit:hover {
            background: #125537;
        }
        .alert {
            padding: 11px 14px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 13px;
        }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .demo-box {
            margin-top: 24px;
            background: #f9fbf9;
            border: 1px dashed #b8d2c2;
            border-radius: 8px;
            padding: 14px;
            font-size: 12px;
            color: #4a5c51;
        }
        .demo-box strong { color: #176b45; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="header">
            <h1>🏪 Warung Bu Neneng</h1>
            <p>Silakan masuk dengan akun keluarga yang berwenang</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf

            <div class="form-group">
                <label for="email">Alamat Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="admin@warungku.local" required autofocus>
            </div>

            <div class="form-group">
                <label for="password">Kata Sandi</label>
                <input type="password" name="password" id="password" placeholder="••••••••" required>
            </div>

            <label class="remember-group">
                <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                Ingat saya di perangkat ini
            </label>

            <button type="submit" class="btn-submit">Masuk ke Sistem</button>
        </form>

        <div class="demo-box">
            <div><strong>Akun Standar Warung:</strong></div>
            <div style="margin-top: 4px;">👑 <strong>Pemilik/Admin:</strong> <code>admin@warungku.local</code> (Kata Sandi: <code>password123</code>)</div>
            <div style="margin-top: 4px;">🛒 <strong>Kasir/Keluarga:</strong> <code>kasir@warungku.local</code> (Kata Sandi: <code>password123</code>)</div>
        </div>
    </div>
</body>
</html>
