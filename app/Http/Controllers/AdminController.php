<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalUsers = User::count();
        $totalProducts = Product::count();
        $totalOrders = Order::count();
        $totalRevenue = Order::where('payment_status', 'paid')->sum('total_amount');

        $pendingOrders = Order::where('status', 'pending')->count();
        $waitingPayments = Order::where('payment_status', 'waiting_confirmation')->count();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalProducts',
            'totalOrders',
            'totalRevenue',
            'pendingOrders',
            'waitingPayments'
        ));
    }

    public function users()
    {
        $users = User::latest()->get();

        return view('admin.users.index', compact('users'));
    }

    public function updateUserRole(Request $request, User $user)
    {
        $user->role = $request->role;
        $user->save();

        return redirect('/admin/users');
    }

    public function deleteUser(User $user)
    {
        $user->delete();

        return redirect('/admin/users');
    }

    public function products()
    {
        $products = Product::with(['category', 'seller'])
            ->latest()
            ->get();

        return view('admin.products.index', compact('products'));
    }

    public function deleteProduct(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect('/admin/products');
    }

    public function orders()
    {
        $orders = Order::with(['buyer', 'items.product'])
            ->latest()
            ->get();

        return view('admin.orders.index', compact('orders'));
    }

    public function updateOrderStatus(Request $request, Order $order)
    {
        $order->update([
            'status' => $request->status,
        ]);

        return redirect('/admin/orders');
    }

    public function updatePaymentStatus(Request $request, Order $order)
    {
        $order->update([
            'payment_status' => $request->payment_status,
        ]);

        return redirect('/admin/orders');
    }
}