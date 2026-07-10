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

    .filter-panel {
        background: var(--panel);
        border: 1px solid var(--border);
        border-radius: 16px;
        box-shadow: 0 12px 28px rgba(53, 23, 20, 0.05);
        padding: 18px;
        margin-bottom: 24px;
    }

    .product-admin-card {
        background: var(--panel);
        border: 1px solid var(--border);
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 12px 28px rgba(53, 23, 20, 0.05);
        height: 100%;
        display: flex;
        flex-direction: column;
        transition: .2s ease;
    }

    .product-admin-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 18px 36px rgba(53, 23, 20, 0.1);
    }

    .admin-product-image {
        height: 220px;
        background: var(--panel);
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        position: relative;
    }

    .admin-product-image img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        padding: 16px;
    }

    .category-badge {
        position: absolute;
        top: 14px;
        left: 14px;
        background: rgba(255, 253, 249, .94);
        color: var(--coffee-dark);
        border: 1px solid var(--border);
        border-radius: 999px;
        padding: 6px 11px;
        font-size: 11px;
        font-weight: 700;
    }

    .admin-product-body {
        padding: 20px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .admin-product-title {
        font-size: 20px;
        font-weight: 800;
        color: var(--coffee-dark);
        margin-bottom: 3px;
    }

    .admin-product-seller {
        color: var(--muted);
        font-size: 13px;
        margin-bottom: 14px;
    }

    .admin-product-description {
        color: var(--muted);
        font-size: 14px;
        line-height: 1.6;
        min-height: 67px;
        margin-bottom: 18px;
    }

    .product-meta-box {
        background: #faf6f1;
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 14px;
        margin-bottom: 18px;
    }

    .product-meta-label {
        color: var(--muted);
        font-size: 11px;
        text-transform: uppercase;
        font-weight: 700;
        margin-bottom: 3px;
    }

    .product-meta-value {
        font-size: 18px;
        font-weight: 800;
        color: var(--coffee-dark);
        margin-bottom: 0;
    }

    .stock-badge {
        display: inline-flex;
        border-radius: 999px;
        padding: 6px 11px;
        font-size: 12px;
        font-weight: 700;
    }

    .stock-safe {
        background: #dff2e3;
        color: #2f7a42;
    }

    .stock-low {
        background: #fee2e2;
        color: #991b1b;
    }

    .btn-delete-product {
        background: #fee2e2;
        color: #991b1b;
        border: none;
        border-radius: 11px;
        padding: 11px 16px;
        font-weight: 700;
        width: 100%;
        margin-top: auto;
    }

    .btn-delete-product:hover {
        background: #fecaca;
        color: #7f1d1d;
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
        <div class="page-kicker">Product Management</div>

        <h1 class="page-title mb-2">
            Marketplace Products
        </h1>

        <p class="admin-subtitle">
            Pantau seluruh produk yang dijual oleh seller.
        </p>
    </div>

    <div class="role-badge role-admin">
        {{ $products->count() }} Products
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success border-0 rounded-4 mb-4">
        {{ session('success') }}
    </div>
@endif

<div class="filter-panel">
    <div class="row g-3">
        <div class="col-md-8">
            <div class="position-relative">
                <i class="bi bi-search position-absolute top-50 translate-middle-y ms-3 text-muted"></i>

                <input
                    type="text"
                    id="productSearch"
                    class="form-control ps-5"
                    placeholder="Search product, seller, or category..."
                >
            </div>
        </div>

        <div class="col-md-4">
            <select id="stockFilter" class="form-select">
                <option value="all">All Stock</option>
                <option value="safe">Stock Available</option>
                <option value="low">Low Stock</option>
            </select>
        </div>
    </div>
</div>

<div class="row g-4" id="productGrid">
    @forelse($products as $product)

        <div
            class="col-md-6 col-xl-4 product-item"
            data-stock="{{ $product->stock <= 10 ? 'low' : 'safe' }}"
        >
            <div class="product-admin-card">

                <div class="admin-product-image">
                    @if($product->image)
                        <img
                            src="{{ asset('storage/' . $product->image) }}"
                            alt="{{ $product->name }}"
                        >
                    @else
                        <i class="bi bi-cup-hot" style="font-size: 58px; color: #6f4e37;"></i>
                    @endif

                    <span class="category-badge">
                        {{ $product->category->name ?? 'Coffee' }}
                    </span>
                </div>

                <div class="admin-product-body">
                    <div class="d-flex justify-content-between align-items-start gap-3">
                        <div>
                            <h3 class="admin-product-title">
                                {{ $product->name }}
                            </h3>

                            <div class="admin-product-seller">
                                <i class="bi bi-shop me-1"></i>
                                {{ $product->seller->name ?? 'Unknown Seller' }}
                            </div>
                        </div>

                        <span class="stock-badge {{ $product->stock <= 10 ? 'stock-low' : 'stock-safe' }}">
                            Stock {{ $product->stock }}
                        </span>
                    </div>

                    <p class="admin-product-description">
                        {{ \Illuminate\Support\Str::limit($product->description, 100) }}
                    </p>

                    <div class="product-meta-box">
                        <div class="product-meta-label">
                            Product Price
                        </div>

                        <p class="product-meta-value">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </p>
                    </div>

                    <form
                        action="/admin/products/{{ $product->id }}"
                        method="POST"
                        class="mt-auto"
                    >
                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="btn-delete-product"
                            onclick="return confirm('Yakin mau menghapus produk ini dari marketplace?')"
                        >
                            <i class="bi bi-trash me-1"></i>
                            Delete Product
                        </button>
                    </form>
                </div>

            </div>
        </div>

    @empty

        <div class="col-12">
            <div class="empty-state">
                <i class="bi bi-box-seam" style="font-size: 55px; color: #b86b4a;"></i>

                <h3 class="fw-bold mt-3">
                    No Products Available
                </h3>

                <p class="text-muted mb-0">
                    Produk seller akan muncul di halaman ini.
                </p>
            </div>
        </div>

    @endforelse
</div>

@endsection

@push('scripts')
<script>
    const productSearch = document.getElementById('productSearch');
    const stockFilter = document.getElementById('stockFilter');
    const productItems = document.querySelectorAll('.product-item');

    function filterProducts() {
        const keyword = productSearch.value.toLowerCase();
        const stock = stockFilter.value;

        productItems.forEach(function (item) {
            const text = item.innerText.toLowerCase();
            const itemStock = item.dataset.stock;

            const keywordMatch = text.includes(keyword);
            const stockMatch = stock === 'all' || itemStock === stock;

            item.style.display = keywordMatch && stockMatch ? '' : 'none';
        });
    }

    productSearch.addEventListener('input', filterProducts);
    stockFilter.addEventListener('change', filterProducts);
</script>
@endpush