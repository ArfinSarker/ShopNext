<?php

namespace Database\Seeders;

use App\Models\PlatformSetting;
use Illuminate\Database\Seeder;

class PlatformSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // General Site Branding & Identity
            [
                'key' => 'site_name',
                'value' => 'ShopNext',
                'description' => 'Platform Brand Name',
                'group' => 'branding',
            ],
            [
                'key' => 'site_tagline',
                'value' => 'Your Favorite Retail Shop, Now Online 24/7',
                'description' => 'Main Hero Tagline on Storefront',
                'group' => 'branding',
            ],
            [
                'key' => 'site_sub_tagline',
                'value' => 'Browse real-time in-store physical inventory, buy instantly with 1-Click \'Buy Now\' or Cart, and pay securely via SSLCommerz or Cash on Delivery.',
                'description' => 'Hero Subtitle Description',
                'group' => 'branding',
            ],
            [
                'key' => 'site_badge',
                'value' => 'Digitalizing an Offline Retail Shop • 24/7 Live Catalog',
                'description' => 'Hero Platform Pill Badge',
                'group' => 'branding',
            ],
            [
                'key' => 'site_description',
                'value' => 'A secure and user-friendly multi-vendor marketplace connecting customers with verified sellers across Bangladesh.',
                'description' => 'Footer & SEO Platform Summary',
                'group' => 'branding',
            ],

            // Contact & Organization Info
            [
                'key' => 'contact_email',
                'value' => 'support@shopnext.com',
                'description' => 'Official Customer Support Email',
                'group' => 'contact',
            ],
            [
                'key' => 'contact_phone',
                'value' => '01700000000',
                'description' => 'Official Support Hotline Phone',
                'group' => 'contact',
            ],
            [
                'key' => 'contact_address',
                'value' => 'Saidpur, Nilphamari, Bangladesh',
                'description' => 'Physical Headquarters Address',
                'group' => 'contact',
            ],

            // Academic Project Metadata
            [
                'key' => 'course_code',
                'value' => 'CSE 3200 (Web Engineering)',
                'description' => 'Academic Course Number and Title',
                'group' => 'academic',
            ],
            [
                'key' => 'institution',
                'value' => 'BAUST, Saidpur',
                'description' => 'University / Institution Name',
                'group' => 'academic',
            ],
            [
                'key' => 'academic_group',
                'value' => 'Group 03 (Section A, Level 3, Term II)',
                'description' => 'Project Group & Academic Section',
                'group' => 'academic',
            ],

            // Homepage 4 Feature Cards (Proposal Highlights)
            [
                'key' => 'feature_1_title',
                'value' => '24/7 Access',
                'description' => 'Feature 1 Headline',
                'group' => 'features',
            ],
            [
                'key' => 'feature_1_desc',
                'value' => 'Shop Outside Store Hours',
                'description' => 'Feature 1 Description',
                'group' => 'features',
            ],
            [
                'key' => 'feature_1_badge',
                'value' => 'Always Open',
                'description' => 'Feature 1 Pill Badge',
                'group' => 'features',
            ],

            [
                'key' => 'feature_2_title',
                'value' => 'Live Stock',
                'description' => 'Feature 2 Headline',
                'group' => 'features',
            ],
            [
                'key' => 'feature_2_desc',
                'value' => 'Real-Time In-Store Inventory',
                'description' => 'Feature 2 Description',
                'group' => 'features',
            ],
            [
                'key' => 'feature_2_badge',
                'value' => 'Live Sync',
                'description' => 'Feature 2 Pill Badge',
                'group' => 'features',
            ],

            [
                'key' => 'feature_3_title',
                'value' => 'SSLCommerz',
                'description' => 'Feature 3 Headline',
                'group' => 'features',
            ],
            [
                'key' => 'feature_3_desc',
                'value' => 'Automated bKash & Nagad',
                'description' => 'Feature 3 Description',
                'group' => 'features',
            ],
            [
                'key' => 'feature_3_badge',
                'value' => '100% Secure',
                'description' => 'Feature 3 Pill Badge',
                'group' => 'features',
            ],

            [
                'key' => 'feature_4_title',
                'value' => 'Buy Now',
                'description' => 'Feature 4 Headline',
                'group' => 'features',
            ],
            [
                'key' => 'feature_4_desc',
                'value' => '1-Click Direct Checkout',
                'description' => 'Feature 4 Description',
                'group' => 'features',
            ],
            [
                'key' => 'feature_4_badge',
                'value' => 'Instant Order',
                'description' => 'Feature 4 Pill Badge',
                'group' => 'features',
            ],

            // Delivery & Order Rules
            [
                'key' => 'delivery_fee_inside',
                'value' => '60',
                'description' => 'Standard Delivery Charge Inside Dhaka (৳)',
                'group' => 'logistics',
            ],
            [
                'key' => 'delivery_fee_outside',
                'value' => '120',
                'description' => 'Standard Delivery Charge Outside Dhaka (৳)',
                'group' => 'logistics',
            ],
            [
                'key' => 'free_delivery_threshold',
                'value' => '5000',
                'description' => 'Minimum Cart Subtotal for Free Delivery (৳)',
                'group' => 'logistics',
            ],

            // Products Page Customization
            [
                'key' => 'products_header_title',
                'value' => 'Explore Marketplace Products',
                'description' => 'Products Page Main Heading',
                'group' => 'catalog',
            ],
            [
                'key' => 'products_header_desc',
                'value' => 'Discover genuine products from verified sellers with fast delivery, advance delivery charge Cash on Delivery, and SSLCommerz online payments.',
                'description' => 'Products Page Subheading Description',
                'group' => 'catalog',
            ],
            [
                'key' => 'products_badge',
                'value' => 'Multi-Vendor Catalog',
                'description' => 'Products Page Header Pill Badge',
                'group' => 'catalog',
            ],
        ];

        foreach ($settings as $setting) {
            PlatformSetting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
