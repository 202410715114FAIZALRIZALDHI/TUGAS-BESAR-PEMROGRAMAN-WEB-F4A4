<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\SellerOrderController;
use App\Http\Controllers\AdminController;
use App\Services\AppNotificationService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/logout', function () {
    Auth::logout();

    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect('/login');
})->name('logout.manual');

Route::get('/dashboard', function () {
    $role = Auth::user()->role;

    if ($role == 'admin') {
        return redirect('/admin/dashboard');
    }

    if ($role == 'seller') {
        return redirect('/seller/dashboard');
    }

    return redirect('/buyer/dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard']);

    Route::get('/admin/users', [AdminController::class, 'users']);
    Route::put('/admin/users/{user}/role', [AdminController::class, 'updateUserRole']);
    Route::delete('/admin/users/{user}', [AdminController::class, 'deleteUser']);

    Route::get('/admin/products', [AdminController::class, 'products']);
    Route::delete('/admin/products/{product}', [AdminController::class, 'deleteProduct']);

    Route::get('/admin/orders', [AdminController::class, 'orders']);
    Route::put('/admin/orders/{order}/status', [AdminController::class, 'updateOrderStatus']);
    Route::put('/admin/orders/{order}/payment-status', [AdminController::class, 'updatePaymentStatus']);
});

Route::middleware(['auth', 'role:seller'])->group(function () {
    Route::get('/seller/dashboard', function () {
        return view('seller.dashboard');
    });

    Route::get('/seller/products', [ProductController::class, 'index']);
    Route::get('/seller/products/create', [ProductController::class, 'create']);
    Route::post('/seller/products', [ProductController::class, 'store']);
    Route::get('/seller/products/{product}/edit', [ProductController::class, 'edit']);
    Route::put('/seller/products/{product}', [ProductController::class, 'update']);
    Route::delete('/seller/products/{product}', [ProductController::class, 'destroy']);

    Route::get('/seller/orders', [SellerOrderController::class, 'index']);
    Route::put('/seller/orders/{order}/status', [SellerOrderController::class, 'updateStatus']);
    Route::put('/seller/orders/{order}/confirm-payment', [SellerOrderController::class, 'confirmPayment']);

    Route::post('/seller/notifications/read-all', function () {
        AppNotificationService::markAllAsRead(Auth::user());

        return back()->with('success', 'Semua notifikasi sudah ditandai sebagai dibaca.');
    })->name('seller.notifications.readAll');
});

Route::middleware(['auth', 'role:buyer'])->group(function () {
    Route::get('/buyer/dashboard', function () {
        return view('buyer.dashboard');
    });

    Route::get('/buyer/products', [ProductController::class, 'buyerIndex']);

    Route::get('/buyer/cart', [CartController::class, 'index']);
    Route::post('/buyer/cart/add/{product}', [CartController::class, 'add']);
    Route::post('/buyer/cart/update/{productId}', [CartController::class, 'update']);
    Route::post('/buyer/cart/remove/{productId}', [CartController::class, 'remove']);

    Route::get('/buyer/checkout', [CheckoutController::class, 'index']);
    Route::post('/buyer/checkout', [CheckoutController::class, 'store']);

    Route::get('/buyer/orders', [OrderController::class, 'buyerIndex']);
    Route::post('/buyer/orders/{order}/payment', [OrderController::class, 'uploadPayment']);
    Route::post('/buyer/orders/{order}/reviews/{product}', [OrderController::class, 'storeReview']);

    Route::post('/buyer/notifications/read-all', function () {
        AppNotificationService::markAllAsRead(Auth::user());

        return back()->with('success', 'Semua notifikasi sudah ditandai sebagai dibaca.');
    })->name('buyer.notifications.readAll');
});

require __DIR__.'/auth.php';