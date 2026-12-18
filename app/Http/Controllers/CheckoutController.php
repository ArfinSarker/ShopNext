<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\PlatformSetting;
use App\Models\Product;
use App\Services\CartService;
use App\Services\CommissionService;
use App\Services\SSLCommerzService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    protected SSLCommerzService $sslcommerz;
    protected CommissionService $commissionService;

    public function __construct(SSLCommerzService $sslcommerz, CommissionService $commissionService)
    {
        $this->sslcommerz = $sslcommerz;
        $this->commissionService = $commissionService;
    }

    /**
     * Show Checkout View (Section 4.10)
     */
    public function index(Request $request)
    {
        $isBuyNow = $request->query('buy_now') == 1 && session()->has('buy_now_item');
        $items = collect();

        if (Auth::check() && $request->hasSession()) {
            CartService::migrateGuestCart(Auth::user(), $request->session()->getId());
        }

        if ($isBuyNow) {
            $buyNowData = session('buy_now_item');
            $product = Product::with('seller')->find($buyNowData['product_id']);
            if (!$product || !$product->isAvailable()) {
                session()->forget('buy_now_item');
                return redirect()->route('home')->with('error', 'Product is no longer available.');
            }

            $items->push((object) [
                'product' => $product,
                'quantity' => $buyNowData['quantity'],
                'size' => $buyNowData['size'],
                'subtotal' => $buyNowData['quantity'] * (float) $product->price,
            ]);
        } else {
            $cartItems = CartItem::with(['product.seller'])
                ->where('user_id', Auth::id())
                ->get();

            if ($cartItems->isEmpty()) {
                return redirect()->route('cart.index')->with('error', 'Your cart is empty. Add products to proceed with checkout.');
            }

            foreach ($cartItems as $ci) {
                if (!$ci->product || !$ci->product->isAvailable()) {
                    return redirect()->route('cart.index')->with('error', "One or more items in your cart is out of stock. Please update your cart.");
                }
                $items->push((object) [
                    'product' => $ci->product,
                    'quantity' => $ci->quantity,
                    'size' => $ci->size,
                    'subtotal' => $ci->quantity * (float) $ci->product->price,
                ]);
            }
        }

        $subtotal = $items->sum('subtotal');
        $user = Auth::user();
        $deliveryFeeInside = PlatformSetting::getDeliveryFeeInside();
        $deliveryFeeOutside = PlatformSetting::getDeliveryFeeOutside();

        $defaultCity = ($user && $user->city && strcasecmp(trim($user->city), 'Dhaka') !== 0)
            ? 'Outside Dhaka'
            : 'Dhaka';
        $selectedCity = session('delivery_zone', $defaultCity);
        if (!in_array($selectedCity, ['Dhaka', 'Outside Dhaka'], true)) {
            $selectedCity = $defaultCity;
        }

        $deliveryCharge = PlatformSetting::getDeliveryChargeForZone($selectedCity);
        $total = $subtotal + $deliveryCharge;

        return view('checkout.index', compact(
            'items',
            'subtotal',
            'deliveryCharge',
            'deliveryFeeInside',
            'deliveryFeeOutside',
            'selectedCity',
            'total',
            'user',
            'isBuyNow'
        ));
    }

    /**
     * Process and Place Order (Section 4.10, 4.11, 4.12)
     */
    public function process(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:20',
            'shipping_address' => 'required|string|max:500',
            'shipping_city' => 'required|in:Dhaka,Outside Dhaka',
            'shipping_postal_code' => 'nullable|string|max:20',
            'order_notes' => 'nullable|string|max:1000',
            'payment_method' => 'required|in:cod,sslcommerz',
            'is_buy_now' => 'nullable|boolean',
        ]);

        $isBuyNow = $request->boolean('is_buy_now') && session()->has('buy_now_item');
        $itemsList = [];

        if (Auth::check() && $request->hasSession()) {
            CartService::migrateGuestCart(Auth::user(), $request->session()->getId());
        }

        session(['delivery_zone' => $request->shipping_city]);
        $deliveryCharge = PlatformSetting::getDeliveryChargeForZone($request->shipping_city);

        return DB::transaction(function () use ($request, $deliveryCharge, $isBuyNow) {
            $itemsList = [];

            if ($isBuyNow) {
                $buyNowData = session('buy_now_item');
                $product = Product::where('id', $buyNowData['product_id'])->lockForUpdate()->firstOrFail();
                if ($product->stock < $buyNowData['quantity'] || $product->status !== 'active') {
                    return back()->with('error', "Only {$product->stock} items available in stock.");
                }
                $itemsList[] = [
                    'product' => $product,
                    'quantity' => $buyNowData['quantity'],
                    'size' => $buyNowData['size'],
                    'price' => (float) $product->price,
                    'cost_price' => (float) $product->cost_price,
                    'subtotal' => $buyNowData['quantity'] * (float) $product->price,
                ];
            } else {
                $cartItems = CartItem::where('user_id', Auth::id())->get();
                if ($cartItems->isEmpty()) {
                    return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
                }

                $lockedProducts = Product::whereKey($cartItems->pluck('product_id')->unique()->all())
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                foreach ($cartItems as $ci) {
                    $product = $lockedProducts->get($ci->product_id);
                    if (!$product || $product->stock < $ci->quantity || $product->status !== 'active') {
                        $available = $product ? $product->stock : 0;
                        $name = $product ? $product->name : 'Selected item';
                        return back()->with('error', "Product '{$name}' only has {$available} items in stock.");
                    }
                    $itemsList[] = [
                        'product' => $product,
                        'quantity' => $ci->quantity,
                        'size' => $ci->size,
                        'price' => (float) $product->price,
                        'cost_price' => (float) $product->cost_price,
                        'subtotal' => $ci->quantity * (float) $product->price,
                    ];
                }
            }

            $subtotal = array_sum(array_column($itemsList, 'subtotal'));
            $totalAmount = $subtotal + $deliveryCharge;

            // Create Order
            $order = Order::create([
                'customer_id' => Auth::id(),
                'customer_name' => $request->customer_name,
                'customer_email' => $request->customer_email,
                'customer_phone' => $request->customer_phone,
                'shipping_address' => $request->shipping_address,
                'shipping_city' => $request->shipping_city,
                'shipping_postal_code' => $request->shipping_postal_code,
                'order_notes' => $request->order_notes,
                'subtotal' => $subtotal,
                'discount_amount' => 0.00,
                'delivery_charge' => $deliveryCharge,
                'total_amount' => $totalAmount,
                'advance_paid' => 0.00,
                'due_amount' => $totalAmount,
                'payment_method' => $request->payment_method,
                'payment_status' => 'pending',
                'order_status' => 'pending',
            ]);

            // Create Order Items
            foreach ($itemsList as $item) {
                $product = $item['product'];
                $seller = $product->seller;
                $commRate = $seller ? (float) $seller->commission_rate : 5.00;
                $commFee = round(($item['subtotal'] * ($commRate / 100)), 2);
                $sellerEarning = round($item['subtotal'] - $commFee, 2);

                OrderItem::create([
                    'order_id' => $order->id,
                    'seller_id' => $product->seller_id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_sku' => $product->sku,
                    'product_image' => $product->image_url,
                    'unit_price' => $item['price'],
                    'cost_price' => $item['cost_price'],
                    'quantity' => $item['quantity'],
                    'selected_size' => $item['size'],
                    'subtotal' => $item['subtotal'],
                    'commission_rate' => $commRate,
                    'commission_fee' => $commFee,
                    'seller_earning' => $sellerEarning,
                ]);
            }

            // Clear Cart or Buy Now Session
            if ($isBuyNow) {
                session()->forget('buy_now_item');
            } else {
                CartItem::where('user_id', Auth::id())->delete();
            }

            // Generate Commission Ledger
            $this->commissionService->generateCommissionsForOrder($order);

            // Payment routing
            if ($request->payment_method === 'cod') {
                // Section 4.10: COD requires delivery charge to be paid in advance via SSLCommerz
                $paymentSession = $this->sslcommerz->initiatePayment($order, $deliveryCharge, 'advance_delivery_charge');
                return redirect($paymentSession['redirect_url']);
            } else {
                // Full online payment (bKash / Nagad / Card)
                $paymentSession = $this->sslcommerz->initiatePayment($order, $totalAmount, 'full_payment');
                return redirect($paymentSession['redirect_url']);
            }
        });
    }

    /**
     * SSLCommerz Payment Gateway Simulator (For local testing of bKash, Nagad & Card)
     */
    public function simulator(Request $request)
    {
        $tranId = $request->query('tran_id');
        $payment = Payment::with('order')->where('transaction_id', $tranId)->firstOrFail();

        if ((int) $payment->user_id !== (int) Auth::id() && !Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized payment access.');
        }

        return view('payment.simulator', compact('payment'));
    }

    /**
     * SSLCommerz Callback: Success
     */
    public function paymentSuccess(Request $request)
    {
        $tranId = $request->input('tran_id');
        $valId = $request->input('val_id');
        $cardType = $request->input('card_type', 'bKash');
        $bankTranId = $request->input('bank_tran_id');

        $payment = Payment::where('transaction_id', $tranId)->first();
        if (!$payment) {
            return redirect()->route('home')->with('error', 'Payment verification failed.');
        }

        if (Auth::check() && (int) $payment->user_id !== (int) Auth::id() && !Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized payment callback.');
        }

        if ($payment->status === 'successful' && $payment->order) {
            return redirect()->route('customer.orders.show', $payment->order->id)->with('info', 'This payment has already been verified.');
        }

        $order = $this->sslcommerz->handleSuccess($tranId, $valId, $cardType, $bankTranId);

        if (!$order) {
            return redirect()->route('home')->with('error', 'Payment verification failed.');
        }

        return redirect()->route('customer.orders.show', $order->id)->with('success', 'Payment verified successfully! Your order has been confirmed.');
    }

    /**
     * SSLCommerz Callback: Fail
     */
    public function paymentFail(Request $request)
    {
        $tranId = $request->input('tran_id');
        $order = $this->sslcommerz->handleFailure($tranId, 'Payment failed via SSLCommerz.');

        return redirect()->route('customer.orders')->with('error', 'Payment could not be completed. Your order has been cancelled.');
    }

    /**
     * SSLCommerz Callback: Cancel
     */
    public function paymentCancel(Request $request)
    {
        $tranId = $request->input('tran_id');
        $order = $this->sslcommerz->handleFailure($tranId, 'Customer cancelled transaction.');

        return redirect()->route('customer.orders')->with('info', 'Payment was cancelled.');
    }
}
