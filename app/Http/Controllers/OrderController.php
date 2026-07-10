<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Review;
use App\Services\AppNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function buyerIndex()
    {
        $orders = Order::with([
                'items.product',
                'payment',
                'reviews',
            ])
            ->where('buyer_id', Auth::id())
            ->latest()
            ->get();

        return view('buyer.orders.index', compact('orders'));
    }

    public function uploadPayment(Request $request, Order $order)
    {
        if ($order->buyer_id != Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'payment_proof' => [
                'required',
                'file',
                'mimes:jpg,jpeg,png,webp,pdf',
                'max:2048',
            ],
        ]);

        if ($order->payment_proof) {
            Storage::disk('public')->delete($order->payment_proof);
        }

        $oldPayment = Payment::where('order_id', $order->id)->first();

        if (
            $oldPayment &&
            $oldPayment->proof_image &&
            $oldPayment->proof_image !== $order->payment_proof
        ) {
            Storage::disk('public')->delete($oldPayment->proof_image);
        }

        $paymentProofPath = $request->file('payment_proof')
            ->store('payment_proofs', 'public');

        $order->update([
            'payment_proof' => $paymentProofPath,
            'payment_status' => 'waiting_confirmation',
        ]);

        Payment::updateOrCreate(
            [
                'order_id' => $order->id,
            ],
            [
                'payment_method' => $order->payment_method,
                'amount' => $order->total_amount,
                'proof_image' => $paymentProofPath,
                'status' => 'waiting_confirmation',
                'paid_at' => now(),
                'confirmed_at' => null,
            ]
        );

        $order->load([
            'buyer',
            'items.product.seller',
        ]);

        $sellerProductNames = [];

        foreach ($order->items as $item) {
            if ($item->product && $item->product->seller_id) {
                $sellerProductNames[$item->product->seller_id][] = $item->product->name;
            }
        }

        foreach ($sellerProductNames as $sellerId => $productNames) {
            $productList = implode(', ', array_unique($productNames));

            AppNotificationService::send(
                (int) $sellerId,
                'Bukti Pembayaran Masuk',
                'Buyer ' . Auth::user()->name . ' sudah mengupload bukti pembayaran untuk produk: ' . $productList . '. Silakan cek dan konfirmasi pembayaran.',
                'payment',
                '/seller/orders'
            );
        }

        AppNotificationService::send(
            Auth::user(),
            'Bukti Pembayaran Berhasil Diupload',
            'Bukti pembayaran kamu berhasil dikirim. Silakan tunggu konfirmasi dari seller.',
            'payment',
            '/buyer/orders'
        );

        return redirect('/buyer/orders')
            ->with('success', 'Bukti pembayaran berhasil diupload.');
    }

    public function storeReview(Request $request, Order $order, Product $product)
    {
        if ($order->buyer_id != Auth::id()) {
            abort(403);
        }

        if ($order->status !== 'selesai') {
            return redirect('/buyer/orders')
                ->with('error', 'Review hanya bisa diberikan setelah pesanan selesai.');
        }

        $productExistsInOrder = $order->items()
            ->where('product_id', $product->id)
            ->exists();

        if (!$productExistsInOrder) {
            abort(403);
        }

        $validated = $request->validate([
            'rating' => [
                'required',
                'integer',
                Rule::in([1, 2, 3, 4, 5]),
            ],
            'comment' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        $existingReview = Review::where('order_id', $order->id)
            ->where('product_id', $product->id)
            ->where('user_id', Auth::id())
            ->first();

        if ($existingReview) {
            return redirect('/buyer/orders')
                ->with('error', 'Kamu sudah memberikan review untuk produk ini.');
        }

        Review::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'user_id' => Auth::id(),
            'rating' => $validated['rating'],
            'comment' => $validated['comment'],
        ]);

        if ($product->seller_id) {
            AppNotificationService::send(
                (int) $product->seller_id,
                'Review Baru Masuk',
                'Buyer ' . Auth::user()->name . ' memberikan rating ' . $validated['rating'] . ' untuk produk ' . $product->name . '.',
                'review',
                '/seller/products'
            );
        }

        AppNotificationService::send(
            Auth::user(),
            'Review Berhasil Dikirim',
            'Terima kasih, review kamu untuk produk ' . $product->name . ' berhasil dikirim.',
            'review',
            '/buyer/orders'
        );

        return redirect('/buyer/orders')
            ->with('success', 'Review berhasil dikirim.');
    }
}