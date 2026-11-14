<?php

namespace App\Http\Controllers;

use App\Models\Category;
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
}
