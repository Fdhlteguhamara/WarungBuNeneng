<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f5f7f4">
    <title>Masuk - Warung Bu Neneng</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="login-page">
    <main class="login-card">
        <div class="login-brand">
            <span class="brand-mark" aria-hidden="true">W</span>
            <span class="brand-copy">
                <strong>WarungKu</strong>
                <small>Warung Bu Neneng</small>
            </span>
        </div>

        <header class="login-header">
            <h1>Selamat datang</h1>
            <p>Masuk untuk melanjutkan pengelolaan warung.</p>
        </header>

        @if (session('success'))
            <div class="login-alert login-alert-success" role="status">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="login-alert login-alert-error" role="alert">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="login-alert login-alert-error" role="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf

            <div class="login-field">
                <label for="email">Alamat email</label>
                <input
                    type="email"
                    name="email"
                    id="email"
                    value="{{ old('email') }}"
                    placeholder="nama@email.com"
                    autocomplete="username"
                    required
                    autofocus
                >
            </div>

            <div class="login-field">
                <label for="password">Kata sandi</label>
                <input
                    type="password"
                    name="password"
                    id="password"
                    placeholder="Masukkan kata sandi"
                    autocomplete="current-password"
                    required
                >
            </div>

            <label class="remember-group">
                <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                Ingat saya di perangkat ini
            </label>

            <button type="submit" class="login-submit">Masuk ke Sistem</button>
        </form>

        <footer class="login-footer">Akses khusus untuk pemilik dan keluarga yang berwenang.</footer>
    </main>
</body>
</html>
