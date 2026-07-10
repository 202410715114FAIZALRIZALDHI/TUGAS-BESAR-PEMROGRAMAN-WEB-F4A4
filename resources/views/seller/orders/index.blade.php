@extends('layouts.seller')

@push('styles')
<style>
    .seller-order-card {
        background: var(--panel);
        border: 1px solid var(--border);
        border-radius: 18px;
        box-shadow: 0 12px 28px rgba(53, 23, 20, 0.05);
        padding: 24px;
        margin-bottom: 24px;
    }

    .order-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 18px;
        flex-wrap: wrap;
        margin-bottom: 22px;
        padding-bottom: 18px;
        border-bottom: 1px solid var(--border);
    }

    .order-id-label {
        color: var(--muted);
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 4px;
    }

    .order-id-title {
        font-size: 28px;
        font-weight: 800;
        letter-spacing: -0.04em;
        color: var(--coffee-dark);
        margin-bottom: 4px;
    }

    .order-date {
        color: var(--muted);
        font-size: 14px;
        margin-bottom: 0;
    }

    .order-section-box {
        background: #f8f3ee;
        border: 1px solid var(--border);
        border-radius: 16px;
        padding: 18px;
        height: 100%;
    }

    .order-section-title {
        font-size: 17px;
        font-weight: 800;
        color: var(--coffee-dark);
        margin-bottom: 16px;
    }

    .info-list {
        display: flex;
        flex-direction: column;
        gap: 13px;
    }

    .info-row {
        display: flex;
        gap: 12px;
        align-items: flex-start;
    }

    .info-icon {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        background: #ead6c8;
        color: var(--coffee-dark);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .info-label {
        color: var(--muted);
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        margin-bottom: 2px;
    }

    .info-value {
        color: var(--text);
        font-size: 14px;
        font-weight: 600;
        line-height: 1.5;
        margin-bottom: 0;
    }

    .product-detail-card {
        background: transparent;
        border: none;
        border-radius: 0;
        padding: 0;
        display: flex;
        gap: 14px;
        align-items: center;
        margin-bottom: 16px;
    }

    .product-detail-img {
        width: 92px;
        height: 92px;
        border-radius: 14px;
        background: #fffdf9;
        border: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        flex-shrink: 0;
    }

    .product-detail-img img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        padding: 8px;
    }

    .product-name {
        font-size: 17px;
        font-weight: 800;
        color: var(--coffee-dark);
        margin-bottom: 4px;
    }

    .product-meta {
        color: var(--muted);
        font-size: 13px;
        margin-bottom: 6px;
    }

    .product-total {
        font-size: 18px;
        font-weight: 800;
        color: var(--coffee-dark);
        margin-bottom: 0;
    }

    .product-status-box {
        background: #fffdf9;
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 14px;
        margin-top: 6px;
    }

    .payment-proof-wrap {
        background: #fffdf9;
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 14px;
        min-height: 190px;
    }

    .payment-proof-img {
        display: block;
        max-width: 100%;
        max-height: 260px;
        width: auto;
        height: auto;
        object-fit: contain;
        border-radius: 10px;
    }

    .payment-empty {
        width: 100%;
        min-height: 190px;
        background: #fffdf9;
        border: 1px dashed #cdb9aa;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        color: var(--muted);
        padding: 20px;
    }

    .status-action-box {
        margin-top: 22px;
        padding: 18px;
        border-radius: 16px;
        background: #fffdf9;
        border: 1px solid var(--border);
    }

    .badge-status {
        white-space: nowrap;
    }

    @media (max-width: 768px) {
        .product-detail-card {
            align-items: flex-start;
        }

        .product-detail-img {
            width: 78px;
            height: 78px;
        }

        .order-id-title {
            font-size: 24px;
        }

        .payment-proof-img {
            max-height: 220px;
        }
    }
</style>
@endpush

@section('content')

<div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
    <div>
        <div class="page-kicker">Order Management</div>

        <h1 class="page-title">
            Incoming Orders
        </h1>

        <p class="page-subtitle">
            Kelola pesanan buyer, konfirmasi pembayaran, dan update status pengiriman.
        </p>
    </div>

    <a href="/seller/products" class="btn-outline-roast">
        <i class="bi bi-box-seam"></i>
        Products
    </a>
</div>

@forelse($orderItems as $item)

    <div class="seller-order-card">

        <div class="order-header">
            <div>
                <div class="order-id-label">
                    Order ID
                </div>

                <h2 class="order-id-title">
                    #ORD-{{ $item->order->id }}
                </h2>

                <p class="order-date">
                    {{ $item->order->created_at->format('d M Y, H:i') }}
                </p>
            </div>

            <div class="d-flex gap-2 flex-wrap">
                <span class="badge-status status-{{ $item->order->status }}">
                    {{ $item->order->status }}
                </span>

                <span class="badge-status status-{{ $item->order->payment_status }}">
                    {{ str_replace('_', ' ', $item->order->payment_status) }}
                </span>
            </div>
        </div>

        <div class="row g-3 align-items-stretch">

            <div class="col-lg-4">
                <div class="order-section-box">
                    <h5 class="order-section-title">
                        Buyer Details
                    </h5>

                    <div class="info-list">
                        <div class="info-row">
                            <div class="info-icon">
                                <i class="bi bi-person"></i>
                            </div>

                            <div>
                                <div class="info-label">Buyer</div>
                                <p class="info-value">
                                    {{ $item->order->buyer->name ?? '-' }}
                                </p>
                            </div>
                        </div>

                        <div class="info-row">
                            <div class="info-icon">
                                <i class="bi bi-geo-alt"></i>
                            </div>

                            <div>
                                <div class="info-label">Alamat</div>
                                <p class="info-value">
                                    {{ $item->order->shipping_address }}
                                </p>
                            </div>
                        </div>

                        <div class="info-row">
                            <div class="info-icon">
                                <i class="bi bi-credit-card"></i>
                            </div>

                            <div>
                                <div class="info-label">Payment</div>
                                <p class="info-value">
                                    {{ $item->order->payment_method }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="order-section-box">
                    <h5 class="order-section-title">
                        Product Details
                    </h5>

                    <div class="product-detail-card">
                        <div class="product-detail-img">
                            @if($item->product && $item->product->image)
                                <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}">
                            @else
                                <i class="bi bi-cup-hot" style="font-size: 38px; color: #6f4e37;"></i>
                            @endif
                        </div>

                        <div class="flex-grow-1">
                            <h5 class="product-name">
                                {{ $item->product->name ?? 'Produk sudah dihapus' }}
                            </h5>

                            <p class="product-meta">
                                Qty: {{ $item->quantity }} • Rp {{ number_format($item->price, 0, ',', '.') }}
                            </p>

                            <p class="product-total">
                                Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>

                    <div class="product-status-box">
                        <div class="info-label">
                            Product Status
                        </div>

                        <p class="info-value">
                            Produk ini masuk dalam pesanan customer dan perlu diproses sesuai status order.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="order-section-box">
                    <h5 class="order-section-title">
                        Payment Proof
                    </h5>

                    @if($item->order->payment_proof)
                        <div class="payment-proof-wrap">
                            <img src="{{ asset('storage/' . $item->order->payment_proof) }}" class="payment-proof-img" alt="Payment Proof">
                        </div>

                        @if($item->order->payment_status != 'paid')
                            <form action="/seller/orders/{{ $item->order->id }}/confirm-payment" method="POST">
                                @csrf
                                @method('PUT')

                                <button type="submit" class="btn-roast w-100">
                                    <i class="bi bi-check-circle"></i>
                                    Confirm Payment
                                </button>
                            </form>
                        @else
                            <div>
                                <span class="badge-status status-paid">
                                    Payment Confirmed
                                </span>
                            </div>
                        @endif
                    @else
                        <div class="payment-empty">
                            <div>
                                <i class="bi bi-image" style="font-size: 34px;"></i>

                                <p class="mb-0 mt-2">
                                    Belum ada bukti pembayaran.
                                </p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

        </div>

        <div class="status-action-box">
            <form action="/seller/orders/{{ $item->order->id }}/status" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3 align-items-end">
                    <div class="col-md-9">
                        <label class="form-label fw-semibold">
                            Update Order Status
                        </label>

                        <select name="status" class="form-select">
                            <option value="pending" {{ $item->order->status == 'pending' ? 'selected' : '' }}>
                                Pending
                            </option>

                            <option value="diproses" {{ $item->order->status == 'diproses' ? 'selected' : '' }}>
                                Diproses
                            </option>

                            <option value="dikirim" {{ $item->order->status == 'dikirim' ? 'selected' : '' }}>
                                Dikirim
                            </option>

                            <option value="selesai" {{ $item->order->status == 'selesai' ? 'selected' : '' }}>
                                Selesai
                            </option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <button type="submit" class="btn-roast w-100">
                            Update Status
                        </button>
                    </div>
                </div>
            </form>
        </div>

    </div>

@empty

    <div class="empty-state">
        <i class="bi bi-receipt" style="font-size: 54px; color: #b86b4a;"></i>

        <h3 class="fw-bold mt-3">
            Belum ada pesanan masuk
        </h3>

        <p class="text-muted mb-0">
            Pesanan customer akan muncul di halaman ini.
        </p>
    </div>

@endforelse

@endsection