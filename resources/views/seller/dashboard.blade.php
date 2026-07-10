@extends('layouts.seller')

@section('content')

@php
    $products = \App\Models\Product::where('seller_id', Auth::id())->latest()->get();

    $orderItems = \App\Models\OrderItem::with(['order.buyer', 'product'])
        ->whereHas('product', function ($query) {
            $query->where('seller_id', Auth::id());
        })
        ->latest()
        ->get();

    $totalProducts = $products->count();

    $totalOrders = $orderItems->pluck('order_id')->unique()->count();

    $totalRevenue = $orderItems
        ->filter(function ($item) {
            return optional($item->order)->payment_status == 'paid';
        })
        ->sum(function ($item) {
            return $item->price * $item->quantity;
        });

    $pendingOrders = $orderItems
        ->filter(function ($item) {
            return optional($item->order)->status == 'pending';
        })
        ->pluck('order_id')
        ->unique()
        ->count();

    $latestProducts = $products->take(3);

    $latestOrders = $orderItems->take(5);
@endphp

<div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
    <div>
        <div class="page-kicker">Roastery Overview</div>

        <h1 class="page-title">
            Welcome back, {{ Auth::user()->name }}
        </h1>

        <p class="page-subtitle">
            Pantau performa toko, produk aktif, pesanan masuk, dan pendapatan.
        </p>
    </div>

    <a href="/seller/products/create" class="btn-roast">
        <i class="bi bi-plus-lg"></i>
        New Product
    </a>
</div>

<div class="row g-4 mb-4">

    <div class="col-md-3">
        <div class="stat-card">
            <span class="stat-meta">+ new</span>

            <div class="stat-icon">
                <i class="bi bi-box-seam"></i>
            </div>

            <div class="stat-label">Total Products</div>
            <h2 class="stat-value">{{ $totalProducts }}</h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card">
            <span class="stat-meta">+14%</span>

            <div class="stat-icon">
                <i class="bi bi-cart3"></i>
            </div>

            <div class="stat-label">Total Orders</div>
            <h2 class="stat-value">{{ $totalOrders }}</h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card">
            <span class="stat-meta">Paid</span>

            <div class="stat-icon">
                <i class="bi bi-wallet2"></i>
            </div>

            <div class="stat-label">Total Revenue</div>
            <h2 class="stat-value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card">
            <span class="badge-status status-pending float-end">Urgent</span>

            <div class="stat-icon">
                <i class="bi bi-clipboard-check"></i>
            </div>

            <div class="stat-label">Pending Orders</div>
            <h2 class="stat-value">{{ $pendingOrders }}</h2>
        </div>
    </div>

</div>

<div class="row g-4 mb-4">

    <div class="col-lg-8">
        <div class="panel-card">
            <div class="panel-inner">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <div class="panel-title">Revenue Trends</div>
                        <p class="panel-subtitle">Estimasi performa pendapatan mingguan</p>
                    </div>

                    <select class="form-select form-select-sm" style="width: 150px;">
                        <option>Last 30 Days</option>
                    </select>
                </div>

                <div class="chart-wrap">
                    <div class="bar-item">
                        <div class="bar" style="height: 90px;"></div>
                        <div class="bar-label">Mon</div>
                    </div>

                    <div class="bar-item">
                        <div class="bar" style="height: 125px;"></div>
                        <div class="bar-label">Tue</div>
                    </div>

                    <div class="bar-item">
                        <div class="bar" style="height: 100px;"></div>
                        <div class="bar-label">Wed</div>
                    </div>

                    <div class="bar-item">
                        <div class="bar" style="height: 155px;"></div>
                        <div class="bar-label">Thu</div>
                    </div>

                    <div class="bar-item">
                        <div class="bar" style="height: 132px;"></div>
                        <div class="bar-label">Fri</div>
                    </div>

                    <div class="bar-item">
                        <div class="bar active" style="height: 190px;"></div>
                        <div class="bar-label">Sat</div>
                    </div>

                    <div class="bar-item">
                        <div class="bar" style="height: 110px;"></div>
                        <div class="bar-label">Sun</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="earning-card">
            <div class="d-flex justify-content-between align-items-center mb-5">
                <div class="text-uppercase" style="letter-spacing: 0.12em;">
                    Earnings
                </div>

                <i class="bi bi-wallet2"></i>
            </div>

            <div class="earning-label">Available Balance</div>
            <div class="earning-value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>

            <hr style="border-color: rgba(255,255,255,.18); margin: 70px 0 24px;">

            <div class="d-flex justify-content-between mb-4">
                <span style="color: rgba(255,255,255,.72);">Withdrawable Amount</span>
                <strong>Rp {{ number_format($totalRevenue, 0, ',', '.') }}</strong>
            </div>

            <button class="btn w-100" style="background: #ffd6d2; color: #351714; border-radius: 12px; padding: 13px; font-weight: 700;">
                Withdraw to Bank
            </button>
        </div>
    </div>

</div>

<div class="row g-4 mb-4">

    <div class="col-lg-8">
        <div class="panel-card">
            <div class="panel-inner d-flex justify-content-between align-items-center">
                <div class="panel-title mb-0">Active Products</div>
                <a href="/seller/products" class="text-dark fw-semibold">View All</a>
            </div>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Stock</th>
                            <th>Price</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($latestProducts as $product)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        @if($product->image)
                                            <img src="{{ asset('storage/' . $product->image) }}" class="product-mini-img">
                                        @else
                                            <div class="product-icon-box">
                                                <i class="bi bi-cup-hot"></i>
                                            </div>
                                        @endif

                                        <div>
                                            <strong>{{ $product->name }}</strong>
                                            <div class="text-muted small">{{ $product->category->name ?? '-' }}</div>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <span class="{{ $product->stock <= 10 ? 'text-danger' : '' }}">
                                        {{ $product->stock }}
                                    </span>
                                </td>

                                <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>

                                <td>
                                    <a href="/seller/products/{{ $product->id }}/edit" class="text-dark">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    Belum ada produk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="panel-card h-100">
            <div class="panel-inner">
                <div class="d-flex justify-content-between">
                    <div class="panel-title">Recent Reviews</div>
                    <div>4.9 ★</div>
                </div>

                <div class="mt-4">
                    <strong>Sarah J.</strong>
                    <div class="small my-2">★★★★★</div>
                    <p class="text-muted">
                        “The roast profile is perfect. Incredible coffee notes!”
                    </p>
                    <div class="text-muted small">2 hours ago</div>
                </div>

                <hr>

                <div>
                    <strong>Michael T.</strong>
                    <div class="small my-2">★★★★★</div>
                    <p class="text-muted">
                        “Fast shipping. Great body and balanced acidity.”
                    </p>
                    <div class="text-muted small">Yesterday</div>
                </div>
            </div>
        </div>
    </div>

</div>

<div class="panel-card">
    <div class="panel-inner d-flex justify-content-between align-items-center">
        <div class="panel-title mb-0">Recent Orders</div>

        <a href="/seller/orders" class="btn-outline-roast">
            View All Orders
        </a>
    </div>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Buyer</th>
                    <th>Product</th>
                    <th>Status</th>
                    <th>Amount</th>
                </tr>
            </thead>

            <tbody>
                @forelse($latestOrders as $item)
                    <tr>
                        <td>#ORD-{{ $item->order->id }}</td>

                        <td>{{ $item->order->buyer->name ?? '-' }}</td>

                        <td>{{ $item->product->name ?? 'Produk sudah dihapus' }}</td>

                        <td>
                            <span class="badge-status status-{{ $item->order->status }}">
                                {{ $item->order->status }}
                            </span>
                        </td>

                        <td>Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            Belum ada order.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection