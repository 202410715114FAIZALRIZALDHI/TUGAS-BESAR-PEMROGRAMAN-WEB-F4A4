<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kopi Kita Roastery - Admin</title>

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

        .admin-shell {
            display: flex;
            min-height: 100vh;
        }

        .admin-sidebar {
            width: 250px;
            background: var(--panel);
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
            margin-bottom: 4px;
        }

        .brand-subtitle {
            color: var(--muted);
            font-size: 14px;
            margin-bottom: 38px;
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
            padding: 12px 14px;
            border-radius: 12px;
            color: var(--text);
            font-size: 15px;
            font-weight: 600;
            transition: 0.2s ease;
        }

        .sidebar-link i {
            font-size: 17px;
            color: var(--coffee-dark);
        }

        .sidebar-link:hover,
        .sidebar-link.active {
            background: var(--coffee-light);
            color: var(--coffee-dark);
        }

        .admin-main {
            margin-left: 250px;
            width: calc(100% - 250px);
            min-height: 100vh;
        }

        .admin-topbar {
            height: 70px;
            background: rgba(255, 253, 249, 0.9);
            border-bottom: 1px solid var(--border);
            backdrop-filter: blur(14px);
            position: sticky;
            top: 0;
            z-index: 900;
            padding: 0 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .search-box {
            width: 370px;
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
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text);
            font-size: 18px;
        }

        .topbar-icon:hover {
            background: var(--coffee-light);
            color: var(--coffee-dark);
        }

        .admin-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: var(--coffee-dark);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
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
        }

        .logout-topbar:hover {
            background: #fecaca;
            color: #7f1d1d;
        }

        .admin-content {
            padding: 28px;
        }

        .page-heading {
            margin-bottom: 24px;
        }

        .page-kicker {
            color: var(--coffee-brown);
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .page-title {
            font-size: 30px;
            font-weight: 800;
            letter-spacing: -0.04em;
            margin: 0;
        }

        .stat-card {
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 22px;
            min-height: 138px;
            box-shadow: 0 12px 28px rgba(53, 23, 20, 0.05);
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
        }

        .stat-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: var(--panel-soft);
            color: var(--coffee-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .stat-growth {
            color: var(--success);
            font-size: 12px;
            font-weight: 700;
        }

        .stat-label {
            color: var(--muted);
            font-size: 14px;
            margin-bottom: 4px;
        }

        .stat-value {
            font-size: 24px;
            font-weight: 800;
            margin: 0;
        }

        .stat-card.dark {
            background: var(--coffee-dark);
            border-color: var(--coffee-dark);
            color: white;
        }

        .stat-card.dark .stat-label {
            color: rgba(255, 255, 255, 0.7);
        }

        .stat-card.dark .stat-icon {
            background: rgba(255, 255, 255, 0.12);
            color: white;
        }

        .panel-card {
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 22px;
            box-shadow: 0 12px 28px rgba(53, 23, 20, 0.05);
        }

        .panel-title {
            font-size: 17px;
            font-weight: 800;
            margin-bottom: 4px;
        }

        .panel-subtitle {
            color: var(--muted);
            font-size: 14px;
            margin-bottom: 20px;
        }

        .menu-card {
            background: #faf6f1;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 18px;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .menu-icon {
            width: 42px;
            height: 42px;
            border-radius: 11px;
            background: var(--coffee-light);
            color: var(--coffee-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            margin-bottom: 14px;
        }

        .menu-card h5 {
            font-weight: 800;
            margin-bottom: 8px;
        }

        .menu-card p {
            color: var(--muted);
            font-size: 14px;
            flex-grow: 1;
        }

        .btn-coffee {
            background: var(--coffee-dark);
            color: white;
            border: 1px solid var(--coffee-dark);
            border-radius: 11px;
            padding: 10px 14px;
            font-weight: 700;
        }

        .btn-coffee:hover {
            background: #4a211d;
            border-color: #4a211d;
            color: white;
        }

        .btn-outline-coffee {
            background: transparent;
            color: var(--coffee-dark);
            border: 1px solid var(--border);
            border-radius: 11px;
            padding: 10px 14px;
            font-weight: 700;
        }

        .btn-outline-coffee:hover {
            background: var(--coffee-light);
            color: var(--coffee-dark);
        }

        .mini-list-item {
            background: #faf6f1;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }

        @media (max-width: 992px) {
            .admin-shell {
                flex-direction: column;
            }

            .admin-sidebar {
                position: relative;
                width: 100%;
                border-right: none;
                border-bottom: 1px solid var(--border);
            }

            .admin-main {
                margin-left: 0;
                width: 100%;
            }

            .search-box {
                display: none;
            }

            .admin-content {
                padding: 18px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<div class="admin-shell">

    <aside class="admin-sidebar">
        <div class="brand-title">
            Kopi Kita Roastery
        </div>

        <div class="brand-subtitle">
            Administrator Account
        </div>

        <div class="sidebar-menu">
            <a href="/admin/dashboard"
               class="sidebar-link {{ request()->is('admin/dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid"></i>
                Dashboard
            </a>

            <a href="/admin/users"
               class="sidebar-link {{ request()->is('admin/users*') ? 'active' : '' }}">
                <i class="bi bi-people"></i>
                Users
            </a>

            <a href="/admin/products"
               class="sidebar-link {{ request()->is('admin/products*') ? 'active' : '' }}">
                <i class="bi bi-box-seam"></i>
                Products
            </a>

            <a href="/admin/orders"
               class="sidebar-link {{ request()->is('admin/orders*') ? 'active' : '' }}">
                <i class="bi bi-receipt"></i>
                Orders
            </a>

            <a href="/profile"
               class="sidebar-link {{ request()->is('profile') ? 'active' : '' }}">
                <i class="bi bi-gear"></i>
                Settings
            </a>
        </div>
    </aside>

    <section class="admin-main">

        <header class="admin-topbar">
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="text" placeholder="Search orders, products, users...">
            </div>

            <div class="topbar-actions">
                <a href="/admin/orders" class="topbar-icon" title="Notifications">
                    <i class="bi bi-bell"></i>
                </a>

                <a href="/admin/products" class="topbar-icon" title="Products">
                    <i class="bi bi-box-seam"></i>
                </a>

                <div style="width: 1px; height: 28px; background: var(--border);"></div>

                <div class="admin-avatar">
                    {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                </div>

                <span class="d-none d-md-inline fw-semibold">
                    {{ Auth::user()->name }}
                </span>

                <a href="/logout" class="logout-topbar" title="Logout">
                    <i class="bi bi-box-arrow-right"></i>
                </a>
            </div>
        </header>

        <main class="admin-content">
            @yield('content')
        </main>

    </section>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>
</html>