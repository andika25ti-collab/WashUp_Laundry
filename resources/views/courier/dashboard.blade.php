<!DOCTYPE html>
<html lang="id">
@php($courierName = auth()->user()->name)
@php($courierId = auth()->id())
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Dashboard kurir WashUp Laundry.">
    <meta name="theme-color" content="#174e39">
    <title>Dashboard Kurir | WashUp</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('washup/css/admin-dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('washup/css/delivery-tracking.css') }}">
</head>
<body>
    <div class="admin-shell">
        <aside class="admin-sidebar">
            <a class="admin-brand" href="{{ route('landing') }}">
                <span class="brand-mark">W</span>
                <span>Wash<span>Up</span></span>
            </a>

            <div class="admin-profile">
                <span class="profile-avatar">{{ mb_strtoupper(mb_substr($courierName, 0, 1)) }}</span>
                <span><strong>{{ $courierName }}</strong><small>Panel kurir</small></span>
            </div>

            <p class="sidebar-label">MENU KURIR</p>
            <nav class="admin-nav" aria-label="Navigasi kurir">
                <a class="is-active" href="{{ route('courier.dashboard') }}"><span aria-hidden="true">▦</span> Dashboard</a>
                <a href="#tugas"><span aria-hidden="true">⌖</span> Tugas pengantaran <span class="nav-soon">Segera</span></a>
            </nav>

            <div class="sidebar-bottom">
                <span class="status-dot"></span>
                Akun kurir aktif
            </div>
        </aside>

        <main class="admin-main">
            <header class="admin-topbar">
                <a class="back-link" href="{{ route('landing') }}">← <span>Kembali ke website</span></a>
                <div class="topbar-actions">
                    <span class="topbar-date">{{ now()->format('d/m/Y') }}</span>
                    <span class="topbar-role"><span class="profile-avatar profile-avatar-small">{{ mb_strtoupper(mb_substr($courierName, 0, 1)) }}</span><span><strong>{{ $courierName }}</strong><small>Kurir WashUp</small></span></span>
                    <form class="logout-form" method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="logout-button" type="submit">Keluar</button>
                    </form>
                </div>
            </header>

            <div class="dashboard-content">
                @if(session('status'))
                    <p class="admin-flash" role="status">{{ session('status') }}</p>
                @endif
                <div class="prototype-notice" role="status">
                    <span aria-hidden="true">ⓘ</span>
                    <p><strong>Tugas antar sudah terhubung.</strong> Kurir dapat memulai perjalanan dan menandai pesanan saat tiba.</p>
                </div>

                <section class="page-heading">
                    <div>
                        <p class="eyebrow">WASHUP / RUANG KURIR</p>
                        <h1>Halo, {{ $courierName }} <span>✦</span></h1>
                        <p>Pantau tugas penjemputan dan pengantaran laundry di sini.</p>
                    </div>
                </section>

                <section class="stat-grid" aria-label="Ringkasan tugas kurir">
                    <article class="stat-card">
                        <span class="stat-icon stat-icon-lime">⌖</span>
                        <span class="stat-label">Tugas baru</span>
                        <strong>{{ $newTasksCount }}</strong>
                        <small>Menunggu perjalanan dimulai</small>
                        <span class="stat-trend">BARU</span>
                    </article>
                    <article class="stat-card">
                        <span class="stat-icon stat-icon-peach">◷</span>
                        <span class="stat-label">Dalam perjalanan</span>
                        <strong>{{ $activeTasksCount }}</strong>
                        <small>Penjemputan atau pengantaran aktif</small>
                        <span class="stat-trend">AKTIF</span>
                    </article>
                    <article class="stat-card">
                        <span class="stat-icon stat-icon-green">✓</span>
                        <span class="stat-label">Selesai hari ini</span>
                        <strong>{{ $finishedTodayCount }}</strong>
                        <small>Pengantaran hari ini</small>
                        <span class="stat-trend">SELESAI</span>
                    </article>
                </section>

                <section class="panel orders-panel" id="tugas">
                    <div class="panel-heading">
                        <div>
                            <p class="eyebrow">DAFTAR TUGAS</p>
                            <h2>Penjemputan &amp; pengantaran</h2>
                        </div>
                        <span class="coming-soon"><span class="status-dot"></span> {{ $orders->count() }} tugas</span>
                    </div>
                    @forelse($orders as $order)
                        <article class="courier-task-card">
                            <div class="courier-task-heading">
                                <div>
                                    <p class="eyebrow">PESANAN #{{ $order->id }} · {{ (int) $order->pickup_courier_id === $courierId ? 'PENJEMPUTAN' : 'PENGANTARAN' }}</p>
                                    <h3>{{ $order->customer_name }}</h3>
                                    <p>{{ $order->phone }} · {{ $order->service }}</p>
                                </div>
                                <span class="admin-order-status status-{{ $order->status }}">
                                    @if((int) $order->pickup_courier_id === $courierId)
                                        {{ $order->pickup_status === \App\Models\LaundryOrder::PICKUP_RETURNING ? 'Pakaian menuju WashUp' : ($order->pickup_status === \App\Models\LaundryOrder::PICKUP_IN_TRANSIT ? 'Menuju alamat jemput' : 'Penjemputan baru') }}
                                    @else
                                        Laundry selesai
                                    @endif
                                </span>
                            </div>
                            <p class="courier-task-address"><strong>{{ (int) $order->pickup_courier_id === $courierId ? 'Alamat jemput:' : 'Alamat tujuan:' }}</strong> {{ $order->address }}</p>
                            @if((int) $order->pickup_courier_id === $courierId)
                                @include('shared.delivery-tracker', ['order' => $order, 'journey' => 'pickup'])
                            @else
                                @include('shared.delivery-tracker', ['order' => $order, 'journey' => 'delivery'])
                            @endif
                            <div class="courier-task-actions">
                                @if((int) $order->pickup_courier_id === $courierId)
                                    @if($order->pickup_status === \App\Models\LaundryOrder::PICKUP_ASSIGNED)
                                        <form method="POST" action="{{ route('courier.orders.start-pickup', $order) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button class="order-action-button" type="submit">Mulai Jemput</button>
                                        </form>
                                    @elseif($order->pickup_status === \App\Models\LaundryOrder::PICKUP_IN_TRANSIT)
                                        <form method="POST" action="{{ route('courier.orders.complete-pickup', $order) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button class="order-action-button" type="submit">Pakaian Sudah Dijemput</button>
                                        </form>
                                    @elseif($order->pickup_status === \App\Models\LaundryOrder::PICKUP_RETURNING)
                                        <form method="POST" action="{{ route('courier.orders.arrive-at-laundry', $order) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button class="order-action-button" type="submit">Pakaian Tiba di Laundry</button>
                                        </form>
                                    @endif
                                @else
                                    @if($order->delivery_status === \App\Models\LaundryOrder::DELIVERY_ASSIGNED)
                                        <form method="POST" action="{{ route('courier.orders.start', $order) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button class="order-action-button" type="submit">Mulai Antar</button>
                                        </form>
                                    @elseif($order->delivery_status === \App\Models\LaundryOrder::DELIVERY_IN_TRANSIT)
                                        <form method="POST" action="{{ route('courier.orders.arrive', $order) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button class="order-action-button" type="submit">Tiba di Tujuan</button>
                                        </form>
                                    @endif
                                @endif
                            </div>
                        </article>
                    @empty
                        <div class="empty-state">
                            <span class="empty-icon" aria-hidden="true">⌖</span>
                            <span class="empty-state-label">TUGAS KURIR</span>
                            <h3>Belum ada tugas untuk ditampilkan</h3>
                            <p>Tugas jemput dan antar akan tampil setelah admin menugaskannya.</p>
                        </div>
                    @endforelse
                </section>
            </div>
        </main>
    </div>
</body>
</html>
