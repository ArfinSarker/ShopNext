<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\SellerAuditLog;
use App\Models\SellerCommission;
use App\Models\StoreChangeRequest;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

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

        $pendingRequests = StoreChangeRequest::where('seller_id', $seller->id)
            ->latest()
            ->take(5)
            ->get();

        $auditLogs = SellerAuditLog::with('actor:id,name,role')
            ->where('seller_id', $seller->id)
            ->latest('created_at')
            ->take(10)
            ->get();

        $activeSessions = [];
        try {
            $activeSessions = DB::table('sessions')
                ->where('user_id', $seller->id)
                ->orderByDesc('last_activity')
                ->get(['id', 'ip_address', 'user_agent', 'last_activity']);
        } catch (\Throwable $e) {
            $activeSessions = collect();
        }

        $completeness = $seller->profile_completeness;

        return view('seller.profile', compact(
            'seller',
            'totalProducts',
            'totalOrders',
            'totalEarnings',
            'commissionRate',
            'pendingRequests',
            'auditLogs',
            'activeSessions',
            'completeness'
        ));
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
            'store_description' => 'nullable|string|max:1000',
            'store_address' => 'nullable|string|max:500',
        ]);

        $seller->update([
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'store_description' => $validated['store_description'] ?? $seller->store_description,
            'store_address' => $validated['store_address'] ?? $seller->store_address,
        ]);

        SellerAuditLog::record($seller->id, Auth::id(), 'profile.basic_update', [
            'fields' => array_keys($validated),
        ]);

        return back()->with('success', 'Basic contact details updated. Use Change Request for Store Name or Support Hotline changes.');
    }

    /**
     * 1. Editable Store & Brand Profile (Logo, Banner, Tagline, Bio, Socials, Hours, Vacation Mode, Policies)
     */
    public function updateBranding(Request $request)
    {
        $seller = Auth::user();
        if (!$seller->isSeller() && !$seller->isAdmin()) {
            abort(403, 'Unauthorized.');
        }

        $validated = $request->validate([
            'store_tagline' => 'nullable|string|max:255',
            'store_description' => 'nullable|string|max:2000',
            'operating_hours' => 'nullable|string|max:120',
            'is_vacation_mode' => 'nullable|boolean',
            'store_policies' => 'nullable|string|max:2000',
            'social_facebook' => 'nullable|url|max:255',
            'social_instagram' => 'nullable|url|max:255',
            'social_youtube' => 'nullable|url|max:255',
            'social_website' => 'nullable|url|max:255',
            'store_logo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'store_banner' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
        ]);

        $changed = [];

        if ($request->hasFile('store_logo')) {
            if ($seller->store_logo && !str_starts_with($seller->store_logo, 'http')) {
                Storage::disk('public')->delete($seller->store_logo);
            }
            $seller->store_logo = $request->file('store_logo')->store('stores/logos', 'public');
            $changed[] = 'store_logo';
        }

        if ($request->hasFile('store_banner')) {
            if ($seller->store_banner && !str_starts_with($seller->store_banner, 'http')) {
                Storage::disk('public')->delete($seller->store_banner);
            }
            $seller->store_banner = $request->file('store_banner')->store('stores/banners', 'public');
            $changed[] = 'store_banner';
        }

        $seller->store_tagline = $validated['store_tagline'] ?? null;
        $seller->store_description = $validated['store_description'] ?? null;
        $seller->operating_hours = $validated['operating_hours'] ?? null;
        $seller->is_vacation_mode = $request->boolean('is_vacation_mode');
        $seller->store_policies = $validated['store_policies'] ?? null;
        $seller->social_links = array_filter([
            'facebook' => $validated['social_facebook'] ?? null,
            'instagram' => $validated['social_instagram'] ?? null,
            'youtube' => $validated['social_youtube'] ?? null,
            'website' => $validated['social_website'] ?? null,
        ]);
        $seller->save();

        SellerAuditLog::record($seller->id, Auth::id(), 'store.branding_update', [
            'updated_media' => $changed,
            'vacation_mode' => $seller->is_vacation_mode,
        ]);

        return back()->with('success', 'Store branding, social links, and policies updated successfully.');
    }

    /**
     * 2. Restricted / Approval-Required Changes (Brand Name, Support Hotline/Email, Re-KYC)
     */
    public function submitChangeRequest(Request $request)
    {
        $seller = Auth::user();
        if (!$seller->isSeller() && !$seller->isAdmin()) {
            abort(403, 'Unauthorized.');
        }

        $validated = $request->validate([
            'request_type' => 'required|in:brand_identity,support_contact,kyc_reverification',
            'store_name' => 'nullable|string|max:255',
            'store_phone' => 'nullable|string|max:20',
            'store_email' => 'nullable|email|max:255',
            'reason' => 'required|string|min:5|max:500',
        ]);

        $hasPending = StoreChangeRequest::where('seller_id', $seller->id)
            ->where('request_type', $validated['request_type'])
            ->where('status', 'pending')
            ->exists();

        if ($hasPending) {
            return back()->with('error', 'You already have a pending change request of this type awaiting admin review.');
        }

        $payload = [];
        $previous = [];

        if ($validated['request_type'] === 'brand_identity') {
            if (empty($validated['store_name'])) {
                return back()->withErrors(['store_name' => 'New Store / Brand Name is required.']);
            }
            $payload = ['store_name' => $validated['store_name'], 'reason' => $validated['reason']];
            $previous = ['store_name' => $seller->store_name, 'store_slug' => $seller->store_slug];
        } elseif ($validated['request_type'] === 'support_contact') {
            $payload = [
                'store_phone' => $validated['store_phone'] ?: $seller->store_phone,
                'store_email' => $validated['store_email'] ?: $seller->store_email,
                'reason' => $validated['reason'],
            ];
            $previous = [
                'store_phone' => $seller->store_phone,
                'store_email' => $seller->store_email,
            ];
        } else {
            $payload = ['reason' => $validated['reason']];
            $previous = [
                'owner_legal_name' => $seller->owner_legal_name,
                'nid_or_passport' => $seller->nid_or_passport,
                'kyc_status' => $seller->kyc_status,
            ];
        }

        $changeReq = StoreChangeRequest::create([
            'seller_id' => $seller->id,
            'request_type' => $validated['request_type'],
            'payload' => $payload,
            'previous_values' => $previous,
            'status' => 'pending',
        ]);

        SellerAuditLog::record($seller->id, Auth::id(), 'store.change_request_submitted', [
            'request_id' => $changeReq->id,
            'type' => $validated['request_type'],
        ]);

        return back()->with('success', 'Your change request has been queued for Admin approval. Live store details remain protected until approved.');
    }

    /**
     * 3. Business, Owner & Legal KYC Submission (Locked once verified)
     */
    public function submitKyc(Request $request)
    {
        $seller = Auth::user();
        if (!$seller->isSeller() && !$seller->isAdmin()) {
            abort(403, 'Unauthorized.');
        }

        if ($seller->kyc_status === 'verified') {
            abort(403, 'Verified KYC records are locked. Submit a Re-KYC request for ownership or legal entity changes.');
        }

        $validated = $request->validate([
            'owner_legal_name' => 'required|string|max:255',
            'business_type' => 'required|in:individual,business',
            'nid_or_passport' => 'required|string|min:6|max:100',
            'trade_license' => 'nullable|string|max:100',
            'tin_bin_vat' => 'nullable|string|max:100',
        ]);

        $seller->owner_legal_name = $validated['owner_legal_name'];
        $seller->business_type = $validated['business_type'];
        $seller->nid_or_passport = $validated['nid_or_passport'];
        $seller->trade_license = $validated['trade_license'] ?? null;
        $seller->tin_bin_vat = $validated['tin_bin_vat'] ?? null;
        $seller->kyc_status = 'pending';
        $seller->kyc_rejection_reason = null;
        $seller->save();

        SellerAuditLog::record($seller->id, Auth::id(), 'kyc.submitted', [
            'business_type' => $seller->business_type,
        ]);

        return back()->with('success', 'KYC legal documents submitted for Admin verification.');
    }

    /**
     * 4. Warehouse, Return Address & Delivery Zone Configuration
     */
    public function updateFulfillment(Request $request)
    {
        $seller = Auth::user();
        if (!$seller->isSeller() && !$seller->isAdmin()) {
            abort(403, 'Unauthorized.');
        }

        $validated = $request->validate([
            'warehouse_address' => 'required|string|max:500',
            'return_address' => 'required|string|max:500',
            'delivery_fee_inside' => 'nullable|numeric|min:0|max:5000',
            'delivery_fee_outside' => 'nullable|numeric|min:0|max:5000',
            'free_shipping_threshold' => 'nullable|numeric|min:0|max:100000',
            'handling_time_days' => 'required|integer|min:1|max:30',
        ]);

        $seller->warehouse_address = $validated['warehouse_address'];
        $seller->return_address = $validated['return_address'];
        $seller->delivery_fee_inside = $validated['delivery_fee_inside'] ?? null;
        $seller->delivery_fee_outside = $validated['delivery_fee_outside'] ?? null;
        $seller->free_shipping_threshold = $validated['free_shipping_threshold'] ?? null;
        $seller->handling_time_days = $validated['handling_time_days'];
        $seller->save();

        SellerAuditLog::record($seller->id, Auth::id(), 'fulfillment.updated', [
            'handling_time_days' => $seller->handling_time_days,
            'delivery_fee_inside' => $seller->delivery_fee_inside,
            'delivery_fee_outside' => $seller->delivery_fee_outside,
        ]);

        return back()->with('success', 'Warehouse, return address, and delivery settings saved.');
    }

    /**
     * 5. Payout & Bank/MFS Account (Step-Up Password Verification + 48h Cooling-Off Hold)
     */
    public function updatePayout(Request $request)
    {
        $seller = Auth::user();
        if (!$seller->isSeller() && !$seller->isAdmin()) {
            abort(403, 'Unauthorized.');
        }

        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'payout_method' => 'required|in:bank,bkash,nagad,rocket',
            'payout_account_number' => 'required|string|min:6|max:100',
            'payout_bank_name' => 'nullable|string|max:120',
            'payout_branch_name' => 'nullable|string|max:120',
            'payout_routing_number' => 'nullable|string|max:50',
            'payout_account_holder' => 'nullable|string|max:255',
        ], [
            'current_password.current_password' => 'Step-up verification failed: your current password is incorrect.',
        ]);

        $seller->payout_method = $validated['payout_method'];
        $seller->payout_account_number = $validated['payout_account_number'];
        $seller->payout_bank_name = $validated['payout_method'] === 'bank' ? ($validated['payout_bank_name'] ?? null) : strtoupper($validated['payout_method']);
        $seller->payout_branch_name = $validated['payout_method'] === 'bank' ? ($validated['payout_branch_name'] ?? null) : null;
        $seller->payout_routing_number = $validated['payout_method'] === 'bank' ? ($validated['payout_routing_number'] ?? null) : null;

        // Lock holder name to KYC legal name once verified
        $seller->payout_account_holder = ($seller->kyc_status === 'verified' && $seller->owner_legal_name)
            ? $seller->owner_legal_name
            : ($validated['payout_account_holder'] ?: $seller->name);

        // 48-hour cooling-off security hold on payout account changes
        $seller->payout_hold_until = now()->addHours(48);
        $seller->save();

        SellerAuditLog::record($seller->id, Auth::id(), 'payout.account_updated', [
            'method' => $seller->payout_method,
            'masked_account' => '****' . substr($seller->payout_account_number, -4),
            'hold_until' => $seller->payout_hold_until->toIso8601String(),
        ]);

        return back()->with('success', 'Payout account updated. A 48-hour security cooling-off hold is active until ' . $seller->payout_hold_until->format('M d, Y h:i A') . '.');
    }

    public function updatePassword(Request $request)
    {
        if (!Auth::user()->isSeller() && !Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized.');
        }

        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.required' => 'Please enter your current password.',
            'current_password.current_password' => 'The provided current password does not match our records.',
            'password.required' => 'Please enter a new password.',
            'password.min' => 'The new password must be at least 8 characters.',
            'password.confirmed' => 'The password confirmation does not match.',
        ]);

        $seller = Auth::user();
        $seller->update([
            'password' => Hash::make($request->password),
        ]);

        if ($request->boolean('logout_other_sessions') && $request->hasSession()) {
            DB::table('sessions')
                ->where('user_id', $seller->id)
                ->where('id', '!=', $request->session()->getId())
                ->delete();
        }

        SellerAuditLog::record($seller->id, Auth::id(), 'security.password_changed', [
            'logged_out_other_sessions' => $request->boolean('logout_other_sessions'),
        ]);

        return back()->with('password_success', 'Merchant password updated successfully!');
    }

    public function toggleTwoFactor(Request $request)
    {
        $seller = Auth::user();
        if (!$seller->isSeller() && !$seller->isAdmin()) {
            abort(403, 'Unauthorized.');
        }

        $request->validate([
            'current_password' => ['required', 'current_password'],
        ]);

        $seller->two_factor_enabled = !$seller->two_factor_enabled;
        $seller->save();

        SellerAuditLog::record($seller->id, Auth::id(), 'security.2fa_toggled', [
            'enabled' => $seller->two_factor_enabled,
        ]);

        return back()->with('password_success', 'Two-Factor Authentication has been ' . ($seller->two_factor_enabled ? 'enabled' : 'disabled') . '.');
    }

    public function revokeSession(Request $request, string $sessionId)
    {
        $seller = Auth::user();
        if (!$seller->isSeller() && !$seller->isAdmin()) {
            abort(403, 'Unauthorized.');
        }

        $deleted = DB::table('sessions')
            ->where('id', $sessionId)
            ->where('user_id', $seller->id)
            ->delete();

        if ($deleted) {
            SellerAuditLog::record($seller->id, Auth::id(), 'security.session_revoked', [
                'session_id_prefix' => substr($sessionId, 0, 8),
            ]);
        }

        return back()->with('password_success', 'Selected session has been terminated.');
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
