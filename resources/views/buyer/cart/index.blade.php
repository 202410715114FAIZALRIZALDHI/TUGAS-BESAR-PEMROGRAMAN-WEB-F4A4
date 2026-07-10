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
            <p class="page-label">Shopping Cart</p>

            <h1 class="page-title">
                Your Coffee Basket
            </h1>

            <p class="page-subtitle">
                Cek ulang produk kopi pilihanmu sebelum lanjut checkout.
            </p>
        </div>

        <a href="/buyer/products" class="btn-outline-roast">
            <i class="bi bi-arrow-left me-1"></i>
            Continue Shopping
        </a>
    </div>

    @if(count($cart) > 0)

        <div class="row g-4">

            <div class="col-lg-8">
                <div class="d-flex flex-column gap-3">

                    @foreach($cart as $item)

                        @php
                            $subtotal = $item['price'] * $item['quantity'];
                            $total += $subtotal;
                        @endphp

                        <div class="market-card p-3">
                            <div class="row g-3 align-items-center">

                                <div class="col-md-2">
                                    <div style="height: 105px; border-radius: 16px; overflow: hidden; background: #F5EDE3;">
                                        @if($item['image'])
                                            <img src="{{ asset('storage/' . $item['image']) }}" class="w-100 h-100" style="object-fit: cover;">
                                        @else
                                            <div class="w-100 h-100 d-flex align-items-center justify-content-center">
                                                <i class="bi bi-cup-hot text-3xl text-coffee-400"></i>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <h3 class="font-display text-2xl fw-bold text-coffee-800 mb-1">
                                        {{ $item['name'] }}
                                    </h3>

                                    <p class="text-coffee-500 text-sm mb-0">
                                        Rp {{ number_format($item['price'], 0, ',', '.') }}
                                    </p>
                                </div>

                                <div class="col-md-3">
                                    <form action="/buyer/cart/update/{{ $item['id'] }}" method="POST">
                                        @csrf

                                        <label class="text-xs text-coffee-400 fw-bold mb-2">
                                            Quantity
                                        </label>

                                        <div class="d-flex gap-2">
                                            <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" class="form-control">

                                            <button type="submit" class="btn-outline-roast">
                                                Update
                                            </button>
                                        </div>
                                    </form>
                                </div>

                                <div class="col-md-2">
                                    <div class="text-xs text-coffee-400 fw-bold">
                                        Subtotal
                                    </div>

                                    <div class="font-display text-xl fw-bold text-coffee-800">
                                        Rp {{ number_format($subtotal, 0, ',', '.') }}
                                    </div>
                                </div>

                                <div class="col-md-1">
                                    <form action="/buyer/cart/remove/{{ $item['id'] }}" method="POST">
                                        @csrf

                                        <button type="submit" class="btn-danger-soft" onclick="return confirm('Hapus produk dari keranjang?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>

                            </div>
                        </div>

                    @endforeach

                </div>
            </div>

            <div class="col-lg-4">
                <div class="market-card p-4 sticky-top" style="top: 92px;">
                    <h2 class="font-display text-3xl fw-bold text-coffee-800 mb-3">
                        Order Summary
                    </h2>

                    <div class="d-flex justify-content-between text-coffee-600 mb-2">
                        <span>Subtotal</span>
                        <strong>Rp {{ number_format($total, 0, ',', '.') }}</strong>
                    </div>

                    <div class="d-flex justify-content-between text-coffee-600 mb-3">
                        <span>Shipping</span>
                        <strong>Calculated at checkout</strong>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="font-display text-2xl fw-bold text-coffee-800">
                            Total
                        </span>

                        <span class="font-display text-2xl fw-bold text-coffee-800">
                            Rp {{ number_format($total, 0, ',', '.') }}
                        </span>
                    </div>

                    <a href="/buyer/checkout" class="btn-roast w-100">
                        <i class="bi bi-credit-card"></i>
                        Checkout
                    </a>
                </div>
            </div>

        </div>

    @else

        <div class="empty-state">
            <i class="bi bi-cart3 text-6xl text-coffee-300 mb-4"></i>

            <h3 class="font-display text-3xl fw-bold text-coffee-800">
                Your cart is empty
            </h3>

            <p class="text-coffee-500 mb-4">
                Belum ada produk kopi di keranjangmu.
            </p>

            <a href="/buyer/products" class="btn-roast">
                Start Shopping
            </a>
        </div>

    @endif

</div>

@endsection