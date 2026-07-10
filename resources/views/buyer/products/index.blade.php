@extends('layouts.buyer')

@push('styles')
<style>
    .buyer-products-page {
        padding: 40px 0 70px;
    }

    .products-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        flex-wrap: wrap;
        gap: 20px;
        margin-bottom: 28px;
    }

    .products-kicker {
        color: #b86b4a;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        margin-bottom: 6px;
    }

    .products-title {
        font-family: 'Cormorant Garamond', serif;
        color: #2c1810;
        font-size: 44px;
        font-weight: 700;
        line-height: 1.05;
        letter-spacing: -0.04em;
        margin-bottom: 7px;
    }

    .products-subtitle {
        color: #8b7768;
        font-size: 15px;
        margin-bottom: 0;
    }

    .products-toolbar {
        background: #fffdf9;
        border: 1px solid #e8ded4;
        border-radius: 18px;
        padding: 17px;
        box-shadow: 0 12px 28px rgba(44, 24, 16, 0.05);
        margin-bottom: 28px;
    }

    .products-search {
        position: relative;
    }

    .products-search i {
        position: absolute;
        top: 50%;
        left: 15px;
        transform: translateY(-50%);
        color: #8b7768;
        font-size: 15px;
    }

    .products-search input {
        width: 100%;
        border: 1px solid #e8ded4;
        border-radius: 12px;
        background: #fffaf4;
        padding: 12px 15px 12px 43px;
        color: #2c1810;
        font-size: 14px;
        outline: none;
    }

    .products-search input:focus {
        border-color: #b86b4a;
        box-shadow: 0 0 0 4px rgba(184, 107, 74, 0.12);
    }

    .products-filter {
        width: 100%;
        border: 1px solid #e8ded4;
        border-radius: 12px;
        background: #fffaf4;
        padding: 12px 14px;
        color: #2c1810;
        font-size: 14px;
        outline: none;
    }

    .products-filter:focus {
        border-color: #b86b4a;
        box-shadow: 0 0 0 4px rgba(184, 107, 74, 0.12);
    }

    .buyer-product-card {
        height: 100%;
        background: #fffdf9;
        border: 1px solid #e8ded4;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 12px 28px rgba(44, 24, 16, 0.05);
        display: flex;
        flex-direction: column;
        transition: 0.22s ease;
    }

    .buyer-product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(44, 24, 16, 0.1);
    }

    .buyer-product-image {
        width: 100%;
        height: 260px;
        background: #fffdf9;
        border-bottom: 1px solid #e8ded4;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        position: relative;
    }

    .buyer-product-image img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        object-position: center;
        padding: 20px;
        display: block;
    }

    .buyer-product-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #6f4e37;
        font-size: 55px;
    }

    .product-category-badge {
        position: absolute;
        top: 14px;
        left: 14px;
        background: rgba(255, 253, 249, 0.95);
        border: 1px solid #e8ded4;
        border-radius: 999px;
        padding: 6px 11px;
        color: #6f4e37;
        font-size: 11px;
        font-weight: 700;
        backdrop-filter: blur(8px);
    }

    .product-stock-badge {
        position: absolute;
        top: 14px;
        right: 14px;
        border-radius: 999px;
        padding: 6px 11px;
        font-size: 11px;
        font-weight: 700;
    }

    .stock-available {
        background: #dff2e3;
        color: #2f7a42;
    }

    .stock-low {
        background: #f6e0d5;
        color: #8b4a32;
    }

    .stock-empty {
        background: #fee2e2;
        color: #991b1b;
    }

    .buyer-product-body {
        padding: 21px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .product-seller {
        color: #8b7768;
        font-size: 12px;
        margin-bottom: 7px;
    }

    .product-name {
        color: #2c1810;
        font-size: 20px;
        font-weight: 800;
        line-height: 1.25;
        margin-bottom: 8px;
    }

    .product-rating-row {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 7px;
        margin-bottom: 12px;
    }

    .product-stars {
        display: inline-flex;
        align-items: center;
        gap: 2px;
        color: #b86b4a;
        font-size: 14px;
    }

    .product-rating-score {
        color: #2c1810;
        font-size: 13px;
        font-weight: 800;
    }

    .product-review-count {
        color: #8b7768;
        font-size: 12px;
        font-weight: 600;
    }

    .product-no-review {
        color: #8b7768;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 12px;
    }

    .product-latest-review {
        background: #faf6f1;
        border: 1px solid #e8ded4;
        border-radius: 14px;
        padding: 12px;
        margin-bottom: 16px;
    }

    .product-latest-review-text {
        color: #5c3d2e;
        font-size: 13px;
        line-height: 1.55;
        margin-bottom: 7px;
    }

    .product-latest-review-user {
        color: #8b7768;
        font-size: 12px;
        font-weight: 700;
    }

    .product-description {
        color: #8b7768;
        font-size: 14px;
        line-height: 1.65;
        margin-bottom: 18px;
        white-space: pre-line;
        word-break: break-word;
    }

    .product-price {
        color: #2c1810;
        font-size: 21px;
        font-weight: 800;
        margin-bottom: 17px;
    }

    .product-price-label {
        color: #8b7768;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin-bottom: 2px;
        margin-top: auto;
    }

    .product-actions {
        display: flex;
        gap: 10px;
    }

    .btn-add-cart {
        flex: 1;
        background: linear-gradient(135deg, #b86b4a, #9e5a3d);
        color: white;
        border: none;
        border-radius: 12px;
        padding: 11px 15px;
        font-size: 14px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: 0.2s ease;
    }

    .btn-add-cart:hover {
        color: white;
        transform: translateY(-1px);
        box-shadow: 0 8px 18px rgba(184, 107, 74, 0.25);
    }

    .btn-add-cart:disabled {
        background: #d7ccc4;
        color: #8b7768;
        cursor: not-allowed;
        box-shadow: none;
        transform: none;
    }

    .btn-view-cart {
        width: 45px;
        height: 45px;
        border-radius: 12px;
        border: 1px solid #e8ded4;
        background: #fffdf9;
        color: #6f4e37;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        transition: 0.2s ease;
    }

    .btn-view-cart:hover {
        background: #f3e6dc;
        color: #2c1810;
    }

    .buyer-empty-state {
        background: #fffdf9;
        border: 1px solid #e8ded4;
        border-radius: 20px;
        padding: 60px 25px;
        text-align: center;
        box-shadow: 0 12px 28px rgba(44, 24, 16, 0.05);
    }

    .buyer-empty-state i {
        color: #b86b4a;
        font-size: 56px;
    }

    .buyer-empty-state h3 {
        color: #2c1810;
        font-size: 23px;
        font-weight: 800;
        margin-top: 17px;
    }

    .buyer-empty-state p {
        color: #8b7768;
        margin-bottom: 0;
    }

    @media (max-width: 768px) {
        .buyer-products-page {
            padding-top: 28px;
        }

        .products-title {
            font-size: 36px;
        }

        .buyer-product-image {
            height: 230px;
        }

        .buyer-product-image img {
            padding: 16px;
        }
    }

    @media (max-width: 576px) {
        .buyer-product-image {
            height: 250px;
        }
    }
</style>
@endpush

@section('content')

<div class="buyer-products-page">
    <div class="container">

        <div class="products-header">
            <div>
                <div class="products-kicker">
                    Coffee Marketplace
                </div>

                <h1 class="products-title">
                    Explore Our Coffee
                </h1>

                <p class="products-subtitle">
                    Temukan pilihan kopi terbaik dari seller Kopi Kita Roastery.
                </p>
            </div>

            <a href="/buyer/cart" class="btn-outline-roast">
                <i class="bi bi-cart3"></i>
                View Cart
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success border-0 rounded-4 mb-4">
                <i class="bi bi-check-circle me-1"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger border-0 rounded-4 mb-4">
                <i class="bi bi-exclamation-circle me-1"></i>
                {{ session('error') }}
            </div>
        @endif

        <div class="products-toolbar">
            <div class="row g-3">
                <div class="col-lg-8">
                    <div class="products-search">
                        <i class="bi bi-search"></i>

                        <input
                            type="text"
                            id="productSearch"
                            placeholder="Search coffee, category, seller, or review..."
                        >
                    </div>
                </div>

                <div class="col-lg-4">
                    <select id="productFilter" class="products-filter">
                        <option value="all">All Products</option>
                        <option value="available">Stock Available</option>
                        <option value="low">Low Stock</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="row g-4" id="productsGrid">

            @forelse($products as $product)

                @php
                    $ratingAverage = $product->reviews_avg_rating
                        ? round($product->reviews_avg_rating, 1)
                        : 0;

                    $ratingRounded = (int) round($ratingAverage);

                    $latestReview = $product->reviews
                        ->sortByDesc('created_at')
                        ->first();
                @endphp

                <div
                    class="col-md-6 col-xl-4 product-item"
                    data-stock="{{ $product->stock <= 0 ? 'empty' : ($product->stock <= 10 ? 'low' : 'available') }}"
                >
                    <div class="buyer-product-card">

                        <div class="buyer-product-image">

                            @if($product->image)
                                <img
                                    src="{{ asset('storage/' . $product->image) }}"
                                    alt="{{ $product->name }}"
                                >
                            @else
                                <div class="buyer-product-placeholder">
                                    <i class="bi bi-cup-hot"></i>
                                </div>
                            @endif

                            <span class="product-category-badge">
                                {{ $product->category->name ?? 'Coffee' }}
                            </span>

                            @if($product->stock <= 0)
                                <span class="product-stock-badge stock-empty">
                                    Out of Stock
                                </span>
                            @elseif($product->stock <= 10)
                                <span class="product-stock-badge stock-low">
                                    Stock {{ $product->stock }}
                                </span>
                            @else
                                <span class="product-stock-badge stock-available">
                                    Stock {{ $product->stock }}
                                </span>
                            @endif

                        </div>

                        <div class="buyer-product-body">

                            <div class="product-seller">
                                <i class="bi bi-shop me-1"></i>
                                {{ $product->seller->name ?? 'Kopi Kita Seller' }}
                            </div>

                            <h2 class="product-name">
                                {{ $product->name }}
                            </h2>

                            @if($product->reviews_count > 0)
                                <div class="product-rating-row">
                                    <div class="product-stars">
                                        @for($i = 1; $i <= 5; $i++)
                                            @if($i <= $ratingRounded)
                                                <i class="bi bi-star-fill"></i>
                                            @else
                                                <i class="bi bi-star"></i>
                                            @endif
                                        @endfor
                                    </div>

                                    <span class="product-rating-score">
                                        {{ number_format($ratingAverage, 1) }}
                                    </span>

                                    <span class="product-review-count">
                                        {{ $product->reviews_count }} review
                                    </span>
                                </div>
                            @else
                                <div class="product-no-review">
                                    Belum ada review
                                </div>
                            @endif

                            <p class="product-description">
                                {{ $product->description }}
                            </p>

                            @if($latestReview)
                                <div class="product-latest-review">
                                    <div class="product-latest-review-text">
                                        “{{ $latestReview->comment ?: 'Buyer memberikan rating tanpa komentar.' }}”
                                    </div>

                                    <div class="product-latest-review-user">
                                        - {{ $latestReview->user->name ?? 'Buyer' }}
                                    </div>
                                </div>
                            @endif

                            <div class="product-price-label">
                                Price
                            </div>

                            <div class="product-price">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </div>

                            <div class="product-actions">
                                <form
                                    action="/buyer/cart/add/{{ $product->id }}"
                                    method="POST"
                                    class="flex-grow-1"
                                >
                                    @csrf

                                    <button
                                        type="submit"
                                        class="btn-add-cart w-100"
                                        {{ $product->stock <= 0 ? 'disabled' : '' }}
                                    >
                                        <i class="bi bi-cart-plus"></i>

                                        {{ $product->stock <= 0 ? 'Out of Stock' : 'Add to Cart' }}
                                    </button>
                                </form>

                                <a
                                    href="/buyer/cart"
                                    class="btn-view-cart"
                                    title="View Cart"
                                >
                                    <i class="bi bi-bag"></i>
                                </a>
                            </div>

                        </div>

                    </div>
                </div>

            @empty

                <div class="col-12">
                    <div class="buyer-empty-state">
                        <i class="bi bi-cup-hot"></i>

                        <h3>
                            Belum ada produk
                        </h3>

                        <p>
                            Produk kopi dari seller akan muncul di halaman ini.
                        </p>
                    </div>
                </div>

            @endforelse

        </div>

    </div>
</div>

@endsection

@push('scripts')
<script>
    const productSearch = document.getElementById('productSearch');
    const productFilter = document.getElementById('productFilter');
    const productItems = document.querySelectorAll('.product-item');

    function filterProducts() {
        const keyword = productSearch.value.toLowerCase();
        const selectedStock = productFilter.value;

        productItems.forEach(function (item) {
            const productText = item.innerText.toLowerCase();
            const productStock = item.dataset.stock;

            const keywordMatch = productText.includes(keyword);

            const stockMatch =
                selectedStock === 'all' ||
                productStock === selectedStock;

            item.style.display =
                keywordMatch && stockMatch ? '' : 'none';
        });
    }

    productSearch.addEventListener('input', filterProducts);
    productFilter.addEventListener('change', filterProducts);
</script>
@endpush