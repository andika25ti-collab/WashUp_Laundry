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
    <link rel="stylesheet" href="{{ asset('washup/css/delivery-tracking.css') }}">
</head>
<body>
<div class="dashboard" data-tracking-url="{{ route('user.orders.tracking') }}">
    <aside class="sidebar">
        <div class="logo">
            <h2>Wash<span>Up.</span></h2>
            <p>Laundry Service</p>
        </div>

        <p class="menu-title">MENU PELANGGAN</p>
        <nav class="menu" aria-label="Navigasi pelanggan">
            <a href="{{ route('user.dashboard') }}" class="menu-link active"><span>▦</span> Dashboard</a>
            <a href="{{ route('user.dashboard') }}#layanan" class="menu-link"><span>♧</span> Layanan Laundry</a>
            <a href="{{ route('user.dashboard') }}#pesan" class="menu-link"><span>＋</span> Pesan Laundry</a>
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
            Pesananmu tersimpan di dashboard ini. Kamu bisa memantau statusnya setelah admin memproses pesanan.
        </div>

        <section class="welcome-section">
            <div class="welcome-text">
                <h1>Halo, <span>{{ $customerName }}</span>!</h1>
                <p>
                    Selamat datang di WashUp Laundry.
                    Urusan laundry jadi lebih mudah dan praktis.
                </p>
                <a href="{{ route('user.dashboard') }}#pesan" class="primary-button">+ Pesan Laundry</a>
            </div>
        </section>

        <section class="summary-grid" aria-label="Ringkasan pesanan">
            <div class="summary-card">
                <div class="summary-icon blue">▤</div>
                <div><p>Total Pesanan</p><h2>{{ $totalOrdersCount }}</h2></div>
            </div>
            <div class="summary-card">
                <div class="summary-icon orange">◷</div>
                <div><p>Pending</p><h2>{{ $pendingOrdersCount }}</h2></div>
            </div>
            <div class="summary-card">
                <div class="summary-icon purple">♧</div>
                <div><p>On Process</p><h2>{{ $processingOrdersCount }}</h2></div>
            </div>
            <div class="summary-card">
                <div class="summary-icon green">✓</div>
                <div><p>Finish</p><h2>{{ $finishedOrdersCount }}</h2></div>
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
                            <a href="{{ route('user.dashboard') }}#pesan" class="order-button" data-service="Cuci & lipat reguler">Pesan</a>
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
                            <a href="{{ route('user.dashboard') }}#pesan" class="order-button" data-service="Setrika">Pesan</a>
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
                            <a href="{{ route('user.dashboard') }}#pesan" class="order-button" data-service="Cuci & setrika express">Pesan</a>
                        </div>
                    </div>
                </article>
            </div>
        </section>

        <section class="section content-section" id="pesanan">
            <div class="section-heading">
                <div>
                    <h2>Pesanan Terbaru</h2>
                <p>Pantau status terbaru dari pesananmu.</p>
                </div>
            </div>

            <div class="table-container">
                <table class="order-table">
                    <thead>
                        <tr>
                            <th>ID Pesanan</th>
                            <th>Layanan</th>
                            <th>Penyerahan awal</th>
                            <th>Pengambilan bersih</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Hapus</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                            <tr>
                                <td>#{{ $order->id }}</td>
                                <td>{{ $order->service }}</td>
                                <td>{{ $order->pickup_method === 'courier_pickup' ? 'Minta dijemput kurir' : 'Saya antar sendiri' }}</td>
                                <td>
                                    @if($order->return_method === 'courier_delivery')
                                        <span data-return-label="{{ $order->id }}">Diantar kurir</span>
                                    @elseif($order->return_method === 'customer_pickup')
                                        <span data-return-label="{{ $order->id }}">Saya jemput sendiri</span>
                                    @elseif($order->status === 'finished')
                                        <span data-return-label="{{ $order->id }}">Menunggu pilihan admin</span>
                                    @else
                                        <span data-return-label="{{ $order->id }}">Belum dipilih</span>
                                    @endif
                                </td>
                                <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    <span class="order-status order-status-{{ $order->status }}" data-order-status="{{ $order->id }}">
                                        @if($order->status === 'pending')
                                            Pending
                                        @elseif($order->status === 'processing')
                                            On Process
                                        @else
                                            Finish
                                        @endif
                                    </span>
                                </td>
                                <td>
                                    <form method="POST" action="{{ route('user.orders.destroy', $order) }}" onsubmit="return confirm('Hapus pesanan ini secara permanen?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="customer-order-delete-button" type="submit">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            <tr
                                class="delivery-tracking-table-row"
                                data-order-tracking-row="{{ $order->id }}"
                                @if($order->pickup_method !== 'courier_pickup' && $order->status !== 'finished') hidden @endif
                            >
                                <td colspan="7">
                                    @if($order->pickup_method === 'courier_pickup')
                                        @include('shared.delivery-tracker', ['order' => $order, 'journey' => 'pickup'])
                                    @endif
                                    <div
                                        class="customer-return-progress"
                                        data-order-return="{{ $order->id }}"
                                        @if($order->status !== 'finished') hidden @endif
                                    >
                                        <div data-return-delivery="{{ $order->id }}" @if($order->return_method !== 'courier_delivery') hidden @endif>
                                            @include('shared.delivery-tracker', ['order' => $order, 'journey' => 'delivery'])
                                        </div>
                                        <p class="delivery-mode-notice" data-return-pickup-message="{{ $order->id }}" @if($order->return_method !== 'customer_pickup') hidden @endif>
                                            Pakaian bersih menunggu kamu untuk dijemput.
                                        </p>
                                        <p class="delivery-mode-notice" data-return-waiting-message="{{ $order->id }}" @if($order->return_method !== null) hidden @endif>
                                            Admin akan menentukan apakah pakaian bersih diantar atau menunggu kamu menjemputnya.
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="empty-row">Belum ada pesanan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="customer-booking" id="pesan" aria-labelledby="customer-booking-title">
            <div class="customer-booking-layout">
                <div class="customer-booking-copy">
                    <p class="customer-booking-eyebrow">SATU LANGKAH KECIL MENUJU HARI YANG LEBIH RINGAN</p>
                    <h2 id="customer-booking-title">Siap bilang<br><span>“cucian, beres”?</span></h2>
                    <p>Pilih cara menyerahkan pakaian dan isi alamat yang dapat digunakan untuk penjemputan atau pengantaran kembali.</p>
                    <div class="customer-booking-detail">
                        <span class="customer-booking-detail-icon" aria-hidden="true">↗</span>
                        <span>Jadwal fleksibel<br><strong>Kamu pilih waktu yang nyaman.</strong></span>
                    </div>
                </div>

                <form class="customer-booking-form" id="booking-form" method="POST" action="{{ route('user.orders.store') }}">
                    @csrf
                    <div class="customer-booking-form-heading"><span>WASHUP / PESANAN</span><span>01 — 05</span></div>
                    @if(session('success'))
                        <p class="customer-booking-feedback" role="status">{{ session('success') }}</p>
                    @endif
                    @if($errors->any())
                        <p class="customer-booking-feedback customer-booking-feedback-error" role="alert">Periksa kembali data pemesananmu.</p>
                    @endif
                    <label for="customer-booking-name">Namamu</label>
                    <input id="customer-booking-name" name="customer_name" type="text" value="{{ old('customer_name', $customerName) }}" autocomplete="name" placeholder="Nama lengkap" required>
                    @error('customer_name')<span class="customer-booking-field-error">{{ $message }}</span>@enderror
                    <label for="customer-booking-phone">Nomor WhatsApp</label>
                    <input id="customer-booking-phone" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel" placeholder="08xx xxxx xxxx" required>
                    @error('phone')<span class="customer-booking-field-error">{{ $message }}</span>@enderror
                    <label for="customer-pickup-method">Cara menyerahkan pakaian</label>
                    <select id="customer-pickup-method" name="pickup_method" required>
                        <option value="">Pilih cara penyerahan</option>
                        <option value="self_dropoff" @selected(old('pickup_method') === 'self_dropoff')>Saya antar sendiri ke WashUp</option>
                        <option value="courier_pickup" @selected(old('pickup_method') === 'courier_pickup')>Minta dijemput kurir</option>
                    </select>
                    @error('pickup_method')<span class="customer-booking-field-error">{{ $message }}</span>@enderror
                    <label for="customer-booking-address">Alamat untuk jemput / pengantaran kembali</label>
                    <textarea id="customer-booking-address" name="address" rows="2" autocomplete="street-address" placeholder="Jalan, nomor rumah, patokan" required>{{ old('address') }}</textarea>
                    @error('address')<span class="customer-booking-field-error">{{ $message }}</span>@enderror
                    <label for="customer-booking-service">Layanan pilihan</label>
                    <select id="customer-booking-service" name="service" required>
                        <option value="">Pilih layanan</option>
                        @foreach(\App\Models\LaundryOrder::SERVICES as $service)
                            <option value="{{ $service }}" @selected(old('service') === $service)>{{ $service }}</option>
                        @endforeach
                    </select>
                    @error('service')<span class="customer-booking-field-error">{{ $message }}</span>@enderror
                    <button class="customer-booking-submit" type="submit">Kirim Pesanan <span aria-hidden="true">↗</span></button>
                    <p class="customer-booking-privacy">Pesanan akan langsung tercatat untuk ditinjau admin.</p>
                </form>
            </div>
        </section>
    </main>
</div>
<script src="{{ asset('washup/js/booking.js') }}" defer></script>
<script src="{{ asset('washup/js/delivery-tracking.js') }}" defer></script>
</body>
</html>
