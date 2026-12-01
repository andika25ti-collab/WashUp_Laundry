<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Buat akun pelanggan WashUp Laundry.">
    <meta name="theme-color" content="#174e39">
    <title>Daftar | WashUp</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('washup/css/login.css') }}">
</head>
<body class="login-page">
    <main class="login-shell">
        <a class="login-back" href="{{ route('landing') }}">← Kembali ke website</a>

        <section class="login-card" aria-labelledby="register-title">
            <div class="login-visual">
                <a class="login-brand" href="{{ route('landing') }}" aria-label="WashUp, halaman utama">
                    <span class="login-brand-mark" aria-hidden="true">W</span>
                    <span>Wash<span>Up</span></span>
                </a>
                <div class="login-visual-copy">
                    <p class="login-eyebrow"><span></span> WASHUP / PELANGGAN</p>
                    <h2>Mulai hari<br><span>lebih ringan.</span></h2>
                    <p>Buat akun untuk menikmati layanan laundry WashUp.</p>
                </div>
                <span class="login-visual-note">LAUNDRY CARE, MADE SIMPLE <span aria-hidden="true">✳</span></span>
            </div>

            <div class="login-panel">
                <div class="login-heading">
                    <p class="login-kicker">AKUN PELANGGAN</p>
                    <h1 id="register-title">Buat akun</h1>
                    <p>Isi data berikut untuk mendaftar sebagai pelanggan WashUp.</p>
                </div>

                @if ($errors->any())
                    <div class="login-alert" role="alert">{{ $errors->first() }}</div>
                @endif

                <form class="login-form" method="POST" action="{{ route('register.store') }}">
                    @csrf

                    <div class="login-field">
                        <label for="name">Nama lengkap</label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" placeholder="Nama Anda" required autofocus>
                    </div>

                    <div class="login-field">
                        <label for="username">Username</label>
                        <input id="username" name="username" type="text" value="{{ old('username') }}" autocomplete="username" placeholder="Pilih username" required>
                    </div>

                    <div class="login-field">
                        <label for="email">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" placeholder="nama@email.com" required>
                    </div>

                    <div class="login-field">
                        <label for="password">Kata sandi</label>
                        <input id="password" name="password" type="password" autocomplete="new-password" placeholder="Minimal 8 karakter" required>
                    </div>

                    <div class="login-field">
                        <label for="password_confirmation">Ulangi kata sandi</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" placeholder="Ulangi kata sandi" required>
                    </div>

                    <button class="login-submit" type="submit">Daftar sebagai pelanggan <span aria-hidden="true">↗</span></button>
                </form>

                <p class="login-note">Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>.</p>
            </div>
        </section>

        <footer class="login-footer">
            <span>© {{ date('Y') }} WashUp Laundry</span>
            <span>Akun pelanggan WashUp</span>
        </footer>
    </main>
</body>
</html>
