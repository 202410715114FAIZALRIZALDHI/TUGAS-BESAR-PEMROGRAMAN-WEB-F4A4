@extends('layouts.main')

@push('styles')
<style>
    .admin-page-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        flex-wrap: wrap;
        gap: 18px;
        margin-bottom: 24px;
    }

    .admin-subtitle {
        color: var(--muted);
        font-size: 14px;
        margin-bottom: 0;
    }

    .order-filter-card {
        background: var(--panel);
        border: 1px solid var(--border);
        border-radius: 16px;
        padding: 18px;
        box-shadow: 0 12px 28px rgba(53, 23, 20, 0.05);
        margin-bottom: 24px;
    }

    .admin-order-card {
        background: var(--panel);
        border: 1px solid var(--border);
        border-radius: 18px;
        box-shadow: 0 12px 28px rgba(53, 23, 20, 0.05);
        padding: 22px;
        margin-bottom: 22px;
    }

    .admin-order-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        gap: 16px;
        padding-bottom: 17px;
        margin-bottom: 18px;
        border-bottom: 1px solid var(--border);
    }

    .order-label {
        color: var(--muted);
        font-size: 11px;
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: .05em;
        margin-bottom: 3px;
    }

    .order-title {
        font-size: 25px;
        font-weight: 800;
        color: var(--coffee-dark);
        margin-bottom: 3px;
    }

    .order-date {
        color: var(--muted);
        font-size: 13px;
        margin-bottom: 0;
    }

    .admin-status {
        display: inline-flex;
        border-radius: 999px;
        padding: 6px 12px;
        font-size: 12px;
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

    .order-info-box {
        background: #faf6f1;
        border: 1px solid var(--border);
        border-radius: 15px;
        padding: 17px;
        height: 100%;
    }

    .order-info-title {
        font-size: 16px;
        font-weight: 800;
        color: var(--coffee-dark);
        margin-bottom: 15px;
    }

    .detail-row {
        display: flex;
        gap: 11px;
        margin-bottom: 13px;
    }

    .detail-row:last-child {
        margin-bottom: 0;
    }

    .detail-icon {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        background: var(--coffee-light);
        color: var(--coffee-dark);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .detail-label {
        color: var(--muted);
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        margin-bottom: 2px;
    }

    .detail-value {
        font-size: 14px;
        font-weight: 600;
        color: var(--text);
        margin-bottom: 0;
        line-height: 1.5;
    }

    .admin-order-product {
        display: flex;
        gap: 12px;
        align-items: center;
        background: var(--panel);
        border: 1px solid var(--border);
        border-radius: 13px;
        padding: 11px;
        margin-bottom: 10px;
    }

    .admin-order-product:last-child {
        margin-bottom: 0;
    }

    .admin-order-product-image {
        width: 65px;
        height: 65px;
        border-radius: 12px;
        background: var(--panel-soft);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        flex-shrink: 0;
    }

    .admin-order-product-image img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        padding: 5px;
    }

    .payment-proof-box {
        width: 100%;
        height: 190px;
        background: var(--panel);
        border: 1px solid var(--border);
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .payment-proof-box img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
        padding: 8px;
    }

    .no-payment-proof {
        color: var(--muted);
        text-align: center;
        font-size: 13px;
    }

    .order-update-area {
        background: #fffdf9;
        border: 1px solid var(--border);
        border-radius: 15px;
        padding: 17px;
        margin-top: 18px;
    }

    .btn-update-order {
        background: var(--coffee-dark);
        color: white;
        border: none;
        border-radius: 11px;
        padding: 11px 15px;
        font-weight: 700;
        width: 100%;
    }

    .btn-update-order:hover {
        background: #4a211d;
        color: white;
    }

    .empty-state {
        background: var(--panel);
        border: 1px solid var(--border);
        border-radius: 18px;
        padding: 55px 24px;
        text-align: center;
    }
</style>
@endpush

@section('content')

<div class="admin-page-header">
    <div>
        <div class="page-kicker">Order Management</div>

        <h1 class="page-title mb-2">
            Marketplace Orders
        </h1>

        <p class="admin-subtitle">
            Pantau semua order, status pesanan, dan pembayaran buyer.
        </p>
    </div>

    <div class="role-badge role-admin">
        {{ $orders->count() }} Orders
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success border-0 rounded-4 mb-4">
        {{ session('success') }}
    </div>
@endif

<div class="order-filter-card">
    <div class="row g-3">
        <div class="col-md-8">
            <div class="position-relative">
                <i class="bi bi-search position-absolute top-50 translate-middle-y ms-3 text-muted"></i>

                <input
                    type="text"
                    id="orderSearch"
                    class="form-control ps-5"
                    placeholder="Search order ID, buyer, or product..."
                >
            </div>
        </div>

        <div class="col-md-4">
            <select id="orderStatusFilter" class="form-select">
                <option value="all">All Order Status</option>
                <option value="pending">Pending</option>
                <option value="diproses">Diproses</option>
                <option value="dikirim">Dikirim</option>
                <option value="selesai">Selesai</option>
            </select>
        </div>
    </div>
</div>

<div id="orderContainer">
    @forelse($orders as $order)

        <div
            class="admin-order-card order-item"
            data-status="{{ $order->status }}"
        >
            <div class="admin-order-header">
                <div>
                    <div class="order-label">Order ID</div>

                    <h2 class="order-title">
                        #ORD-{{ $order->id }}
                    </h2>

                    <p class="order-date">
                        {{ $order->created_at->format('d M Y, H:i') }}
                    </p>
                </div>

                <div class="d-flex gap-2 flex-wrap">
                    <span class="admin-status status-{{ $order->status }}">
                        {{ $order->status }}
                    </span>

                    <span class="admin-status status-{{ $order->payment_status }}">
                        {{ str_replace('_', ' ', $order->payment_status) }}
                    </span>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-lg-4">
                    <div class="order-info-box">
                        <h3 class="order-info-title">
                            Buyer Information
                        </h3>

                        <div class="detail-row">
                            <div class="detail-icon">
                                <i class="bi bi-person"></i>
                            </div>

                            <div>
                                <div class="detail-label">Buyer</div>

                                <p class="detail-value">
                                    {{ $order->buyer->name ?? '-' }}
                                </p>
                            </div>
                        </div>

                        <div class="detail-row">
                            <div class="detail-icon">
                                <i class="bi bi-envelope"></i>
                            </div>

                            <div>
                                <div class="detail-label">Email</div>

                                <p class="detail-value">
                                    {{ $order->buyer->email ?? '-' }}
                                </p>
                            </div>
                        </div>

                        <div class="detail-row">
                            <div class="detail-icon">
                                <i class="bi bi-geo-alt"></i>
                            </div>

                            <div>
                                <div class="detail-label">Shipping Address</div>

                                <p class="detail-value">
                                    {{ $order->shipping_address }}
                                </p>
                            </div>
                        </div>

                        <div class="detail-row">
                            <div class="detail-icon">
                                <i class="bi bi-credit-card"></i>
                            </div>

                            <div>
                                <div class="detail-label">Payment Method</div>

                                <p class="detail-value">
                                    {{ $order->payment_method }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="order-info-box">
                        <h3 class="order-info-title">
                            Products
                        </h3>

                        @foreach($order->items as $item)
                            <div class="admin-order-product">
                                <div class="admin-order-product-image">
                                    @if($item->product && $item->product->image)
                                        <img
                                            src="{{ asset('storage/' . $item->product->image) }}"
                                            alt="{{ $item->product->name }}"
                                        >
                                    @else
                                        <i class="bi bi-cup-hot" style="font-size: 28px; color: #6f4e37;"></i>
                                    @endif
                                </div>

                                <div class="flex-grow-1">
                                    <div class="fw-bold">
                                        {{ $item->product->name ?? 'Produk sudah dihapus' }}
                                    </div>

                                    <div class="text-muted small">
                                        Qty {{ $item->quantity }}
                                        ×
                                        Rp {{ number_format($item->price, 0, ',', '.') }}
                                    </div>

                                    <div class="fw-bold mt-1">
                                        Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                            <span class="fw-semibold">Order Total</span>

                            <strong class="fs-5">
                                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                            </strong>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="order-info-box">
                        <h3 class="order-info-title">
                            Payment Proof
                        </h3>

                        @if($order->payment_proof)
                            <a
                                href="{{ asset('storage/' . $order->payment_proof) }}"
                                target="_blank"
                                class="payment-proof-box"
                            >
                                <img
                                    src="{{ asset('storage/' . $order->payment_proof) }}"
                                    alt="Payment Proof"
                                >
                            </a>
                        @else
                            <div class="payment-proof-box">
                                <div class="no-payment-proof">
                                    <i class="bi bi-image" style="font-size: 32px;"></i>

                                    <p class="mb-0 mt-2">
                                        Belum ada bukti pembayaran.
                                    </p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="order-update-area">
                <div class="row g-3">
                    <div class="col-lg-6">
                        <form
                            action="/admin/orders/{{ $order->id }}/status"
                            method="POST"
                        >
                            @csrf
                            @method('PUT')

                            <label class="form-label fw-semibold">
                                Order Status
                            </label>

                            <div class="row g-2">
                                <div class="col-sm-8">
                                    <select name="status" class="form-select">
                                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>
                                            Pending
                                        </option>

                                        <option value="diproses" {{ $order->status == 'diproses' ? 'selected' : '' }}>
                                            Diproses
                                        </option>

                                        <option value="dikirim" {{ $order->status == 'dikirim' ? 'selected' : '' }}>
                                            Dikirim
                                        </option>

                                        <option value="selesai" {{ $order->status == 'selesai' ? 'selected' : '' }}>
                                            Selesai
                                        </option>
                                    </select>
                                </div>

                                <div class="col-sm-4">
                                    <button type="submit" class="btn-update-order">
                                        Update
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="col-lg-6">
                        <form
                            action="/admin/orders/{{ $order->id }}/payment-status"
                            method="POST"
                        >
                            @csrf
                            @method('PUT')

                            <label class="form-label fw-semibold">
                                Payment Status
                            </label>

                            <div class="row g-2">
                                <div class="col-sm-8">
                                    <select name="payment_status" class="form-select">
                                        <option value="unpaid" {{ $order->payment_status == 'unpaid' ? 'selected' : '' }}>
                                            Unpaid
                                        </option>

                                        <option value="waiting_confirmation" {{ $order->payment_status == 'waiting_confirmation' ? 'selected' : '' }}>
                                            Waiting Confirmation
                                        </option>

                                        <option value="paid" {{ $order->payment_status == 'paid' ? 'selected' : '' }}>
                                            Paid
                                        </option>
                                    </select>
                                </div>

                                <div class="col-sm-4">
                                    <button type="submit" class="btn-update-order">
                                        Update
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    @empty

        <div class="empty-state">
            <i class="bi bi-receipt" style="font-size: 55px; color: #b86b4a;"></i>

            <h3 class="fw-bold mt-3">
                No Orders Available
            </h3>

            <p class="text-muted mb-0">
                Order buyer akan muncul di halaman ini.
            </p>
        </div>

    @endforelse
</div>

@endsection

@push('scripts')
<script>
    const orderSearch = document.getElementById('orderSearch');
    const orderStatusFilter = document.getElementById('orderStatusFilter');
    const orderItems = document.querySelectorAll('.order-item');

    function filterOrders() {
        const keyword = orderSearch.value.toLowerCase();
        const status = orderStatusFilter.value;

        orderItems.forEach(function (item) {
            const text = item.innerText.toLowerCase();
            const orderStatus = item.dataset.status;

            const keywordMatch = text.includes(keyword);
            const statusMatch = status === 'all' || orderStatus === status;

            item.style.display = keywordMatch && statusMatch ? '' : 'none';
        });
    }

    orderSearch.addEventListener('input', filterOrders);
    orderStatusFilter.addEventListener('change', filterOrders);
</script>
@endpush