@extends('layouts.main')

@section('content')

<div class="page-heading">
    <div class="page-kicker">Admin Dashboard</div>
    <h1 class="page-title">Marketplace Overview</h1>
</div>

<div class="row g-3 mb-3">

    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-icon">
                    <i class="bi bi-people"></i>
                </div>

                <span class="stat-growth">Users</span>
            </div>

            <div class="stat-label">Total Users</div>
            <h2 class="stat-value">{{ $totalUsers }}</h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-icon">
                    <i class="bi bi-box-seam"></i>
                </div>

                <span class="stat-growth">Products</span>
            </div>

            <div class="stat-label">Total Products</div>
            <h2 class="stat-value">{{ $totalProducts }}</h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-icon">
                    <i class="bi bi-receipt"></i>
                </div>

                <span class="stat-growth">Orders</span>
            </div>

            <div class="stat-label">Total Orders</div>
            <h2 class="stat-value">{{ $totalOrders }}</h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card dark">
            <div class="stat-top">
                <div class="stat-icon">
                    <i class="bi bi-wallet2"></i>
                </div>

                <span class="stat-growth">Revenue</span>
            </div>

            <div class="stat-label">Total Revenue</div>

            <h2 class="stat-value">
                Rp {{ number_format($totalRevenue, 0, ',', '.') }}
            </h2>
        </div>
    </div>

</div>

<div class="row g-3">

    <div class="col-lg-8">
        <div class="panel-card h-100">
            <div class="panel-title">Management Menu</div>

            <div class="panel-subtitle">
                Kelola data utama marketplace Kopi Kita Roastery.
            </div>

            <div class="row g-3">

                <div class="col-md-4">
                    <div class="menu-card">
                        <div class="menu-icon">
                            <i class="bi bi-people"></i>
                        </div>

                        <h5>Users</h5>

                        <p>
                            Kelola role dan akun pengguna.
                        </p>

                        <a href="/admin/users" class="btn btn-coffee w-100">
                            Manage Users
                        </a>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="menu-card">
                        <div class="menu-icon">
                            <i class="bi bi-box-seam"></i>
                        </div>

                        <h5>Products</h5>

                        <p>
                            Pantau produk dari semua seller.
                        </p>

                        <a href="/admin/products" class="btn btn-outline-coffee w-100">
                            Manage Products
                        </a>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="menu-card">
                        <div class="menu-icon">
                            <i class="bi bi-receipt"></i>
                        </div>

                        <h5>Orders</h5>

                        <p>
                            Update order dan pembayaran.
                        </p>

                        <a href="/admin/orders" class="btn btn-coffee w-100">
                            Manage Orders
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="panel-card h-100">
            <div class="panel-title">Quick Review</div>

            <div class="panel-subtitle">
                Status yang perlu dipantau admin.
            </div>

            <div class="mini-list-item">
                <div>
                    <strong>{{ $pendingOrders }}</strong>

                    <div class="text-muted" style="font-size: 12px;">
                        Pending Orders
                    </div>
                </div>

                <i class="bi bi-chevron-right"></i>
            </div>

            <div class="mini-list-item">
                <div>
                    <strong>{{ $waitingPayments }}</strong>

                    <div class="text-muted" style="font-size: 12px;">
                        Waiting Payments
                    </div>
                </div>

                <i class="bi bi-chevron-right"></i>
            </div>

            <a href="/admin/orders" class="btn btn-outline-coffee w-100 mt-2">
                View All Orders
            </a>
        </div>
    </div>

</div>

@endsection