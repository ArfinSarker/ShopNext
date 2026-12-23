<?php

namespace App\Http\Controllers;

use App\Models\AdminAuditLog;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\PlatformSetting;
use App\Models\Product;
use App\Models\Review;
use App\Models\SellerAuditLog;
use App\Models\SellerCommission;
use App\Models\StoreChangeRequest;
use App\Models\User;
use App\Services\CommissionService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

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
        $todayStart = $now->copy()->startOfDay();
        $todayEnd = $now->copy()->endOfDay();
        $monthStart = $now->copy()->startOfMonth();
        $monthEnd = $now->copy()->endOfMonth();

        // 1 & 2: Consolidated Sellers and Customers counts (1 query instead of 3)
        $userStats = User::selectRaw("
            SUM(CASE WHEN role = 'seller' THEN 1 ELSE 0 END) as total_sellers,
            SUM(CASE WHEN role = 'seller' AND is_approved = 0 THEN 1 ELSE 0 END) as pending_sellers,
            SUM(CASE WHEN role = 'customer' THEN 1 ELSE 0 END) as total_customers
        ")->first();
        $totalSellers = (int) ($userStats->total_sellers ?? 0);
        $pendingSellersCount = (int) ($userStats->pending_sellers ?? 0);
        $totalCustomers = (int) ($userStats->total_customers ?? 0);

        // 3 & 4: Products and Orders stats (consolidated)
        $totalProducts = Product::count();

        $orderStats = Order::selectRaw("
            COUNT(*) as total_orders,
            SUM(CASE WHEN order_status = 'pending' THEN 1 ELSE 0 END) as pending_orders,
            COALESCE(SUM(CASE WHEN order_status != 'cancelled' AND created_at BETWEEN ? AND ? THEN total_amount ELSE 0 END), 0) as daily_sales,
            COALESCE(SUM(CASE WHEN order_status != 'cancelled' AND created_at BETWEEN ? AND ? THEN total_amount ELSE 0 END), 0) as monthly_sales,
            COALESCE(SUM(CASE WHEN order_status != 'cancelled' THEN total_amount ELSE 0 END), 0) as total_platform_sales
        ", [$todayStart, $todayEnd, $monthStart, $monthEnd])->first();

        $totalOrders = (int) ($orderStats->total_orders ?? 0);
        $pendingOrders = (int) ($orderStats->pending_orders ?? 0);
        $dailySales = (float) ($orderStats->daily_sales ?? 0);
        $monthlySales = (float) ($orderStats->monthly_sales ?? 0);
        $totalPlatformSales = (float) ($orderStats->total_platform_sales ?? 0);

        // 8: Pending Payments
        $pendingPayments = Payment::whereIn('status', ['initiated', 'pending'])->count();

        // 10, 11, 12: Seller Platform Fees (1 query instead of 3)
        $feeStats = SellerCommission::selectRaw("
            COALESCE(SUM(commission_amount), 0) as total_fees,
            COALESCE(SUM(CASE WHEN status = 'pending' THEN commission_amount ELSE 0 END), 0) as pending_fees,
            COALESCE(SUM(CASE WHEN status = 'settled' THEN commission_amount ELSE 0 END), 0) as settled_fees
        ")->first();
        $totalPlatformFees = (float) ($feeStats->total_fees ?? 0);
        $pendingSellerFees = (float) ($feeStats->pending_fees ?? 0);
        $completedSellerFees = (float) ($feeStats->settled_fees ?? 0);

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
        $seller->is_approved = true;
        $seller->status = 'active';
        $seller->save();

        AdminAuditLog::record(Auth::id(), 'seller.approve', User::class, $seller->id, [
            'store_name' => $seller->store_name,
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

        AdminAuditLog::record(Auth::id(), 'seller.status_update', User::class, $seller->id, [
            'status' => $seller->status,
            'commission_rate' => $seller->commission_rate,
        ]);

        return back()->with('success', "Seller status updated to {$seller->status}.");
    }

    /**
     * Enterprise Seller Governance: KYC Verification, Store Change Requests & Audit Trail
     */
    public function sellerGovernance()
    {
        if (!Auth::user()->isAdmin()) {
            abort(404);
        }

        $changeRequests = StoreChangeRequest::with(['seller:id,name,email,store_name,store_slug,kyc_status', 'reviewer:id,name'])
            ->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END")
            ->latest()
            ->paginate(15, ['*'], 'requests_page');

        $kycSubmissions = User::where('role', 'seller')
            ->whereIn('kyc_status', ['pending', 'verified', 'rejected'])
            ->orderByRaw("CASE WHEN kyc_status = 'pending' THEN 0 ELSE 1 END")
            ->latest('updated_at')
            ->paginate(15, ['*'], 'kyc_page');

        $sellerAuditLogs = SellerAuditLog::with(['seller:id,name,store_name', 'actor:id,name,role'])
            ->latest('created_at')
            ->take(20)
            ->get();

        return view('admin.sellers.governance', compact('changeRequests', 'kycSubmissions', 'sellerAuditLogs'));
    }

    public function reviewChangeRequest(Request $request, StoreChangeRequest $changeRequest)
    {
        if (!Auth::user()->isAdmin()) {
            abort(404);
        }

        $validated = $request->validate([
            'decision' => 'required|in:approved,rejected',
            'admin_notes' => 'nullable|string|max:500',
        ]);

        if ($changeRequest->status !== 'pending') {
            return back()->with('error', 'This change request has already been reviewed.');
        }

        return DB::transaction(function () use ($changeRequest, $validated) {
            $lockedReq = StoreChangeRequest::where('id', $changeRequest->id)->lockForUpdate()->firstOrFail();
            if ($lockedReq->status !== 'pending') {
                return back()->with('error', 'This change request has already been reviewed.');
            }

            $seller = User::where('id', $lockedReq->seller_id)->lockForUpdate()->firstOrFail();
            $payload = $lockedReq->payload ?? [];

            if ($validated['decision'] === 'approved') {
                if ($lockedReq->request_type === 'brand_identity' && !empty($payload['store_name'])) {
                    $newName = $payload['store_name'];
                    $baseSlug = Str::slug($newName);
                    $slug = $baseSlug;
                    $i = 1;
                    while (User::where('store_slug', $slug)->where('id', '!=', $seller->id)->exists()) {
                        $slug = "{$baseSlug}-{$i}";
                        $i++;
                    }
                    $seller->store_name = $newName;
                    $seller->store_slug = $slug;
                } elseif ($lockedReq->request_type === 'support_contact') {
                    if (array_key_exists('store_phone', $payload)) {
                        $seller->store_phone = $payload['store_phone'];
                    }
                    if (array_key_exists('store_email', $payload)) {
                        $seller->store_email = $payload['store_email'];
                    }
                } elseif ($lockedReq->request_type === 'kyc_reverification') {
                    $seller->kyc_status = 'unverified';
                    $seller->kyc_verified_at = null;
                }
                $seller->save();
            }

            $lockedReq->status = $validated['decision'];
            $lockedReq->reviewed_by = Auth::id();
            $lockedReq->reviewed_at = now();
            $lockedReq->admin_notes = $validated['admin_notes'] ?? null;
            $lockedReq->save();

            AdminAuditLog::record(Auth::id(), 'seller.change_request_' . $validated['decision'], StoreChangeRequest::class, $lockedReq->id, [
                'seller_id' => $seller->id,
                'request_type' => $lockedReq->request_type,
            ]);

            SellerAuditLog::record($seller->id, Auth::id(), 'admin.change_request_' . $validated['decision'], [
                'request_id' => $lockedReq->id,
                'type' => $lockedReq->request_type,
                'notes' => $lockedReq->admin_notes,
            ]);

            return back()->with('success', 'Change request marked as ' . strtoupper($validated['decision']) . '.');
        });
    }

    public function reviewKyc(Request $request, User $seller)
    {
        if (!Auth::user()->isAdmin()) {
            abort(404);
        }

        $validated = $request->validate([
            'decision' => 'required|in:verified,rejected',
            'verification_badge' => 'nullable|in:standard,verified,flagship',
            'kyc_rejection_reason' => 'nullable|string|max:500',
        ]);

        if (!$seller->isSeller()) {
            return back()->with('error', 'Target user is not a seller.');
        }

        return DB::transaction(function () use ($seller, $validated) {
            $lockedSeller = User::where('id', $seller->id)->lockForUpdate()->firstOrFail();

            if ($validated['decision'] === 'verified') {
                $lockedSeller->kyc_status = 'verified';
                $lockedSeller->kyc_verified_at = now();
                $lockedSeller->kyc_rejection_reason = null;
                $lockedSeller->verification_badge = $validated['verification_badge'] ?? 'verified';
                if (!empty($lockedSeller->owner_legal_name)) {
                    $lockedSeller->payout_account_holder = $lockedSeller->owner_legal_name;
                }
            } else {
                $lockedSeller->kyc_status = 'rejected';
                $lockedSeller->kyc_verified_at = null;
                $lockedSeller->kyc_rejection_reason = $validated['kyc_rejection_reason'] ?: 'Submitted KYC documents did not pass verification.';
            }

            $lockedSeller->save();

            AdminAuditLog::record(Auth::id(), 'seller.kyc_' . $validated['decision'], User::class, $lockedSeller->id, [
                'badge' => $lockedSeller->verification_badge,
            ]);

            SellerAuditLog::record($lockedSeller->id, Auth::id(), 'admin.kyc_' . $validated['decision'], [
                'badge' => $lockedSeller->verification_badge,
                'reason' => $lockedSeller->kyc_rejection_reason,
            ]);

            return back()->with('success', "Seller KYC status updated to {$lockedSeller->kyc_status}.");
        });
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

        AdminAuditLog::record(Auth::id(), 'user.status_toggle', User::class, $user->id, [
            'status' => $user->status,
        ]);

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

        AdminAuditLog::record(Auth::id(), 'order.status_update', Order::class, $order->id, [
            'from' => $previousStatus,
            'to' => $order->order_status,
            'payment_status' => $order->payment_status,
        ]);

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
        $updated = SellerCommission::where('id', $commission->id)
            ->where('status', 'pending')
            ->update([
                'status' => 'settled',
                'settled_at' => now(),
            ]);

        if ($updated) {
            AdminAuditLog::record(Auth::id(), 'commission.settle', SellerCommission::class, $commission->id, [
                'seller_id' => $commission->seller_id,
                'amount' => $commission->commission_amount,
            ]);
        }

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

        AdminAuditLog::record(Auth::id(), 'review.toggle_approval', Review::class, $review->id, [
            'is_approved' => $review->is_approved,
        ]);

        return back()->with('success', 'Review moderation status updated.');
    }

    public function deleteReview(Review $review)
    {
        $reviewId = $review->id;
        $review->delete();

        AdminAuditLog::record(Auth::id(), 'review.delete', Review::class, $reviewId);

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
        $allowedKeys = PlatformSetting::pluck('key')->all();
        $updates = [];
        foreach ($inputs as $key => $value) {
            if (!in_array((string) $key, $allowedKeys, true)) {
                continue;
            }
            $updates[(string) $key] = is_scalar($value) ? mb_substr(strip_tags((string) $value), 0, 1000) : '';
        }
        PlatformSetting::updateKeyed($updates);

        AdminAuditLog::record(Auth::id(), 'settings.update', PlatformSetting::class, null, [
            'keys' => array_values(array_intersect(array_keys($inputs), $allowedKeys)),
        ]);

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
