<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Masuk ke akun WashUp Laundry.">
    <meta name="theme-color" content="#174e39">
    <title>Masuk | WashUp</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('washup/css/login.css') }}">
</head>
<body class="login-page">
    <main class="login-shell">
        <a class="login-back" href="{{ route('landing') }}">← Kembali ke website</a>

        <section class="login-card" aria-labelledby="login-title">
            <div class="login-visual">
                <a class="login-brand" href="{{ route('landing') }}" aria-label="WashUp, halaman utama">
                    <span class="login-brand-mark" aria-hidden="true">W</span>
                    <span>Wash<span>Up</span></span>
                </a>
                <div class="login-visual-copy">
                    <p class="login-eyebrow"><span></span> WASHUP / AKUN ANDA</p>
                    <h2>Rawat layanan.<br><span>Ringankan hari.</span></h2>
                    <p>Masuk untuk melanjutkan pengalaman laundry yang lebih praktis.</p>
                </div>
                <span class="login-visual-note">LAUNDRY CARE, MADE SIMPLE <span aria-hidden="true">✳</span></span>
            </div>

            <div class="login-panel">
                <div class="login-heading">
                    <p class="login-kicker">SELAMAT DATANG KEMBALI</p>
                    <h1 id="login-title">Masuk ke dashboard</h1>
                    <p>Gunakan username dan kata sandi akun Anda.</p>
                </div>

                @if ($errors->any())
                    <div class="login-alert" role="alert">{{ $errors->first() }}</div>
                @endif

                <form class="login-form" method="POST" action="{{ route('login.store') }}">
                    @csrf

                    <div class="login-field">
                        <label for="username">Username</label>
                        <input
                            id="username"
                            name="username"
                            type="text"
                            value="{{ old('username') }}"
                            autocomplete="username"
                            placeholder="Masukkan username"
                            required
                            autofocus
                        >
                    </div>

                    <div class="login-field">
                        <label for="password">Kata sandi</label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            autocomplete="current-password"
                            placeholder="Masukkan kata sandi"
                            required
                        >
                    </div>

                    <label class="remember-option" for="remember">
                        <input id="remember" name="remember" type="checkbox" value="1" @checked(old('remember'))>
                        <span>Ingat saya di perangkat ini</span>
                    </label>

                    <button class="login-submit" type="submit">Masuk <span aria-hidden="true">↗</span></button>
                </form>

                <p class="login-note">Belum punya akun pelanggan? <a href="{{ route('register') }}">Daftar di sini</a>.</p>
            </div>
        </section>

        <footer class="login-footer">
            <span>© {{ date('Y') }} WashUp Laundry</span>
            <span>Privat untuk pengelola</span>
        </footer>
    </main>
</body>
</html>
