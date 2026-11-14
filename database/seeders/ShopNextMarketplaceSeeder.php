<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Review;
use App\Models\SellerCommission;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ShopNextMarketplaceSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin Account
        $admin = User::updateOrCreate(
            ['email' => 'admin@shopnext.com'],
            [
                'name' => 'ShopNext Admin',
                'phone' => '01700000000',
                'role' => 'admin',
                'status' => 'active',
                'is_approved' => true,
                'password' => Hash::make('admin12345'),
            ]
        );

        // 2. Approved Sellers
        $seller1 = User::updateOrCreate(
            ['email' => 'apex.tech@shopnext.com'],
            [
                'name' => 'Tanvir Ahmed',
                'phone' => '01811112233',
                'role' => 'seller',
                'status' => 'active',
                'is_approved' => true,
                'store_name' => 'Apex Tech & Gadgets',
                'store_slug' => 'apex-tech-gadgets',
                'store_description' => 'Authorized retailer of smartphones, headphones, smartwatches and gaming accessories.',
                'store_phone' => '01811112233',
                'store_address' => 'Multiplan Center, Level 4, Elephant Road, Dhaka',
                'commission_rate' => 5.00,
                'password' => Hash::make('seller12345'),
            ]
        );

        $seller2 = User::updateOrCreate(
            ['email' => 'dhaka.fashion@shopnext.com'],
            [
                'name' => 'Nusrat Jahan',
                'phone' => '01922334455',
                'role' => 'seller',
                'status' => 'active',
                'is_approved' => true,
                'store_name' => 'Dhaka Fashion Hub',
                'store_slug' => 'dhaka-fashion-hub',
                'store_description' => 'Premium handcrafted men and women apparel, traditional sarees, and urban streetwear.',
                'store_phone' => '01922334455',
                'store_address' => 'Banani Road 11, Dhaka',
                'commission_rate' => 7.00,
                'password' => Hash::make('seller12345'),
            ]
        );

        // 3. Pending Seller (Awaiting Admin Approval)
        User::updateOrCreate(
            ['email' => 'fresh.mart@shopnext.com'],
            [
                'name' => 'Rafiqul Islam',
                'phone' => '01733445566',
                'role' => 'seller',
                'status' => 'pending',
                'is_approved' => false,
                'store_name' => 'Green Agro & Organic Foods',
                'store_slug' => 'green-agro-organic-foods',
                'store_description' => 'Pure honey, mustard oil, and fresh organic produce sourced directly from farmers.',
                'store_phone' => '01733445566',
                'store_address' => 'Uttara Sector 7, Dhaka',
                'commission_rate' => 5.00,
                'password' => Hash::make('seller12345'),
            ]
        );

        // 4. Sample Customer
        $customer = User::updateOrCreate(
            ['email' => 'customer@shopnext.com'],
            [
                'name' => 'Arfin Sarker',
                'phone' => '01677889900',
                'role' => 'customer',
                'status' => 'active',
                'is_approved' => true,
                'address' => 'House 42, Road 5, Dhanmondi',
                'city' => 'Dhaka',
                'password' => Hash::make('customer12345'),
            ]
        );

        // 5. Categories
        $categoriesData = [
            [
                'name' => 'Smartphones & Gadgets',
                'slug' => 'smartphones-gadgets',
                'description' => 'Latest flagship and budget smartphones, chargers, and mobile accessories.',
                'icon' => '📱',
                'image_url' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02560?w=600&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'Laptops & Computers',
                'slug' => 'laptops-computers',
                'description' => 'Workstations, ultrabooks, mechanical keyboards, and gaming gear.',
                'icon' => '💻',
                'image_url' => 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=600&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'Audio & Headphones',
                'slug' => 'audio-headphones',
                'description' => 'Noise-canceling headphones, Bluetooth earbuds, and portable speakers.',
                'icon' => '🎧',
                'image_url' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=600&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'Fashion & Apparel',
                'slug' => 'fashion-apparel',
                'description' => 'Premium cotton t-shirts, formal wear, polo shirts, and traditional panjabis.',
                'icon' => '👕',
                'image_url' => 'https://images.unsplash.com/photo-1489987707025-afc232f7ea0f?w=600&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'Home & Living',
                'slug' => 'home-living',
                'description' => 'Kitchen appliances, smart lighting, decor, and ergonomic furniture.',
                'icon' => '🏠',
                'image_url' => 'https://images.unsplash.com/photo-1513694203232-719a280e022f?w=600&auto=format&fit=crop&q=80',
            ],
        ];

        $categoryModels = [];
        foreach ($categoriesData as $c) {
            $categoryModels[$c['slug']] = Category::updateOrCreate(
                ['slug' => $c['slug']],
                array_merge($c, ['created_by' => $admin->id, 'is_active' => true])
            );
        }

        // 6. Products
        $products = [
            [
                'seller_id' => $seller1->id,
                'category_id' => $categoryModels['audio-headphones']->id,
                'category' => 'Audio & Headphones',
                'name' => 'Sony WH-1000XM5 Wireless Noise-Canceling Headphones',
                'slug' => 'sony-wh-1000xm5-wireless-noise-canceling-headphones',
                'price' => 38500.00,
                'original_price' => 42000.00,
                'cost_price' => 32000.00, // Cost for estimated profit/loss calculation
                'stock' => 15,
                'unit' => 'piece',
                'sku' => 'SN-SONY-XM5',
                'short_description' => 'Industry-leading noise canceling with two processors and 8 microphones.',
                'description' => 'The Sony WH-1000XM5 headphones rewrite the rules for distraction-free listening. Two processors control 8 microphones for unprecedented noise cancellation and exceptional call quality.',
                'specifications' => "Brand: Sony\nBattery Life: Up to 30 hours\nBluetooth: 5.2\nWeight: 250g\nWarranty: 1 Year Official",
                'sizes' => 'Standard, Black Edition, Silver Edition',
                'image_url' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=800&auto=format&fit=crop&q=80',
                'status' => 'active',
                'is_featured' => true,
                'rating_avg' => 4.9,
                'reviews_count' => 12,
            ],
            [
                'seller_id' => $seller1->id,
                'category_id' => $categoryModels['smartphones-gadgets']->id,
                'category' => 'Smartphones & Gadgets',
                'name' => 'Samsung Galaxy S24 Ultra (12GB/256GB)',
                'slug' => 'samsung-galaxy-s24-ultra-12gb-256gb',
                'price' => 135000.00,
                'original_price' => 145000.00,
                'cost_price' => 120000.00,
                'stock' => 8,
                'unit' => 'piece',
                'sku' => 'SN-SAMS-S24U',
                'short_description' => 'Galaxy AI is here. Titanium shield, 200MP camera, Snapdragon 8 Gen 3.',
                'description' => 'Meet Galaxy S24 Ultra, the ultimate form of Galaxy Ultra with a new titanium exterior and a 6.8 inch flat display with built-in S Pen.',
                'specifications' => "Display: 6.8 Dynamic AMOLED 2X 120Hz\nChipset: Snapdragon 8 Gen 3\nCamera: 200MP Quad Rear\nBattery: 5000mAh 45W Fast Charging",
                'sizes' => '256GB Titanium Gray, 512GB Titanium Black',
                'image_url' => 'https://images.unsplash.com/photo-1610945415295-d9bbf067e59c?w=800&auto=format&fit=crop&q=80',
                'status' => 'active',
                'is_featured' => true,
                'rating_avg' => 4.8,
                'reviews_count' => 8,
            ],
            [
                'seller_id' => $seller2->id,
                'category_id' => $categoryModels['fashion-apparel']->id,
                'category' => 'Fashion & Apparel',
                'name' => 'Premium Egyptian Combed Cotton Casual Polo Shirt',
                'slug' => 'premium-egyptian-combed-cotton-casual-polo-shirt',
                'price' => 1450.00,
                'original_price' => 1850.00,
                'cost_price' => 850.00,
                'stock' => 50,
                'unit' => 'piece',
                'sku' => 'SN-FASH-POLO1',
                'short_description' => 'Breathable 220 GSM pique fabric tailored with anti-pilling and color-lock wash.',
                'description' => 'Crafted from 100% genuine Egyptian combed cotton, this regular-fit polo offers timeless smart-casual elegance and superior comfort in humid weather.',
                'specifications' => "Fabric: 100% Combed Cotton Pique\nGSM: 220 GSM\nFitting: Regular Smart Fit\nCare: Machine wash cold",
                'sizes' => 'M, L, XL, XXL',
                'image_url' => 'https://images.unsplash.com/photo-1581655353564-df123a1eb820?w=800&auto=format&fit=crop&q=80',
                'status' => 'active',
                'is_featured' => true,
                'rating_avg' => 4.7,
                'reviews_count' => 15,
            ],
            [
                'seller_id' => $seller2->id,
                'category_id' => $categoryModels['fashion-apparel']->id,
                'category' => 'Fashion & Apparel',
                'name' => 'Exclusive Semi-Pure Silk Jamdani Saree (Navy Blue)',
                'slug' => 'exclusive-semi-pure-silk-jamdani-saree-navy-blue',
                'price' => 6800.00,
                'original_price' => 8500.00,
                'cost_price' => 4500.00,
                'stock' => 12,
                'unit' => 'piece',
                'sku' => 'SN-FASH-JAM01',
                'short_description' => 'Traditional handloom Jamdani motif with golden zari border accents.',
                'description' => 'Traditional Bangladeshi heritage woven by master artisans in Narayanganj. Features intricate floral geometric weaves and lightweight drape.',
                'specifications' => "Material: Semi-Pure Silk & Cotton Blend\nLength: 12 Haat with unstitched blouse piece\nOrigin: Narayanganj, Bangladesh",
                'sizes' => 'Free Size',
                'image_url' => 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?w=800&auto=format&fit=crop&q=80',
                'status' => 'active',
                'is_featured' => false,
                'rating_avg' => 5.0,
                'reviews_count' => 6,
            ],
            [
                'seller_id' => $seller1->id,
                'category_id' => $categoryModels['laptops-computers']->id,
                'category' => 'Laptops & Computers',
                'name' => 'Keychron K2 Pro Wireless Custom Mechanical Keyboard',
                'slug' => 'keychron-k2-pro-wireless-custom-mechanical-keyboard',
                'price' => 11200.00,
                'original_price' => 12500.00,
                'cost_price' => 8900.00,
                'stock' => 18,
                'unit' => 'piece',
                'sku' => 'SN-KEY-K2PRO',
                'short_description' => 'QMK/VIA wireless mechanical keyboard with hot-swappable switches and RGB.',
                'description' => 'The K2 Pro is a QMK/VIA-enabled wireless custom mechanical keyboard paving the way for a new era for mechanical keyboards with south-facing RGB and PBT keycaps.',
                'specifications' => "Layout: 75% Compact (84 keys)\nSwitches: Keychron K Pro Red (Pre-lubed)\nConnectivity: Bluetooth 5.1 & Type-C\nBattery: 4000mAh",
                'sizes' => 'Red Switch, Brown Switch, Blue Switch',
                'image_url' => 'https://images.unsplash.com/photo-1587829741301-dc798b83add3?w=800&auto=format&fit=crop&q=80',
                'status' => 'active',
                'is_featured' => true,
                'rating_avg' => 4.9,
                'reviews_count' => 9,
            ],
        ];

        $createdProducts = [];
        foreach ($products as $p) {
            $createdProducts[] = Product::updateOrCreate(['slug' => $p['slug']], $p);
        }

        // 7. Seed Sample Orders to Demonstrate Order Lifecycle & Platform Fees
        // Order 1: Cash on Delivery with Advance Delivery Charge Paid
        $order1 = Order::updateOrCreate(
            ['order_number' => 'SN-202611-00101'],
            [
                'customer_id' => $customer->id,
                'customer_name' => $customer->name,
                'customer_email' => $customer->email,
                'customer_phone' => $customer->phone,
                'shipping_address' => 'House 42, Road 5, Dhanmondi',
                'shipping_city' => 'Dhaka',
                'shipping_postal_code' => '1205',
                'subtotal' => 1450.00,
                'discount_amount' => 0.00,
                'delivery_charge' => 60.00,
                'total_amount' => 1510.00,
                'advance_paid' => 60.00, // advance delivery charge paid via SSLCommerz
                'due_amount' => 1450.00, // remaining product price to be collected upon delivery
                'payment_method' => 'cod',
                'payment_channel' => 'bKash',
                'payment_status' => 'advance_paid',
                'order_status' => 'confirmed',
                'tracking_notes' => 'Advance delivery fee received via bKash. Package being packed by Dhaka Fashion Hub.',
            ]
        );

        // Order Item for Order 1
        $item1 = OrderItem::updateOrCreate(
            ['order_id' => $order1->id, 'product_id' => $createdProducts[2]->id],
            [
                'seller_id' => $seller2->id,
                'product_name' => $createdProducts[2]->name,
                'product_sku' => $createdProducts[2]->sku,
                'product_image' => $createdProducts[2]->image_url,
                'unit_price' => 1450.00,
                'cost_price' => 850.00,
                'quantity' => 1,
                'selected_size' => 'L',
                'subtotal' => 1450.00,
                'commission_rate' => 7.00,
                'commission_fee' => 101.50, // 7% of 1450
                'seller_earning' => 1348.50,
            ]
        );

        // Payment record for delivery charge
        Payment::updateOrCreate(
            ['transaction_id' => 'SSLCZ_TXN_ADV_001'],
            [
                'order_id' => $order1->id,
                'user_id' => $customer->id,
                'gateway' => 'sslcommerz',
                'payment_type' => 'advance_delivery_charge',
                'amount' => 60.00,
                'currency' => 'BDT',
                'status' => 'successful',
                'bank_tran_id' => 'BAN_994821',
                'card_type' => 'bKash',
                'paid_at' => now(),
            ]
        );

        // Commission Ledger record
        SellerCommission::updateOrCreate(
            ['order_item_id' => $item1->id],
            [
                'seller_id' => $seller2->id,
                'order_id' => $order1->id,
                'sale_amount' => 1450.00,
                'commission_rate' => 7.00,
                'commission_amount' => 101.50,
                'seller_net_earning' => 1348.50,
                'status' => 'pending',
                'billing_month' => Carbon::now()->format('Y-m'),
            ]
        );

        // Order 2: Delivered Order with Full Online SSLCommerz Payment
        $order2 = Order::updateOrCreate(
            ['order_number' => 'SN-202611-00088'],
            [
                'customer_id' => $customer->id,
                'customer_name' => $customer->name,
                'customer_email' => $customer->email,
                'customer_phone' => $customer->phone,
                'shipping_address' => 'House 42, Road 5, Dhanmondi',
                'shipping_city' => 'Dhaka',
                'shipping_postal_code' => '1205',
                'subtotal' => 38500.00,
                'discount_amount' => 0.00,
                'delivery_charge' => 60.00,
                'total_amount' => 38560.00,
                'advance_paid' => 38560.00,
                'due_amount' => 0.00,
                'payment_method' => 'sslcommerz',
                'payment_channel' => 'VISA Card',
                'payment_status' => 'paid',
                'order_status' => 'delivered',
                'delivered_at' => Carbon::now()->subDays(2),
                'tracking_notes' => 'Delivered by Paperfly Courier to customer directly.',
            ]
        );

        $item2 = OrderItem::updateOrCreate(
            ['order_id' => $order2->id, 'product_id' => $createdProducts[0]->id],
            [
                'seller_id' => $seller1->id,
                'product_name' => $createdProducts[0]->name,
                'product_sku' => $createdProducts[0]->sku,
                'product_image' => $createdProducts[0]->image_url,
                'unit_price' => 38500.00,
                'cost_price' => 32000.00,
                'quantity' => 1,
                'selected_size' => 'Standard',
                'subtotal' => 38500.00,
                'commission_rate' => 5.00,
                'commission_fee' => 1925.00, // 5% of 38500 = ৳1925
                'seller_earning' => 36575.00,
            ]
        );

        Payment::updateOrCreate(
            ['transaction_id' => 'SSLCZ_TXN_FULL_002'],
            [
                'order_id' => $order2->id,
                'user_id' => $customer->id,
                'gateway' => 'sslcommerz',
                'payment_type' => 'full_payment',
                'amount' => 38560.00,
                'currency' => 'BDT',
                'status' => 'successful',
                'bank_tran_id' => 'BAN_110294',
                'card_type' => 'VISA',
                'paid_at' => Carbon::now()->subDays(3),
            ]
        );

        SellerCommission::updateOrCreate(
            ['order_item_id' => $item2->id],
            [
                'seller_id' => $seller1->id,
                'order_id' => $order2->id,
                'sale_amount' => 38500.00,
                'commission_rate' => 5.00,
                'commission_amount' => 1925.00,
                'seller_net_earning' => 36575.00,
                'status' => 'settled',
                'billing_month' => Carbon::now()->format('Y-m'),
                'settled_at' => Carbon::now()->subDay(),
            ]
        );

        // 8. Product Reviews
        Review::updateOrCreate(
            [
                'product_id' => $createdProducts[0]->id,
                'user_id' => $customer->id,
                'order_id' => $order2->id,
            ],
            [
                'rating' => 5,
                'comment' => 'Original Sony product with official warranty! The active noise cancellation is absolutely unmatched. Delivered within 24 hours in Dhaka.',
                'is_approved' => true,
            ]
        );
    }
}
