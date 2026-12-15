<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $adminId = User::where('role', 'admin')->value('id') ?? User::value('id');

        $categories = [
            [
                'name' => 'Electronics & Gadgets',
                'description' => 'Smartphones, laptops, cameras, smartwatches, earbuds',
                'icon' => 'fa-laptop',
                'color' => '#2563EB',
            ],
            [
                'name' => "Men's Fashion",
                'description' => 'Shirts, t-shirts, jeans, panjabi, blazers, suits',
                'icon' => 'fa-shirt',
                'color' => '#1E293B',
            ],
            [
                'name' => "Women's Fashion",
                'description' => 'Sarees, salwar kameez, kurtis, tops, hijabs, dresses',
                'icon' => 'fa-person-dress',
                'color' => '#E11D48',
            ],
            [
                'name' => 'Kids & Baby Care',
                'description' => 'Baby clothes, diapers, infant formula, strollers, pacifiers',
                'icon' => 'fa-baby-carriage',
                'color' => '#0284C7',
            ],
            [
                'name' => 'Health & Beauty',
                'description' => 'Skincare, makeup, perfumes, hair care, grooming kits',
                'icon' => 'fa-spray-can-sparkles',
                'color' => '#C026D3',
            ],
            [
                'name' => 'Groceries & Daily Needs',
                'description' => 'Rice, lentils, cooking oil, spices, snacks, beverages',
                'icon' => 'fa-basket-shopping',
                'color' => '#059669',
            ],
            [
                'name' => 'Home & Living',
                'description' => 'Bedsheets, curtains, cushions, wall decor, lamps, rugs',
                'icon' => 'fa-couch',
                'color' => '#D97706',
            ],
            [
                'name' => 'Kitchen & Dining',
                'description' => 'Cookware, blenders, dinner sets, water purifiers, stoves',
                'icon' => 'fa-utensils',
                'color' => '#EA580C',
            ],
            [
                'name' => 'Furniture',
                'description' => 'Beds, sofas, dining tables, office chairs, wardrobes',
                'icon' => 'fa-chair',
                'color' => '#78350F',
            ],
            [
                'name' => 'Home Appliances',
                'description' => 'Air conditioners, refrigerators, washing machines, microwaves, irons',
                'icon' => 'fa-plug',
                'color' => '#0D9488',
            ],
            [
                'name' => 'Sports & Outdoors',
                'description' => 'Cricket/football gear, gym equipment, camping gear, cycles',
                'icon' => 'fa-dumbbell',
                'color' => '#65A30D',
            ],
            [
                'name' => 'Books & Stationery',
                'description' => 'Novels, academic books, notebooks, pens, office supplies',
                'icon' => 'fa-book-open',
                'color' => '#4F46E5',
            ],
            [
                'name' => 'Watches & Jewelry',
                'description' => 'Wristwatches, gold/silver ornaments, artificial jewelry, sunglasses',
                'icon' => 'fa-gem',
                'color' => '#CA8A04',
            ],
            [
                'name' => 'Bags & Luggage',
                'description' => 'Travel bags, backpacks, laptop bags, suitcases, wallets',
                'icon' => 'fa-suitcase-rolling',
                'color' => '#92400E',
            ],
            [
                'name' => 'Footwear',
                'description' => 'Sneakers, formal shoes, sandals, heels, loafers',
                'icon' => 'fa-shoe-prints',
                'color' => '#374151',
            ],
            [
                'name' => 'Automotive & Motorbike',
                'description' => 'Helmets, bike accessories, engine oil, car care items',
                'icon' => 'fa-motorcycle',
                'color' => '#DC2626',
            ],
            [
                'name' => 'Medicines & Healthcare',
                'description' => 'OTC medicines, first-aid kits, thermometers, BP monitors',
                'icon' => 'fa-kit-medical',
                'color' => '#F43F5E',
            ],
            [
                'name' => 'Pet Supplies',
                'description' => 'Dog/cat food, litter, pet toys, collars, cages',
                'icon' => 'fa-paw',
                'color' => '#F97316',
            ],
            [
                'name' => 'Toys & Gaming',
                'description' => 'Video games, consoles, RC cars, action figures, board games',
                'icon' => 'fa-gamepad',
                'color' => '#7C3AED',
            ],
            [
                'name' => 'Tools & Hardware',
                'description' => 'Drills, screwdriver sets, paints, electrical tools, fasteners',
                'icon' => 'fa-screwdriver-wrench',
                'color' => '#EAB308',
            ],
            [
                'name' => 'Garden & Plants',
                'description' => 'Indoor plants, flower pots, fertilizers, seeds, pruning tools',
                'icon' => 'fa-seedling',
                'color' => '#15803D',
            ],
            [
                'name' => 'Musical Instruments',
                'description' => 'Guitars, keyboards, tablas, microphones, studio gear',
                'icon' => 'fa-guitar',
                'color' => '#9333EA',
            ],
            [
                'name' => 'Computer & Networking',
                'description' => 'Routers, GPUs, monitors, keyboards, mice, SSDs',
                'icon' => 'fa-server',
                'color' => '#1D4ED8',
            ],
            [
                'name' => 'Software & Digital Goods',
                'description' => 'Antivirus keys, OS licenses, e-books, digital gift cards',
                'icon' => 'fa-cloud-arrow-down',
                'color' => '#06B6D4',
            ],
            [
                'name' => 'Handicrafts & Artisanal',
                'description' => 'Nakshi kantha, clay decor, bamboo and cane crafts',
                'icon' => 'fa-hands-holding-circle',
                'color' => '#C2410C',
            ],
            [
                'name' => 'Organic & Herbal',
                'description' => 'Raw honey, ghee, herbal tea, cold-pressed oils, ayurvedic items',
                'icon' => 'fa-leaf',
                'color' => '#4D7C0F',
            ],
            [
                'name' => 'Industrial & B2B',
                'description' => 'Heavy machinery, packaging materials, safety gear, bulk supplies',
                'icon' => 'fa-industry',
                'color' => '#475569',
            ],
            [
                'name' => 'Gift & Party Supplies',
                'description' => 'Gift boxes, birthday decor, flowers, greeting cards, balloons',
                'icon' => 'fa-gift',
                'color' => '#FB7185',
            ],
            [
                'name' => 'Smart Home & IoT',
                'description' => 'Smart bulbs, security cameras, smart locks, voice assistants, sensors',
                'icon' => 'fa-house-signal',
                'color' => '#0EA5E9',
            ],
            [
                'name' => 'Mobile Accessories',
                'description' => 'Phone cases, screen protectors, power banks, fast chargers, cables',
                'icon' => 'fa-mobile-screen-button',
                'color' => '#3B82F6',
            ],
            [
                'name' => 'Cameras & Photography',
                'description' => 'DSLRs, mirrorless cameras, tripods, lenses, ring lights, gimbals',
                'icon' => 'fa-camera-retro',
                'color' => '#0F172A',
            ],
            [
                'name' => 'TV, Audio & Home Theater',
                'description' => 'Smart TVs, soundbars, Bluetooth speakers, projectors, microphones',
                'icon' => 'fa-tv',
                'color' => '#3730A3',
            ],
            [
                'name' => 'Office & School Supplies',
                'description' => 'Printers, shredders, whiteboards, desk organizers, calculators',
                'icon' => 'fa-print',
                'color' => '#64748B',
            ],
            [
                'name' => 'Art & Craft Supplies',
                'description' => 'Acrylic paints, sketchbooks, canvases, resin kits, sewing tools',
                'icon' => 'fa-paintbrush',
                'color' => '#D946EF',
            ],
            [
                'name' => "Maternity & Women's Wellness",
                'description' => 'Maternity wear, nursing pillows, prenatal supplements, hygiene products',
                'icon' => 'fa-person-pregnant',
                'color' => '#A21CAF',
            ],
            [
                'name' => 'Eyewear & Optical',
                'description' => 'Prescription frames, blue-light glasses, contact lenses, lens cleaners',
                'icon' => 'fa-glasses',
                'color' => '#0891B2',
            ],
            [
                'name' => 'Perfumes & Fragrances',
                'description' => 'Eau de parfum, attar, body mists, essential oils, room diffusers',
                'icon' => 'fa-wine-bottle',
                'color' => '#8B5CF6',
            ],
            [
                'name' => 'Bakery, Sweets & Confectionery',
                'description' => 'Cakes, pastries, chocolates, traditional sweets, cookies',
                'icon' => 'fa-cake-candles',
                'color' => '#EC4899',
            ],
            [
                'name' => 'Fresh Meat, Fish & Dairy',
                'description' => 'Chilled poultry, beef, seafood, milk, cheese, yogurt, eggs',
                'icon' => 'fa-fish',
                'color' => '#B91C1C',
            ],
            [
                'name' => 'Fruits & Vegetables',
                'description' => 'Fresh seasonal fruits, leafy greens, exotic produce, root vegetables',
                'icon' => 'fa-apple-whole',
                'color' => '#84CC16',
            ],
            [
                'name' => 'Frozen & Ready-to-Eat Foods',
                'description' => 'Frozen snacks, parathas, nuggets, ice cream, instant meals',
                'icon' => 'fa-snowflake',
                'color' => '#38BDF8',
            ],
            [
                'name' => 'Coffee, Tea & Beverages',
                'description' => 'Roasted coffee beans, green tea, fruit juices, energy drinks, syrups',
                'icon' => 'fa-mug-hot',
                'color' => '#5C2D16',
            ],
            [
                'name' => 'Fitness & Nutrition Supplements',
                'description' => 'Whey protein, creatine, multivitamins, energy bars, shakers',
                'icon' => 'fa-bottle-water',
                'color' => '#FF5722',
            ],
            [
                'name' => 'Religious & Spiritual Items',
                'description' => 'Prayer mats, tasbih, religious books, incense, festive decor',
                'icon' => 'fa-mosque',
                'color' => '#047857',
            ],
            [
                'name' => 'Wedding & Bridal Wear',
                'description' => 'Bridal lehengas, sherwanis, wedding jewelry, bridal clutches, pagris',
                'icon' => 'fa-ring',
                'color' => '#881337',
            ],
            [
                'name' => 'Cleaning & Household Supplies',
                'description' => 'Detergents, floor cleaners, mops, trash bags, air fresheners',
                'icon' => 'fa-broom',
                'color' => '#14B8A6',
            ],
            [
                'name' => 'Bedding & Bath',
                'description' => 'Pillows, comforters, mattresses, bath towels, shower curtains, bathrobes',
                'icon' => 'fa-bed',
                'color' => '#6366F1',
            ],
            [
                'name' => 'Travel & Camping Gear',
                'description' => 'Tents, sleeping bags, trekking poles, portable stoves, travel adapters',
                'icon' => 'fa-campground',
                'color' => '#166534',
            ],
            [
                'name' => 'Bicycles & E-Mobility',
                'description' => 'Mountain bikes, electric scooters, cycle helmets, locks, spare parts',
                'icon' => 'fa-bicycle',
                'color' => '#EF4444',
            ],
            [
                'name' => 'Collectibles, Antiques & Coins',
                'description' => 'Vintage coins, stamps, action statues, memorabilia, vintage clocks',
                'icon' => 'fa-landmark',
                'color' => '#A16207',
            ],
            [
                'name' => 'Solar & Renewable Energy',
                'description' => 'Solar panels, inverters, charge controllers, tubular batteries',
                'icon' => 'fa-solar-panel',
                'color' => '#F59E0B',
            ],
            [
                'name' => 'Security & Surveillance',
                'description' => 'CCTV cameras, biometric locks, safes, smoke detectors, fire extinguishers',
                'icon' => 'fa-shield-halved',
                'color' => '#1E3A8A',
            ],
            [
                'name' => 'Agriculture & Farming',
                'description' => 'Crop seeds, organic fertilizers, irrigation pipes, sprayers, poultry feed',
                'icon' => 'fa-tractor',
                'color' => '#B45309',
            ],
            [
                'name' => 'Packaging & Printing Materials',
                'description' => 'Corrugated boxes, bubble wrap, thermal labels, shopping bags, tape',
                'icon' => 'fa-box-open',
                'color' => '#9A3412',
            ],
            [
                'name' => 'Pre-Owned & Refurbished',
                'description' => 'Certified refurbished phones, used laptops, second-hand books, thrift fashion',
                'icon' => 'fa-recycle',
                'color' => '#2E7D32',
            ],
            [
                'name' => 'Digital Services & Subscriptions',
                'description' => 'Graphic design, web development, streaming passes, online courses',
                'icon' => 'fa-wand-magic-sparkles',
                'color' => '#A855F7',
            ],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(
                ['slug' => Str::slug($cat['name'])],
                [
                    'name' => $cat['name'],
                    'description' => $cat['description'],
                    'icon' => $cat['icon'],
                    'color' => $cat['color'],
                    'is_active' => true,
                    'created_by' => $adminId,
                ]
            );
        }

        // Ensure any pre-existing populated categories also have FontAwesome icons & colors in DB
        $legacyMap = [
            'smartphones-gadgets' => ['icon' => 'fa-mobile-screen-button', 'color' => '#2563EB'],
            'laptops-computers' => ['icon' => 'fa-laptop', 'color' => '#1D4ED8'],
            'audio-headphones' => ['icon' => 'fa-headphones', 'color' => '#D97706'],
            'fashion-apparel' => ['icon' => 'fa-shirt', 'color' => '#E11D48'],
            'tech' => ['icon' => 'fa-microchip', 'color' => '#4F46E5'],
        ];

        foreach ($legacyMap as $slug => $meta) {
            Category::where('slug', $slug)->update($meta);
        }
    }
}
