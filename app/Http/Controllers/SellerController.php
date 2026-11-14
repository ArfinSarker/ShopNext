<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\SellerCommission;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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

        // Recent orders involving seller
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
        $orderItems = OrderItem::with(['order', 'product'])
            ->where('seller_id', $seller->id)
            ->latest()
            ->paginate(15);

        return view('seller.orders', compact('orderItems'));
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

        $order->order_status = $request->order_status;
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
     * Store Settings
     */
    public function storeSettings()
    {
        $seller = Auth::user();
        return view('seller.store_settings', compact('seller'));
    }

    public function updateStoreSettings(Request $request)
    {
        $seller = Auth::user();
        $request->validate([
            'store_name' => 'required|string|max:255',
            'store_phone' => 'nullable|string|max:20',
            'store_address' => 'nullable|string|max:500',
            'store_description' => 'nullable|string|max:1000',
        ]);

        $seller->update($request->only('store_name', 'store_phone', 'store_address', 'store_description'));

        return back()->with('success', 'Store settings updated successfully.');
    }
}
