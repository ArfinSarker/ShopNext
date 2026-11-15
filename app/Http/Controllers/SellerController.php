<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\SellerCommission;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class SellerController extends Controller
{
    /**
     * Display the Seller Merchant Center dashboard (Section 4.17 & 4.20)
     */
    public function dashboard()
    {
        $seller = Auth::user();
        if (!$seller->isSeller() && !$seller->isAdmin()) {
            abort(403, 'Unauthorized. Seller access required.');
        }

        $now = Carbon::now();
        $currentMonth = $now->format('Y-m');
        $today = $now->format('Y-m-d');

        // Products stats
        $totalListings = Product::where('seller_id', $seller->id)->count();
        $activeListings = Product::where('seller_id', $seller->id)->where('status', 'active')->count();
        $totalStock = Product::where('seller_id', $seller->id)->sum('stock');
        $lowStockCount = Product::where('seller_id', $seller->id)->where('stock', '<', 5)->count();

        // Orders stats
        $sellerOrderItemsQuery = OrderItem::with('order')->where('seller_id', $seller->id);

        // Daily sales
        $dailySales = (clone $sellerOrderItemsQuery)
            ->whereDate('created_at', $today)
            ->sum('subtotal');

        // Monthly sales & revenue
        $monthlyItems = (clone $sellerOrderItemsQuery)
            ->whereMonth('created_at', $now->month)
            ->whereYear('created_at', $now->year)
            ->get();

        $monthlySales = $monthlyItems->sum('subtotal');
        $monthlyPlatformFees = $monthlyItems->sum('commission_fee');
        $monthlyNetRevenue = $monthlyItems->sum('seller_earning');

        // Estimated Cost & Profit/Loss (Section 4.17)
        // Profit = Net Revenue - Total Product Cost
        $monthlyTotalCost = $monthlyItems->sum(function ($item) {
            return (float) $item->cost_price * $item->quantity;
        });
        $monthlyEstimatedProfit = $monthlyNetRevenue - $monthlyTotalCost;

        // Lifetime stats
        $totalSales = OrderItem::where('seller_id', $seller->id)->sum('subtotal');
        $totalPlatformFeesPaid = SellerCommission::where('seller_id', $seller->id)->where('status', 'settled')->sum('commission_amount');
        $pendingPlatformFees = SellerCommission::where('seller_id', $seller->id)->where('status', 'pending')->sum('commission_amount');

        // Recent orders involving seller (grouped by Order package)
        $recentOrders = Order::whereHas('items', function ($q) use ($seller) {
                $q->where('seller_id', $seller->id);
            })
            ->with(['items' => function ($q) use ($seller) {
                $q->where('seller_id', $seller->id)->with('product');
            }])
            ->latest()
            ->take(6)
            ->get();

        $recentOrderItems = OrderItem::with(['order', 'product'])
            ->where('seller_id', $seller->id)
            ->latest()
            ->take(8)
            ->get();

        // Seller Products
        $sellerProducts = Product::where('seller_id', $seller->id)
            ->latest()
            ->take(6)
            ->get();

        return view('seller.dashboard', compact(
            'seller',
            'totalListings',
            'activeListings',
            'totalStock',
            'lowStockCount',
            'dailySales',
            'monthlySales',
            'monthlyPlatformFees',
            'monthlyNetRevenue',
            'monthlyTotalCost',
            'monthlyEstimatedProfit',
            'totalSales',
            'totalPlatformFeesPaid',
            'pendingPlatformFees',
            'recentOrders',
            'recentOrderItems',
            'sellerProducts'
        ));
    }

    /**
     * Seller Orders Management
     */
    public function orders(Request $request)
    {
        $seller = Auth::user();
        $orders = Order::whereHas('items', function ($q) use ($seller) {
                $q->where('seller_id', $seller->id);
            })
            ->with(['items' => function ($q) use ($seller) {
                $q->where('seller_id', $seller->id)->with('product');
            }])
            ->latest()
            ->paginate(15);

        return view('seller.orders', compact('orders', 'seller'));
    }

    /**
     * Update order status by seller (Processing, Shipped, Delivered)
     */
    public function updateOrderStatus(Request $request, Order $order)
    {
        $seller = Auth::user();

        // Ensure this order belongs to the seller
        $belongsToSeller = $order->items()->where('seller_id', $seller->id)->exists();
        if (!$belongsToSeller && !$seller->isAdmin()) {
            abort(403);
        }

        $request->validate([
            'order_status' => 'required|in:processing,shipped,delivered',
        ]);

        $previousStatus = $order->order_status;
        $order->order_status = $request->order_status;

        // Ensure stock is deducted if order was pending and hasn't had stock deducted yet
        if ($previousStatus === 'pending') {
            $order->deductStock();
        }

        if ($request->order_status === 'delivered') {
            $order->delivered_at = now();
            // If COD and delivered, mark due amount as collected / paid
            if ($order->payment_method === 'cod') {
                $order->payment_status = 'paid';
                $order->due_amount = 0.00;
            }
        }
        $order->save();

        return back()->with('success', "Order #{$order->order_number} status updated to " . ucfirst($request->order_status));
    }

    /**
     * Financial & Commission Ledger for Seller
     */
    public function commissions()
    {
        $seller = Auth::user();
        $commissions = SellerCommission::with('order')
            ->where('seller_id', $seller->id)
            ->latest()
            ->paginate(20);

        $pendingFees = SellerCommission::where('seller_id', $seller->id)->where('status', 'pending')->sum('commission_amount');
        $settledFees = SellerCommission::where('seller_id', $seller->id)->where('status', 'settled')->sum('commission_amount');
        $totalEarnings = SellerCommission::where('seller_id', $seller->id)->sum('seller_net_earning');

        return view('seller.commissions', compact('commissions', 'pendingFees', 'settledFees', 'totalEarnings'));
    }

    /**
     * Dedicated Seller Merchant Profile & Store Settings
     */
    public function profile()
    {
        $seller = Auth::user();
        if (!$seller->isSeller() && !$seller->isAdmin()) {
            abort(403, 'Unauthorized. Seller access required.');
        }

        $totalProducts = Product::where('seller_id', $seller->id)->count();
        $totalOrders = OrderItem::where('seller_id', $seller->id)->distinct('order_id')->count('order_id');
        $totalEarnings = SellerCommission::where('seller_id', $seller->id)->sum('seller_net_earning');
        $commissionRate = $seller->commission_rate;

        return view('seller.profile', compact('seller', 'totalProducts', 'totalOrders', 'totalEarnings', 'commissionRate'));
    }

    public function updateProfile(Request $request)
    {
        $seller = Auth::user();
        if (!$seller->isSeller() && !$seller->isAdmin()) {
            abort(403, 'Unauthorized.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'store_name' => 'required|string|max:255',
            'store_phone' => 'nullable|string|max:20',
            'store_email' => 'nullable|email|max:255',
            'store_address' => 'nullable|string|max:500',
            'store_description' => 'nullable|string|max:1000',
        ]);

        $seller->update([
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'store_name' => $validated['store_name'],
            'store_phone' => $validated['store_phone'],
            'store_email' => $validated['store_email'] ?? null,
            'store_address' => $validated['store_address'],
            'store_description' => $validated['store_description'],
        ]);

        return back()->with('success', 'Merchant profile and store details saved successfully.');
    }

    public function updatePassword(Request $request)
    {
        if (!Auth::user()->isSeller() && !Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized.');
        }

        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'current_password.required' => 'Please enter your current password.',
            'current_password.current_password' => 'The provided current password does not match our records.',
            'password.required' => 'Please enter a new password.',
            'password.min' => 'The new password must be at least 6 characters.',
            'password.confirmed' => 'The password confirmation does not match.',
        ]);

        $seller = Auth::user();
        $seller->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('password_success', 'Merchant password updated successfully!');
    }

    /**
     * Store Settings (Redirects to unified Seller Profile)
     */
    public function storeSettings()
    {
        return redirect()->route('seller.profile');
    }

    public function updateStoreSettings(Request $request)
    {
        return $this->updateProfile($request);
    }
}
