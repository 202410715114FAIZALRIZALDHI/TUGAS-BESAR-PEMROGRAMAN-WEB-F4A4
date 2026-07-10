<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kopi Kita Roastery - Seller</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg: #f8f3ee;
            --panel: #fffdf9;
            --panel-soft: #f3e6dc;
            --border: #e5d5c9;
            --coffee-dark: #351714;
            --coffee-brown: #6f4e37;
            --coffee-soft: #b86b4a;
            --coffee-light: #ead6c8;
            --text: #2b211b;
            --muted: #8b7768;
            --success: #4f8f5f;
            --warning: #d69b45;
            --danger: #b94d43;
        }

        * {
            font-family: 'Outfit', sans-serif;
        }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
        }

        a {
            text-decoration: none;
        }

        .seller-shell {
            display: flex;
            min-height: 100vh;
        }

        .seller-sidebar {
            width: 250px;
            background: rgba(255, 253, 249, 0.97);
            border-right: 1px solid var(--border);
            padding: 28px 18px;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 1000;
        }

        .brand-title {
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -0.05em;
            color: var(--coffee-dark);
            margin-bottom: 2px;
        }

        .brand-subtitle {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.4;
            margin-bottom: 40px;
        }

        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 13px;
            color: var(--text);
            padding: 12px 14px;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 600;
            transition: 0.18s ease;
        }

        .sidebar-link i {
            color: var(--coffee-dark);
            font-size: 17px;
        }

        .sidebar-link:hover,
        .sidebar-link.active {
            background: var(--coffee-light);
            color: var(--coffee-dark);
        }

        .seller-main {
            margin-left: 250px;
            width: calc(100% - 250px);
            min-height: 100vh;
        }

        .seller-topbar {
            height: 70px;
            background: rgba(255, 253, 249, 0.88);
            border-bottom: 1px solid var(--border);
            backdrop-filter: blur(14px);
            position: sticky;
            top: 0;
            z-index: 900;
            padding: 0 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .search-box {
            width: 360px;
            max-width: 100%;
            position: relative;
        }

        .search-box i {
            position: absolute;
            top: 50%;
            left: 14px;
            transform: translateY(-50%);
            color: var(--muted);
        }

        .search-box input {
            width: 100%;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: #fffaf4;
            padding: 10px 14px 10px 40px;
            outline: none;
            font-size: 14px;
        }

        .search-box input:focus {
            border-color: var(--coffee-soft);
            box-shadow: 0 0 0 4px rgba(184, 107, 74, 0.13);
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .topbar-icon {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            color: var(--text);
            font-size: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: 0.2s ease;
            border: none;
            background: transparent;
            position: relative;
        }

        .topbar-icon:hover {
            background: var(--coffee-light);
            color: var(--coffee-dark);
        }

        .notification-badge {
            position: absolute;
            top: -3px;
            right: -3px;
            min-width: 18px;
            height: 18px;
            border-radius: 999px;
            background: #b91c1c;
            color: white;
            font-size: 10px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 5px;
            border: 2px solid var(--panel);
        }

        .notification-menu {
            width: 360px;
            padding: 0;
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 18px 40px rgba(53, 23, 20, 0.14);
        }

        .notification-header {
            padding: 16px;
            background: #fffaf4;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .notification-title {
            font-size: 15px;
            font-weight: 800;
            color: var(--coffee-dark);
            margin-bottom: 1px;
        }

        .notification-subtitle {
            font-size: 12px;
            color: var(--muted);
        }

        .notification-read-button {
            border: none;
            background: transparent;
            color: var(--coffee-soft);
            font-size: 12px;
            font-weight: 700;
            padding: 0;
        }

        .notification-list {
            max-height: 330px;
            overflow-y: auto;
            background: white;
        }

        .notification-item {
            display: block;
            padding: 14px 16px;
            border-bottom: 1px solid #f0e5dc;
            color: var(--text);
            transition: 0.18s ease;
        }

        .notification-item:hover {
            background: #fffaf4;
            color: var(--text);
        }

        .notification-item.unread {
            background: #fff7ed;
        }

        .notification-item-title {
            font-size: 13px;
            font-weight: 800;
            color: var(--coffee-dark);
            margin-bottom: 4px;
        }

        .notification-item-message {
            font-size: 12px;
            line-height: 1.45;
            color: var(--muted);
            margin-bottom: 6px;
        }

        .notification-item-time {
            font-size: 11px;
            color: #a18d7e;
        }

        .notification-empty {
            padding: 34px 18px;
            text-align: center;
            color: var(--muted);
            background: white;
        }

        .notification-empty i {
            color: var(--coffee-soft);
            font-size: 32px;
            margin-bottom: 8px;
        }

        .seller-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: var(--coffee-dark);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            flex-shrink: 0;
        }

        .seller-name {
            font-size: 14px;
            font-weight: 700;
            color: var(--coffee-dark);
        }

        .logout-topbar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #fee2e2;
            color: #991b1b;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            transition: 0.2s ease;
        }

        .logout-topbar:hover {
            background: #fecaca;
            color: #7f1d1d;
            transform: translateY(-1px);
        }

        .seller-content {
            padding: 28px;
        }

        .page-kicker {
            color: var(--coffee-brown);
            font-weight: 600;
            font-size: 15px;
            margin-bottom: 4px;
        }

        .page-title {
            font-size: 30px;
            font-weight: 800;
            letter-spacing: -0.04em;
            margin-bottom: 6px;
        }

        .page-subtitle {
            color: var(--muted);
            font-size: 15px;
            margin-bottom: 0;
        }

        .btn-roast {
            background: var(--coffee-dark);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 12px 20px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            transition: 0.2s ease;
        }

        .btn-roast:hover {
            background: #4a211d;
            color: white;
            transform: translateY(-1px);
        }

        .btn-outline-roast {
            background: transparent;
            color: var(--coffee-dark);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 11px 18px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-outline-roast:hover {
            background: var(--coffee-light);
            color: var(--coffee-dark);
        }

        .btn-danger-soft {
            background: #fee2e2;
            color: #991b1b;
            border: none;
            border-radius: 10px;
            padding: 10px 13px;
            font-weight: 700;
        }

        .btn-danger-soft:hover {
            background: #fecaca;
            color: #7f1d1d;
        }

        .stat-card {
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 22px;
            box-shadow: 0 12px 28px rgba(53, 23, 20, 0.05);
            min-height: 135px;
        }

        .stat-icon {
            width: 42px;
            height: 42px;
            background: var(--panel-soft);
            color: var(--coffee-dark);
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 14px;
            font-size: 19px;
        }

        .stat-meta {
            float: right;
            color: #527c55;
            font-size: 14px;
            font-weight: 600;
        }

        .stat-label {
            color: var(--text);
            font-size: 15px;
            margin-bottom: 2px;
        }

        .stat-value {
            font-size: 24px;
            font-weight: 700;
            margin: 0;
        }

        .panel-card {
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 14px;
            box-shadow: 0 12px 28px rgba(53, 23, 20, 0.05);
            overflow: hidden;
        }

        .panel-inner {
            padding: 24px;
        }

        .panel-title {
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .panel-subtitle {
            color: var(--muted);
            font-size: 14px;
            margin-bottom: 0;
        }

        .earning-card {
            background: var(--coffee-dark);
            color: white;
            border-radius: 14px;
            padding: 28px;
            height: 100%;
            min-height: 330px;
            box-shadow: 0 14px 32px rgba(53, 23, 20, 0.18);
        }

        .earning-label {
            color: rgba(255, 255, 255, 0.68);
            font-size: 14px;
            margin-bottom: 8px;
        }

        .earning-value {
            font-size: 34px;
            font-weight: 800;
            letter-spacing: -0.04em;
        }

        .chart-wrap {
            height: 260px;
            display: flex;
            align-items: end;
            gap: 22px;
            padding: 20px 10px 0;
        }

        .bar-item {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
        }

        .bar {
            width: 100%;
            max-width: 72px;
            background: #f3ece7;
            border-radius: 10px 10px 0 0;
        }

        .bar.active {
            background: #654b47;
        }

        .bar-label {
            color: var(--text);
            font-size: 14px;
        }

        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background: #f4eee8;
            border-bottom: 1px solid var(--border);
            color: var(--text);
            font-size: 14px;
            text-transform: uppercase;
            padding: 16px 22px;
        }

        .table tbody td {
            padding: 18px 22px;
            vertical-align: middle;
            border-color: var(--border);
            font-size: 15px;
        }

        .product-mini-img {
            width: 52px;
            height: 52px;
            border-radius: 12px;
            object-fit: contain;
            background: var(--panel-soft);
            padding: 4px;
        }

        .product-icon-box {
            width: 52px;
            height: 52px;
            border-radius: 12px;
            background: var(--panel-soft);
            color: var(--coffee-brown);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .badge-status {
            border-radius: 999px;
            padding: 6px 12px;
            font-size: 13px;
            font-weight: 700;
            text-transform: capitalize;
        }

        .status-pending,
        .status-waiting_confirmation {
            background: #f6e0d5;
            color: #8b4a32;
        }

        .status-diproses {
            background: #dbeafe;
            color: #1e40af;
        }

        .status-dikirim {
            background: #d1fae5;
            color: #065f46;
        }

        .status-selesai,
        .status-paid {
            background: #dff2e3;
            color: #2f7a42;
        }

        .status-unpaid {
            background: #e5e7eb;
            color: #374151;
        }

        .product-card {
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 12px 28px rgba(53, 23, 20, 0.05);
            height: 100%;
        }

        .product-img-wrap {
            height: 210px;
            background: var(--panel-soft);
            overflow: hidden;
        }

        .product-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .form-control,
        .form-select {
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 12px 14px;
            background: #fffaf4;
            font-size: 15px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--coffee-soft);
            box-shadow: 0 0 0 4px rgba(184, 107, 74, 0.13);
        }

        .empty-state {
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 50px 24px;
            text-align: center;
            box-shadow: 0 12px 28px rgba(53, 23, 20, 0.05);
        }

        .order-card {
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 16px;
            box-shadow: 0 12px 28px rgba(53, 23, 20, 0.05);
            padding: 24px;
        }

        .payment-proof {
            width: 100%;
            max-height: 220px;
            object-fit: contain;
            border-radius: 14px;
            border: 1px solid var(--border);
        }

        @media (max-width: 992px) {
            .seller-shell {
                flex-direction: column;
            }

            .seller-sidebar {
                position: relative;
                width: 100%;
                border-right: none;
                border-bottom: 1px solid var(--border);
            }

            .seller-main {
                margin-left: 0;
                width: 100%;
            }

            .seller-topbar {
                padding: 0 18px;
            }

            .search-box {
                display: none;
            }

            .seller-content {
                padding: 18px;
            }

            .notification-menu {
                width: 310px;
            }
        }

        @media (max-width: 576px) {
            .seller-name {
                display: none;
            }

            .topbar-actions {
                gap: 7px;
            }

            .seller-topbar {
                height: 64px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

@php
    $sellerNotifications = Auth::user()
        ->appNotifications()
        ->latest()
        ->take(6)
        ->get();

    $sellerUnreadCount = Auth::user()
        ->appNotifications()
        ->where('is_read', false)
        ->count();
@endphp

<div class="seller-shell">

    <aside class="seller-sidebar">
        <div class="brand-title">
            Kopi Kita Roastery
        </div>

        <div class="brand-subtitle">
            Premium Roaster<br>
            Seller Account
        </div>

        <div class="sidebar-menu">

            <a
                href="/seller/dashboard"
                class="sidebar-link {{ request()->is('seller/dashboard') ? 'active' : '' }}"
            >
                <i class="bi bi-grid"></i>
                Dashboard
            </a>

            <a
                href="/seller/products"
                class="sidebar-link {{ request()->is('seller/products*') ? 'active' : '' }}"
            >
                <i class="bi bi-box-seam"></i>
                Products
            </a>

            <a
                href="/seller/orders"
                class="sidebar-link {{ request()->is('seller/orders*') ? 'active' : '' }}"
            >
                <i class="bi bi-bag"></i>
                Orders
            </a>

            <a
                href="/profile"
                class="sidebar-link {{ request()->is('profile') ? 'active' : '' }}"
            >
                <i class="bi bi-person"></i>
                Profile
            </a>

            <a
                href="/seller/dashboard"
                class="sidebar-link"
            >
                <i class="bi bi-bar-chart"></i>
                Analytics
            </a>

        </div>
    </aside>

    <section class="seller-main">

        <header class="seller-topbar">

            <div class="search-box">
                <i class="bi bi-search"></i>

                <input
                    type="text"
                    placeholder="Search orders, products..."
                >
            </div>

            <div class="topbar-actions">

                <div class="dropdown">
                    <button
                        type="button"
                        class="topbar-icon"
                        title="Notifications"
                        data-bs-toggle="dropdown"
                        data-bs-auto-close="outside"
                        aria-expanded="false"
                    >
                        <i class="bi bi-bell"></i>

                        @if($sellerUnreadCount > 0)
                            <span class="notification-badge">
                                {{ $sellerUnreadCount > 9 ? '9+' : $sellerUnreadCount }}
                            </span>
                        @endif
                    </button>

                    <div class="dropdown-menu dropdown-menu-end notification-menu">
                        <div class="notification-header">
                            <div>
                                <div class="notification-title">
                                    Notifications
                                </div>

                                <div class="notification-subtitle">
                                    {{ $sellerUnreadCount }} unread notification
                                </div>
                            </div>

                            @if($sellerUnreadCount > 0)
                                <form
                                    action="{{ route('seller.notifications.readAll') }}"
                                    method="POST"
                                >
                                    @csrf

                                    <button
                                        type="submit"
                                        class="notification-read-button"
                                    >
                                        Mark all read
                                    </button>
                                </form>
                            @endif
                        </div>

                        <div class="notification-list">
                            @forelse($sellerNotifications as $notification)
                                <a
                                    href="{{ $notification->link ?? '#' }}"
                                    class="notification-item {{ !$notification->is_read ? 'unread' : '' }}"
                                >
                                    <div class="notification-item-title">
                                        {{ $notification->title }}
                                    </div>

                                    <div class="notification-item-message">
                                        {{ $notification->message }}
                                    </div>

                                    <div class="notification-item-time">
                                        {{ $notification->created_at->diffForHumans() }}
                                    </div>
                                </a>
                            @empty
                                <div class="notification-empty">
                                    <i class="bi bi-bell"></i>

                                    <div class="fw-bold">
                                        Belum ada notifikasi
                                    </div>

                                    <div class="small">
                                        Notifikasi pesanan dan pembayaran akan muncul di sini.
                                    </div>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <a
                    href="/seller/products"
                    class="topbar-icon"
                    title="Products"
                >
                    <i class="bi bi-box-seam"></i>
                </a>

                <div style="width: 1px; height: 30px; background: var(--border);"></div>

                <a
                    href="/profile"
                    class="seller-avatar"
                    title="Profile"
                >
                    {{ strtoupper(substr(Auth::user()->name ?? 'S', 0, 1)) }}
                </a>

                <div class="seller-name">
                    {{ Auth::user()->name }}
                </div>

                <a
                    href="/logout"
                    class="logout-topbar"
                    title="Logout"
                >
                    <i class="bi bi-box-arrow-right"></i>
                </a>

            </div>
        </header>

        <main class="seller-content">
            @yield('content')
        </main>

    </section>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>
</html>