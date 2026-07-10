<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Services\AppNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect('/buyer/cart');
        }

        return view('buyer.checkout.index', compact('cart'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'shipping_address' => [
                'required',
                'string',
                'max:1000',
            ],
            'payment_method' => [
                'required',
                'string',
                'max:100',
            ],
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect('/buyer/cart');
        }

        $total = 0;
        $products = [];

        foreach ($cart as $item) {
            $product = Product::with('seller')->find($item['id']);

            if (!$product) {
                return redirect('/buyer/cart')
                    ->with('error', 'Ada produk yang tidak ditemukan.');
            }

            if ($product->stock < $item['quantity']) {
                return redirect('/buyer/cart')
                    ->with('error', 'Stok produk ' . $product->name . ' tidak mencukupi.');
            }

            $products[$item['id']] = $product;
            $total += $item['price'] * $item['quantity'];
        }

        $sellerProductNames = [];
        $order = null;

        DB::transaction(function () use (
            $cart,
            $products,
            $total,
            $validated,
            &$sellerProductNames,
            &$order
        ) {
            $order = Order::create([
                'buyer_id' => Auth::id(),
                'total_amount' => $total,
                'shipping_address' => $validated['shipping_address'],
                'payment_method' => $validated['payment_method'],
                'payment_status' => 'unpaid',
                'status' => 'pending',
            ]);

            Payment::create([
                'order_id' => $order->id,
                'payment_method' => $validated['payment_method'],
                'amount' => $total,
                'proof_image' => null,
                'status' => 'unpaid',
                'paid_at' => null,
                'confirmed_at' => null,
            ]);

            foreach ($cart as $item) {
                $product = $products[$item['id']];

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                ]);

                $product->stock -= $item['quantity'];
                $product->save();

                if ($product->seller_id) {
                    $sellerProductNames[$product->seller_id][] = $product->name;
                }
            }
        });

        foreach ($sellerProductNames as $sellerId => $productNames) {
            $productList = implode(', ', array_unique($productNames));

           AppNotificationService::send(
                (int) $sellerId,
                'Order Baru Diterima',
                Auth::user()->name . ' baru melakukan checkout untuk produk: ' . $productList . '. Silakan cek pesanan dan proses pembayaran.',
                'order',
                '/seller/orders'
            );
        }

        AppNotificationService::send(
            Auth::user(),
            'Checkout Berhasil',
            'Pesanan kamu berhasil dibuat. Silakan upload bukti pembayaran agar pesanan dapat diproses seller.',
            'order',
            '/buyer/orders'
        );

        session()->forget('cart');

        return redirect('/buyer/orders')
            ->with('success', 'Checkout berhasil. Silakan upload bukti pembayaran.');
    }
}