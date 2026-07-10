@extends('layouts.buyer')

@section('body-class', 'bg-pattern min-h-screen')

@section('content')

@php
    $total = 0;
@endphp

<div class="floating-beans" aria-hidden="true">
    <div class="bean"></div>
    <div class="bean"></div>
    <div class="bean"></div>
    <div class="bean"></div>
    <div class="bean"></div>
    <div class="bean"></div>
</div>

<div class="page-shell">

    <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-5">
        <div>
            <p class="page-label">Checkout</p>

            <h1 class="page-title">
                Complete Your Order
            </h1>

            <p class="page-subtitle">
                Isi alamat pengiriman dan pilih metode pembayaran untuk menyelesaikan pesanan.
            </p>
        </div>

        <a href="/buyer/cart" class="btn-outline-roast">
            <i class="bi bi-arrow-left me-1"></i>
            Back to Cart
        </a>
    </div>

    <form action="/buyer/checkout" method="POST">
        @csrf

        <div class="row g-4">

            <div class="col-lg-7">
                <div class="market-card p-4">
                    <h2 class="font-display text-3xl fw-bold text-coffee-800 mb-4">
                        Shipping Information
                    </h2>

                    <div class="mb-4">
                        <label class="form-label fw-bold text-coffee-700">
                            Alamat Pengiriman
                        </label>

                        <textarea name="shipping_address" rows="6" class="form-control" placeholder="Masukkan alamat lengkap pengiriman..." required></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold text-coffee-700">
                            Metode Pembayaran
                        </label>

                        <select name="payment_method" class="form-select" required>
                            <option value="Transfer Bank">Transfer Bank</option>
                            <option value="COD">COD</option>
                            <option value="E-Wallet">E-Wallet</option>
                        </select>
                    </div>

                    <button type="submit" class="btn-roast w-100">
                        <i class="bi bi-bag-check"></i>
                        Create Order
                    </button>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="market-card p-4">
                    <h2 class="font-display text-3xl fw-bold text-coffee-800 mb-4">
                        Order Summary
                    </h2>

                    <div class="d-flex flex-column gap-3 mb-4">

                        @foreach($cart as $item)

                            @php
                                $subtotal = $item['price'] * $item['quantity'];
                                $total += $subtotal;
                            @endphp

                            <div class="d-flex gap-3">
                                <div style="width: 72px; height: 72px; border-radius: 14px; overflow: hidden; background: #F5EDE3; flex-shrink: 0;">
                                    @if($item['image'])
                                        <img src="{{ asset('storage/' . $item['image']) }}" class="w-100 h-100" style="object-fit: cover;">
                                    @else
                                        <div class="w-100 h-100 d-flex align-items-center justify-content-center">
                                            <i class="bi bi-cup-hot text-coffee-400"></i>
                                        </div>
                                    @endif
                                </div>

                                <div class="flex-grow-1">
                                    <h4 class="font-display text-xl fw-bold text-coffee-800 mb-1">
                                        {{ $item['name'] }}
                                    </h4>

                                    <p class="text-sm text-coffee-500 mb-1">
                                        Qty: {{ $item['quantity'] }}
                                    </p>

                                    <p class="fw-bold text-coffee-700 mb-0">
                                        Rp {{ number_format($subtotal, 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>

                        @endforeach

                    </div>

                    <hr>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-coffee-600">Subtotal</span>
                        <strong>Rp {{ number_format($total, 0, ',', '.') }}</strong>
                    </div>

                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-coffee-600">Shipping</span>
                        <strong>Included</strong>
                    </div>

                    <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                        <span class="font-display text-2xl fw-bold text-coffee-800">
                            Total
                        </span>

                        <span class="font-display text-2xl fw-bold text-coffee-800">
                            Rp {{ number_format($total, 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            </div>

        </div>
    </form>

</div>

@endsection