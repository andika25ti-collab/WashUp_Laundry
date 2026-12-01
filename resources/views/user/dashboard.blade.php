<!DOCTYPE html>
<html lang="id">
@php($customerName = auth()->user()->name)
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Dashboard pelanggan WashUp Laundry.">
    <meta name="theme-color" content="#174e39">
    <title>Dashboard Pelanggan | WashUp</title>
    <link rel="stylesheet" href="{{ asset('washup/css/user-dashboard.css') }}">
</head>
<body>
<div class="dashboard">
    <aside class="sidebar">
        <div class="logo">
            <h2>Wash<span>Up.</span></h2>
            <p>Laundry Service</p>
        </div>

        <p class="menu-title">MENU PELANGGAN</p>
        <nav class="menu" aria-label="Navigasi pelanggan">
            <a href="{{ route('user.dashboard') }}" class="menu-link active"><span>▦</span> Dashboard</a>
            <a href="{{ route('landing') }}#layanan" class="menu-link"><span>♧</span> Layanan Laundry</a>
            <a href="{{ route('landing') }}#pesan" class="menu-link"><span>＋</span> Pesan Laundry</a>
            <a href="#pesanan" class="menu-link"><span>▤</span> Riwayat Pesanan</a>
            <a href="#pesanan" class="menu-link"><span>▣</span> Pembayaran</a>
            <a href="#pesanan" class="menu-link"><span>◷</span> Status Pesanan</a>
        </nav>

        <div class="sidebar-footer">
            <p>© {{ date('Y') }} WashUp Laundry</p>
        </div>
    </aside>

    <main class="main-content">
        <header class="topbar">
            <div class="topbar-left">
                <h3>Dashboard</h3>
                <p>Ringkasan aktivitas laundry kamu</p>
            </div>

            <div class="topbar-actions">
                <div class="user-info">
                    <div class="user-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($customerName, 0, 1)) }}</div>
                    <div class="user-name">
                        <strong>{{ $customerName }}</strong>
                        <span>Pelanggan</span>
                    </div>
                </div>
                <form class="logout-form" method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="logout-button" type="submit">Keluar</button>
                </form>
            </div>
        </header>

        <div class="prototype-notice" role="status">
            Akun dan login sudah terhubung ke database. Modul pesanan, pembayaran, dan pelacakan akan tersedia setelah dikembangkan.
        </div>

        <section class="welcome-section">
            <div class="welcome-text">
                <h1>Halo, <span>{{ $customerName }}</span>!</h1>
                <p>
                    Selamat datang di WashUp Laundry.
                    Urusan laundry jadi lebih mudah dan praktis.
                </p>
                <a href="{{ route('landing') }}#pesan" class="primary-button">+ Pesan Laundry</a>
            </div>
        </section>

        <section class="summary-grid" aria-label="Ringkasan pesanan">
            <div class="summary-card">
                <div class="summary-icon blue">▤</div>
                <div><p>Total Pesanan</p><h2>0</h2></div>
            </div>
            <div class="summary-card">
                <div class="summary-icon orange">◷</div>
                <div><p>Sedang Diproses</p><h2>0</h2></div>
            </div>
            <div class="summary-card">
                <div class="summary-icon purple">♧</div>
                <div><p>Dalam Pengiriman</p><h2>0</h2></div>
            </div>
            <div class="summary-card">
                <div class="summary-icon green">✓</div>
                <div><p>Pesanan Selesai</p><h2>0</h2></div>
            </div>
        </section>

        <section class="section content-section" id="layanan">
            <div class="section-heading">
                <div>
                    <h2>Layanan Kami</h2>
                    <p>Pilih layanan sesuai kebutuhan laundry kamu.</p>
                </div>
            </div>

            <div class="service-grid">
                <article class="service-card">
                    <div class="service-image kiloan" aria-hidden="true">👕</div>
                    <div class="service-content">
                        <h3>Laundry Kiloan</h3>
                        <p>Cuci dan keringkan pakaian sehari-hari.</p>
                        <div class="service-bottom">
                            <strong>Rp7.000 <small>/ kg</small></strong>
                            <a href="{{ route('landing') }}#pesan" class="order-button">Pesan</a>
                        </div>
                    </div>
                </article>
                <article class="service-card">
                    <div class="service-image setrika" aria-hidden="true">♨</div>
                    <div class="service-content">
                        <h3>Setrika</h3>
                        <p>Membuat pakaian lebih rapi dan siap digunakan.</p>
                        <div class="service-bottom">
                            <strong>Rp5.000 <small>/ kg</small></strong>
                            <a href="{{ route('landing') }}#pesan" class="order-button">Pesan</a>
                        </div>
                    </div>
                </article>
                <article class="service-card">
                    <div class="service-image express" aria-hidden="true">⚡</div>
                    <div class="service-content">
                        <h3>Laundry Express</h3>
                        <p>Layanan laundry dengan pengerjaan lebih cepat.</p>
                        <div class="service-bottom">
                            <strong>Rp12.000 <small>/ kg</small></strong>
                            <a href="{{ route('landing') }}#pesan" class="order-button">Pesan</a>
                        </div>
                    </div>
                </article>
            </div>
        </section>

        <section class="section content-section" id="pesanan">
            <div class="section-heading">
                <div>
                    <h2>Pesanan Terbaru</h2>
                    <p>Pesanan akan tampil di sini setelah modul pemesanan terhubung.</p>
                </div>
            </div>

            <div class="table-container">
                <table class="order-table">
                    <thead>
                        <tr>
                            <th>ID Pesanan</th>
                            <th>Layanan</th>
                            <th>Berat</th>
                            <th>Total Harga</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td colspan="5" class="empty-row">Belum ada pesanan.</td></tr>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</div>
</body>
</html>
