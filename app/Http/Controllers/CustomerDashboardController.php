<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class CustomerDashboardController extends Controller
{
    /**
     * Customer Centralized Dashboard (Section 4.14)
     */
    public function dashboard()
    {
        $user = Auth::user();

        $counts = [
            'all' => Order::where('customer_id', $user->id)->count(),
            'pending' => Order::where('customer_id', $user->id)->where('order_status', 'pending')->count(),
            'confirmed' => Order::where('customer_id', $user->id)->where('order_status', 'confirmed')->count(),
            'delivered' => Order::where('customer_id', $user->id)->where('order_status', 'delivered')->count(),
            'cancelled' => Order::where('customer_id', $user->id)->where('order_status', 'cancelled')->count(),
            'cart' => CartItem::where('user_id', $user->id)->sum('quantity'),
            'reviews' => Review::where('user_id', $user->id)->count(),
        ];

        $totalSpent = Order::where('customer_id', $user->id)
            ->whereIn('payment_status', ['paid', 'advance_paid'])
            ->where('order_status', '!=', 'cancelled')
            ->sum('total_amount');

        $recentOrders = Order::with('items.product')
            ->where('customer_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        return view('customer.dashboard', compact('user', 'counts', 'totalSpent', 'recentOrders'));
    }

    /**
     * Customer Orders Listing with Status Filter Tabs (Section 4.14 & 4.15)
     */
    public function orders(Request $request)
    {
        $status = $request->query('status');
        $query = Order::with(['items.product', 'payments'])
            ->where('customer_id', Auth::id())
            ->latest();

        if ($status && in_array($status, ['pending', 'confirmed', 'delivered', 'cancelled'])) {
            $query->where('order_status', $status);
        }

        $orders = $query->paginate(10)->withQueryString();

        $counts = [
            'all' => Order::where('customer_id', Auth::id())->count(),
            'pending' => Order::where('customer_id', Auth::id())->where('order_status', 'pending')->count(),
            'confirmed' => Order::where('customer_id', Auth::id())->where('order_status', 'confirmed')->count(),
            'delivered' => Order::where('customer_id', Auth::id())->where('order_status', 'delivered')->count(),
            'cancelled' => Order::where('customer_id', Auth::id())->where('order_status', 'cancelled')->count(),
            'cart' => CartItem::where('user_id', Auth::id())->sum('quantity'),
            'reviews' => Review::where('user_id', Auth::id())->count(),
        ];

        return view('customer.orders.index', compact('orders', 'counts', 'status'));
    }

    /**
     * Order Tracking and History Detail (Section 4.15)
     */
    public function showOrder(Order $order)
    {
        if ($order->customer_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403);
        }

        $order->load(['items.product', 'payments', 'reviews']);

        $counts = [
            'all' => Order::where('customer_id', Auth::id())->count(),
            'cart' => CartItem::where('user_id', Auth::id())->sum('quantity'),
            'reviews' => Review::where('user_id', Auth::id())->count(),
        ];

        return view('customer.orders.show', compact('order', 'counts'));
    }

    /**
     * Cancel Order & Product Refund (Section 4.14 Item 9)
     * "Get a product refund if the order is cancelled, excluding the delivery charge."
     */
    public function cancelOrder(Request $request, Order $order)
    {
        if ($order->customer_id !== Auth::id()) {
            abort(403);
        }

        $reason = mb_substr(strip_tags((string) $request->input('reason', 'Cancelled by customer')), 0, 500);

        return DB::transaction(function () use ($order, $reason) {
            $lockedOrder = Order::where('id', $order->id)->lockForUpdate()->firstOrFail();

            if (!$lockedOrder->canBeCancelled()) {
                return back()->with('error', 'This order cannot be cancelled as it is already being processed or shipped.');
            }

            $refundAmount = 0.00;
            if ($lockedOrder->payment_status === 'paid') {
                $refundAmount = max(0, (float) $lockedOrder->subtotal - (float) $lockedOrder->discount_amount);
            } elseif ($lockedOrder->payment_status === 'advance_paid') {
                $refundAmount = 0.00;
            }

            $lockedOrder->order_status = 'cancelled';
            $lockedOrder->cancellation_reason = $reason;
            $lockedOrder->cancelled_at = now();
            $lockedOrder->refund_amount = $refundAmount;
            $lockedOrder->refund_status = ($refundAmount > 0) ? 'requested' : 'none';
            $lockedOrder->save();

            $lockedOrder->restoreStock();

            $msg = 'Order #' . $lockedOrder->order_number . ' has been cancelled successfully.';
            if ($refundAmount > 0) {
                $msg .= " A product refund of ৳" . number_format($refundAmount, 2) . " has been queued. Note: Delivery fee of ৳" . number_format($lockedOrder->delivery_charge, 2) . " was excluded per platform policy.";
            }

            return back()->with('success', $msg);
        });
    }

    /**
     * Customer Profile Management (Section 4.1 & 4.14)
     */
    public function profile()
    {
        $user = Auth::user();

        // Separate Role Profile: redirect seller or admin to their dedicated profile hub
        if ($user->isAdmin()) {
            return redirect()->route('admin.profile');
        } elseif ($user->isSeller()) {
            return redirect()->route('seller.profile');
        }

        $counts = [
            'all' => Order::where('customer_id', $user->id)->count(),
            'cart' => CartItem::where('user_id', $user->id)->sum('quantity'),
            'reviews' => Review::where('user_id', $user->id)->count(),
        ];
        return view('customer.profile', compact('user', 'counts'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
        ]);

        $user->update($request->only('name', 'phone', 'address', 'city'));

        return back()->with('success', 'Your profile details have been saved successfully.')->with('profile_success', 'Your profile details have been saved successfully.');
    }

    /**
     * Update Account Password (Security)
     */
    public function updatePassword(Request $request)
    {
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

        $user = Auth::user();
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('password_success', 'Your password has been changed successfully!');
    }

    /**
     * Customer Reviews History (Section 4.14 Item 8 & Section 4.16)
     */
    public function reviews()
    {
        $user = Auth::user();
        $reviews = Review::with(['product.categoryModel', 'order'])
            ->where('user_id', $user->id)
            ->latest()
            ->paginate(10);

        $counts = [
            'all' => Order::where('customer_id', $user->id)->count(),
            'cart' => CartItem::where('user_id', $user->id)->sum('quantity'),
            'reviews' => Review::where('user_id', $user->id)->count(),
        ];

        $avgRating = Review::where('user_id', $user->id)->avg('rating') ?: 0;

        return view('customer.reviews', compact('reviews', 'counts', 'avgRating'));
    }

    /**
     * Delete Customer's Own Review
     */
    public function deleteReview(Review $review)
    {
        if ($review->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        if (!empty($review->images) && is_array($review->images)) {
            foreach ($review->images as $imgPath) {
                if ($imgPath && !str_starts_with($imgPath, 'http')) {
                    Storage::disk('public')->delete($imgPath);
                }
            }
        }

        $review->delete();

        return back()->with('success', 'Your review has been deleted successfully.');
    }

    /**
     * Submit Product Review & Rating (Section 4.16)
     */
    public function submitReview(Request $request)
    {
        $request->validate([
            'review_id' => 'nullable|integer|exists:reviews,id',
            'product_id' => 'required|exists:products,id',
            'order_id' => 'required|exists:orders,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|min:5|max:1000',
            'images' => 'nullable|array|max:4',
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:3072',
            'remove_images' => 'nullable|array',
            'remove_images.*' => 'string',
        ]);

        $order = Order::where('id', $request->order_id)
            ->where('customer_id', Auth::id())
            ->where('order_status', 'delivered')
            ->firstOrFail();

        $hasProduct = $order->items()->where('product_id', $request->product_id)->exists();
        if (!$hasProduct) {
            return back()->with('error', 'You can only review products that were delivered in this order.');
        }

        $uploadedPaths = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $uploadedPaths[] = $file->store('reviews', 'public');
            }
        }

        if ($request->filled('review_id')) {
            $review = Review::where('id', $request->review_id)
                ->where('user_id', Auth::id())
                ->where('order_id', $order->id)
                ->where('product_id', $request->product_id)
                ->firstOrFail();

            $existingImages = is_array($review->images) ? $review->images : [];
            $toRemove = $request->input('remove_images', []);
            if (!empty($toRemove)) {
                foreach ($toRemove as $rmPath) {
                    if (in_array($rmPath, $existingImages, true) && !str_starts_with($rmPath, 'http')) {
                        Storage::disk('public')->delete($rmPath);
                    }
                }
                $existingImages = array_values(array_diff($existingImages, $toRemove));
            }

            $mergedImages = array_slice(array_merge($existingImages, $uploadedPaths), 0, 4);

            $review->update([
                'rating' => $request->rating,
                'comment' => $request->comment,
                'images' => !empty($mergedImages) ? $mergedImages : null,
                'is_approved' => true,
            ]);

            return back()->with('success', 'Your review has been updated successfully.');
        }

        Review::create([
            'product_id' => $request->product_id,
            'user_id' => Auth::id(),
            'order_id' => $order->id,
            'rating' => $request->rating,
            'comment' => $request->comment,
            'images' => !empty($uploadedPaths) ? array_slice($uploadedPaths, 0, 4) : null,
            'is_approved' => true,
        ]);

        return back()->with('success', 'Thank you! Your rating and review have been submitted successfully.');
    }
}
