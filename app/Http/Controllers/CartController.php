<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\PlatformSetting;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Display Shopping Cart (Section 4.8)
     */
    public function index(Request $request)
    {
        $cartItems = $this->getCartItems($request);

        $subtotal = $cartItems->sum(function ($item) {
            return $item->quantity * ($item->product ? (float) $item->product->price : 0);
        });

        $deliveryZone = $this->resolveDeliveryZone($request);
        $deliveryFeeInside = PlatformSetting::getDeliveryFeeInside();
        $deliveryFeeOutside = PlatformSetting::getDeliveryFeeOutside();
        $deliveryCharge = $cartItems->isNotEmpty()
            ? PlatformSetting::getDeliveryChargeForZone($deliveryZone)
            : 0.00;
        $total = $subtotal + $deliveryCharge;

        return view('cart.index', compact(
            'cartItems',
            'subtotal',
            'deliveryZone',
            'deliveryFeeInside',
            'deliveryFeeOutside',
            'deliveryCharge',
            'total'
        ));
    }

    /**
     * Add product to cart with size and quantity validation
     */
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'nullable|integer|min:1',
            'size' => 'nullable|string|max:50',
            'delivery_zone' => 'nullable|in:Dhaka,Outside Dhaka',
        ]);

        if ($request->filled('delivery_zone')) {
            session(['delivery_zone' => $request->delivery_zone]);
        }

        $product = Product::findOrFail($request->product_id);

        if (!$product->isAvailable()) {
            return back()->with('error', 'Sorry, this product is currently out of stock.');
        }

        $qtyToAdd = (int) ($request->quantity ?? 1);
        $size = $request->size ?? ($product->sizes_list[0] ?? null);

        // Fetch existing cart item
        $existing = $this->findCartItem($request, $product->id, $size);

        $currentQtyInCart = $existing ? $existing->quantity : 0;
        if (($currentQtyInCart + $qtyToAdd) > $product->stock) {
            return back()->with('error', "Only {$product->stock} units are available in stock.");
        }

        if ($existing) {
            $existing->quantity += $qtyToAdd;
            $existing->save();
        } else {
            CartItem::create([
                'user_id' => Auth::id(),
                'session_id' => Auth::check() ? null : $request->session()->getId(),
                'product_id' => $product->id,
                'quantity' => $qtyToAdd,
                'size' => $size,
            ]);
        }

        return redirect()->route('cart.index')->with('success', "{$product->name} added to cart!");
    }

    /**
     * Buy Now feature (Section 4.9)
     * Workflow: Product -> Buy Now -> Login/Register -> Checkout -> Delivery -> Payment -> Place Order
     */
    public function buyNow(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'nullable|integer|min:1',
            'size' => 'nullable|string|max:50',
            'delivery_zone' => 'nullable|in:Dhaka,Outside Dhaka',
        ]);

        if ($request->filled('delivery_zone')) {
            session(['delivery_zone' => $request->delivery_zone]);
        }

        $product = Product::findOrFail($request->product_id);

        if (!$product->isAvailable()) {
            return back()->with('error', 'Sorry, this product is currently out of stock.');
        }

        $qtyToAdd = (int) ($request->quantity ?? 1);
        $size = $request->size ?? ($product->sizes_list[0] ?? null);

        if ($qtyToAdd > $product->stock) {
            return back()->with('error', "Only {$product->stock} units are available in stock.");
        }

        // Store direct Buy Now payload into session
        session([
            'buy_now_item' => [
                'product_id' => $product->id,
                'quantity' => $qtyToAdd,
                'size' => $size,
            ]
        ]);

        return redirect()->route('checkout.index', ['buy_now' => 1]);
    }

    /**
     * Update quantity (Section 4.8 Item 3 & 4 + stock validation)
     */
    public function updateQuantity(Request $request, CartItem $cartItem)
    {
        $request->validate([
            'action' => 'required|in:increase,decrease',
        ]);

        // Security check: enforce ownership for both authenticated users and guest sessions
        if (Auth::check()) {
            if ((int) $cartItem->user_id !== (int) Auth::id()) {
                abort(403);
            }
        } else {
            if ($cartItem->user_id !== null || $cartItem->session_id !== $request->session()->getId()) {
                abort(403);
            }
        }

        $product = $cartItem->product;
        if (!$product) {
            $cartItem->delete();
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'removed' => true, 'message' => 'Product no longer exists.'], 404);
            }
            return back()->with('error', 'Product no longer exists.');
        }

        $removed = false;
        if ($request->action === 'increase') {
            if ($cartItem->quantity + 1 > $product->stock) {
                $msg = "Cannot add more. Only {$product->stock} items available in stock.";
                if ($request->expectsJson()) {
                    return response()->json(['success' => false, 'message' => $msg], 422);
                }
                return back()->with('error', $msg);
            }
            $cartItem->increment('quantity');
        } elseif ($request->action === 'decrease') {
            if ($cartItem->quantity > 1) {
                $cartItem->decrement('quantity');
            } else {
                $cartItem->delete();
                $removed = true;
            }
        }

        if ($request->expectsJson()) {
            $cartItems = $this->getCartItems($request);
            $subtotal = $cartItems->sum(fn ($item) => $item->quantity * ($item->product ? (float) $item->product->price : 0));
            $deliveryZone = $this->resolveDeliveryZone($request);
            $deliveryCharge = $cartItems->isNotEmpty()
                ? PlatformSetting::getDeliveryChargeForZone($deliveryZone)
                : 0.00;
            $total = $subtotal + $deliveryCharge;
            $cartCount = (int) $cartItems->sum('quantity');

            return response()->json([
                'success' => true,
                'removed' => $removed,
                'quantity' => $removed ? 0 : (int) $cartItem->fresh()->quantity,
                'stock' => (int) $product->stock,
                'item_subtotal' => $removed ? '0.00' : number_format($cartItem->fresh()->quantity * (float) $product->price, 2),
                'subtotal' => number_format($subtotal, 2),
                'delivery_zone' => $deliveryZone,
                'delivery_charge' => number_format($deliveryCharge, 2),
                'total' => number_format($total, 2),
                'cart_count' => $cartCount,
            ]);
        }

        if ($removed) {
            return back()->with('success', 'Item removed from cart.');
        }

        return back()->with('success', 'Cart updated successfully.');
    }

    /**
     * Remove product from cart
     */
    public function remove(Request $request, CartItem $cartItem)
    {
        if (Auth::check()) {
            if ((int) $cartItem->user_id !== (int) Auth::id()) {
                abort(403);
            }
        } else {
            if ($cartItem->user_id !== null || $cartItem->session_id !== $request->session()->getId()) {
                abort(403);
            }
        }

        $cartItem->delete();
        return back()->with('success', 'Item removed from cart.');
    }

    /**
     * Helper to get cart items for current user or session
     */
    protected function getCartItems(Request $request)
    {
        if (Auth::check()) {
            if ($request->hasSession()) {
                CartService::migrateGuestCart(Auth::user(), $request->session()->getId());
            }

            return CartItem::with(['product.seller'])
                ->where('user_id', Auth::id())
                ->get();
        }

        return CartItem::with(['product.seller'])
            ->where('session_id', $request->session()->getId())
            ->whereNull('user_id')
            ->get();
    }

    protected function findCartItem(Request $request, int $productId, ?string $size)
    {
        $query = CartItem::where('product_id', $productId)->where('size', $size);

        if (Auth::check()) {
            return $query->where('user_id', Auth::id())->first();
        }

        return $query->where('session_id', $request->session()->getId())->whereNull('user_id')->first();
    }

    /**
     * Update selected delivery zone (Inside Dhaka / Outside Dhaka) in session
     */
    public function updateDeliveryZone(Request $request)
    {
        $request->validate([
            'delivery_zone' => 'required|in:Dhaka,Outside Dhaka',
        ]);

        $zone = $request->input('delivery_zone');
        session(['delivery_zone' => $zone]);

        $cartItems = $this->getCartItems($request);
        $subtotal = $cartItems->sum(fn ($item) => $item->quantity * ($item->product ? (float) $item->product->price : 0));
        $deliveryCharge = $cartItems->isNotEmpty()
            ? PlatformSetting::getDeliveryChargeForZone($zone)
            : 0.00;
        $total = $subtotal + $deliveryCharge;

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'delivery_zone' => $zone,
                'delivery_charge' => number_format($deliveryCharge, 2),
                'subtotal' => number_format($subtotal, 2),
                'total' => number_format($total, 2),
            ]);
        }

        return back()->with('success', 'Delivery zone updated.');
    }

    /**
     * Resolve active delivery zone from session or authenticated user's city
     */
    protected function resolveDeliveryZone(Request $request): string
    {
        $sessionZone = session('delivery_zone');
        if (in_array($sessionZone, ['Dhaka', 'Outside Dhaka'], true)) {
            return $sessionZone;
        }

        if (Auth::check() && Auth::user()->city && strcasecmp(trim(Auth::user()->city), 'Dhaka') !== 0) {
            return 'Outside Dhaka';
        }

        return 'Dhaka';
    }
}
