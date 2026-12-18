<?php

namespace Tests\Feature;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    public function test_security_headers_are_present_and_debug_is_off(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('X-Permitted-Cross-Domain-Policies', 'none');
        $this->assertNotNull($response->headers->get('Content-Security-Policy'));
        $this->assertFalse((bool) config('app.debug'));
        $this->assertNotContains('*', config('cors.allowed_origins', ['*']));
    }

    public function test_admin_routes_are_hidden_from_non_admins(): void
    {
        $customer = User::firstOrCreate(
            ['email' => 'sec.customer@shopnext.test'],
            ['name' => 'Sec Customer', 'role' => 'customer', 'status' => 'active', 'is_approved' => true, 'password' => Hash::make('Password123!')]
        );

        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->actingAs($customer)->get('/admin/dashboard')->assertStatus(404);
        $this->actingAs($customer)->get('/admin/settings')->assertStatus(404);
        $this->actingAs($customer)->post('/admin/settings', ['site_name' => 'Hacked'])->assertStatus(404);
    }

    public function test_cart_item_idor_is_blocked_for_guests_and_other_users(): void
    {
        $owner = User::firstOrCreate(
            ['email' => 'sec.owner@shopnext.test'],
            ['name' => 'Cart Owner', 'role' => 'customer', 'status' => 'active', 'is_approved' => true, 'password' => Hash::make('Password123!')]
        );
        $attacker = User::firstOrCreate(
            ['email' => 'sec.attacker@shopnext.test'],
            ['name' => 'Cart Attacker', 'role' => 'customer', 'status' => 'active', 'is_approved' => true, 'password' => Hash::make('Password123!')]
        );
        $product = Product::first();
        $this->assertNotNull($product);

        $cartItem = CartItem::create([
            'user_id' => $owner->id,
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        try {
            // Unauthenticated guest cannot modify owner's cart item
            $this->post('/cart/' . $cartItem->id . '/update', ['action' => 'increase'])->assertStatus(403);
            $this->delete('/cart/' . $cartItem->id)->assertStatus(403);

            // Another authenticated user cannot modify owner's cart item
            $this->actingAs($attacker)->post('/cart/' . $cartItem->id . '/update', ['action' => 'increase'])->assertStatus(403);
            $this->actingAs($attacker)->delete('/cart/' . $cartItem->id)->assertStatus(403);
        } finally {
            $cartItem->delete();
        }
    }

    public function test_track_order_is_scoped_to_order_owner(): void
    {
        $owner = User::firstOrCreate(
            ['email' => 'sec.order.owner@shopnext.test'],
            ['name' => 'Order Owner', 'role' => 'customer', 'status' => 'active', 'is_approved' => true, 'password' => Hash::make('Password123!')]
        );
        $other = User::firstOrCreate(
            ['email' => 'sec.order.other@shopnext.test'],
            ['name' => 'Other User', 'role' => 'customer', 'status' => 'active', 'is_approved' => true, 'password' => Hash::make('Password123!')]
        );

        $order = Order::create([
            'customer_id' => $owner->id,
            'customer_name' => $owner->name,
            'customer_email' => $owner->email,
            'customer_phone' => '01700000000',
            'shipping_address' => 'Secret Address 123',
            'shipping_city' => 'Dhaka',
            'subtotal' => 500,
            'delivery_charge' => 60,
            'total_amount' => 560,
            'payment_method' => 'cod',
            'payment_status' => 'pending',
            'order_status' => 'pending',
        ]);

        try {
            $this->actingAs($other)
                ->get('/track-order?order_number=' . $order->order_number)
                ->assertStatus(200)
                ->assertDontSee('Secret Address 123')
                ->assertSee('No Order Found');

            $this->actingAs($owner)
                ->get('/track-order?order_number=' . $order->order_number)
                ->assertStatus(200)
                ->assertSee($order->order_number);
        } finally {
            $order->delete();
        }
    }

    public function test_payment_simulator_requires_auth_and_ownership(): void
    {
        $owner = User::firstOrCreate(
            ['email' => 'sec.pay.owner@shopnext.test'],
            ['name' => 'Pay Owner', 'role' => 'customer', 'status' => 'active', 'is_approved' => true, 'password' => Hash::make('Password123!')]
        );
        $other = User::firstOrCreate(
            ['email' => 'sec.pay.other@shopnext.test'],
            ['name' => 'Pay Other', 'role' => 'customer', 'status' => 'active', 'is_approved' => true, 'password' => Hash::make('Password123!')]
        );

        $order = Order::create([
            'customer_id' => $owner->id,
            'customer_name' => $owner->name,
            'customer_email' => $owner->email,
            'customer_phone' => '01700000000',
            'shipping_address' => 'Dhaka',
            'shipping_city' => 'Dhaka',
            'subtotal' => 500,
            'delivery_charge' => 60,
            'total_amount' => 560,
            'payment_method' => 'cod',
            'payment_status' => 'pending',
            'order_status' => 'pending',
        ]);

        $payment = Payment::create([
            'order_id' => $order->id,
            'user_id' => $owner->id,
            'transaction_id' => 'SSLCZ_SEC_' . uniqid(),
            'gateway' => 'sslcommerz',
            'payment_type' => 'advance_delivery_charge',
            'amount' => 60,
            'currency' => 'BDT',
            'status' => 'initiated',
        ]);

        try {
            $this->get('/payment/simulator?tran_id=' . $payment->transaction_id)->assertRedirect('/login');
            $this->actingAs($other)->get('/payment/simulator?tran_id=' . $payment->transaction_id)->assertStatus(403);
            $this->actingAs($owner)->get('/payment/simulator?tran_id=' . $payment->transaction_id)->assertStatus(200);
        } finally {
            $payment->delete();
            $order->delete();
        }
    }

    public function test_login_rate_limiting_blocks_after_five_attempts(): void
    {
        $email = 'ratelimit_' . uniqid() . '@shopnext.test';
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => $email, 'password' => 'wrongpass'])->assertStatus(302);
        }
        $this->post('/login', ['email' => $email, 'password' => 'wrongpass'])->assertStatus(429);
    }

    public function test_user_mass_assignment_cannot_escalate_privileges(): void
    {
        $user = new User();
        $user->fill([
            'name' => 'Test User',
            'email' => 'mass@shopnext.test',
            'role' => 'admin',
            'status' => 'active',
            'is_approved' => true,
            'commission_rate' => 0,
            'password' => 'Password123!',
        ]);

        $this->assertNull($user->role);
        $this->assertNull($user->is_approved);
        $this->assertNull($user->commission_rate);
    }

    public function test_payment_callbacks_are_idempotent_and_never_double_deduct_stock(): void
    {
        $owner = User::firstOrCreate(
            ['email' => 'sec.idem.owner@shopnext.test'],
            ['name' => 'Idem Owner', 'role' => 'customer', 'status' => 'active', 'is_approved' => true, 'password' => Hash::make('Password123!')]
        );
        $product = Product::first();
        $this->assertNotNull($product);
        $initialStock = (int) $product->stock;
        if ($initialStock < 5) {
            $product->update(['stock' => 10, 'status' => 'active']);
            $initialStock = 10;
        }

        $order = Order::create([
            'customer_id' => $owner->id,
            'customer_name' => $owner->name,
            'customer_email' => $owner->email,
            'customer_phone' => '01700000000',
            'shipping_address' => 'Dhaka',
            'shipping_city' => 'Dhaka',
            'subtotal' => $product->price,
            'delivery_charge' => 60,
            'total_amount' => $product->price + 60,
            'payment_method' => 'sslcommerz',
            'payment_status' => 'pending',
            'order_status' => 'pending',
        ]);

        $orderItem = \App\Models\OrderItem::create([
            'order_id' => $order->id,
            'seller_id' => $product->seller_id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'quantity' => 2,
            'unit_price' => $product->price,
            'subtotal' => $product->price * 2,
        ]);

        $tranId = 'SSLCZ_IDEM_' . uniqid();
        $payment = Payment::create([
            'order_id' => $order->id,
            'user_id' => $owner->id,
            'transaction_id' => $tranId,
            'gateway' => 'sslcommerz',
            'payment_type' => 'full_payment',
            'amount' => $order->total_amount,
            'currency' => 'BDT',
            'status' => 'initiated',
        ]);

        try {
            $svc = app(\App\Services\SSLCommerzService::class);
            $svc->handleSuccess($tranId, 'VAL1', 'bKash', 'BNK1');
            $svc->handleSuccess($tranId, 'VAL1', 'bKash', 'BNK1'); // duplicate callback
            $svc->handleFailure($tranId, 'Late fail callback'); // fail after success must be ignored

            $product->refresh();
            $order->refresh();

            $this->assertEquals($initialStock - 2, (int) $product->stock);
            $this->assertEquals('confirmed', $order->order_status);
            $this->assertEquals('paid', $order->payment_status);
        } finally {
            $product->update(['stock' => $initialStock, 'status' => 'active']);
            $payment->delete();
            $orderItem->delete();
            $order->delete();
        }
    }

    public function test_admin_actions_are_recorded_in_audit_log(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@shopnext.com'],
            ['name' => 'ShopNext Admin', 'role' => 'admin', 'status' => 'active', 'is_approved' => true, 'password' => Hash::make('Password123!')]
        );
        $target = User::firstOrCreate(
            ['email' => 'sec.audit.target@shopnext.test'],
            ['name' => 'Audit Target', 'role' => 'customer', 'status' => 'active', 'is_approved' => true, 'password' => Hash::make('Password123!')]
        );

        $this->actingAs($admin)->post('/admin/users/' . $target->id . '/toggle')->assertRedirect();

        $this->assertDatabaseHas('admin_audit_logs', [
            'admin_id' => $admin->id,
            'action' => 'user.status_toggle',
            'target_id' => $target->id,
        ]);

        // Restore target status
        $target->status = 'active';
        $target->save();
    }
}
