@extends('layouts.seller')

@section('content')

<div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
    <div>
        <div class="page-kicker">New Product</div>

        <h1 class="page-title">
            Add Coffee Product
        </h1>

        <p class="page-subtitle">
            Tambahkan produk biji kopi baru ke marketplace.
        </p>
    </div>

    <a href="/seller/products" class="btn-outline-roast">
        <i class="bi bi-arrow-left"></i>
        Back
    </a>
</div>

<div class="panel-card">
    <div class="panel-inner">
        <form action="/seller/products" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row g-4">
                <div class="col-lg-7">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Produk</label>
                        <input type="text" name="name" class="form-control" placeholder="Contoh: Arabica Gayo Premium">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kategori</label>
                        <select name="category_id" class="form-select">
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Deskripsi</label>
                        <textarea name="description" rows="6" class="form-control" placeholder="Tulis deskripsi produk kopi..."></textarea>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Harga</label>
                        <input type="number" name="price" class="form-control" placeholder="57000">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Stok</label>
                        <input type="number" name="stock" class="form-control" placeholder="100">
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Gambar Produk</label>
                        <input type="file" name="image" class="form-control">
                    </div>

                    <button type="submit" class="btn-roast w-100">
                        <i class="bi bi-save"></i>
                        Save Product
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection