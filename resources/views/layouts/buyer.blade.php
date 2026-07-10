<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kopi Kita Roastery</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
        rel="stylesheet"
    >

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin
    >

    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Outfit:wght@300;400;500;600;700&display=swap"
        rel="stylesheet"
    >

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            corePlugins: {
                preflight: false,
            },

            theme: {
                extend: {
                    fontFamily: {
                        display: ['Cormorant Garamond', 'serif'],
                        sans: ['Outfit', 'sans-serif'],
                    },

                    colors: {
                        coffee: {
                            50: '#FAF6F1',
                            100: '#F5EDE3',
                            200: '#E8DED4',
                            300: '#D4C4B0',
                            400: '#B86B4A',
                            500: '#8B5A3C',
                            600: '#5C3D2E',
                            700: '#3D2817',
                            800: '#2C1810',
                            900: '#1A0F0A',
                        }
                    }
                }
            }
        }
    </script>

    <style>
        :root {
            --bg: #f7f0e9;
            --panel: #fffaf4;
            --coffee-dark: #321816;
            --coffee-brown: #6f4e37;
            --cream-border: #e4d4c7;
            --text: #2b211b;
            --muted: #8b7768;
            --accent: #B86B4A;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background: var(--bg);
            color: var(--text);
        }

        a {
            text-decoration: none;
        }

        .bg-pattern {
            background-image:
                radial-gradient(
                    circle at 20% 20%,
                    rgba(184, 107, 74, 0.08) 0%,
                    transparent 50%
                ),
                radial-gradient(
                    circle at 80% 80%,
                    rgba(184, 107, 74, 0.05) 0%,
                    transparent 50%
                );
        }

        .market-navbar {
            height: 68px;
            background: rgba(255, 250, 244, 0.9);
            border-bottom: 1px solid var(--cream-border);
            backdrop-filter: blur(14px);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .brand {
            font-size: 20px;
            font-weight: 800;
            letter-spacing: -0.05em;
            color: var(--coffee-dark);
        }

        .brand:hover {
            color: var(--coffee-dark);
        }

        .nav-menu a {
            color: var(--text);
            font-size: 13px;
            font-weight: 600;
            padding: 8px 10px;
            border-radius: 999px;
        }

        .nav-menu a:hover {
            background: #ead8c8;
            color: var(--coffee-dark);
        }

        .nav-icon {
            color: var(--text);
            font-size: 18px;
            position: relative;
        }

        .nav-icon:hover {
            color: var(--accent);
        }

        .nav-icon-button {
            color: var(--text);
            font-size: 18px;
            position: relative;
            border: none;
            background: transparent;
            padding: 0;
            width: 24px;
            height: 24px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .nav-icon-button:hover {
            color: var(--accent);
        }

        .notification-badge {
            position: absolute;
            top: -8px;
            right: -10px;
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
            border: 1px solid var(--cream-border);
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 18px 40px rgba(26, 15, 10, 0.14);
        }

        .notification-header {
            padding: 16px;
            background: #fffaf4;
            border-bottom: 1px solid var(--cream-border);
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
            color: var(--accent);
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
            color: var(--accent);
            font-size: 32px;
            margin-bottom: 8px;
        }

        .buyer-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--coffee-dark);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 800;
        }

        .page-shell {
            max-width: 1180px;
            margin: 0 auto;
            padding: 32px 18px 48px;
            position: relative;
            z-index: 10;
        }

        .font-display {
            font-family: 'Cormorant Garamond', serif;
        }

        .page-label {
            color: var(--accent);
            font-weight: 600;
            font-size: 13px;
            letter-spacing: .08em;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .page-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 46px;
            font-weight: 700;
            color: #2C1810;
            letter-spacing: -0.04em;
            line-height: 1.05;
        }

        .page-subtitle {
            color: #5C3D2E;
            font-size: 16px;
            max-width: 580px;
            margin-top: 12px;
        }

        .market-card {
            background: white;
            border: 1px solid #E8DED4;
            border-radius: 20px;
            box-shadow: 0 14px 32px rgba(26, 15, 10, 0.06);
        }

        .btn-roast {
            background: linear-gradient(
                135deg,
                #B86B4A 0%,
                #9E5A3D 100%
            );
            color: white;
            border: none;
            padding: 11px 18px;
            border-radius: 12px;
            font-weight: 700;
            transition: all 0.3s ease;
            box-shadow: 0 4px 14px rgba(184, 107, 74, 0.28);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
        }

        .btn-roast:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(184, 107, 74, 0.38);
            color: white;
        }

        .btn-outline-roast {
            background: transparent;
            color: #3D2817;
            border: 1px solid #E8DED4;
            padding: 11px 18px;
            border-radius: 12px;
            font-weight: 700;
            transition: all 0.3s ease;
        }

        .btn-outline-roast:hover {
            border-color: var(--accent);
            background: #FAF6F1;
            color: #3D2817;
        }

        .btn-danger-soft {
            background: #FEE2E2;
            color: #991B1B;
            border: none;
            padding: 10px 14px;
            border-radius: 12px;
            font-weight: 700;
        }

        .btn-danger-soft:hover {
            background: #FCA5A5;
            color: #7F1D1D;
        }

        .product-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid #E8DED4;
            transition: all 0.4s ease;
            height: 100%;
        }

        .product-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 40px rgba(26, 15, 10, 0.12);
            border-color: #B86B4A;
        }

        .product-img-wrap {
            position: relative;
            height: 210px;
            background: linear-gradient(
                145deg,
                #F5EDE3 0%,
                #E8DED4 100%
            );
            overflow: hidden;
        }

        .product-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }

        .product-card:hover .product-img-wrap img {
            transform: scale(1.08);
        }

        .product-badge {
            position: absolute;
            top: 16px;
            left: 16px;
            background: rgba(255, 255, 255, 0.95);
            padding: 6px 14px;
            border-radius: 100px;
            font-size: 11px;
            font-weight: 700;
            color: #2C1810;
        }

        .product-favorite {
            position: absolute;
            top: 16px;
            right: 16px;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.95);
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            color: #6B5B4F;
        }

        .product-favorite:hover {
            background: #B86B4A;
            color: white;
            transform: scale(1.1);
        }

        .product-favorite.active {
            background: #E53E3E;
            color: white;
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            padding: 6px 14px;
            border-radius: 100px;
            font-size: 12px;
            font-weight: 700;
            text-transform: capitalize;
        }

        .status-pending {
            background: #FEF3C7;
            color: #92400E;
        }

        .status-diproses {
            background: #DBEAFE;
            color: #1E40AF;
        }

        .status-dikirim {
            background: #D1FAE5;
            color: #065F46;
        }

        .status-selesai {
            background: #E0E7FF;
            color: #3730A3;
        }

        .status-unpaid {
            background: #E5E7EB;
            color: #374151;
        }

        .status-waiting_confirmation {
            background: #FEF3C7;
            color: #92400E;
        }

        .status-paid {
            background: #D1FAE5;
            color: #065F46;
        }

        .form-control,
        .form-select {
            border: 1px solid #E8DED4;
            border-radius: 14px;
            padding: 13px 15px;
            font-size: 14px;
            background: #fffdf8;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #B86B4A;
            box-shadow: 0 0 0 4px rgba(184, 107, 74, 0.14);
        }

        .empty-state {
            background: white;
            border: 1px solid #E8DED4;
            border-radius: 20px;
            padding: 48px 24px;
            text-align: center;
        }

        .section-heading {
            font-family: 'Cormorant Garamond', serif;
            font-size: 30px;
            font-weight: 700;
            color: #2C1810;
            margin-bottom: 18px;
        }

        .floating-beans {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 0;
            overflow: hidden;
        }

        .bean {
            position: absolute;
            width: 20px;
            height: 28px;
            background: linear-gradient(
                135deg,
                #5C3D2E 0%,
                #3D2817 100%
            );
            border-radius: 50% 50% 50% 50% / 60% 60% 40% 40%;
            opacity: 0.035;
            animation: floatBean 20s infinite ease-in-out;
        }

        .bean::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 2px;
            height: 60%;
            background: rgba(26, 15, 10, 0.3);
        }

        .bean:nth-child(1) {
            left: 10%;
            top: 20%;
            animation-delay: 0s;
        }

        .bean:nth-child(2) {
            left: 25%;
            top: 60%;
            animation-delay: -4s;
            width: 15px;
            height: 21px;
        }

        .bean:nth-child(3) {
            left: 50%;
            top: 30%;
            animation-delay: -8s;
        }

        .bean:nth-child(4) {
            left: 70%;
            top: 70%;
            animation-delay: -12s;
            width: 25px;
            height: 35px;
        }

        .bean:nth-child(5) {
            left: 85%;
            top: 15%;
            animation-delay: -16s;
        }

        .bean:nth-child(6) {
            left: 40%;
            top: 85%;
            animation-delay: -2s;
            width: 18px;
            height: 25px;
        }

        @keyframes floatBean {
            0%,
            100% {
                transform: translateY(0) rotate(15deg);
            }

            50% {
                transform: translateY(-30px) rotate(25deg);
            }
        }

        @media (max-width: 768px) {
            .market-navbar {
                height: auto;
                padding: 12px 0;
            }

            .page-title {
                font-size: 36px;
            }

            .product-img-wrap {
                height: 190px;
            }

            .notification-menu {
                width: 310px;
            }
        }
    </style>

    @stack('styles')
</head>

<body class="@yield('body-class')">

@php
    $buyerNotifications = Auth::user()
        ->appNotifications()
        ->latest()
        ->take(6)
        ->get();

    $buyerUnreadCount = Auth::user()
        ->appNotifications()
        ->where('is_read', false)
        ->count();
@endphp

<nav class="market-navbar">
    <div class="container h-100 d-flex align-items-center justify-content-between flex-wrap gap-3">

        <div class="d-flex align-items-center gap-4">

            <a href="/buyer/dashboard" class="brand">
                Kopi Kita Roastery
            </a>

            <div class="nav-menu d-none d-lg-flex gap-1">

                <a href="/buyer/products">
                    Shop
                </a>

                <a href="/buyer/orders">
                    Orders
                </a>

                <a href="/buyer/cart">
                    Cart
                </a>

                <a href="/profile">
                    Profile
                </a>

            </div>

        </div>

        <div class="d-flex align-items-center gap-3">

            <div class="dropdown">
                <button
                    type="button"
                    class="nav-icon-button"
                    title="Notifications"
                    data-bs-toggle="dropdown"
                    data-bs-auto-close="outside"
                    aria-expanded="false"
                >
                    <i class="bi bi-bell"></i>

                    @if($buyerUnreadCount > 0)
                        <span class="notification-badge">
                            {{ $buyerUnreadCount > 9 ? '9+' : $buyerUnreadCount }}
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
                                {{ $buyerUnreadCount }} unread notification
                            </div>
                        </div>

                        @if($buyerUnreadCount > 0)
                            <form
                                action="{{ route('buyer.notifications.readAll') }}"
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
                        @forelse($buyerNotifications as $notification)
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
                                    Notifikasi checkout dan status pesanan akan muncul di sini.
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <a href="/buyer/cart" class="nav-icon">
                <i class="bi bi-cart3"></i>
            </a>

            <a href="/logout" class="nav-icon">
                <i class="bi bi-box-arrow-right"></i>
            </a>

            <div class="buyer-avatar">
                {{ strtoupper(substr(Auth::user()->name ?? 'B', 0, 1)) }}
            </div>

        </div>

    </div>
</nav>

<main>
    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>
</html>