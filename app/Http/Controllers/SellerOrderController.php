<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Services\AppNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class SellerOrderController extends Controller
{
    public function index()
    {
        $orderItems = OrderItem::with([
                'order.buyer',
                'order.payment',
                'product',
            ])
            ->whereHas('product', function ($query) {
                $query->where('seller_id', Auth::id());
            })
            ->latest()
            ->get();

        return view('seller.orders.index', compact('orderItems'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in([
                    'pending',
                    'diproses',
                    'dikirim',
                    'selesai',
                ]),
            ],
        ]);

        $sellerOrderItems = OrderItem::with('product')
            ->where('order_id', $order->id)
            ->whereHas('product', function ($query) {
                $query->where('seller_id', Auth::id());
            })
            ->get();

        if ($sellerOrderItems->isEmpty()) {
            abort(403);
        }

        $order->update([
            'status' => $validated['status'],
        ]);

        $statusText = match ($validated['status']) {
            'pending' => 'menunggu diproses',
            'diproses' => 'sedang diproses',
            'dikirim' => 'sedang dikirim',
            'selesai' => 'telah selesai',
            default => $validated['status'],
        };

        $productList = $sellerOrderItems
            ->pluck('product.name')
            ->filter()
            ->unique()
            ->implode(', ');

        AppNotificationService::send(
            (int) $order->buyer_id,
            'Status Pesanan Diperbarui',
            'Status pesanan untuk produk ' . $productList . ' sekarang ' . $statusText . '.',
            'order',
            '/buyer/orders'
        );

        return redirect('/seller/orders')
            ->with('success', 'Status pesanan berhasil diperbarui.');
    }

    public function confirmPayment(Order $order)
    {
        $sellerOrderItems = OrderItem::with('product')
            ->where('order_id', $order->id)
            ->whereHas('product', function ($query) {
                $query->where('seller_id', Auth::id());
            })
            ->get();

        if ($sellerOrderItems->isEmpty()) {
            abort(403);
        }

        $payment = Payment::firstOrNew([
            'order_id' => $order->id,
        ]);

        $paymentProof = $order->payment_proof ?? $payment->proof_image;

        if (!$paymentProof) {
            return redirect('/seller/order')
                ->with('error', 'Buyer belum mengupload bukti pembayaran.');
        }

        $order->update([
            'payment_status' => 'paid',
        ]);

        $payment->payment_method = $order->payment_method;
        $payment->amount = $order->total_amount;
        $payment->proof_image = $paymentProof;
        $payment->status = 'paid';
        $payment->paid_at = $payment->paid_at ?? now();
        $payment->confirmed_at = now();
        $payment->save();

        $productList = $sellerOrderItems
            ->pluck('product.name')
            ->filter()
            ->unique()
            ->implode(', ');

        AppNotificationService::send(
            (int) $order->buyer_id,
            'Pembayaran Dikonfirmasi',
            'Pembayaran kamu untuk produk ' . $productList . ' sudah dikonfirmasi oleh seller. Pesanan akan segera diproses.',
            'payment',
            '/buyer/orders'
        );

        return redirect('/seller/orders')
            ->with('success', 'Pembayaran berhasil dikonfirmasi.');
    }
}