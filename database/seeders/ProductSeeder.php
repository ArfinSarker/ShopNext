<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds using Eloquent Active Record pattern.
     */
    public function run(): void
    {
        // 1. Ensure Demo Seller exists
        $seller = User::firstOrCreate(
            ['email' => 'seller@shopnext.com'],
            [
                'name' => 'Apex Tech & Lifestyle',
                'phone' => '01811223344',
                'role' => 'seller',
                'password' => Hash::make('seller12345'),
            ]
        );

        // 2. Ensure Demo Customer exists
        User::firstOrCreate(
            ['email' => 'customer@shopnext.com'],
            [
                'name' => 'Tanvir Ahmed',
                'phone' => '01911223344',
                'role' => 'customer',
                'password' => Hash::make('customer12345'),
            ]
        );

        $admin = User::where('role', 'admin')->first();
        $adminId = $admin ? $admin->id : $seller->id;

        // 3. Seed Realistic Products using Active Record Product::create()
        $products = [
            [
                'seller_id' => $seller->id,
                'name' => 'Sony WH-1000XM5 Wireless Noise-Cancelling Headphones',
                'slug' => 'sony-wh-1000xm5-wireless-noise-cancelling-headphones',
                'category' => 'Audio & Headphones',
                'price' => 38500.00,
                'original_price' => 42000.00,
                'stock' => 15,
                'unit' => 'piece',
                'sku' => 'SN-SNY-001',
                'short_description' => 'Industry-leading noise cancellation with dual processors and 8 microphones.',
                'description' => 'Experience industry-leading noise canceling with two processors and eight microphones for unprecedented noise-canceling performance. Features exceptional sound quality, 30-hour battery life with quick charging, crystal-clear hands-free calling, and ultra-comfortable lightweight design.',
                'image_url' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=800&auto=format&fit=crop&q=80',
                'status' => 'active',
                'is_featured' => true,
            ],
            [
                'seller_id' => $seller->id,
                'name' => 'Apple Watch Series 9 GPS 45mm Midnight Aluminum',
                'slug' => 'apple-watch-series-9-gps-45mm-midnight-aluminum',
                'category' => 'Wearables & Smartwatches',
                'price' => 54000.00,
                'original_price' => 58000.00,
                'stock' => 8,
                'unit' => 'piece',
                'sku' => 'SN-APL-009',
                'short_description' => 'Powerful S9 SiP chip with magic Double Tap gesture and bright display.',
                'description' => 'Smarter, brighter, and mightier. The S9 SiP enables a supershiny display and a magical new way to quickly and easily interact with your Apple Watch without touching the screen. Advanced health, safety, and activity features.',
                'image_url' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=800&auto=format&fit=crop&q=80',
                'status' => 'active',
                'is_featured' => true,
            ],
            [
                'seller_id' => $seller->id,
                'name' => 'Keychron Q1 Pro Wireless Custom Mechanical Keyboard',
                'slug' => 'keychron-q1-pro-wireless-custom-mechanical-keyboard',
                'category' => 'Laptops & Computers',
                'price' => 22500.00,
                'original_price' => 25000.00,
                'stock' => 12,
                'unit' => 'piece',
                'sku' => 'SN-KCH-001',
                'short_description' => 'Full metal QMK/VIA wireless mechanical keyboard with hot-swappable switches.',
                'description' => 'A ground-breaking full metal wireless mechanical keyboard. Along with our many premium designs, including double-gasket design, PBT keycaps, and screw-in stabs, it delivers an unprecedented typing experience.',
                'image_url' => 'https://images.unsplash.com/photo-1587829741301-dc798b83add3?w=800&auto=format&fit=crop&q=80',
                'status' => 'active',
                'is_featured' => true,
            ],
            [
                'seller_id' => $seller->id,
                'name' => 'Samsung Galaxy S24 Ultra 5G (12GB RAM, 256GB Titanium)',
                'slug' => 'samsung-galaxy-s24-ultra-5g-titanium',
                'category' => 'Smartphones & Gadgets',
                'price' => 139000.00,
                'original_price' => 148000.00,
                'stock' => 5,
                'unit' => 'piece',
                'sku' => 'SN-SMG-024',
                'short_description' => 'Titanium frame with built-in S-Pen and Galaxy AI real-time photo enhancements.',
                'description' => 'Meet Galaxy S24 Ultra, the ultimate form of Galaxy Ultra with a new titanium exterior and a 6.8-inch flat display. It is an absolute marvel of design. S-Pen included, Snapdragon 8 Gen 3 for Galaxy, and 200MP camera.',
                'image_url' => 'https://images.unsplash.com/photo-1610945415295-d9bbf067e59c?w=800&auto=format&fit=crop&q=80',
                'status' => 'active',
                'is_featured' => true,
            ],
            [
                'seller_id' => $adminId,
                'name' => 'Premium Men Linen Casual Shirt - Sky Blue',
                'slug' => 'premium-men-linen-casual-shirt-sky-blue',
                'category' => 'Men & Women Fashion',
                'price' => 2450.00,
                'original_price' => 2950.00,
                'stock' => 30,
                'unit' => 'piece',
                'sku' => 'SN-FSH-042',
                'short_description' => '100% pure organic European linen breathable slim-fit casual shirt.',
                'description' => 'Tailored for pure luxury and comfort in tropical weather. Made from 100% natural organic flax linen with horn buttons, clean stitching, and pre-shrunk fabric that feels softer with every wash.',
                'image_url' => 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?w=800&auto=format&fit=crop&q=80',
                'status' => 'active',
                'is_featured' => false,
            ],
            [
                'seller_id' => $seller->id,
                'name' => 'Pure Organic Sundarban Mustard Flower Raw Honey (500g)',
                'slug' => 'pure-organic-sundarban-raw-honey-500g',
                'category' => 'Groceries & Daily Essentials',
                'price' => 650.00,
                'original_price' => 750.00,
                'stock' => 40,
                'unit' => 'jar',
                'sku' => 'SN-GRC-108',
                'short_description' => '100% raw, unpasteurized, direct from Sundarban deep forest apiaries.',
                'description' => 'Pure and raw organic mustard honey collected directly from indigenous beekeepers in Sundarban forest. Unprocessed, zero sugar adulteration, rich in natural enzymes, antioxidants, and immune-boosting properties.',
                'image_url' => 'https://images.unsplash.com/photo-1587049352846-4a222e784d38?w=800&auto=format&fit=crop&q=80',
                'status' => 'active',
                'is_featured' => true,
            ],
            [
                'seller_id' => $adminId,
                'name' => 'Logitech MX Master 3S Wireless Performance Mouse',
                'slug' => 'logitech-mx-master-3s-performance-mouse',
                'category' => 'Laptops & Computers',
                'price' => 12500.00,
                'original_price' => 13500.00,
                'stock' => 18,
                'unit' => 'piece',
                'sku' => 'SN-LOG-003',
                'short_description' => 'Quiet clicks with 8K DPI track-on-glass sensor and MagSpeed scrolling.',
                'description' => 'Feel every single moment of your workflow with even more precision, tactility, and performance, thanks to Quiet Clicks and an 8,000 DPI track-on-glass sensor.',
                'image_url' => 'https://images.unsplash.com/photo-1615663245857-ac93bb7c39e7?w=800&auto=format&fit=crop&q=80',
                'status' => 'active',
                'is_featured' => false,
            ],
            [
                'seller_id' => $seller->id,
                'name' => 'Espresso Roast Artisan Coffee Beans (1kg Bag)',
                'slug' => 'espresso-roast-artisan-coffee-beans-1kg',
                'category' => 'Groceries & Daily Essentials',
                'price' => 1850.00,
                'original_price' => 2200.00,
                'stock' => 25,
                'unit' => 'kg',
                'sku' => 'SN-COF-099',
                'short_description' => 'Dark roast 100% Arabica with rich chocolate and caramel tasting notes.',
                'description' => 'Handcrafted roast crafted specifically for bold espresso, flat whites, and cold brews. Features rich chocolate undertones, sweet caramel aroma, and balanced acidity.',
                'image_url' => 'https://images.unsplash.com/photo-1559056199-641a0ac8b55e?w=800&auto=format&fit=crop&q=80',
                'status' => 'active',
                'is_featured' => false,
            ],
        ];

        foreach ($products as $data) {
            Product::updateOrCreate(
                ['slug' => $data['slug']],
                $data
            );
        }
    }
}
