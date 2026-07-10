@extends('layouts.seller')

@push('styles')
<style>
    .seller-product-card {
        background: var(--panel);
        border: 1px solid var(--border);
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 12px 28px rgba(53, 23, 20, 0.05);
        height: 100%;
        display: flex;
        flex-direction: column;
        transition: 0.2s ease;
    }

    .seller-product-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 18px 36px rgba(53, 23, 20, 0.1);
    }

    .seller-product-image {
        width: 100%;
        height: 230px;
        background: var(--panel);
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .seller-product-image img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        padding: 16px;
    }

    .seller-product-body {
        background: var(--panel);
        padding: 22px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .seller-product-title {
        font-size: 20px;
        font-weight: 800;
        color: var(--coffee-dark);
        margin-bottom: 4px;
    }

    .seller-product-category {
        color: var(--muted);
        font-size: 14px;
        margin-bottom: 14px;
    }

    .seller-review-summary {
        background: #fffaf4;
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 12px;
        margin-bottom: 14px;
    }

    .seller-review-row {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 8px;
    }

    .seller-review-stars {
        color: var(--coffee-soft);
        display: inline-flex;
        gap: 2px;
        font-size: 14px;
    }

    .seller-review-score {
        color: var(--coffee-dark);
        font-size: 13px;
        font-weight: 800;
    }

    .seller-review-count {
        color: var(--muted);
        font-size: 12px;
        font-weight: 600;
    }

    .seller-review-empty {
        color: var(--muted);
        font-size: 13px;
        margin-bottom: 0;
    }

    .seller-latest-review {
        border-top: 1px solid var(--border);
        padding-top: 9px;
        margin-top: 8px;
    }

    .seller-latest-review-label {
        color: var(--coffee-brown);
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin-bottom: 5px;
    }

    .seller-latest-review-text {
        color: var(--text);
        font-size: 13px;
        line-height: 1.5;
        margin-bottom: 6px;
    }

    .seller-latest-review-user {
        color: var(--muted);
        font-size: 12px;
        font-weight: 700;
    }

    .seller-product-description {
        color: var(--muted);
        font-size: 14px;
        line-height: 1.6;
        margin-bottom: 18px;
        min-height: 68px;
    }

    .seller-product-price-wrap {
        margin-bottom: 20px;
    }

    .seller-product-label {
        color: var(--muted);
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        margin-bottom: 4px;
    }

    .seller-product-price {
        font-size: 22px;
        font-weight: 800;
        color: var(--coffee-dark);
        margin-bottom: 0;
    }

    .seller-product-actions {
        margin-top: auto;
        display: flex;
        gap: 10px;
    }

    .seller-product-actions a,
    .seller-product-actions form {
        flex: 1;
    }

    .seller-product-actions button,
    .seller-product-actions a {
        width: 100%;
        justify-content: center;
    }

    @media (max-width: 768px) {
        .seller-product-image {
            height: 210px;
        }

        .seller-product-actions {
            flex-direction: column;
        }
    }
</style>
@endpush

@section('content')

<div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
    <div>
        <div class="page-kicker">Product Management</div>

        <h1 class="page-title">
            Active Products
        </h1>

        <p class="page-subtitle">
            Kelola produk kopi, stok, harga, dan lihat review dari buyer.
        </p>
    </div>

    <a href="/seller/products/create" class="btn-roast">
        <i class="bi bi-plus-lg"></i>
        New Product
    </a>
</div>

<div class="row g-4">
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

        <div class="col-md-6 col-xl-4">
            <div class="seller-product-card">

                <div class="seller-product-image">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                    @else
                        <i class="bi bi-cup-hot" style="font-size: 58px; color: #6f4e37;"></i>
                    @endif
                </div>

                <div class="seller-product-body">
                    <div class="d-flex justify-content-between align-items-start gap-3 mb-2">
                        <div>
                            <h3 class="seller-product-title">
                                {{ $product->name }}
                            </h3>

                            <p class="seller-product-category">
                                {{ $product->category->name ?? '-' }}
                            </p>
                        </div>

                        <span class="badge-status {{ $product->stock <= 10 ? 'status-pending' : 'status-paid' }}">
                            Stock {{ $product->stock }}
                        </span>
                    </div>

                    <div class="seller-review-summary">
                        @if($product->reviews_count > 0)
                            <div class="seller-review-row">
                                <div class="seller-review-stars">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $ratingRounded)
                                            <i class="bi bi-star-fill"></i>
                                        @else
                                            <i class="bi bi-star"></i>
                                        @endif
                                    @endfor
                                </div>

                                <span class="seller-review-score">
                                    {{ number_format($ratingAverage, 1) }}
                                </span>

                                <span class="seller-review-count">
                                    {{ $product->reviews_count }} review
                                </span>
                            </div>

                            @if($latestReview)
                                <div class="seller-latest-review">
                                    <div class="seller-latest-review-label">
                                        Review Terbaru
                                    </div>

                                    <div class="seller-latest-review-text">
                                        “{{ $latestReview->comment ?: 'Buyer memberikan rating tanpa komentar.' }}”
                                    </div>

                                    <div class="seller-latest-review-user">
                                        - {{ $latestReview->user->name ?? 'Buyer' }}
                                    </div>
                                </div>
                            @endif
                        @else
                            <p class="seller-review-empty">
                                Belum ada review untuk produk ini.
                            </p>
                        @endif
                    </div>

                    <p class="seller-product-description">
                        {{ \Illuminate\Support\Str::limit($product->description, 100) }}
                    </p>

                    <div class="seller-product-price-wrap">
                        <div class="seller-product-label">
                            Price
                        </div>

                        <p class="seller-product-price">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </p>
                    </div>

                    <div class="seller-product-actions">
                        <a href="/seller/products/{{ $product->id }}/edit" class="btn-outline-roast">
                            <i class="bi bi-pencil"></i>
                            Edit
                        </a>

                        <form action="/seller/products/{{ $product->id }}" method="POST">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn-danger-soft" onclick="return confirm('Yakin mau hapus produk ini?')">
                                <i class="bi bi-trash"></i>
                                Delete
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>

    @empty

        <div class="col-12">
            <div class="empty-state">
                <i class="bi bi-box-seam" style="font-size: 54px; color: #b86b4a;"></i>

                <h3 class="fw-bold mt-3">
                    Belum ada produk
                </h3>

                <p class="text-muted mb-4">
                    Tambahkan produk kopi pertama kamu sekarang.
                </p>

                <a href="/seller/products/create" class="btn-roast">
                    New Product
                </a>
            </div>
        </div>

    @endforelse
</div>

@endsection