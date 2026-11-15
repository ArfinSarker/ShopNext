<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Review;
use App\Models\SellerCommission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ShopNextWorkflowTest extends TestCase
{
    protected User $customer;
    protected User $seller;
    protected User $admin;
    protected Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::firstOrCreate(
            ['email' => 'admin@shopnext.com'],
            ['name' => 'ShopNext Admin', 'role' => 'admin', 'status' => 'active', 'is_approved' => true, 'password' => Hash::make('secret')]
        );

        $this->seller = User::firstOrCreate(
            ['email' => 'apex.tech@shopnext.com'],
            [
                'name' => 'Tanvir Ahmed',
                'role' => 'seller',
                'status' => 'active',
                'is_approved' => true,
                'store_name' => 'Apex Tech & Gadgets',
                'commission_rate' => 5.00,
                'password' => Hash::make('secret')
            ]
        );

        $this->customer = User::firstOrCreate(
            ['email' => 'test.workflow.buyer@shopnext.test'],
            ['name' => 'Automated Test Buyer', 'role' => 'customer', 'status' => 'active', 'is_approved' => true, 'password' => Hash::make('secret')]
        );

        $this->product = Product::firstOrCreate(
            ['slug' => 'test-sony-headphones'],
            [
                'seller_id' => $this->seller->id,
                'name' => 'Test Sony Headphones',
                'category' => 'Audio & Headphones',
                'price' => 1000.00,
                'cost_price' => 700.00,
                'stock' => 50,
                'unit' => 'piece',
                'status' => 'active',
            ]
        );
        $this->product->update(['stock' => 50, 'status' => 'active']);
        \App\Models\CartItem::where('user_id', $this->customer->id)->delete();
    }

    public function test_storefront_loads_with_products(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Shop');
        $response->assertSee('Next');
    }

    public function test_login_with_demo_seller_autofill(): void
    {
        $this->seller->update(['password' => Hash::make('seller12345')]);

        $response = $this->post('/login', [
            'email' => 'seller@shopnext.com',
            'password' => 'seller12345',
        ]);

        $response->assertRedirect('/seller/dashboard');
        $this->assertAuthenticated();
        $this->assertEquals('seller', \Illuminate\Support\Facades\Auth::user()->role);
    }

    public function test_customer_registration_redirects_to_customer_dashboard(): void
    {
        $uniqueEmail = 'cust_' . uniqid() . '@example.com';
        $response = $this->post('/register', [
            'name' => 'New Customer',
            'email' => $uniqueEmail,
            'phone' => '01700000000',
            'role' => 'customer',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertRedirect('/customer/dashboard');
        $this->assertDatabaseHas('users', [
            'email' => $uniqueEmail,
            'role' => 'customer',
        ]);
    }

    public function test_product_catalog_and_details_page(): void
    {
        $catalogResponse = $this->get('/products');
        $catalogResponse->assertStatus(200);

        $detailResponse = $this->get('/products/' . $this->product->id);
        $detailResponse->assertStatus(200);
        $detailResponse->assertSee($this->product->name);
    }

    public function test_shopping_cart_add_and_view(): void
    {
        $response = $this->actingAs($this->customer)->post('/cart/add', [
            'product_id' => $this->product->id,
            'quantity' => 2,
        ]);

        $response->assertRedirect('/cart');

        $cartView = $this->actingAs($this->customer)->get('/cart');
        $cartView->assertStatus(200);
        $cartView->assertSee($this->product->name);
    }

    public function test_order_creation_with_advance_delivery_charge_and_commission_calculation(): void
    {
        $this->actingAs($this->customer);

        // Place Order with COD
        $response = $this->post('/checkout', [
            'customer_name' => 'Test Buyer',
            'customer_email' => 'buyer@test.com',
            'customer_phone' => '01711223344',
            'shipping_address' => 'Banani, Dhaka',
            'shipping_city' => 'Dhaka',
            'shipping_postal_code' => '1213',
            'payment_method' => 'cod',
        ]);

        $this->assertTrue($response->isRedirection());

        $order = Order::where('customer_email', 'buyer@test.com')->latest()->first();
        $this->assertNotNull($order);
        $this->assertEquals(60.00, (float) $order->delivery_charge);
        $this->assertEquals('cod', $order->payment_method);

        $commission = SellerCommission::where('order_id', $order->id)->first();
        $this->assertNotNull($commission);
        $this->assertEquals(5.00, (float) $commission->commission_rate);
    }

    public function test_customer_dashboard_overview(): void
    {
        $response = $this->actingAs($this->customer)->get('/customer/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Customer Account Hub');
        $response->assertSee($this->customer->name);
    }

    public function test_customer_orders_listing_and_filter_tabs(): void
    {
        $response = $this->actingAs($this->customer)->get('/customer/orders');
        $response->assertStatus(200);
        $response->assertSee('My Orders');

        $order = \App\Models\Order::where('customer_id', $this->customer->id)->first();
        if ($order && $order->items->first() && $order->items->first()->product) {
            $product = $order->items->first()->product;
            $response->assertSee(route('products.show', $product));

            $showResponse = $this->actingAs($this->customer)->get('/customer/orders/' . $order->id);
            $showResponse->assertStatus(200);
            $showResponse->assertSee(route('products.show', $product));
            $showResponse->assertSee('Live Order Tracking Timeline');
            $showResponse->assertSee('Payment &amp; Bill Breakdown', false);
            $showResponse->assertSee('Delivery Address');
        }
    }

    public function test_customer_profile_page_view(): void
    {
        $response = $this->actingAs($this->customer)->get('/customer/profile');
        $response->assertStatus(200);
        $response->assertSee('Account Settings');
        $response->assertSee('Password &amp; Security', false);
        $response->assertSee($this->customer->email);
    }

    public function test_customer_profile_update(): void
    {
        $response = $this->actingAs($this->customer)->post('/customer/profile', [
            'name' => 'Arfin Sarker Updated',
            'phone' => '01677889900',
            'address' => 'House 99, Road 11, Dhanmondi',
            'city' => 'Dhaka',
        ]);

        $response->assertSessionHas('success');
        $this->customer->refresh();
        $this->assertEquals('Arfin Sarker Updated', $this->customer->name);
        $this->assertEquals('Dhaka', $this->customer->city);
    }

    public function test_customer_reviews_history_view(): void
    {
        $review = \App\Models\Review::create([
            'product_id' => $this->product->id,
            'user_id' => $this->customer->id,
            'rating' => 5,
            'comment' => 'Excellent quality sound and bass!',
            'is_approved' => true,
        ]);

        $response = $this->actingAs($this->customer)->get('/customer/reviews');
        $response->assertStatus(200);
        $response->assertSee('My Product Reviews');
        $response->assertSee('Total Reviews');
        $response->assertSee('Average Rating');
        $response->assertSee('Excellent quality sound and bass!');
        $response->assertSee('Verified Purchase');

        $review->delete();
    }

    public function test_customer_can_delete_their_own_review(): void
    {
        // 1. Create a test review by the customer
        $review = \App\Models\Review::create([
            'product_id' => $this->product->id,
            'user_id' => $this->customer->id,
            'rating' => 5,
            'comment' => 'Fantastic product from ShopNext!',
            'is_approved' => true,
        ]);

        $this->assertDatabaseHas('reviews', ['id' => $review->id]);

        // 2. Customer deletes their own review
        $deleteResponse = $this->actingAs($this->customer)->delete('/customer/reviews/' . $review->id);
        $deleteResponse->assertRedirect();
        $deleteResponse->assertSessionHas('success');

        $this->assertDatabaseMissing('reviews', ['id' => $review->id]);

        // 3. Unauthorized customer cannot delete someone else's review
        $otherReview = \App\Models\Review::create([
            'product_id' => $this->product->id,
            'user_id' => $this->seller->id, // Created by another user
            'rating' => 4,
            'comment' => 'Great item indeed.',
            'is_approved' => true,
        ]);

        $unauthorized = $this->actingAs($this->customer)->delete('/customer/reviews/' . $otherReview->id);
        $unauthorized->assertStatus(403);

        $this->assertDatabaseHas('reviews', ['id' => $otherReview->id]);
        $otherReview->delete();
    }

    public function test_seller_dashboard_and_profit_loss(): void
    {
        $response = $this->actingAs($this->seller)->get('/seller/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Seller Merchant Center');
    }

    public function test_seller_profile_view_and_update(): void
    {
        // 1. Seller views their dedicated merchant profile
        $response = $this->actingAs($this->seller)->get('/seller/profile');
        $response->assertStatus(200);
        $response->assertSee('Store &amp; Brand Profile', false);
        $response->assertSee('Merchant Owner Information');
        $response->assertSee($this->seller->email);

        // 2. Seller updates their store profile
        $updateResponse = $this->actingAs($this->seller)->post('/seller/profile', [
            'name' => 'Tanvir Ahmed Updated',
            'phone' => '01899887766',
            'store_name' => 'Apex Mega Tech Store',
            'store_phone' => '01899887766',
            'store_email' => 'sales@apextechstore.com',
            'store_address' => 'Eastern Plaza, Hatirpool, Dhaka',
            'store_description' => 'Flagship smart devices and genuine accessories store.',
        ]);

        $updateResponse->assertRedirect();
        $updateResponse->assertSessionHas('success');
        $this->seller->refresh();
        $this->assertEquals('Apex Mega Tech Store', $this->seller->store_name);
        $this->assertEquals('Tanvir Ahmed Updated', $this->seller->name);
        $this->assertEquals('sales@apextechstore.com', $this->seller->store_email);
    }

    public function test_admin_profile_view_and_update(): void
    {
        // 1. Admin views their dedicated administrator profile
        $response = $this->actingAs($this->admin)->get('/admin/profile');
        $response->assertStatus(200);
        $response->assertSee('Administrator Identity &amp; Contact', false);
        $response->assertSee('Super Administrator');
        $response->assertSee($this->admin->email);

        // 2. Admin updates profile details
        $updateResponse = $this->actingAs($this->admin)->post('/admin/profile', [
            'name' => 'ShopNext Master Admin',
            'phone' => '01799001122',
        ]);

        $updateResponse->assertRedirect();
        $updateResponse->assertSessionHas('success');
        $this->admin->refresh();
        $this->assertEquals('ShopNext Master Admin', $this->admin->name);
    }

    public function test_role_profile_separation_and_access_controls(): void
    {
        // 1. Seller accessing /customer/profile gets redirected to /seller/profile
        $sellerCustomerProfile = $this->actingAs($this->seller)->get('/customer/profile');
        $sellerCustomerProfile->assertRedirect(route('seller.profile'));

        // 2. Admin accessing /customer/profile gets redirected to /admin/profile
        $adminCustomerProfile = $this->actingAs($this->admin)->get('/customer/profile');
        $adminCustomerProfile->assertRedirect(route('admin.profile'));

        // 3. Customer accessing /seller/profile gets 403 Forbidden
        $customerSellerProfile = $this->actingAs($this->customer)->get('/seller/profile');
        $customerSellerProfile->assertStatus(403);

        // 4. Customer accessing /admin/profile gets 403 Forbidden
        $customerAdminProfile = $this->actingAs($this->customer)->get('/admin/profile');
        $customerAdminProfile->assertStatus(403);
    }

    public function test_admin_dashboard_metrics(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/dashboard');
        $response->assertStatus(200);
        $response->assertSee('ShopNext Platform Overview');
    }

    public function test_navigation_bar_consistency_across_home_and_categories(): void
    {
        // When logged in as Customer
        $homeResponse = $this->actingAs($this->customer)->get('/');
        $homeResponse->assertStatus(200);
        $homeResponse->assertSee('ShopNext');
        $homeResponse->assertSee('Live Retail Store');
        $homeResponse->assertSee('toggleShopNextSidebar()', false);
        $homeResponse->assertSee('My Dashboard');
        $homeResponse->assertSee('Logout');
        $homeResponse->assertSee('Track Order');
        $homeResponse->assertSee('Arfin Sarker');

        $categoriesResponse = $this->actingAs($this->customer)->get('/categories');
        $categoriesResponse->assertStatus(200);
        $categoriesResponse->assertSee('ShopNext');
        $categoriesResponse->assertSee('Live Retail Store');
        $categoriesResponse->assertSee('toggleShopNextSidebar()', false);
        $categoriesResponse->assertSee('My Dashboard');
        $categoriesResponse->assertSee('Logout');
        $categoriesResponse->assertSee('Track Order');
        $categoriesResponse->assertSee('Arfin Sarker');
    }

    public function test_guest_navigation_bar(): void
    {
        $this->flushSession();
        $response = $this->withSession([])->get('/');
        $response->assertStatus(200);
        $response->assertSee('Home');
        $response->assertSee('Products');
        $response->assertSee('Categories');
        $response->assertSee('Track Order');
        $response->assertSee('Sign In');
        $response->assertSee('Register');
        $response->assertDontSee('Logout');
    }

    public function test_dedicated_track_order_page(): void
    {
        // 1. Guest redirected to home page order tracking section
        $this->flushSession();
        $guestResponse = $this->get('/track-order');
        $guestResponse->assertRedirect('/#track-order');

        // 2. Authenticated customer accesses dedicated track order page
        $authResponse = $this->actingAs($this->customer)->get('/track-order');
        $authResponse->assertStatus(200);
        $authResponse->assertSee('Track Your Order Status');
        $authResponse->assertSee('Live Order Telemetry');
        $authResponse->assertSee('Instant Order Log');

        // 3. Track real order
        $order = \App\Models\Order::first();
        if ($order) {
            $searchResponse = $this->actingAs($this->customer)->get('/track-order?order_number=' . $order->order_number);
            $searchResponse->assertStatus(200);
            $searchResponse->assertSee($order->order_number);
            $searchResponse->assertSee('Package Contents');
        }

        // 4. Track non-existent order
        $notFoundResponse = $this->actingAs($this->customer)->get('/track-order?order_number=SN-NONEXISTENT-999');
        $notFoundResponse->assertStatus(200);
        $notFoundResponse->assertSee('No Order Found');
    }

    public function test_dynamic_platform_settings_management(): void
    {
        // 1. Guest is redirected away from admin settings
        $this->flushSession();
        $guestResponse = $this->get('/admin/settings');
        $guestResponse->assertRedirect('/login');

        // 2. Customer cannot access admin settings
        $customerResponse = $this->actingAs($this->customer)->get('/admin/settings');
        $customerResponse->assertStatus(403);

        // 3. Admin can access settings
        $adminResponse = $this->actingAs($this->admin)->get('/admin/settings');
        $adminResponse->assertStatus(200);
        $adminResponse->assertSee('Dynamic Platform Settings');
        $adminResponse->assertSee('platform_settings');

        // 4. Admin updates platform settings
        $uniqueTagline = 'Dynamic Hero Headline ' . time();
        $updateResponse = $this->actingAs($this->admin)->post('/admin/settings', [
            'site_tagline' => $uniqueTagline,
            'contact_phone' => '01888888888',
        ]);
        $updateResponse->assertRedirect();
        $updateResponse->assertSessionHas('success');

        // 5. Verify database and homepage reflect dynamic update immediately
        $this->assertEquals($uniqueTagline, \App\Models\PlatformSetting::get('site_tagline'));
        
        $homeResponse = $this->get('/');
        $homeResponse->assertStatus(200);
        $homeResponse->assertSee($uniqueTagline);

        // 6. Restore original settings so tests do not pollute live database storefront
        \App\Models\PlatformSetting::set('site_tagline', 'Your Favorite Retail Shop, Now Online 24/7');
        \App\Models\PlatformSetting::set('contact_phone', '01700000000');
    }

    public function test_guest_cart_migrates_to_user_on_login_and_persists_across_logout_and_login(): void
    {
        // 1. Create a guest cart item with a unique session ID
        $guestSessionId = 'guest_sess_' . uniqid();
        \App\Models\CartItem::create([
            'product_id' => $this->product->id,
            'quantity' => 3,
            'session_id' => $guestSessionId,
            'user_id' => null,
        ]);

        $this->assertDatabaseHas('cart_items', [
            'product_id' => $this->product->id,
            'quantity' => 3,
            'session_id' => $guestSessionId,
            'user_id' => null,
        ]);

        // 2. Perform CartService migration (same as called on login/register)
        $migratedCount = \App\Services\CartService::migrateGuestCart($this->customer, $guestSessionId);
        $this->assertEquals(1, $migratedCount);

        // 3. Verify cart item is now transferred to the customer
        $this->assertDatabaseHas('cart_items', [
            'product_id' => $this->product->id,
            'quantity' => 3,
            'user_id' => $this->customer->id,
            'session_id' => null,
        ]);

        // 4. Cart page shows the item for the logged-in customer
        $cartPage = $this->actingAs($this->customer)->get('/cart');
        $cartPage->assertStatus(200);
        $cartPage->assertSee($this->product->name);

        // 5. Checkout page also sees the item without redirecting back to empty cart
        $checkoutPage = $this->actingAs($this->customer)->get('/checkout');
        $checkoutPage->assertStatus(200);
        $checkoutPage->assertSee($this->product->name);

        // 6. Customer logs out
        $logoutResponse = $this->actingAs($this->customer)->post('/logout');
        $logoutResponse->assertRedirect('/login');

        // 7. Verify the items REMAIN in database tied to the user account!
        $this->assertDatabaseHas('cart_items', [
            'product_id' => $this->product->id,
            'quantity' => 3,
            'user_id' => $this->customer->id,
        ]);

        // 8. Customer logs back in
        $reLoginResponse = $this->post('/login', [
            'email' => $this->customer->email,
            'password' => 'secret',
        ]);
        $reLoginResponse->assertRedirect();

        // 9. Verify cart page still has the items!
        $reCartPage = $this->actingAs($this->customer)->get('/cart');
        $reCartPage->assertStatus(200);
        $reCartPage->assertSee($this->product->name);

        // Clean up
        \App\Models\CartItem::where('user_id', $this->customer->id)->delete();
    }

    public function test_customer_can_change_password_with_valid_current_password(): void
    {
        $this->actingAs($this->customer);

        // 1. Invalid current password fails
        $wrongCurrent = $this->post('/customer/password', [
            'current_password' => 'wrong_password_123',
            'password' => 'brandnewpass123',
            'password_confirmation' => 'brandnewpass123',
        ]);
        $wrongCurrent->assertSessionHasErrors('current_password');

        // 2. Mismatched confirmation fails
        $mismatched = $this->post('/customer/password', [
            'current_password' => 'secret',
            'password' => 'brandnewpass123',
            'password_confirmation' => 'does_not_match',
        ]);
        $mismatched->assertSessionHasErrors('password');

        // 3. Valid current password and confirmation succeeds
        $success = $this->post('/customer/password', [
            'current_password' => 'secret',
            'password' => 'brandnewpass123',
            'password_confirmation' => 'brandnewpass123',
        ]);
        $success->assertRedirect();
        $success->assertSessionHas('password_success');

        // 4. Verify user can log in with new password
        $this->post('/logout');
        $loginWithNewPass = $this->post('/login', [
            'email' => $this->customer->email,
            'password' => 'brandnewpass123',
        ]);
        $loginWithNewPass->assertRedirect();

        // 5. Restore original password for test consistency
        $this->customer->update(['password' => \Illuminate\Support\Facades\Hash::make('secret')]);
    }

    public function test_seller_can_view_create_product_page_and_store_product(): void
    {
        $this->actingAs($this->seller);

        $response = $this->get(route('seller.products.create'));
        $response->assertStatus(200);

        $storeResponse = $this->post(route('seller.products.store'), [
            'name' => 'Brand New Flagship Smartphone',
            'category' => 'Smartphones & Gadgets',
            'price' => 45000.00,
            'original_price' => 49999.00,
            'cost_price' => 38000.00,
            'stock' => 20,
            'unit' => 'piece',
            'sku' => 'SN-PHONE-TEST-' . time(),
            'status' => 'active',
        ]);

        $storeResponse->assertRedirect();
        $this->assertDatabaseHas('products', [
            'name' => 'Brand New Flagship Smartphone',
            'seller_id' => $this->seller->id,
            'stock' => 20,
        ]);

        // Test adding product with completely new custom category name
        $customCatName = 'Smart Home Robotics ' . time();
        $storeWithNewCat = $this->post(route('seller.products.store'), [
            'name' => 'RoboVac Ultra AI',
            'category' => $customCatName,
            'price' => 32000.00,
            'stock' => 15,
            'unit' => 'piece',
            'status' => 'active',
        ]);
        $storeWithNewCat->assertRedirect();
        $this->assertDatabaseHas('categories', [
            'name' => $customCatName,
        ]);
        $this->assertDatabaseHas('products', [
            'name' => 'RoboVac Ultra AI',
            'category' => $customCatName,
        ]);

        // Cleanup test creations so live DB remains clean
        \App\Models\Product::where('name', 'Brand New Flagship Smartphone')->orWhere('name', 'RoboVac Ultra AI')->delete();
        \App\Models\Category::where('name', $customCatName)->delete();
    }

    public function test_seller_can_create_category(): void
    {
        $this->actingAs($this->seller);

        $catName = 'Gaming Consoles ' . time();
        $response = $this->post(route('seller.categories.store'), [
            'name' => $catName,
            'icon' => '🎮',
            'description' => 'Next-gen gaming systems and accessories',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('categories', [
            'name' => $catName,
            'created_by' => $this->seller->id,
        ]);

        // Cleanup category test creation
        \App\Models\Category::where('name', $catName)->delete();
    }
}
