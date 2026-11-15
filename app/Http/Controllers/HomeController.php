<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the Storefront home page with live products from Active Record Eloquent query.
     */
    public function index()
    {
        $featuredProducts = Product::with('seller')
            ->active()
            ->featured()
            ->latest()
            ->take(8)
            ->get();

        $latestProducts = Product::with('seller')
            ->active()
            ->latest()
            ->take(8)
            ->get();

        $categories = Category::where('is_active', true)->withCount('products')->get();
        if ($categories->isEmpty()) {
            $categories = Product::select('category')
                ->distinct()
                ->orderBy('category')
                ->pluck('category');
        }

        return view('home', compact('featuredProducts', 'latestProducts', 'categories'));
    }

    /**
     * Display dedicated Track Order page with real-time telemetry and status for logged-in users.
     * Guests are redirected to the home page order tracking section.
     */
    public function trackOrder(Request $request)
    {
        if (!auth()->check()) {
            return redirect('/#track-order');
        }

        $query = trim((string) $request->input('order_number', ''));
        $order = null;
        $searched = false;

        if ($query !== '') {
            $searched = true;
            $cleanNumber = ltrim($query, '#');

            $order = Order::with(['items.product', 'customer'])
                ->where('order_number', $cleanNumber)
                ->orWhere('order_number', '#' . $cleanNumber)
                ->orWhere('id', is_numeric($cleanNumber) ? (int)$cleanNumber : null)
                ->first();
        }

        $myRecentOrders = Order::where('customer_id', auth()->id())
            ->latest()
            ->take(4)
            ->get();

        return view('orders.track', [
            'order' => $order,
            'query' => $query,
            'searched' => $searched,
            'myRecentOrders' => $myRecentOrders,
        ]);
    }
}
