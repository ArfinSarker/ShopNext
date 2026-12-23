<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CustomerDashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReviewInteractionController;
use App\Http\Controllers\SellerController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - ShopNext Multi-Vendor E-Commerce Platform
|--------------------------------------------------------------------------
*/

// Public Storefront (Section 4.4 & 4.5)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::match(['get', 'post'], '/track-order', [HomeController::class, 'trackOrder'])->middleware('throttle:20,1')->name('orders.track');

// Shopping Cart & Buy Now (Section 4.8 & 4.9)
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::middleware('throttle:60,1')->group(function () {
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/buy-now', [CartController::class, 'buyNow'])->name('cart.buy-now');
    Route::post('/cart/delivery-zone', [CartController::class, 'updateDeliveryZone'])->name('cart.delivery-zone');
    Route::post('/cart/{cartItem}/update', [CartController::class, 'updateQuantity'])->name('cart.update');
    Route::delete('/cart/{cartItem}', [CartController::class, 'remove'])->name('cart.remove');
});

// SSLCommerz Payment Callbacks (Section 4.10 & 4.11)
Route::middleware('throttle:30,1')->group(function () {
    Route::match(['get', 'post'], '/payment/sslcommerz/success', [CheckoutController::class, 'paymentSuccess'])->name('payment.sslcommerz.success');
    Route::match(['get', 'post'], '/payment/sslcommerz/fail', [CheckoutController::class, 'paymentFail'])->name('payment.sslcommerz.fail');
    Route::match(['get', 'post'], '/payment/sslcommerz/cancel', [CheckoutController::class, 'paymentCancel'])->name('payment.sslcommerz.cancel');
});

// Guest Authentication Routes (Section 4.1 & 4.2)
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1');

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

// Authenticated Routes
Route::middleware(['auth', 'active'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/payment/simulator', [CheckoutController::class, 'simulator'])->name('payment.simulator');

    // Role Dispatcher
    Route::get('/dashboard', function () {
        $role = auth()->user()->role;
        if ($role === 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($role === 'seller') {
            return redirect()->route('seller.dashboard');
        }
        return redirect()->route('customer.dashboard');
    })->name('dashboard');

    // Role Profile Dispatcher
    Route::get('/profile', function () {
        $role = auth()->user()->role;
        if ($role === 'admin') {
            return redirect()->route('admin.profile');
        } elseif ($role === 'seller') {
            return redirect()->route('seller.profile');
        }
        return redirect()->route('customer.profile');
    })->name('profile');

    // Checkout & Order Placement (Section 4.10)
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'process'])->middleware('throttle:10,1')->name('checkout.process');

    // Customer Dashboard & Order Tracking (Section 4.14, 4.15, 4.16)
    Route::get('/customer/dashboard', [CustomerDashboardController::class, 'dashboard'])->name('customer.dashboard');
    Route::get('/customer/orders', [CustomerDashboardController::class, 'orders'])->name('customer.orders');
    Route::get('/customer/orders/{order}', [CustomerDashboardController::class, 'showOrder'])->name('customer.orders.show');
    Route::post('/customer/orders/{order}/cancel', [CustomerDashboardController::class, 'cancelOrder'])->middleware('throttle:15,1')->name('customer.orders.cancel');
    Route::get('/customer/profile', [CustomerDashboardController::class, 'profile'])->name('customer.profile');
    Route::post('/customer/profile', [CustomerDashboardController::class, 'updateProfile'])->name('customer.profile.update');
    Route::post('/customer/password', [CustomerDashboardController::class, 'updatePassword'])->middleware('throttle:5,1')->name('customer.password.update');
    Route::get('/customer/reviews', [CustomerDashboardController::class, 'reviews'])->name('customer.reviews');
    Route::post('/customer/reviews', [CustomerDashboardController::class, 'submitReview'])->middleware('throttle:20,1')->name('customer.reviews.submit');
    Route::delete('/customer/reviews/{review}', [CustomerDashboardController::class, 'deleteReview'])->middleware('throttle:20,1')->name('customer.reviews.delete');

    // Review Replies & Reactions (Facebook-style engagement for all authenticated users)
    Route::middleware('throttle:30,1')->group(function () {
        Route::post('/reviews/{review}/replies', [ReviewInteractionController::class, 'storeReply'])->name('reviews.replies.store');
        Route::delete('/review-replies/{reply}', [ReviewInteractionController::class, 'destroyReply'])->name('reviews.replies.destroy');
        Route::post('/reviews/{review}/react', [ReviewInteractionController::class, 'toggleReaction'])->name('reviews.react');
    });

    // In-App Notifications
    Route::middleware('throttle:60,1')->group(function () {
        Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
        Route::post('/notifications/{id}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
        Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');
        Route::delete('/notifications/{id}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
    });

    // Seller Hub (Section 4.6, 4.7, 4.17, 4.20)
    Route::middleware('role:seller,admin')->prefix('seller')->name('seller.')->group(function () {
        Route::get('/dashboard', [SellerController::class, 'dashboard'])->name('dashboard');
        Route::get('/orders', [SellerController::class, 'orders'])->name('orders');
        Route::post('/orders/{order}/status', [SellerController::class, 'updateOrderStatus'])->name('orders.status');
        Route::get('/commissions', [SellerController::class, 'commissions'])->name('commissions');
        Route::get('/profile', [SellerController::class, 'profile'])->name('profile');
        Route::post('/profile', [SellerController::class, 'updateProfile'])->name('profile.update');
        Route::post('/profile/branding', [SellerController::class, 'updateBranding'])->name('profile.branding');
        Route::post('/profile/change-request', [SellerController::class, 'submitChangeRequest'])->middleware('throttle:10,1')->name('profile.change-request');
        Route::post('/profile/kyc', [SellerController::class, 'submitKyc'])->middleware('throttle:10,1')->name('profile.kyc');
        Route::post('/profile/fulfillment', [SellerController::class, 'updateFulfillment'])->name('profile.fulfillment');
        Route::post('/profile/payout', [SellerController::class, 'updatePayout'])->middleware('throttle:5,1')->name('profile.payout');
        Route::post('/password', [SellerController::class, 'updatePassword'])->middleware('throttle:5,1')->name('password.update');
        Route::post('/security/2fa', [SellerController::class, 'toggleTwoFactor'])->middleware('throttle:5,1')->name('security.2fa');
        Route::delete('/security/sessions/{sessionId}', [SellerController::class, 'revokeSession'])->name('security.sessions.revoke');
        Route::get('/store', [SellerController::class, 'storeSettings'])->name('store');
        Route::post('/store', [SellerController::class, 'updateStoreSettings'])->name('store.update');

        // Product Management
        Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
        Route::post('/products', [ProductController::class, 'store'])->name('products.store');
        Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
        Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

        // Category Management
        Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
    });

    // Global aliases for legacy route name compatibility (Seller/Admin only)
    Route::middleware('role:seller,admin')->group(function () {
        Route::post('/products', [ProductController::class, 'store'])->name('products.store');
        Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    });

    // Admin Hub (Hidden with 404 for non-admins + configurable prefix)
    Route::middleware('role:admin')->prefix(config('app.admin_prefix', 'admin'))->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/sellers', [AdminController::class, 'sellers'])->name('sellers');
        Route::get('/sellers/governance', [AdminController::class, 'sellerGovernance'])->name('sellers.governance');
        Route::post('/change-requests/{changeRequest}/review', [AdminController::class, 'reviewChangeRequest'])->name('change-requests.review');
        Route::post('/sellers/{seller}/kyc', [AdminController::class, 'reviewKyc'])->name('sellers.kyc');
        Route::post('/sellers/{seller}/approve', [AdminController::class, 'approveSeller'])->name('sellers.approve');
        Route::post('/sellers/{seller}/status', [AdminController::class, 'updateSellerStatus'])->name('sellers.status');
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::post('/users/{user}/toggle', [AdminController::class, 'toggleUserStatus'])->name('users.toggle');
        Route::get('/orders', [AdminController::class, 'orders'])->name('orders');
        Route::get('/orders/{order}', [AdminController::class, 'showOrder'])->name('orders.show');
        Route::post('/orders/{order}/status', [AdminController::class, 'updateOrderStatus'])->name('orders.status');
        Route::get('/commissions', [AdminController::class, 'commissions'])->name('commissions');
        Route::post('/commissions/{commission}/settle', [AdminController::class, 'settleCommission'])->name('commissions.settle');
        Route::get('/reviews', [AdminController::class, 'reviews'])->name('reviews');
        Route::post('/reviews/{review}/toggle', [AdminController::class, 'toggleReviewApproval'])->name('reviews.toggle');
        Route::delete('/reviews/{review}', [AdminController::class, 'deleteReview'])->name('reviews.delete');
        Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
        Route::post('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');
        Route::get('/profile', [AdminController::class, 'profile'])->name('profile');
        Route::post('/profile', [AdminController::class, 'updateProfile'])->name('profile.update');
        Route::post('/password', [AdminController::class, 'updatePassword'])->middleware('throttle:5,1')->name('password.update');
    });
});
