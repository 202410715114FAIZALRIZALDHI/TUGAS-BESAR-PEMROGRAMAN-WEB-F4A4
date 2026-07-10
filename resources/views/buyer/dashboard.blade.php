@extends('layouts.buyer')

@section('body-class', 'bg-pattern min-h-screen')

@push('styles')
<style>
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
        opacity: 0.04;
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
        transform: rotate(15deg);
    }

    .bean:nth-child(2) {
        left: 25%;
        top: 60%;
        animation-delay: -4s;
        transform: rotate(-25deg);
        width: 15px;
        height: 21px;
    }

    .bean:nth-child(3) {
        left: 50%;
        top: 30%;
        animation-delay: -8s;
        transform: rotate(45deg);
    }

    .bean:nth-child(4) {
        left: 70%;
        top: 70%;
        animation-delay: -12s;
        transform: rotate(-10deg);
        width: 25px;
        height: 35px;
    }

    .bean:nth-child(5) {
        left: 85%;
        top: 15%;
        animation-delay: -16s;
        transform: rotate(30deg);
    }

    .bean:nth-child(6) {
        left: 40%;
        top: 85%;
        animation-delay: -2s;
        transform: rotate(-40deg);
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

    .font-display {
        font-family: 'Cormorant Garamond', serif;
    }

    .btn-primary {
        background: linear-gradient(
            135deg,
            #B86B4A 0%,
            #9E5A3D 100%
        );
        color: white;
        border: none;
        padding: 12px 24px;
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 14px rgba(184, 107, 74, 0.35);
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(184, 107, 74, 0.45);
        color: white;
    }

    .category-card {
        position: relative;
        overflow: hidden;
        border-radius: 20px;
        min-height: 160px;
        cursor: pointer;
        transition: all 0.4s ease;
        display: block;
    }

    .category-card::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(
            180deg,
            transparent 0%,
            rgba(26, 15, 10, 0.7) 100%
        );
        z-index: 1;
        transition: all 0.4s ease;
    }

    .category-card:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 20px 40px rgba(26, 15, 10, 0.2);
    }

    .category-content {
        position: relative;
        z-index: 2;
        padding: 24px;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
    }

    .cat-whole {
        background: linear-gradient(
            135deg,
            #5C3D2E 0%,
            #3D2817 100%
        );
    }

    .cat-ground {
        background: linear-gradient(
            135deg,
            #8B5A3C 0%,
            #5C3D2E 100%
        );
    }

    .cat-decaf {
        background: linear-gradient(
            135deg,
            #B86B4A 0%,
            #8B5A3C 100%
        );
    }

    .product-card {
        background: #FFFFFF;
        border-radius: 20px;
        overflow: hidden;
        border: 1px solid #E8DED4;
        transition: all 0.4s ease;
    }

    .product-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 20px 40px rgba(26, 15, 10, 0.12);
        border-color: #B86B4A;
    }

    .product-img-wrap {
        position: relative;
        height: 200px;
        background: #FFFFFF;
        border-bottom: 1px solid #E8DED4;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .product-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        object-position: center;
        padding: 16px;
        display: block;
        transition: transform 0.6s ease;
    }

    .product-card:hover .product-img-wrap img {
        transform: scale(1.02);
    }

    .product-badge {
        position: absolute;
        top: 16px;
        left: 16px;
        background: rgba(255, 255, 255, 0.95);
        border: 1px solid #E8DED4;
        padding: 6px 14px;
        border-radius: 100px;
        font-size: 11px;
        font-weight: 600;
        color: #2C1810;
        z-index: 2;
    }

    .product-favorite {
        position: absolute;
        top: 16px;
        right: 16px;
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.95);
        border: 1px solid #E8DED4;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        color: #6B5B4F;
        z-index: 2;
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

    .tracking-card {
        background: white;
        border-radius: 20px;
        border: 1px solid #E8DED4;
        padding: 24px;
    }

    .tracking-step {
        position: relative;
        padding-left: 32px;
        padding-bottom: 24px;
    }

    .tracking-step:last-child {
        padding-bottom: 0;
    }

    .tracking-step::before {
        content: '';
        position: absolute;
        left: 9px;
        top: 24px;
        bottom: 0;
        width: 2px;
        background: #E8DED4;
    }

    .tracking-step:last-child::before {
        display: none;
    }

    .tracking-dot {
        position: absolute;
        left: 0;
        top: 4px;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: #E8DED4;
        border: 3px solid #FAF6F1;
        transition: all 0.3s ease;
    }

    .tracking-dot.active {
        background: #B86B4A;
        box-shadow: 0 0 0 4px rgba(184, 107, 74, 0.2);
    }

    .tracking-dot.active::after {
        content: '';
        position: absolute;
        inset: 4px;
        background: white;
        border-radius: 50%;
    }

    .status-pill {
        display: inline-flex;
        align-items: center;
        padding: 6px 14px;
        border-radius: 100px;
        font-size: 12px;
        font-weight: 600;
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

    .newsletter-section {
        background: linear-gradient(
            135deg,
            #3D2817 0%,
            #2C1810 100%
        );
        border-radius: 24px;
        position: relative;
        overflow: hidden;
    }

    .newsletter-section::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 400px;
        height: 400px;
        background: radial-gradient(
            circle,
            rgba(184, 107, 74, 0.3) 0%,
            transparent 70%
        );
        border-radius: 50%;
    }

    .seller-card {
        background: linear-gradient(
            145deg,
            rgba(255, 255, 255, 0.98) 0%,
            rgba(250, 246, 241, 0.95) 100%
        );
        border: 1px solid #E8DED4;
        border-radius: 16px;
        padding: 16px;
        display: flex;
        align-items: center;
        gap: 14px;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        color: inherit;
    }

    .seller-card:hover {
        border-color: #B86B4A;
        transform: translateX(4px);
    }

    .seller-avatar {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        background: linear-gradient(
            135deg,
            #B86B4A 0%,
            #9E5A3D 100%
        );
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 22px;
    }

    .input-field {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 12px;
        padding: 14px 18px;
        color: white;
        font-size: 15px;
        transition: all 0.3s ease;
    }

    .input-field::placeholder {
        color: rgba(255, 255, 255, 0.5);
    }

    .input-field:focus {
        background: rgba(255, 255, 255, 0.15);
        border-color: rgba(255, 255, 255, 0.4);
        outline: none;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-fade-in {
        animation: fadeInUp 0.6s ease forwards;
        opacity: 0;
    }

    .delay-1 {
        animation-delay: 0.1s;
    }

    .delay-2 {
        animation-delay: 0.2s;
    }

    .delay-3 {
        animation-delay: 0.3s;
    }

    .delay-4 {
        animation-delay: 0.4s;
    }

    @media (max-width: 768px) {
        .product-img-wrap {
            height: 220px;
        }

        .product-img-wrap img {
            padding: 14px;
        }
    }
</style>
@endpush

@section('content')

@php
    $featuredProducts = \App\Models\Product::with(['category', 'seller'])
        ->where('stock', '>', 0)
        ->latest()
        ->take(4)
        ->get();

    $latestOrder = \App\Models\Order::where('buyer_id', Auth::id())
        ->latest()
        ->first();
@endphp

<div class="floating-beans" aria-hidden="true">
    <div class="bean"></div>
    <div class="bean"></div>
    <div class="bean"></div>
    <div class="bean"></div>
    <div class="bean"></div>
    <div class="bean"></div>
</div>

<div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <header class="mb-10 animate-fade-in">
        <p class="text-coffee-400 font-medium text-sm tracking-wide uppercase mb-2">
            Dashboard
        </p>

        <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-semibold text-coffee-800 leading-tight">
            Welcome back,
            <span class="text-coffee-400">
                {{ Auth::user()->name }}
            </span>
        </h1>

        <p class="mt-3 text-coffee-600 text-lg max-w-md">
            Discover the finest locally roasted coffee beans from trusted sellers across Indonesia.
        </p>
    </header>

    <section class="mb-12 animate-fade-in delay-1">

        <div class="flex items-center justify-between mb-6">
            <h2 class="font-display text-2xl font-semibold text-coffee-800">
                Browse Categories
            </h2>

            <a
                href="/buyer/products"
                class="text-coffee-400 font-medium hover:text-coffee-500 transition-colors flex items-center gap-2 group"
            >
                View All

                <i class="bi bi-arrow-right transition-transform group-hover:translate-x-1"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">

            <a href="/buyer/products?category=1" class="category-card cat-whole">
                <div class="category-content text-white">
                    <i class="bi bi-droplet text-3xl mb-3 opacity-60"></i>

                    <h3 class="font-display text-xl font-semibold mb-1">
                        Whole Bean
                    </h3>

                    <p class="text-sm text-white/70">
                        Premium roasted beans
                    </p>
                </div>
            </a>

            <a href="/buyer/products?category=2" class="category-card cat-ground">
                <div class="category-content text-white">
                    <i class="bi bi-funnel text-3xl mb-3 opacity-60"></i>

                    <h3 class="font-display text-xl font-semibold mb-1">
                        Ground Coffee
                    </h3>

                    <p class="text-sm text-white/70">
                        Ready to brew
                    </p>
                </div>
            </a>

            <a href="/buyer/products?category=3" class="category-card cat-decaf">
                <div class="category-content text-white">
                    <i class="bi bi-star text-3xl mb-3 opacity-60"></i>

                    <h3 class="font-display text-xl font-semibold mb-1">
                        Specialty Roast
                    </h3>

                    <p class="text-sm text-white/70">
                        Selected local roasts
                    </p>
                </div>
            </a>

        </div>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-12">

        <div class="lg:col-span-2">

            <div class="flex items-center justify-between mb-6 animate-fade-in delay-2">
                <h2 class="font-display text-2xl font-semibold text-coffee-800">
                    Featured Roasts
                </h2>

                <a
                    href="/buyer/products"
                    class="text-coffee-400 font-medium hover:text-coffee-500 transition-colors flex items-center gap-2 group"
                >
                    Shop More

                    <i class="bi bi-arrow-right transition-transform group-hover:translate-x-1"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                @forelse($featuredProducts as $product)

                    <div class="product-card">

                        <div class="product-img-wrap">

                            @if($product->image)
                                <img
                                    src="{{ asset('storage/' . $product->image) }}"
                                    alt="{{ $product->name }}"
                                >
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <i class="bi bi-cup-hot text-6xl text-coffee-300"></i>
                                </div>
                            @endif

                            <span class="product-badge">
                                {{ $product->category->name ?? 'Coffee' }}
                            </span>

                            <button
                                type="button"
                                class="product-favorite"
                                onclick="toggleFavorite(this)"
                            >
                                <i class="bi bi-heart"></i>
                            </button>

                        </div>

                        <div class="p-5">

                            <div class="flex justify-between items-start mb-3">

                                <div>
                                    <h3 class="font-display text-lg font-semibold text-coffee-800">
                                        {{ $product->name }}
                                    </h3>

                                    <p class="text-sm text-coffee-500">
                                        {{ $product->seller->name ?? 'Local Roaster' }}
                                        •
                                        {{ $product->stock }} in stock
                                    </p>
                                </div>

                                <div class="flex items-center gap-1 text-amber-500 font-medium text-sm">
                                    <i class="bi bi-star-fill text-xs"></i>
                                    4.8
                                </div>

                            </div>

                            <div class="flex items-center justify-between mt-4">

                                <p class="font-display text-xl font-semibold text-coffee-800">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </p>

                                <form
                                    action="/buyer/cart/add/{{ $product->id }}"
                                    method="POST"
                                >
                                    @csrf

                                    <button
                                        type="submit"
                                        class="btn-primary text-sm py-2 px-4"
                                    >
                                        <i class="bi bi-cart-plus mr-1"></i>
                                        Add
                                    </button>
                                </form>

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="col-span-2 tracking-card text-center py-12">
                        <i class="bi bi-cup-hot text-5xl text-coffee-300 mb-4"></i>

                        <p class="text-coffee-600 font-medium">
                            No products available yet.
                        </p>
                    </div>

                @endforelse

            </div>
        </div>

        <div class="space-y-6">

            <div class="animate-fade-in delay-3">

                <h2 class="font-display text-2xl font-semibold text-coffee-800 mb-4">
                    Order Tracking
                </h2>

                <div class="tracking-card">

                    @if($latestOrder)

                        @php
                            $statusMap = [
                                'pending' => [
                                    'label' => 'Pending',
                                    'class' => 'status-pending',
                                    'step' => 1
                                ],

                                'diproses' => [
                                    'label' => 'Processing',
                                    'class' => 'status-diproses',
                                    'step' => 2
                                ],

                                'dikirim' => [
                                    'label' => 'Shipped',
                                    'class' => 'status-dikirim',
                                    'step' => 3
                                ],

                                'selesai' => [
                                    'label' => 'Completed',
                                    'class' => 'status-selesai',
                                    'step' => 4
                                ]
                            ];

                            $status = $statusMap[$latestOrder->status]
                                ?? $statusMap['pending'];
                        @endphp

                        <div class="flex justify-between items-center mb-5">

                            <div>
                                <span class="text-xs text-coffee-400 uppercase tracking-wider">
                                    Order ID
                                </span>

                                <p class="font-mono text-sm font-semibold text-coffee-700">
                                    #{{ $latestOrder->id }}
                                </p>
                            </div>

                            <span class="status-pill {{ $status['class'] }}">
                                {{ $status['label'] }}
                            </span>

                        </div>

                        <div class="space-y-0">

                            <div class="tracking-step">
                                <div class="tracking-dot active"></div>

                                <p class="font-medium text-coffee-700 text-sm">
                                    Order Created
                                </p>

                                <p class="text-xs text-coffee-400">
                                    {{ $latestOrder->created_at->format('d M Y, H:i') }}
                                </p>
                            </div>

                            <div class="tracking-step">
                                <div class="tracking-dot {{ $status['step'] >= 2 ? 'active' : '' }}"></div>

                                <p class="font-medium text-coffee-700 text-sm">
                                    Processing
                                </p>

                                <p class="text-xs text-coffee-400">
                                    Seller is preparing
                                </p>
                            </div>

                            <div class="tracking-step">
                                <div class="tracking-dot {{ $status['step'] >= 3 ? 'active' : '' }}"></div>

                                <p class="font-medium text-coffee-700 text-sm">
                                    Shipped
                                </p>

                                <p class="text-xs text-coffee-400">
                                    On the way
                                </p>
                            </div>

                            <div class="tracking-step">
                                <div class="tracking-dot {{ $status['step'] >= 4 ? 'active' : '' }}"></div>

                                <p class="font-medium text-coffee-700 text-sm">
                                    Completed
                                </p>

                                <p class="text-xs text-coffee-400">
                                    Delivered
                                </p>
                            </div>

                        </div>

                        <a
                            href="/buyer/orders"
                            class="btn-primary w-full mt-5 text-center block"
                        >
                            View Order History
                        </a>

                    @else

                        <div class="text-center py-6">
                            <i class="bi bi-bag text-4xl text-coffee-300 mb-3"></i>

                            <p class="text-coffee-600 font-medium">
                                No orders yet
                            </p>

                            <a
                                href="/buyer/products"
                                class="btn-primary inline-block mt-4"
                            >
                                Start Shopping
                            </a>
                        </div>

                    @endif

                </div>
            </div>

            <div class="animate-fade-in delay-4">

                <h2 class="font-display text-2xl font-semibold text-coffee-800 mb-4">
                    Seller Highlight
                </h2>

                <a href="/buyer/sellers" class="seller-card">

                    <div class="seller-avatar">
                        <i class="bi bi-shop"></i>
                    </div>

                    <div class="flex-1 min-w-0">
                        <p class="font-semibold text-coffee-700 text-sm truncate">
                            Local Roaster Partners
                        </p>

                        <p class="text-xs text-coffee-400">
                            Premium beans from trusted sellers
                        </p>
                    </div>

                    <i class="bi bi-chevron-right text-coffee-300"></i>

                </a>
            </div>

        </div>
    </div>

    <section class="newsletter-section p-8 sm:p-10 mb-12 animate-fade-in delay-4">

        <div class="relative z-10 max-w-xl">

            <h2 class="font-display text-3xl sm:text-4xl font-semibold text-white mb-3">
                Get the Brew Guide
            </h2>

            <p class="text-coffee-200 mb-6 text-lg">
                Brewing tips, bean recommendations, and exclusive updates.
            </p>

            <form class="flex flex-col sm:flex-row gap-3">

                <input
                    type="email"
                    placeholder="Enter your email"
                    class="input-field flex-1"
                    required
                >

                <button
                    type="submit"
                    class="btn-primary whitespace-nowrap"
                >
                    Subscribe
                </button>

            </form>

        </div>
    </section>

    <footer class="border-t border-coffee-200 pt-8 mt-8 text-coffee-500 text-sm">
        &copy; {{ date('Y') }} Kopi Kita Roastery. All rights reserved.
    </footer>

</div>

@endsection

@push('scripts')
<script>
    function toggleFavorite(button) {
        const icon = button.querySelector('i');
        const isActive = button.classList.toggle('active');

        icon.className = isActive
            ? 'bi bi-heart-fill'
            : 'bi bi-heart';

        button.style.transform = 'scale(1.2)';

        setTimeout(function () {
            button.style.transform = '';
        }, 200);
    }
</script>
@endpush