<!DOCTYPE html>
<html lang="id">
@php($adminName = auth()->user()->name)
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Pratinjau dashboard admin WashUp Laundry.">
    <meta name="theme-color" content="#174e39">
    <title>Dashboard Admin | WashUp</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('washup/css/admin-dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('washup/css/delivery-tracking.css') }}">
</head>
<body>
    <script>
        if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            document.documentElement.classList.add('motion-ready');
            requestAnimationFrame(() => document.documentElement.classList.add('page-loaded'));
        }
    </script>
    <div class="admin-shell">
        <aside class="admin-sidebar">
            <a class="admin-brand" href="{{ route('landing') }}">
                <span class="brand-mark">W</span>
                <span>Wash<span>Up</span></span>
            </a>

            <div class="admin-profile">
                <span class="profile-avatar">{{ mb_strtoupper(mb_substr($adminName, 0, 1)) }}</span>
                <span><strong>{{ $adminName }}</strong><small>Panel pengelola</small></span>
            </div>

            <p class="sidebar-label">MENU UTAMA</p>
            <nav class="admin-nav" aria-label="Navigasi dashboard">
                <a class="is-active" href="{{ route('admin.dashboard') }}"><span aria-hidden="true">▦</span> Dashboard</a>
                <a href="#pesanan"><span aria-hidden="true">▤</span> Pesanan <span class="nav-soon" id="pending-order-badge">{{ $pendingOrdersCount }} baru</span></a>
                <a href="#layanan"><span aria-hidden="true">✳</span> Layanan &amp; harga <span class="nav-soon">Segera</span></a>
                <a href="#pelanggan"><span aria-hidden="true">◎</span> Pelanggan <span class="nav-soon">Segera</span></a>
            </nav>

            <div class="sidebar-bottom">
                <span class="status-dot"></span>
                Pesanan terhubung
            </div>
        </aside>

        <main class="admin-main">
            <header class="admin-topbar">
                <a class="back-link" href="{{ route('landing') }}">← <span>Kembali ke website</span></a>
                <div class="topbar-actions">
                    <span class="topbar-date">{{ now()->translatedFormat('l, d F Y') }}</span>
                    <span class="topbar-role"><span class="profile-avatar profile-avatar-small">{{ mb_strtoupper(mb_substr($adminName, 0, 1)) }}</span><span><strong>{{ $adminName }}</strong><small>Panel pengelola</small></span></span>
                    <form class="logout-form" method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="logout-button" type="submit">Keluar</button>
                    </form>
                </div>
            </header>

            <div
                class="dashboard-content"
                data-notifications-url="{{ route('admin.orders.notifications') }}"
                data-last-order-id="{{ $latestOrderId }}"
            >
                <div class="prototype-notice" role="status">
                    <span aria-hidden="true">ⓘ</span>
                    <p id="pending-order-notice">
                        @if($pendingOrdersCount > 0)
                            <strong>Pesanan baru masuk.</strong> Ada <span id="pending-order-count">{{ $pendingOrdersCount }}</span> pesanan menunggu untuk ditinjau.
                        @else
                            <strong>Tidak ada pesanan baru.</strong> Pesanan customer akan muncul di sini saat dikirim.
                        @endif
                    </p>
                </div>
                @if(session('status'))
                    <p class="admin-flash" role="status">{{ session('status') }}</p>
                @endif
                <div class="admin-toast-region" id="admin-toast-region" aria-live="polite"></div>

                <section class="page-heading">
                    <div>
                        <p class="eyebrow">WASHUP / PUSAT OPERASIONAL</p>
                        <h1>Selamat datang, {{ $adminName }} <span>✦</span></h1>
                        <p>Semua aktivitas laundry dalam satu tampilan.</p>
                    </div>
                    <a class="pickup-action" href="{{ route('landing') }}#layanan"><span aria-hidden="true">＋</span> Lihat layanan</a>
                </section>

                <section class="operations-hero" aria-label="Ringkasan operasional WashUp">
                    <img class="hero-photo" src="{{ asset('washup/images/laundry-machines.jpg') }}" alt="Deretan mesin cuci di area laundry">
                    <div class="hero-shade"></div>
                    <div class="hero-copy">
                        <span class="hero-kicker"><span class="status-dot"></span> LAUNDRY CARE, MADE SIMPLE</span>
                        <h2>Pakaian bersih,<br>hari lebih ringan.</h2>
                        <p>Pantau proses cuci, perawatan, dan pengantaran dengan lebih mudah.</p>
                        <a href="{{ route('landing') }}#cara-kerja">Pelajari cara kerja <span aria-hidden="true">↗</span></a>
                    </div>
                    <div class="hero-floating-card pickup-summary">
                        <div class="floating-card-heading"><span class="floating-icon">⌖</span><span><small>JADWAL PICKUP</small><strong>Area layanan WashUp</strong></span></div>
                        <div class="route-preview"><span class="route-dot"></span><span class="route-line"></span><span class="route-dot route-dot-end"></span></div>
                        <div class="route-labels"><span>Jemput pakaian</span><span>Kembali bersih</span></div>
                        <div class="route-status"><span>Rute laundry</span><strong><span class="status-dot"></span> Siap melayani</strong></div>
                    </div>
                    <div class="hero-floating-card care-summary">
                        <span class="floating-card-label">PERAWATAN PAKAIAN</span>
                        <div class="care-graphic" aria-hidden="true"><span>✦</span><span>◌</span><span>✳</span></div>
                        <strong>Rawat dengan lembut</strong>
                        <small>Cuci · Keringkan · Lipat</small>
                    </div>
                </section>

                <section class="stat-grid" aria-label="Ringkasan layanan">
                    <article class="stat-card">
                        <span class="stat-icon stat-icon-lime">▤</span>
                        <span class="stat-label">Pesanan hari ini</span>
                        <strong>{{ $ordersTodayCount }}</strong>
                        <small>Pesanan masuk hari ini</small>
                        <span class="stat-trend">ORDER</span>
                    </article>
                    <article class="stat-card">
                        <span class="stat-icon stat-icon-peach">◷</span>
                        <span class="stat-label">On Process</span>
                        <strong>{{ $processingOrdersCount }}</strong>
                        <small>Sedang dikerjakan</small>
                        <span class="stat-trend">PROSES</span>
                    </article>
                    <article class="stat-card">
                        <span class="stat-icon stat-icon-blue">♧</span>
                        <span class="stat-label">Pending</span>
                        <strong id="pending-order-stat">{{ $pendingOrdersCount }}</strong>
                        <small>Menunggu konfirmasi admin</small>
                        <span class="stat-trend">BARU</span>
                    </article>
                    <article class="stat-card">
                        <span class="stat-icon stat-icon-green">◎</span>
                        <span class="stat-label">Finish</span>
                        <strong>{{ $finishedOrdersCount }}</strong>
                        <small>Pesanan sudah selesai</small>
                        <span class="stat-trend">SELESAI</span>
                    </article>
                </section>

                <section class="dashboard-grid">
                    <article class="panel orders-panel" id="pesanan">
                        <div class="panel-heading">
                            <div>
                                <p class="eyebrow">ALUR PESANAN</p>
                                <h2>Perjalanan laundry</h2>
                            </div>
                            <span class="coming-soon"><span class="status-dot"></span> <span id="pending-order-panel-count">{{ $pendingOrdersCount }}</span> menunggu</span>
                        </div>
                        <div class="journey-flow" aria-label="Tahapan layanan laundry">
                            <div class="journey-step is-current"><span class="journey-icon">⌖</span><span><strong>Pickup</strong><small>Jemput dari rumah</small></span></div>
                            <span class="journey-connector"></span>
                            <div class="journey-step"><span class="journey-icon">◌</span><span><strong>Proses cuci</strong><small>Rawat pakaianmu</small></span></div>
                            <span class="journey-connector"></span>
                            <div class="journey-step"><span class="journey-icon">✦</span><span><strong>Diantar</strong><small>Kembali lebih segar</small></span></div>
                        </div>
                        @forelse($orders as $order)
                            @if($loop->first)
                                <div class="admin-order-table-wrap">
                                    <table class="admin-order-table">
                                        <thead>
                                            <tr>
                                                <th>Pesanan</th>
                                                <th>Customer &amp; pickup</th>
                                                <th>Layanan</th>
                                                <th>Penyerahan awal</th>
                                                <th>Status</th>
                                                <th>Pengambilan akhir</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                            @endif
                                            <tr>
                                                <td>#{{ $order->id }}<small>{{ $order->created_at->format('d/m/Y H:i') }}</small></td>
                                                <td>{{ $order->customer_name }}<small>{{ $order->phone }}<br>{{ $order->address }}</small></td>
                                                <td>{{ $order->service }}</td>
                                                <td>
                                                    @if($order->pickup_method === 'courier_pickup')
                                                        <span class="order-finished-label">Minta dijemput kurir</span>
                                                    @else
                                                        <span class="order-finished-label">Pelanggan antar sendiri</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <span class="admin-order-status status-{{ $order->status }}" data-order-status="{{ $order->id }}">
                                                        @if($order->status === 'pending')
                                                            Pending
                                                        @elseif($order->status === 'processing')
                                                            On Process
                                                        @else
                                                            Finish
                                                        @endif
                                                    </span>
                                                    @if($order->status === 'pending' && $order->pickup_method === 'courier_pickup')
                                                        <small data-pickup-pending="{{ $order->id }}">
                                                            @if($order->pickup_status === 'received')
                                                                Pakaian sudah tiba di laundry
                                                            @elseif($order->pickup_status === 'returning')
                                                                Pakaian dalam perjalanan menuju laundry
                                                            @elseif($order->pickup_status === 'in_transit')
                                                                Kurir sedang menuju alamat jemput
                                                            @else
                                                                Menunggu penjemputan kurir
                                                            @endif
                                                        </small>
                                                    @endif
                                                    @if($order->return_method === 'customer_pickup')
                                                        <small>Menunggu pelanggan mengambil pakaian bersih</small>
                                                    @elseif($order->return_method === 'courier_delivery')
                                                        <small>Pengantaran kembali oleh kurir</small>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($order->status === 'pending' && $order->pickup_method === 'courier_pickup' && !in_array($order->pickup_status, ['in_transit', 'returning', 'received'], true))
                                                        @if($couriers->isNotEmpty())
                                                            <form class="courier-assignment-form" method="POST" action="{{ route('admin.orders.assign-pickup-courier', $order) }}">
                                                                @csrf
                                                                @method('PATCH')
                                                                <label class="sr-only" for="pickup-courier-{{ $order->id }}">Pilih kurir penjemput untuk pesanan #{{ $order->id }}</label>
                                                                <select id="pickup-courier-{{ $order->id }}" name="pickup_courier_id" required>
                                                                    <option value="">Pilih kurir jemput</option>
                                                                    @foreach($couriers as $courier)
                                                                        <option value="{{ $courier->id }}" @selected((int) $order->pickup_courier_id === $courier->id)>{{ $courier->name }}</option>
                                                                    @endforeach
                                                                </select>
                                                                <button class="order-action-button" type="submit">{{ $order->pickup_courier_id ? 'Ganti kurir' : 'Tugaskan jemput' }}</button>
                                                            </form>
                                                        @else
                                                            <small>Belum ada akun kurir</small>
                                                        @endif
                                                    @elseif($order->status === 'finished')
                                                        @if($order->delivery_status === 'in_transit' || $order->delivery_status === 'delivered')
                                                            {{ $order->courier?->name ?? 'Kurir' }}
                                                            <small>{{ $order->delivery_status === 'delivered' ? 'Sudah sampai' : 'Sedang mengantar' }}</small>
                                                        @else
                                                            @if($couriers->isNotEmpty())
                                                                <form class="courier-assignment-form" method="POST" action="{{ route('admin.orders.set-return-method', $order) }}">
                                                                    @csrf
                                                                    @method('PATCH')
                                                                    <input type="hidden" name="return_method" value="courier_delivery">
                                                                    <label class="sr-only" for="return-courier-{{ $order->id }}">Pilih kurir pengantar untuk pesanan #{{ $order->id }}</label>
                                                                    <select id="return-courier-{{ $order->id }}" name="courier_id" required>
                                                                        <option value="">Pilih kurir antar</option>
                                                                        @foreach($couriers as $courier)
                                                                            <option value="{{ $courier->id }}" @selected((int) $order->courier_id === $courier->id)>{{ $courier->name }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                    <button class="order-action-button" type="submit">{{ $order->return_method === 'courier_delivery' ? 'Ganti kurir' : 'Pilih antar' }}</button>
                                                                </form>
                                                            @else
                                                                <small>Belum ada akun kurir</small>
                                                            @endif
                                                            <form class="return-pickup-form" method="POST" action="{{ route('admin.orders.set-return-method', $order) }}">
                                                                @csrf
                                                                @method('PATCH')
                                                                <input type="hidden" name="return_method" value="customer_pickup">
                                                                <button class="order-action-button order-action-button-secondary" type="submit">Tunggu dijemput user</button>
                                                            </form>
                                                        @endif
                                                    @elseif($order->pickup_method === 'courier_pickup')
                                                        {{ $order->pickupCourier?->name ?? 'Belum ada kurir jemput' }}
                                                    @else
                                                        <span class="order-finished-label">Pelanggan antar sendiri</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="order-actions">
                                                    @if($order->status === 'pending')
                                                        @if($order->pickup_method === 'courier_pickup' && $order->pickup_status !== 'received')
                                                            <form method="POST" action="{{ route('admin.orders.advance-status', $order) }}">
                                                                @csrf
                                                                @method('PATCH')
                                                                <button
                                                                    class="order-action-button"
                                                                    type="submit"
                                                                    data-pickup-accept="{{ $order->id }}"
                                                                    disabled
                                                                >Terima setelah tiba di laundry</button>
                                                            </form>
                                                        @else
                                                            <form method="POST" action="{{ route('admin.orders.advance-status', $order) }}">
                                                                @csrf
                                                                @method('PATCH')
                                                                <button class="order-action-button" type="submit">Terima</button>
                                                            </form>
                                                        @endif
                                                    @elseif($order->status === 'processing')
                                                        <form method="POST" action="{{ route('admin.orders.advance-status', $order) }}">
                                                            @csrf
                                                            @method('PATCH')
                                                            <button class="order-action-button" type="submit">Selesaikan</button>
                                                        </form>
                                                    @else
                                                        <span class="order-finished-label">Selesai</span>
                                                    @endif
                                                        <form method="POST" action="{{ route('admin.orders.destroy', $order) }}" onsubmit="return confirm('Hapus pesanan ini secara permanen?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button class="order-delete-button" type="submit">Hapus</button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                            @if($order->pickup_method === 'courier_pickup' || $order->status === 'finished')
                                                <tr class="delivery-tracking-table-row">
                                                    <td colspan="7">
                                                        @if($order->pickup_method === 'courier_pickup')
                                                            @include('shared.delivery-tracker', ['order' => $order, 'journey' => 'pickup'])
                                                        @endif
                                                        @if($order->status === 'finished' && $order->return_method === 'courier_delivery')
                                                            @include('shared.delivery-tracker', ['order' => $order, 'journey' => 'delivery'])
                                                        @elseif($order->status === 'finished' && $order->return_method === 'customer_pickup')
                                                            <p class="delivery-mode-notice">Pakaian bersih menunggu diambil oleh pelanggan.</p>
                                                        @elseif($order->status === 'finished')
                                                            <p class="delivery-mode-notice">Pilih apakah pakaian bersih akan diantar kurir atau diambil pelanggan.</p>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endif
                            @if($loop->last)
                                        </tbody>
                                    </table>
                                </div>
                                {{ $orders->links() }}
                            @endif
                        @empty
                            <div class="empty-state">
                                <span class="empty-icon" aria-hidden="true">▤</span>
                                <span class="empty-state-label">PESANAN TERBARU</span>
                                <h3>Belum ada pesanan untuk ditampilkan</h3>
                                <p>Pesanan yang dikirim dari dashboard customer akan muncul di sini.</p>
                            </div>
                        @endforelse
                    </article>

                    <article class="panel quick-panel">
                        <div class="panel-heading">
                            <div>
                                <p class="eyebrow">LAYANAN WASHUP</p>
                                <h2>Perawatan untukmu</h2>
                            </div>
                            <a class="panel-more" href="{{ route('landing') }}#layanan" aria-label="Lihat semua layanan">↗</a>
                        </div>
                        <a class="service-tile" id="layanan" href="{{ route('landing') }}#layanan">
                            <span class="service-art service-art-wash"><span>◌</span></span>
                            <span class="service-details"><small>CUCI HARIAN</small><strong>Cuci &amp; lipat</strong><span>Praktis untuk pakaian sehari-hari</span></span>
                            <b>↗</b>
                        </a>
                        <a class="service-tile" href="{{ route('landing') }}#layanan">
                            <span class="service-art service-art-care"><span>✦</span></span>
                            <span class="service-details"><small>PERAWATAN KHUSUS</small><strong>Setrika rapi</strong><span>Tampil segar di setiap aktivitas</span></span>
                            <b>↗</b>
                        </a>
                        <a class="service-tile" href="{{ route('landing') }}#cara-kerja">
                            <span class="service-art service-art-pickup"><span>⌖</span></span>
                            <span class="service-details"><small>ANTAR JEMPUT</small><strong>Pickup di rumah</strong><span>Laundry tanpa repot keluar</span></span>
                            <b>↗</b>
                        </a>
                    </article>
                </section>

                <footer class="dashboard-footer">
                    <span>© {{ date('Y') }} WashUp Laundry</span>
                    <span>Dirancang untuk hari yang lebih ringan <span aria-hidden="true">✦</span></span>
                </footer>
            </div>
        </main>
    </div>
    <script>
        if (document.documentElement.classList.contains('motion-ready')) {
            const revealItems = document.querySelectorAll('.operations-hero, .stat-card, .panel, .dashboard-footer');

            if ('IntersectionObserver' in window) {
                const revealObserver = new IntersectionObserver((entries, observer) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            observer.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.12 });

                revealItems.forEach((item) => revealObserver.observe(item));
            } else {
                revealItems.forEach((item) => item.classList.add('is-visible'));
            }
        }
    </script>
    <script src="{{ asset('washup/js/admin-notifications.js') }}" defer></script>
</body>
</html>
