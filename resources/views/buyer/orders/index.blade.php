@extends('layouts.buyer')

@section('body-class', 'bg-pattern min-h-screen')

@push('styles')
    <style>
        .review-box {
            margin-top: 14px;
            padding: 14px;
            background: #fffaf4;
            border: 1px solid #E8DED4;
            border-radius: 16px;
        }

        .review-title {
            font-size: 13px;
            font-weight: 800;
            color: #2C1810;
            margin-bottom: 8px;
        }

        .review-stars {
            color: #B86B4A;
            font-size: 15px;
            display: flex;
            gap: 3px;
            margin-bottom: 8px;
        }

        .review-note {
            color: #8b7768;
            font-size: 13px;
            margin-bottom: 0;
        }

        .review-form-grid {
            display: grid;
            gap: 10px;
        }

        .review-submit {
            width: fit-content;
            padding: 9px 14px;
            font-size: 13px;
        }
    </style>
@endpush

@section('content')

<div class="floating-beans" aria-hidden="true">
    <div class="bean"></div>
    <div class="bean"></div>
    <div class="bean"></div>
    <div class="bean"></div>
    <div class="bean"></div>
    <div class="bean"></div>
</div>

<div class="page-shell">

    @if(session('success'))
        <div class="alert alert-success rounded-4 border-0 mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger rounded-4 border-0 mb-4">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger rounded-4 border-0 mb-4">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-5">
        <div>
            <p class="page-label">Order History</p>

            <h1 class="page-title">
                My Coffee Orders
            </h1>

            <p class="page-subtitle">
                Pantau status pesanan, pembayaran, upload bukti pembayaran, dan berikan review setelah pesanan selesai.
            </p>
        </div>

        <a href="/buyer/products" class="btn-roast">
            <i class="bi bi-shop"></i>
            Shop More
        </a>
    </div>

    @forelse($orders as $order)

        @php
            $orderStatusClass = 'status-' . $order->status;
            $paymentStatusClass = 'status-' . $order->payment_status;
        @endphp

        <div class="market-card p-4 mb-4">

            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
                <div>
                    <div class="text-xs text-coffee-400 fw-bold text-uppercase mb-1">
                        Order ID
                    </div>

                    <h2 class="font-display text-3xl fw-bold text-coffee-800 mb-1">
                        Order #{{ $order->id }}
                    </h2>

                    <p class="text-coffee-500 mb-0">
                        {{ $order->created_at->format('d M Y, H:i') }}
                    </p>
                </div>

                <div class="d-flex gap-2 flex-wrap">
                    <span class="status-pill {{ $orderStatusClass }}">
                        {{ $order->status }}
                    </span>

                    <span class="status-pill {{ $paymentStatusClass }}">
                        {{ str_replace('_', ' ', $order->payment_status) }}
                    </span>
                </div>
            </div>

            <div class="row g-4">

                <div class="col-lg-7">
                    <h3 class="section-heading">
                        Products
                    </h3>

                    <div class="d-flex flex-column gap-3">
                        @foreach($order->items as $item)

                            @php
                                $existingReview = $order->reviews
                                    ->where('product_id', $item->product_id)
                                    ->where('user_id', Auth::id())
                                    ->first();
                            @endphp

                            <div class="p-3 rounded-4" style="background: #FAF6F1; border: 1px solid #E8DED4;">
                                <div class="d-flex gap-3">
                                    <div style="width: 82px; height: 82px; border-radius: 16px; overflow: hidden; background: #F5EDE3; flex-shrink: 0;">
                                        @if($item->product && $item->product->image)
                                            <img src="{{ asset('storage/' . $item->product->image) }}" class="w-100 h-100" style="object-fit: cover;">
                                        @else
                                            <div class="w-100 h-100 d-flex align-items-center justify-content-center">
                                                <i class="bi bi-cup-hot text-coffee-400"></i>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="flex-grow-1">
                                        <h4 class="font-display text-2xl fw-bold text-coffee-800 mb-1">
                                            {{ $item->product->name ?? 'Produk sudah dihapus' }}
                                        </h4>

                                        <p class="text-coffee-500 text-sm mb-2">
                                            Qty: {{ $item->quantity }} • Rp {{ number_format($item->price, 0, ',', '.') }}
                                        </p>

                                        <strong class="text-coffee-700">
                                            Subtotal: Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                                        </strong>
                                    </div>
                                </div>

                                @if($order->status === 'selesai' && $item->product)
                                    @if($existingReview)
                                        <div class="review-box">
                                            <div class="review-title">
                                                Review Kamu
                                            </div>

                                            <div class="review-stars">
                                                @for($i = 1; $i <= 5; $i++)
                                                    @if($i <= $existingReview->rating)
                                                        <i class="bi bi-star-fill"></i>
                                                    @else
                                                        <i class="bi bi-star"></i>
                                                    @endif
                                                @endfor
                                            </div>

                                            <p class="review-note">
                                                {{ $existingReview->comment ?: 'Tidak ada komentar.' }}
                                            </p>
                                        </div>
                                    @else
                                        <div class="review-box">
                                            <div class="review-title">
                                                Beri Review Produk
                                            </div>

                                            <form
                                                action="/buyer/orders/{{ $order->id }}/reviews/{{ $item->product->id }}"
                                                method="POST"
                                                class="review-form-grid"
                                            >
                                                @csrf

                                                <select name="rating" class="form-select" required>
                                                    <option value="">Pilih Rating</option>
                                                    <option value="5">5 - Sangat Puas</option>
                                                    <option value="4">4 - Puas</option>
                                                    <option value="3">3 - Cukup</option>
                                                    <option value="2">2 - Kurang</option>
                                                    <option value="1">1 - Tidak Puas</option>
                                                </select>

                                                <textarea
                                                    name="comment"
                                                    class="form-control"
                                                    rows="3"
                                                    placeholder="Tulis komentar review kamu..."
                                                ></textarea>

                                                <button type="submit" class="btn-roast review-submit">
                                                    <i class="bi bi-star"></i>
                                                    Kirim Review
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                @elseif($order->status !== 'selesai')
                                    <div class="review-box">
                                        <p class="review-note">
                                            Review bisa diberikan setelah status pesanan selesai.
                                        </p>
                                    </div>
                                @endif
                            </div>

                        @endforeach
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="p-4 rounded-4 h-100" style="background: #FAF6F1; border: 1px solid #E8DED4;">
                        <h3 class="section-heading">
                            Order Details
                        </h3>

                        <div class="mb-3">
                            <div class="text-xs text-coffee-400 fw-bold text-uppercase">
                                Total Payment
                            </div>

                            <div class="font-display text-3xl fw-bold text-coffee-800">
                                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="text-xs text-coffee-400 fw-bold text-uppercase">
                                Payment Method
                            </div>

                            <p class="text-coffee-700 mb-0">
                                {{ $order->payment_method }}
                            </p>
                        </div>

                        <div class="mb-4">
                            <div class="text-xs text-coffee-400 fw-bold text-uppercase">
                                Shipping Address
                            </div>

                            <p class="text-coffee-700 mb-0">
                                {{ $order->shipping_address }}
                            </p>
                        </div>

                        @if($order->payment_proof)
                            <div class="mb-3">
                                <div class="text-xs text-coffee-400 fw-bold text-uppercase mb-2">
                                    Payment Proof
                                </div>

                                <img src="{{ asset('storage/' . $order->payment_proof) }}" class="rounded-4 w-100" style="max-height: 240px; object-fit: cover;">
                            </div>
                        @else
                            <form action="/buyer/orders/{{ $order->id }}/payment" method="POST" enctype="multipart/form-data">
                                @csrf

                                <div class="mb-3">
                                    <label class="form-label fw-bold text-coffee-700">
                                        Upload Payment Proof
                                    </label>

                                    <input type="file" name="payment_proof" class="form-control" required>
                                </div>

                                <button type="submit" class="btn-roast w-100">
                                    <i class="bi bi-upload"></i>
                                    Upload Proof
                                </button>
                            </form>
                        @endif
                    </div>
                </div>

            </div>

        </div>

    @empty

        <div class="empty-state">
            <i class="bi bi-bag text-6xl text-coffee-300 mb-4"></i>

            <h3 class="font-display text-3xl fw-bold text-coffee-800">
                No Orders Yet
            </h3>

            <p class="text-coffee-500 mb-4">
                Kamu belum punya pesanan. Mulai belanja biji kopi sekarang.
            </p>

            <a href="/buyer/products" class="btn-roast">
                Start Shopping
            </a>
        </div>

    @endforelse

</div>

@endsection