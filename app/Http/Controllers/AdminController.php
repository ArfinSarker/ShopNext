<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\PlatformSetting;
use App\Models\Product;
use App\Models\Review;
use App\Models\SellerCommission;
use App\Models\User;
use App\Services\CommissionService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    /**
     * Display the Admin Centralized Dashboard (Section 4.18 & 4.20)
     */
    public function dashboard()
    {
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized. Admin access required.');
        }

        $now = Carbon::now();
        $today = $now->format('Y-m-d');

        // 1 & 2: Sellers and Customers count
        $totalSellers = User::where('role', 'seller')->count();
        $pendingSellersCount = User::where('role', 'seller')->where('is_approved', false)->count();
        $totalCustomers = User::where('role', 'customer')->count();

        // 3 & 4: Products and Orders count
        $totalProducts = Product::count();
        $totalOrders = Order::count();

        // 5 & 6: Sales statistics
        $dailySales = Order::whereDate('created_at', $today)->where('order_status', '!=', 'cancelled')->sum('total_amount');
        $monthlySales = Order::whereMonth('created_at', $now->month)->whereYear('created_at', $now->year)->where('order_status', '!=', 'cancelled')->sum('total_amount');
        $totalPlatformSales = Order::where('order_status', '!=', 'cancelled')->sum('total_amount');

        // 7 & 8: Pending Orders & Pending Payments
        $pendingOrders = Order::where('order_status', 'pending')->count();
        $pendingPayments = Payment::whereIn('status', ['initiated', 'pending'])->count();

        // 10, 11, 12: Seller Platform Fees
        $totalPlatformFees = SellerCommission::sum('commission_amount');
        $pendingSellerFees = SellerCommission::where('status', 'pending')->sum('commission_amount');
        $completedSellerFees = SellerCommission::where('status', 'settled')->sum('commission_amount');

        // 9 & 13: Seller-wise sales & top performing sellers
        $sellerSales = User::where('role', 'seller')
            ->withCount('products')
            ->withSum('sellerOrderItems as total_sales', 'subtotal')
            ->withSum('sellerCommissions as total_fees', 'commission_amount')
            ->orderByDesc('total_sales')
            ->take(10)
            ->get();

        // 14: Best selling products
        $bestSellingProducts = OrderItem::select('product_id', 'product_name', DB::raw('SUM(quantity) as total_qty'), DB::raw('SUM(subtotal) as total_revenue'))
            ->groupBy('product_id', 'product_name')
            ->orderByDesc('total_qty')
            ->take(6)
            ->get();

        // Recent Orders
        $recentOrders = Order::with('customer')->latest()->take(8)->get();

        return view('admin.dashboard', compact(
            'totalSellers',
            'pendingSellersCount',
            'totalCustomers',
            'totalProducts',
            'totalOrders',
            'dailySales',
            'monthlySales',
            'totalPlatformSales',
            'pendingOrders',
            'pendingPayments',
            'totalPlatformFees',
            'pendingSellerFees',
            'completedSellerFees',
            'sellerSales',
            'bestSellingProducts',
            'recentOrders'
        ));
    }

    /**
     * Seller Management (Section 4.19)
     */
    public function sellers(Request $request)
    {
        $search = $request->query('search');
        $status = $request->query('status');

        $totalSellersCount = User::where('role', 'seller')->count();
        $pendingSellersCount = User::where('role', 'seller')->where('is_approved', false)->count();
        $activeSellersCount = User::where('role', 'seller')->where('is_approved', true)->where('status', 'active')->count();
        $suspendedSellersCount = User::where('role', 'seller')->where('status', 'suspended')->count();

        $query = User::where('role', 'seller')
            ->withCount('products')
            ->withSum('sellerOrderItems as total_sales', 'subtotal')
            ->latest();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('store_name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($status) {
            if ($status === 'pending') {
                $query->where('is_approved', false);
            } else {
                $query->where('status', $status);
            }
        }

        $sellers = $query->paginate(15)->withQueryString();

        return view('admin.sellers.index', compact(
            'sellers',
            'search',
            'status',
            'totalSellersCount',
            'pendingSellersCount',
            'activeSellersCount',
            'suspendedSellersCount'
        ));
    }

    /**
     * Approve Seller Account
     */
    public function approveSeller(User $seller)
    {
        $seller->update([
            'is_approved' => true,
            'status' => 'active',
        ]);

        return back()->with('success', "Seller '{$seller->name}' ({$seller->store_name}) has been approved and activated.");
    }

    /**
     * Reject or Suspend Seller Account
     */
    public function updateSellerStatus(Request $request, User $seller)
    {
        $request->validate([
            'status' => 'required|in:active,suspended,rejected',
            'commission_rate' => 'nullable|numeric|min:0|max:100',
        ]);

        $seller->status = $request->status;
        if ($request->status === 'rejected') {
            $seller->is_approved = false;
        } elseif ($request->status === 'active') {
            $seller->is_approved = true;
        }

        if ($request->filled('commission_rate')) {
            $seller->commission_rate = $request->commission_rate;
        }

        $seller->save();

        return back()->with('success', "Seller status updated to {$seller->status}.");
    }

    /**
     * User Management (Section 4.21)
     */
    public function users(Request $request)
    {
        $role = $request->query('role');
        $search = $request->query('search');

        $query = User::latest();

        if ($role) {
            $query->where('role', $role);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $users = $query->paginate(20)->withQueryString();

        return view('admin.users.index', compact('users', 'role', 'search'));
    }

    public function toggleUserStatus(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Cannot deactivate yourself.');
        }

        $user->status = ($user->status === 'active') ? 'suspended' : 'active';
        $user->save();

        return back()->with('success', "User '{$user->name}' status changed to {$user->status}.");
    }

    /**
     * Orders Management (Section 4.12 & 4.18)
     */
    public function orders(Request $request)
    {
        $status = $request->query('status');
        $search = $request->query('search');

        $query = Order::with(['customer', 'items'])->latest();

        if ($status) {
            $query->where('order_status', $status);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_phone', 'like', "%{$search}%");
            });
        }

        $orders = $query->paginate(15)->withQueryString();

        return view('admin.orders.index', compact('orders', 'status', 'search'));
    }

    public function showOrder(Order $order)
    {
        $order->load(['customer', 'items.product', 'items.seller', 'payments', 'commissions']);
        return view('admin.orders.show', compact('order'));
    }

    public function updateOrderStatus(Request $request, Order $order)
    {
        $request->validate([
            'order_status' => 'required|in:pending,payment_verification,confirmed,processing,shipped,delivered,cancelled,returned_refunded',
            'payment_status' => 'required|in:pending,advance_paid,paid,failed,refunded',
            'tracking_notes' => 'nullable|string|max:500',
        ]);

        $previousStatus = $order->order_status;
        $order->order_status = $request->order_status;
        $order->payment_status = $request->payment_status;
        $order->tracking_notes = $request->tracking_notes;

        if ($previousStatus === 'pending' && in_array($request->order_status, ['confirmed', 'processing', 'shipped', 'delivered'])) {
            $order->deductStock();
        } elseif ($previousStatus !== 'cancelled' && $request->order_status === 'cancelled') {
            $order->restoreStock();
        }

        if ($request->order_status === 'delivered') {
            $order->delivered_at = now();
            if ($order->payment_method === 'cod') {
                $order->payment_status = 'paid';
                $order->due_amount = 0.00;
            }
        }

        $order->save();

        return back()->with('success', "Order #{$order->order_number} updated successfully.");
    }

    /**
     * Platform Fee & Commission Settlement (Section 4.3 & 4.20)
     */
    public function commissions(Request $request, CommissionService $commissionService)
    {
        $sellerId = $request->query('seller_id');
        $status = $request->query('status');

        $query = SellerCommission::with(['seller', 'order'])->latest();

        if ($sellerId) {
            $query->where('seller_id', $sellerId);
        }

        if ($status) {
            $query->where('status', $status);
        }

        $commissions = $query->paginate(20)->withQueryString();
        $sellers = User::where('role', 'seller')->get();

        $totalFee = SellerCommission::sum('commission_amount');
        $pendingFee = SellerCommission::where('status', 'pending')->sum('commission_amount');
        $settledFee = SellerCommission::where('status', 'settled')->sum('commission_amount');

        return view('admin.commissions.index', compact('commissions', 'sellers', 'totalFee', 'pendingFee', 'settledFee', 'sellerId', 'status'));
    }

    public function settleCommission(SellerCommission $commission)
    {
        $commission->update([
            'status' => 'settled',
            'settled_at' => now(),
        ]);

        return back()->with('success', 'Fee commission record marked as settled.');
    }

    /**
     * Review Moderation (Section 4.16)
     */
    public function reviews()
    {
        $reviews = Review::with(['product', 'user', 'order'])->latest()->paginate(20);
        return view('admin.reviews.index', compact('reviews'));
    }

    public function toggleReviewApproval(Review $review)
    {
        $review->is_approved = !$review->is_approved;
        $review->save();

        return back()->with('success', 'Review moderation status updated.');
    }

    public function deleteReview(Review $review)
    {
        $review->delete();
        return back()->with('success', 'Review removed.');
    }

    /**
     * Platform Site Settings (Stored 100% in database)
     */
    public function settings()
    {
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized. Admin access required.');
        }

        $allSettings = PlatformSetting::orderBy('group')->orderBy('key')->get();
        $totalParameters = $allSettings->count();
        $settings = $allSettings->groupBy('group');
        $groupsCount = $settings->count();

        return view('admin.settings.index', compact('settings', 'totalParameters', 'groupsCount'));
    }

    public function updateSettings(Request $request)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized. Admin access required.');
        }

        $inputs = $request->except(['_token']);
        foreach ($inputs as $key => $value) {
            PlatformSetting::where('key', $key)->update(['value' => $value]);
        }

        return back()->with('success', 'Platform settings updated successfully in database.');
    }

    /**
     * Dedicated Administrator Profile & Platform Security Hub
     */
    public function profile()
    {
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized. Admin access required.');
        }

        $admin = Auth::user();
        $totalSellers = User::where('role', 'seller')->count();
        $pendingSellers = User::where('role', 'seller')->where('is_approved', false)->count();
        $totalCustomers = User::where('role', 'customer')->count();
        $totalProducts = Product::count();
        $totalOrders = Order::count();

        return view('admin.profile', compact('admin', 'totalSellers', 'pendingSellers', 'totalCustomers', 'totalProducts', 'totalOrders'));
    }

    public function updateProfile(Request $request)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized.');
        }

        $admin = Auth::user();
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
        ]);

        $admin->update($validated);

        return back()->with('success', 'Administrator account details updated successfully.');
    }

    public function updatePassword(Request $request)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized.');
        }

        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'current_password.required' => 'Please enter your current administrator password.',
            'current_password.current_password' => 'The provided current password does not match our records.',
            'password.required' => 'Please enter a new password.',
            'password.min' => 'The new password must be at least 6 characters.',
            'password.confirmed' => 'The password confirmation does not match.',
        ]);

        $admin = Auth::user();
        $admin->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('password_success', 'Administrator master password changed successfully!');
    }
}
