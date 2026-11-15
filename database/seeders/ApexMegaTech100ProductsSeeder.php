<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ApexMegaTech100ProductsSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Get or create the Apex Mega Tech Store seller (Seller ID 3)
        $seller = User::firstOrCreate(
            ['email' => 'apex.tech@shopnext.com'],
            [
                'name' => 'Tanvir Ahmed Updated',
                'phone' => '01899887766',
                'role' => 'seller',
                'status' => 'active',
                'is_approved' => true,
                'store_name' => 'Apex Mega Tech Store',
                'store_slug' => 'apex-mega-tech-store',
                'store_description' => 'Flagship smart devices, authentic tech accessories, and genuine electronics.',
                'store_phone' => '01899887766',
                'store_email' => 'sales@apextechstore.com',
                'store_address' => 'Eastern Plaza, Hatirpool, Dhaka',
                'commission_rate' => 5.00,
            ]
        );

        // 2. Setup the 10 Core Departments / Categories with proper verified icons
        $categoriesData = [
            'Smartphones & Gadgets' => ['icon' => '📱', 'desc' => 'Flagship 5G smartphones, foldables, and mobile accessories.'],
            'Laptops & Computers' => ['icon' => '💻', 'desc' => 'High-performance Ultrabooks, gaming laptops, and computing rigs.'],
            'Audio & Studio Sound' => ['icon' => '🎧', 'desc' => 'Studio headphones, true wireless earbuds, and Hi-Fi acoustic soundbars.'],
            'Smart Home & Robotics' => ['icon' => '🤖', 'desc' => 'Robotic vacuum cleaners, intelligent lighting, and smart lifestyle automation.'],
            'Gaming & Esports' => ['icon' => '🎮', 'desc' => 'Mechanical keyboards, low-latency esports mice, and gaming consoles.'],
            'Wearable & Health Tech' => ['icon' => '⌚', 'desc' => 'Smartwatches, fitness bands, and continuous health monitoring wearables.'],
            'Cameras & Drones' => ['icon' => '📸', 'desc' => 'Mirrorless 4K/8K cameras, gimbal stabilizers, and aerial camera drones.'],
            'Cables & Charging Gear' => ['icon' => '🔌', 'desc' => 'High-gauge armored cables, 140W GaN chargers, and braided power cords.'],
            'Fashion & Techwear' => ['icon' => '👕', 'desc' => 'Waterproof urban techwear jackets, breathable hoodies, and modern apparel.'],
            'Footwear & Sneakers' => ['icon' => '👟', 'desc' => 'Performance running shoes, responsive cushioned trainers, and street sneakers.']
        ];

        $categoryModels = [];
        foreach ($categoriesData as $catName => $meta) {
            $categoryModels[$catName] = Category::updateOrCreate(
                ['name' => $catName],
                [
                    'slug' => Str::slug($catName),
                    'icon' => $meta['icon'],
                    'description' => $meta['desc'],
                    'created_by' => $seller->id,
                    'is_active' => true,
                ]
            );
        }

        // 3. Define the 100 Unique Products (10 items per category)
        $products = [
            // CATEGORY 1: Smartphones & Gadgets (10)
            [
                'category' => 'Smartphones & Gadgets',
                'name' => 'Galaxy S25 Ultra 5G AI Flagship',
                'price' => 152000.00,
                'original_price' => 165000.00,
                'cost_price' => 135000.00,
                'stock' => 18,
                'unit' => 'piece',
                'is_featured' => true,
                'short_description' => 'Snapdragon 8 Elite flagship with 200MP Quad-Tele camera and built-in S-Pen.',
                'sizes' => '256GB Titanium Gray, 512GB Phantom Black, 1TB Titanium Silver',
                'specifications' => "Processor: Snapdragon 8 Elite (3nm)\nDisplay: 6.8\" Dynamic AMOLED 2X 120Hz LTPO\nMain Camera: 200MP + 50MP + 50MP + 12MP Quad System\nBattery: 5000mAh with 45W Fast Charging\nOS: Android 15 with One UI 7",
                'description' => "Engineered for uncompromising mobile power, the Galaxy S25 Ultra sets the gold standard for smartphone photography and generative AI productivity.",
                'images' => [
                    'https://images.unsplash.com/photo-1610945265064-0e34e5519bbf?w=1000&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1598327105666-5b89351aff97?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Smartphones & Gadgets',
                'name' => 'iPhone 16 Pro Max Natural Titanium',
                'price' => 174000.00,
                'original_price' => 185000.00,
                'cost_price' => 158000.00,
                'stock' => 14,
                'unit' => 'piece',
                'is_featured' => true,
                'short_description' => 'A18 Pro chip, 48MP Fusion camera system, and innovative Camera Control haptic key.',
                'sizes' => '256GB Natural Titanium, 512GB Desert Titanium, 1TB Black Titanium',
                'specifications' => "Processor: Apple A18 Pro 6-core\nDisplay: 6.9\" Super Retina XDR OLED ProMotion\nCamera: 48MP Fusion + 48MP Ultra-Wide + 12MP 5x Telephoto\nBuild: Grade 5 Titanium with Ceramic Shield\nBattery: Up to 33 hours video playback",
                'description' => "The iPhone 16 Pro Max features a larger 6.9-inch display with our thinnest borders ever, powered by the industry-leading A18 Pro silicon.",
                'images' => [
                    'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=1000&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1580910051074-3eb694886505?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Smartphones & Gadgets',
                'name' => 'Pixel 9 Pro XL Gemini Edition',
                'price' => 128000.00,
                'original_price' => 139000.00,
                'cost_price' => 112000.00,
                'stock' => 20,
                'unit' => 'piece',
                'is_featured' => false,
                'short_description' => 'Google Tensor G4 with onboard Gemini Nano multimodal AI and pro triple camera array.',
                'sizes' => '128GB Obsidian, 256GB Porcelain, 512GB Hazel',
                'specifications' => "Processor: Google Tensor G4 with Titan M2 security\nDisplay: 6.8\" Super Actua LTPO OLED (3000 nits peak)\nCamera: 50MP Wide + 48MP Telephoto (5x) + 48MP Ultra-wide\nRAM: 16GB LPDDR5X\nSoftware: 7 Years of OS & Pixel Drop Updates",
                'description' => "Pixel 9 Pro XL combines modern hardware with Google AI advancements, offering unparalleled computational photography and live translation.",
                'images' => [
                    'https://images.unsplash.com/photo-1598327105666-5b89351aff97?w=1000&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Smartphones & Gadgets',
                'name' => 'OnePlus 13 Hasselblad Speed Edition',
                'price' => 96000.00,
                'original_price' => 105000.00,
                'cost_price' => 84000.00,
                'stock' => 22,
                'unit' => 'piece',
                'is_featured' => false,
                'short_description' => '6000mAh Glacier battery with 100W SuperVOOC and 50W wireless flash charging.',
                'sizes' => '12GB/256GB Midnight Black, 16GB/512GB Emerald Green, 24GB/1TB White Dawn',
                'specifications' => "Processor: Snapdragon 8 Elite\nDisplay: 6.82\" 2K BOE X2 Oriental OLED 120Hz\nCharging: 100W Wired + 50W AIRVOOC\nBattery: 6000mAh Silicon-Carbon cell\nWater Resistance: IP68 & IP69 certified",
                'description' => "Unleash extreme speed and cinematic Hasselblad portrait photography with the breakthrough OnePlus 13.",
                'images' => [
                    'https://images.unsplash.com/photo-1565849904461-04a58ad377e0?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Smartphones & Gadgets',
                'name' => 'Xiaomi 15 Pro Leica Masterpiece',
                'price' => 102000.00,
                'original_price' => 112000.00,
                'cost_price' => 89000.00,
                'stock' => 15,
                'unit' => 'piece',
                'is_featured' => false,
                'short_description' => 'Leica Summilux optical lenses with custom Light Hunter 900 large sensor.',
                'sizes' => '256GB Titanium Gray, 512GB Spruce Green, 1TB Liquid Silver',
                'specifications' => "Optics: Leica VARIO-SUMMILUX 1:1.44-2.5/14-120 ASPH\nDisplay: 6.73\" 2K M9 OLED 120Hz\nBattery: 6100mAh with 90W HyperCharge\nProcessor: Snapdragon 8 Elite\nCooling: Wing-shaped circular cold pump system",
                'description' => "Co-engineered with legendary camera maker Leica, offering authentic color science and astonishing low-light dynamic range.",
                'images' => [
                    'https://images.unsplash.com/photo-1546868871-7041f2a55e12?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Smartphones & Gadgets',
                'name' => 'Nothing Phone (3) Glyph Matrix Edition',
                'price' => 64000.00,
                'original_price' => 72000.00,
                'cost_price' => 54000.00,
                'stock' => 25,
                'unit' => 'piece',
                'is_featured' => false,
                'short_description' => 'Transparent rear glass housing customizable LED glyph interface with Nothing OS 3.',
                'sizes' => '8GB/128GB White, 12GB/256GB Dark Gray',
                'specifications' => "Interface: 489 Mini-LED Glyph Matrix\nDisplay: 6.7\" Flexible AMOLED 120Hz LTPO\nChipset: Snapdragon 8s Gen 3\nCamera: Dual 50MP Sony IMX890 OIS\nSustainability: 100% Recycled Aluminum frame",
                'description' => "Minimalist transparent industrial aesthetics paired with intelligent glanceable lighting feedback.",
                'images' => [
                    'https://images.unsplash.com/photo-1580910051074-3eb694886505?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Smartphones & Gadgets',
                'name' => 'ROG Phone 9 Pro Ultimate Esports Gaming',
                'price' => 135000.00,
                'original_price' => 148000.00,
                'cost_price' => 118000.00,
                'stock' => 12,
                'unit' => 'piece',
                'is_featured' => true,
                'short_description' => '185Hz Samsung AMOLED screen with AniMe Vision programmable mini-LED backplate.',
                'sizes' => '16GB/512GB Phantom Black, 24GB/1TB Pro AeroActive Bundle',
                'specifications' => "Refresh Rate: 185Hz Ultra-Fluid LTPO AMOLED\nTrigger Buttons: AirTrigger Ultrasonic touch sensors\nCooling: GameCool 9 360-degree SoC thermal conductor\nBattery: Dual 5800mAh with bypass charging\nAudio: Front-facing symmetrical stereo speakers",
                'description' => "Engineered from the ground up for esports champions. Features dedicated ultrasonic triggers and dual side-mounted USB-C charging ports.",
                'images' => [
                    'https://images.unsplash.com/photo-1546868871-7041f2a55e12?w=1000&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Smartphones & Gadgets',
                'name' => 'Z Fold 6 Slim Armor Foldable',
                'price' => 195000.00,
                'original_price' => 210000.00,
                'cost_price' => 172000.00,
                'stock' => 10,
                'unit' => 'piece',
                'is_featured' => true,
                'short_description' => 'Ultra-thin titanium hinge with 7.6-inch expansive tablet-class foldable inner display.',
                'sizes' => '256GB Crafted Black, 512GB Silver Shadow',
                'specifications' => "Internal Display: 7.6\" Dynamic AMOLED 2X 120Hz\nCover Display: 6.3\" 120Hz Gorilla Glass Armor\nHinge: Zero-gap dual rail FlexHinge\nDurability: IP48 Water resistant\nWeight: 239g ultra-lightweight chassis",
                'description' => "Transform productivity on the go. Multitask with up to three simultaneous windows and desktop-grade DeX support.",
                'images' => [
                    'https://images.unsplash.com/photo-1610945265064-0e34e5519bbf?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Smartphones & Gadgets',
                'name' => 'Sony Xperia 1 VI 4K Cinema Pro',
                'price' => 142000.00,
                'original_price' => 155000.00,
                'cost_price' => 124000.00,
                'stock' => 14,
                'unit' => 'piece',
                'is_featured' => false,
                'short_description' => 'True continuous optical zoom telephoto (85-170mm) with Zeiss T* anti-reflective coating.',
                'sizes' => '256GB Khaki Green, 512GB Black Platinum',
                'specifications' => "Telephoto: 85-170mm True Optical Continuous Zoom\nAudio: 3.5mm Gold-plated Headphone Jack + Hi-Res LDAC\nDisplay: 19.5:9 Powered by BRAVIA AI engine\nBattery Life: 2 Days typical with 5000mAh\nStorage Expansion: MicroSD card slot up to 1.5TB",
                'description' => "Designed for audiophiles and filmmakers. Includes physical two-stage shutter key and dedicated 3.5mm analog output.",
                'images' => [
                    'https://images.unsplash.com/photo-1598327105666-5b89351aff97?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Smartphones & Gadgets',
                'name' => 'Realme GT 7 Pro SuperFast Edition',
                'price' => 78000.00,
                'original_price' => 86000.00,
                'cost_price' => 67000.00,
                'stock' => 30,
                'unit' => 'piece',
                'is_featured' => false,
                'short_description' => 'Snapdragon 8 Elite flagship killer with massive 6500mAh Titan battery and 120W charging.',
                'sizes' => '12GB/256GB Mars Orange, 16GB/512GB Galaxy Gray',
                'specifications' => "Battery: 6500mAh Solid Silicon-Carbon\nFast Charge: 120W GaN included in box\nUnderwater Mode: Submersible camera operation\nDisplay: Eco² OLED Plus display with 6000 nits peak\nWeight: 222g",
                'description' => "Unmatched battery endurance in an ultra-modern chassis, delivering 3 days of battery life on standard usage.",
                'images' => [
                    'https://images.unsplash.com/photo-1565849904461-04a58ad377e0?w=1000&auto=format&fit=crop&q=80',
                ]
            ],

            // CATEGORY 2: Laptops & Computers (10)
            [
                'category' => 'Laptops & Computers',
                'name' => 'MacBook Pro 16-inch M4 Max Space Black',
                'price' => 385000.00,
                'original_price' => 415000.00,
                'cost_price' => 345000.00,
                'stock' => 8,
                'unit' => 'piece',
                'is_featured' => true,
                'short_description' => '16-core CPU, 40-core GPU with Liquid Retina XDR Nano-Texture anti-glare display.',
                'sizes' => '48GB Unified RAM / 1TB SSD, 64GB Unified RAM / 2TB SSD',
                'specifications' => "Processor: Apple M4 Max (16-Core CPU, 40-Core GPU)\nUnified Memory: 48GB 410GB/s bandwidth\nDisplay: 16.2\" Liquid Retina XDR (1600 nits peak)\nPort Selection: 3x Thunderbolt 5, HDMI 2.1, SDXC, MagSafe 3\nBattery: 24 Hours continuous video streaming",
                'description' => "The absolute pinnacle of mobile workstation performance. Handles multi-stream 8K ProRes video and heavy local LLM AI inferences effortlessly.",
                'images' => [
                    'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=1000&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1611186871348-b1ce696e52c9?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Laptops & Computers',
                'name' => 'Dell XPS 16 OLED Precision Creator',
                'price' => 275000.00,
                'original_price' => 295000.00,
                'cost_price' => 240000.00,
                'stock' => 10,
                'unit' => 'piece',
                'is_featured' => false,
                'short_description' => 'Intel Core Ultra 9 with RTX 4070 8GB GDDR6 and 4K+ InfinityEdge OLED touch panel.',
                'sizes' => '32GB DDR5 / 1TB PCIe Gen4, 64GB DDR5 / 2TB PCIe Gen4',
                'specifications' => "CPU: Intel Core Ultra 9 185H (16 Cores, 22 Threads)\nGPU: NVIDIA GeForce RTX 4070 Laptop GPU 8GB\nScreen: 16.3\" 4K+ (3840 x 2400) OLED Touch 100% DCI-P3\nChassis: CNC machined aluminum with Gorilla Glass 3 palm rest\nAudio: Studio-tuned quad speakers with Waves MaxxAudio",
                'description' => "Precision-crafted from seamless aluminum and glass, offering desktop-replacement workstation power in a sleek 18mm chassis.",
                'images' => [
                    'https://images.unsplash.com/photo-1588872657578-7efd1f1555ed?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Laptops & Computers',
                'name' => 'ASUS ROG Zephyrus G16 OLED Gaming Beast',
                'price' => 260000.00,
                'original_price' => 280000.00,
                'cost_price' => 225000.00,
                'stock' => 11,
                'unit' => 'piece',
                'is_featured' => true,
                'short_description' => '2.5K 240Hz ROG Nebula OLED display with Slash Lighting customizable matrix lid.',
                'sizes' => '32GB LPDDR5X / 1TB SSD Eclipse Gray, 32GB / 2TB Platinum White',
                'specifications' => "Processor: AMD Ryzen AI 9 HX 370 (50 TOPS NPU)\nGraphics: NVIDIA GeForce RTX 4080 12GB GDDR6\nDisplay: 16\" 2.5K 240Hz 0.2ms ROG Nebula OLED G-SYNC\nWeight: 1.85 kg ultra-portable thin profile\nThermal: ROG Intelligent Cooling with vapor chamber",
                'description' => "Ultra-thin aluminum chassis gaming powerhouse equipped with a 240Hz OLED display that renders vivid colors and blazing reflex response times.",
                'images' => [
                    'https://images.unsplash.com/photo-1603302576837-37561b2e2302?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Laptops & Computers',
                'name' => 'Lenovo ThinkPad X1 Carbon Gen 12',
                'price' => 210000.00,
                'original_price' => 230000.00,
                'cost_price' => 185000.00,
                'stock' => 16,
                'unit' => 'piece',
                'is_featured' => false,
                'short_description' => 'Legendary carbon-fiber business Ultrabook weighing only 1.09kg with MIL-STD-810H durability.',
                'sizes' => '16GB / 512GB Black, 32GB / 1TB Carbon Fiber Weave',
                'specifications' => "CPU: Intel Core Ultra 7 155H vPro\nWeight: 1.09 kg (2.42 lbs)\nDisplay: 14\" 2.8K OLED 120Hz Eyesafe anti-reflective\nKeyboard: Spill-resistant iconic ThinkPad keyboard with TrackPoint\nSecurity: dTPM 2.0, Fingerprint reader, IR Presence Detection",
                'description' => "The premier choice for corporate executives, software architects, and traveling enterprise professionals who prioritize security and ergonomic typing.",
                'images' => [
                    'https://images.unsplash.com/photo-1541807084-5c52b6b3adef?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Laptops & Computers',
                'name' => 'MacBook Air 15-inch M3 Midnight',
                'price' => 168000.00,
                'original_price' => 180000.00,
                'cost_price' => 148000.00,
                'stock' => 20,
                'unit' => 'piece',
                'is_featured' => false,
                'short_description' => 'Fanless whisper-quiet design with 15.3-inch Liquid Retina display and 18-hour battery.',
                'sizes' => '16GB Unified RAM / 512GB SSD Midnight, 16GB / 512GB Starlight',
                'specifications' => "Chip: Apple M3 (8-core CPU, 10-core GPU, Hardware Ray Tracing)\nDisplay: 15.3\" Liquid Retina (500 nits, P3 Wide color)\nThickness: 11.5 mm ultra-thin profile\nCharging: MagSafe 3 with 35W Dual USB-C compact adapter\nAudio: Six-speaker sound system with force-cancelling woofers",
                'description' => "Combines a spacious 15-inch display with astonishing thinness. Silent, fanless operation keeps your desk serene during long work sprints.",
                'images' => [
                    'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Laptops & Computers',
                'name' => 'Razer Blade 14 Compact Esports Weapon',
                'price' => 245000.00,
                'original_price' => 265000.00,
                'cost_price' => 215000.00,
                'stock' => 10,
                'unit' => 'piece',
                'is_featured' => false,
                'short_description' => 'AMD Ryzen 9 8945HS with RTX 4070 packed into an anodized CNC aluminum black unibody.',
                'sizes' => '32GB DDR5 / 1TB Black, 32GB DDR5 / 1TB Mercury White',
                'specifications' => "Processor: AMD Ryzen 9 8945HS (8 Cores, 16 Threads, 5.2 GHz)\nGraphics: NVIDIA GeForce RTX 4070 8GB GDDR6 (140W TGP)\nDisplay: 14\" QHD+ 240Hz 16:10 (2560 x 1600)\nChassis: Precision CNC Anodized Aluminum\nKeyboard: Per-Key Razer Chroma RGB",
                'description' => "Uncompromising gaming potency crammed into a backpack-friendly 14-inch form factor that rivals full-sized desktop rigs.",
                'images' => [
                    'https://images.unsplash.com/photo-1603302576837-37561b2e2302?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Laptops & Computers',
                'name' => 'HP Spectre x360 14 2-in-1 OLED Convertible',
                'price' => 195000.00,
                'original_price' => 215000.00,
                'cost_price' => 170000.00,
                'stock' => 14,
                'unit' => 'piece',
                'is_featured' => false,
                'short_description' => '360-degree gem-cut hinge with 2.8K OLED touch panel and rechargeable magnetic stylus pen.',
                'sizes' => '16GB / 1TB Nightfall Black, 32GB / 2TB Slate Blue',
                'specifications' => "Form Factor: 360-degree 2-in-1 Convertible Laptop/Tablet\nDisplay: 14\" 2.8K 120Hz OLED Touch with Stylus input\nCPU: Intel Core Ultra 7 155H\nWebcam: 9MP AI wide-angle camera with physical privacy shutter\nPen: HP Rechargeable MPP2.0 Tilt Pen included",
                'description' => "Flawlessly transitions between high-powered clamshell typing and digital canvas sketching with zero lag.",
                'images' => [
                    'https://images.unsplash.com/photo-1588872657578-7efd1f1555ed?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Laptops & Computers',
                'name' => 'Microsoft Surface Pro 11 Copilot+ Snapdragon X Elite',
                'price' => 178000.00,
                'original_price' => 192000.00,
                'cost_price' => 155000.00,
                'stock' => 15,
                'unit' => 'piece',
                'is_featured' => false,
                'short_description' => 'Next-gen Copilot+ PC tablet with 45 TOPS NPU, OLED display, and all-day battery life.',
                'sizes' => '16GB / 512GB Sapphire, 32GB / 1TB Platinum Black',
                'specifications' => "SoC: Snapdragon X Elite (12 Cores, 45 TOPS Qualcomm Hexagon NPU)\nDisplay: 13\" PixelSense Flow OLED 120Hz (2880 x 1920)\nBattery: Up to 14 hours active web browsing\nKickstand: 165-degree friction hinge\nConnectivity: Dual USB4 / Thunderbolt 4 ports",
                'description' => "Blazing-fast instantaneous wakeup, silent cooling, and full native Windows on ARM application compatibility.",
                'images' => [
                    'https://images.unsplash.com/photo-1541807084-5c52b6b3adef?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Laptops & Computers',
                'name' => 'Alienware m18 R2 Desktop Replacement',
                'price' => 340000.00,
                'original_price' => 370000.00,
                'cost_price' => 300000.00,
                'stock' => 6,
                'unit' => 'piece',
                'is_featured' => false,
                'short_description' => 'Mammoth 18-inch 480Hz gaming titan with Intel i9-14900HX and RTX 4090 16GB.',
                'sizes' => '64GB DDR5 / 2TB NVMe Raid 0, 64GB DDR5 / 4TB NVMe Raid 0',
                'specifications' => "Display: 18\" FHD+ 480Hz 3ms ComfortView Plus\nProcessor: Intel Core i9-14900HX (24 Cores, 32 Threads, 5.8 GHz)\nGPU: NVIDIA GeForce RTX 4090 16GB GDDR6 (175W Max TGP)\nKeyboard: CherryMX ultra-low profile mechanical keys\nCooling: Element 31 thermal compound with quad fans",
                'description' => "Command uncompromising framerates on AAA titles at maxed ray tracing settings. Built with mechanical switches on every key.",
                'images' => [
                    'https://images.unsplash.com/photo-1603302576837-37561b2e2302?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Laptops & Computers',
                'name' => 'Keychron Q1 Max Wireless Custom Mechanical Keyboard',
                'price' => 24500.00,
                'original_price' => 28000.00,
                'cost_price' => 19500.00,
                'stock' => 35,
                'unit' => 'piece',
                'is_featured' => false,
                'short_description' => 'Full CNC machined 6063 aluminum body with double-gasket acoustic sound dampening.',
                'sizes' => 'Gateron Jupiter Red (Linear), Gateron Jupiter Brown (Tactile), Gateron Banana',
                'specifications' => "Layout: 75% Compact (82 Keys + Rotary Knob)\nConnectivity: 2.4GHz Wireless (1000Hz polling), Bluetooth 5.1, Type-C\nBody: CNC Aluminum with double-gasket acoustic foam\nKeycaps: Double-shot KSA PBT\nFirmware: QMK / VIA fully programmable key mapping",
                'description' => "Audiophile typing acoustics in a heavy 2.2kg solid aluminum body. Compatible with both macOS and Windows via hardware toggle.",
                'images' => [
                    'https://images.unsplash.com/photo-1587829741301-dc798b83add3?w=1000&auto=format&fit=crop&q=80',
                ]
            ],

            // CATEGORY 3: Audio & Studio Sound (10)
            [
                'category' => 'Audio & Studio Sound',
                'name' => 'Sony WH-1000XM5 Studio Noise Cancelling',
                'price' => 38500.00,
                'original_price' => 42000.00,
                'cost_price' => 31000.00,
                'stock' => 25,
                'unit' => 'piece',
                'is_featured' => true,
                'short_description' => 'Industry-leading noise cancellation powered by dual HD noise cancelling processor QN1.',
                'sizes' => 'Standard Black, Standard Silver, Midnight Blue',
                'specifications' => "Driver Unit: 30mm Carbon fiber composite dome\nFrequency Response: 4Hz - 40,000Hz (Hi-Res Audio)\nBattery Life: Up to 30 hours (ANC on), 40 hours (ANC off)\nCodecs: LDAC, AAC, SBC\nWeight: 250g ultra-lightweight soft fit leather",
                'description' => "Experience silence anywhere. Eight microphones and Auto NC Optimizer calibrate environmental noise cancellation in real-time.",
                'images' => [
                    'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=1000&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1484704849700-f032a568e944?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Audio & Studio Sound',
                'name' => 'AirPods Max 2024 Spatial Audio Type-C',
                'price' => 68000.00,
                'original_price' => 74000.00,
                'cost_price' => 58000.00,
                'stock' => 15,
                'unit' => 'piece',
                'is_featured' => true,
                'short_description' => 'Custom acoustic design with Apple-designed 40mm dynamic driver and computational H1 chip.',
                'sizes' => 'Midnight, Starlight, Blue, Purple, Orange',
                'specifications' => "Connector: USB-C lossless audio input & charging\nDriver: 40mm Apple-designed custom neodymium motor\nAudio Tech: Personalized Spatial Audio with dynamic head tracking\nEar Cushions: Acoustically engineered memory foam knit mesh canopy\nBattery: 20 hours with Active Noise Cancellation enabled",
                'description' => "Luxurious anodized aluminum ear cups and breathable mesh headband deliver studio fidelity with immersive 3D Spatial Audio.",
                'images' => [
                    'https://images.unsplash.com/photo-1546435770-a3e426bf472b?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Audio & Studio Sound',
                'name' => 'Bose QuietComfort Ultra Immersive Headphones',
                'price' => 44000.00,
                'original_price' => 48500.00,
                'cost_price' => 36000.00,
                'stock' => 18,
                'unit' => 'piece',
                'is_featured' => false,
                'short_description' => 'World-class active noise cancellation with breakthrough Bose Immersive Spatialized Audio.',
                'sizes' => 'Triple Black, White Smoke, Sandstone Gold',
                'specifications' => "Technology: Bose Immersive Audio spatial acoustic rendering\nNoise Modes: Quiet, Aware, and Immersion\nBattery Life: Up to 24 hours (18 hours with Immersive Audio)\nMicrophone: 10-Mic array for crystal clear phone calls\nMaterials: Plush protein leather cushions with cast aluminum yokes",
                'description' => "What you hear is placed right in front of you, making music feel more live and spacious than ever before.",
                'images' => [
                    'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Audio & Studio Sound',
                'name' => 'Sennheiser Momentum 4 Audiophile Wireless',
                'price' => 36000.00,
                'original_price' => 39900.00,
                'cost_price' => 29000.00,
                'stock' => 20,
                'unit' => 'piece',
                'is_featured' => false,
                'short_description' => 'Staggering 60-hour battery life with 42mm audiophile-inspired transducer system.',
                'sizes' => 'Graphite Black, Pearl White, Denim Special Edition',
                'specifications' => "Battery Playtime: Up to 60 hours continuous via Bluetooth with ANC\nTransducer: 42mm audiophile-grade acoustic drivers\nCodec: aptX Adaptive, aptX, AAC, SBC\nCharging: 10-minute quick charge yields 6 hours of playback\nEqualizer: Integrated 5-band sound personalization app",
                'description' => "Unmatched battery stamina allows you to circle the globe without needing to carry a charging cable.",
                'images' => [
                    'https://images.unsplash.com/photo-1484704849700-f032a568e944?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Audio & Studio Sound',
                'name' => 'Sony WF-1000XM5 True Wireless Earbuds',
                'price' => 27500.00,
                'original_price' => 31000.00,
                'cost_price' => 22000.00,
                'stock' => 30,
                'unit' => 'piece',
                'is_featured' => false,
                'short_description' => 'Dynamic Driver X with bone conduction voice pickup and polyurethane noise-isolation tips.',
                'sizes' => 'Standard Black, Platinum Silver',
                'specifications' => "Driver: 8.4mm Dynamic Driver X\nMicrophones: 3 Mics per earbud with dual feedback processors\nWaterproof: IPX4 splash resistant\nBattery: 8 hours per bud + 16 hours case (24 hours total)\nFeatures: Speak-to-Chat, Multipoint Bluetooth connection",
                'description' => "Astonishing clarity and instrument separation packed into miniature ergonomic earbuds that slip effortlessly into your pocket.",
                'images' => [
                    'https://images.unsplash.com/photo-1590658268037-6bf12165a8df?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Audio & Studio Sound',
                'name' => 'Marshall Stanmore III Bluetooth Home Speaker',
                'price' => 45000.00,
                'original_price' => 49500.00,
                'cost_price' => 37000.00,
                'stock' => 14,
                'unit' => 'piece',
                'is_featured' => true,
                'short_description' => 'Iconic vintage rock-and-roll styling with wide stereo soundstage and brass control knobs.',
                'sizes' => 'Vintage Black, Cream White, Brown Leatherette',
                'specifications' => "Amplifiers: One 50W Class D (Woofer) + Two 15W Class D (Tweeters)\nFrequency Range: 45Hz - 20,000Hz\nConnectivity: Bluetooth 5.2, 3.5mm Aux, RCA Phono input\nControls: Bass, Treble, and Volume analogue knobs\nDimensions: 350 x 203 x 188 mm",
                'description' => "Fills any living room with roaring bass, sparkling highs, and undeniable vintage aesthetics.",
                'images' => [
                    'https://images.unsplash.com/photo-1545454675-3531b543be5d?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Audio & Studio Sound',
                'name' => 'JBL PartyBox Stage 320 Portable Sound Beast',
                'price' => 62000.00,
                'original_price' => 68000.00,
                'cost_price' => 51000.00,
                'stock' => 8,
                'unit' => 'piece',
                'is_featured' => false,
                'short_description' => '240W RMS explosive JBL Pro Sound with synchronized multi-dimensional dynamic lightshow.',
                'sizes' => 'Standard Black with Telescopic Wheels',
                'specifications' => "Output Power: 240W RMS\nTransducers: 2 x 6.5\" Woofers + 2 x 1\" Dome Tweeters\nBattery: Replaceable Li-ion battery (up to 18 hours)\nInputs: Dual Mic & Guitar inputs with echo gain\nPortability: Built-in wide wheels and sturdy telescopic handle",
                'description' => "Transform any venue into a concert hall. Rugged wheels and splash-proof construction make outdoor beach parties seamless.",
                'images' => [
                    'https://images.unsplash.com/photo-1545454675-3531b543be5d?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Audio & Studio Sound',
                'name' => 'Shure SM7B Legendary Studio Vocal Microphone',
                'price' => 48000.00,
                'original_price' => 52000.00,
                'cost_price' => 39000.00,
                'stock' => 16,
                'unit' => 'piece',
                'is_featured' => false,
                'short_description' => 'Industry-standard broadcast dynamic cardioid microphone for podcasting and studio recording.',
                'sizes' => 'Standard XLR Black Matte',
                'specifications' => "Cartridge Type: Dynamic (moving coil)\nPolar Pattern: Cardioid\nFrequency Response: 50Hz - 20,000Hz\nShielding: Advanced electromagnetic hum rejection against PC monitors\nMounting: Integrated swivel bracket with captive nut",
                'description' => "The gold standard microphone used by Grammy-winning recording artists, professional broadcasters, and top tier podcasters worldwide.",
                'images' => [
                    'https://images.unsplash.com/photo-1590658268037-6bf12165a8df?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Audio & Studio Sound',
                'name' => 'Audio-Technica ATH-M50x Professional Studio Monitor',
                'price' => 17500.00,
                'original_price' => 19500.00,
                'cost_price' => 14000.00,
                'stock' => 30,
                'unit' => 'piece',
                'is_featured' => false,
                'short_description' => 'Critically acclaimed 45mm large-aperture drivers providing flat, authentic frequency response.',
                'sizes' => 'Professional Black, Gunmetal Limited Edition',
                'specifications' => "Driver: 45mm Neodymium with copper-clad aluminum voice coils\nFrequency Response: 15Hz - 28,000Hz\nEarcups: 90-degree swiveling earcups for one-ear monitoring\nCables Included: 1.2m coiled cable, 3.0m straight, and 1.2m short straight\nImpedance: 38 ohms",
                'description' => "Trusted by audio engineers and music producers for accurate sound mastering and tracking with zero artificial bass boost.",
                'images' => [
                    'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Audio & Studio Sound',
                'name' => 'Sonos Era 300 Dolby Atmos Spatial Speaker',
                'price' => 54000.00,
                'original_price' => 59000.00,
                'cost_price' => 44000.00,
                'stock' => 12,
                'unit' => 'piece',
                'is_featured' => false,
                'short_description' => 'Six acoustic drivers positioned front, sides, and top to project spatial audio wall-to-wall.',
                'sizes' => 'Matte Black, Matte White',
                'specifications' => "Audio Tech: Spatial Audio with Dolby Atmos\nAmplification: Six Class-D digital amplifiers\nMicrophones: Far-field microphone array with Trueplay room tuning\nConnectivity: Wi-Fi 6, Bluetooth 5.0, Apple AirPlay 2, USB-C Line-in\nVoice Control: Amazon Alexa and Sonos Voice Control built-in",
                'description' => "Unprecedented spatial immersion. Directs sound into every corner of the room, bouncing notes off ceilings for real 3D soundstages.",
                'images' => [
                    'https://images.unsplash.com/photo-1545454675-3531b543be5d?w=1000&auto=format&fit=crop&q=80',
                ]
            ],

            // CATEGORY 4: Smart Home & Robotics (10)
            [
                'category' => 'Smart Home & Robotics',
                'name' => 'RoboVac Ultra AI Laser Navigation Robot',
                'price' => 42000.00,
                'original_price' => 48000.00,
                'cost_price' => 33000.00,
                'stock' => 20,
                'unit' => 'piece',
                'is_featured' => true,
                'short_description' => '8000Pa extreme cyclone suction with LiDAR 3D spatial mapping and auto-cleaning mop dock.',
                'sizes' => 'Standard Matte White Dock, Carbon Black Dock',
                'specifications' => "Suction Power: 8000Pa HyperSuction\nNavigation: LDS Laser + 3D ToF Obstacle Avoidance\nBase Station: 60-day auto-empty dustbin + auto mop wash & dry\nBattery Capacity: 5200mAh (covers up to 3000 sq ft)\nSmart Integration: Alexa, Google Assistant, Apple HomeKit via Matter",
                'description' => "Completely hands-free home cleaning. Sweeps, vacuums, washes and hot-air dries its microfiber mops autonomously.",
                'images' => [
                    'https://images.unsplash.com/photo-1518770660439-4636190af475?w=1000&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1585338107529-13afc5f02586?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Smart Home & Robotics',
                'name' => 'Dyson V15 Detect Absolute Cordless Vacuum',
                'price' => 88000.00,
                'original_price' => 96000.00,
                'cost_price' => 74000.00,
                'stock' => 12,
                'unit' => 'piece',
                'is_featured' => true,
                'short_description' => 'Green laser reveals invisible microscopic dust with piezo sensor proof of deep cleaning.',
                'sizes' => 'Full Kit with 5 Specialized Tool Attachments',
                'specifications' => "Motor: Dyson Hyperdymium 125,000 rpm motor\nSuction: 230 Air Watts in Boost mode\nFiltration: Whole-machine HEPA filtration traps 99.99% particles down to 0.1 microns\nScreen: Real-time LCD particle count breakdown\nRuntime: Up to 60 minutes fade-free power",
                'description' => "Illuminates microscopic dust on hard floors that is completely invisible to the naked human eye.",
                'images' => [
                    'https://images.unsplash.com/photo-1558317374-067fb5f30001?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Smart Home & Robotics',
                'name' => 'Philips Hue Smart Ambiance Starter Kit',
                'price' => 18500.00,
                'original_price' => 21000.00,
                'cost_price' => 14500.00,
                'stock' => 25,
                'unit' => 'set',
                'is_featured' => false,
                'short_description' => '16 million colors with Hue Bridge hub and smart dimmer switch for home sync.',
                'sizes' => 'Kit with 3 E27 Bulbs + Hue Bridge, Kit with 4 GU10 Spotlights',
                'specifications' => "Color Capabilities: 16 Million Colors + 50,000 shades of warm-to-cool white\nHub: Zigbee Hue Bridge supports up to 50 lights\nLuminous Flux: 1100 lumens per bulb (75W equivalent)\nIntegration: Spotify music sync, PC screen mirror, HomeKit, Alexa\nLifetime: 25,000 hours rated durability",
                'description' => "Transform room ambiance with dynamic lighting themes that synchronize with movies, gaming, and ambient music.",
                'images' => [
                    'https://images.unsplash.com/photo-1550985543-f47f38aeee65?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Smart Home & Robotics',
                'name' => 'Aqara Smart Video Doorbell G4 Matter AI',
                'price' => 16500.00,
                'original_price' => 18900.00,
                'cost_price' => 13000.00,
                'stock' => 22,
                'unit' => 'piece',
                'is_featured' => false,
                'short_description' => 'Local AI facial recognition with 1080p wide-angle lens and HomeKit Secure Video.',
                'sizes' => 'Shadow Gray with Chime Repeater',
                'specifications' => "Resolution: 1080p Full HD with 162-degree ultra-wide FOV\nAI Capability: Local on-device facial recognition without subscription\nPower: Hardwired or 6x AA battery operation (up to 4 months)\nSmart Home: Apple HomeKit Secure Video, Matter, Alexa, Google\nStorage: Local MicroSD up to 512GB & free iCloud cloud recording",
                'description' => "Greets family members with personalized automation and alerts you immediately when courier parcels arrive at the doorstep.",
                'images' => [
                    'https://images.unsplash.com/photo-1558002038-1055907df827?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Smart Home & Robotics',
                'name' => 'Xiaomi Smart Air Purifier 4 Pro',
                'price' => 26000.00,
                'original_price' => 29500.00,
                'cost_price' => 21000.00,
                'stock' => 18,
                'unit' => 'piece',
                'is_featured' => false,
                'short_description' => 'CADR 500m³/h high-efficiency allergen and PM2.5 filtration for rooms up to 60m².',
                'sizes' => 'Standard White Tower',
                'specifications' => "Coverage: Rooms up to 60m² (645 sq ft)\nClean Air Delivery: 500m³/h CADR (Particle)\nFiltration: 3-in-1 High-Efficiency filter absorbs VOCs, formaldehyde, and pet dander\nSensors: Laser particle sensor (PM2.5 / PM10) + Temperature & Humidity\nNoise Level: Low 33.7 dB(A) Night Mode",
                'description' => "Purifies room air in under 15 minutes, removing pollen, dust mites, cooking odors, and urban smog effectively.",
                'images' => [
                    'https://images.unsplash.com/photo-1585338107529-13afc5f02586?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Smart Home & Robotics',
                'name' => 'Nest Learning Thermostat Pro 4th Gen',
                'price' => 32000.00,
                'original_price' => 36000.00,
                'cost_price' => 26000.00,
                'stock' => 14,
                'unit' => 'piece',
                'is_featured' => false,
                'short_description' => 'Polished stainless steel bezel with dynamic Farsight display and energy-saving AI algorithms.',
                'sizes' => 'Polished Silver, Matte Black, Polished Brass',
                'specifications' => "Display: 60% larger high-res LCD screen with borderless mirror glass\nLearning: Learns household heating/cooling schedules automatically in 7 days\nSensor Included: Wireless remote room temperature sensor\nCompatibility: Works with 95% of 24V central AC and heating systems\nProtocol: Matter enabled for universal smart home control",
                'description' => "Saves an estimated 15% on energy bills by automatically adjusting climate controls when the home is unoccupied.",
                'images' => [
                    'https://images.unsplash.com/photo-1558002038-1055907df827?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Smart Home & Robotics',
                'name' => 'SwitchBot Curtain Rod 3 Motorized Opener',
                'price' => 11500.00,
                'original_price' => 13500.00,
                'cost_price' => 9000.00,
                'stock' => 30,
                'unit' => 'piece',
                'is_featured' => false,
                'short_description' => 'Transforms regular curtain rods into smart automated drapes with quiet 25dB motor.',
                'sizes' => 'Rod 3 White (Single), Rod 3 Pair Pack (Double Curtains)',
                'specifications' => "Motor Power: Pushes up to 16kg (35 lbs) heavy blackout curtains\nQuietDrift Mode: Smooth silent movement at only 25dB\nPower Source: Built-in rechargeable battery with optional Solar Panel 3\nControl: Light sensor auto-open at sunrise, App, Remote, Voice\nInstallation: Installs in under 30 seconds without drilling",
                'description' => "Wake up naturally to morning sunlight by scheduling your bedroom curtains to glide open smoothly.",
                'images' => [
                    'https://images.unsplash.com/photo-1550985543-f47f38aeee65?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Smart Home & Robotics',
                'name' => 'Ultraloq U-Bolt Pro WiFi Smart Deadbolt',
                'price' => 24000.00,
                'original_price' => 27500.00,
                'cost_price' => 19000.00,
                'stock' => 16,
                'unit' => 'piece',
                'is_featured' => false,
                'short_description' => '6-in-1 keyless entry with 360-degree biometric fingerprint, anti-peep keypad, and auto-unlock.',
                'sizes' => 'Satin Nickel, Matte Black Finish',
                'specifications' => "Unlocking Methods: Fingerprint, Keypad, App, Auto-Unlock via GPS, Mechanical Key, Apple Watch\nSensor: Live biometric scanner (0.3s recognition speed)\nSecurity Rating: ANSI Grade 1 Commercial Highest Security\nConnectivity: Built-in 2.4GHz WiFi (no external bridge required)\nWeatherproofing: IP65 dust and heavy rainproof exterior",
                'description' => "Never fumble for door keys with grocery bags again. Unlocks automatically as your smartphone approaches the front entrance.",
                'images' => [
                    'https://images.unsplash.com/photo-1558002038-1055907df827?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Smart Home & Robotics',
                'name' => 'Breville Barista Touch Impress Espresso Machine',
                'price' => 145000.00,
                'original_price' => 160000.00,
                'cost_price' => 125000.00,
                'stock' => 5,
                'unit' => 'piece',
                'is_featured' => false,
                'short_description' => 'Touchscreen step-by-step barista guidance with assisted tamp and automated microfoam milk.',
                'sizes' => 'Brushed Stainless Steel, Black Truffle',
                'specifications' => "Display: Color touchscreen with custom beverage recipes\nTamping: Assisted 10kg tamp with auto dose correction\nHeating: ThermoJet heating system ready in 3 seconds\nMilk Frother: Auto MilQ system calibrated for dairy, oat, and almond milk\nGrinder: Baratza European Precision conical burrs with 30 settings",
                'description' => "Brings third-wave cafe specialty coffee into your kitchen with automated precision extraction and microfoam latte art.",
                'images' => [
                    'https://images.unsplash.com/photo-1517668808822-9ebb02f2a0e6?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Smart Home & Robotics',
                'name' => 'Govee RGBIC Glide Hexa Light Panels Pro',
                'price' => 21500.00,
                'original_price' => 24500.00,
                'cost_price' => 17000.00,
                'stock' => 20,
                'unit' => 'set',
                'is_featured' => false,
                'short_description' => '10 modular 3D gaming wall panels with independent RGBIC multi-color flowing gradient effects.',
                'sizes' => '10-Pack Hexagonal Panels Kit',
                'specifications' => "Quantity: 10 Interlocking Hexagonal Wall Panels\nLighting Tech: RGBIC with 3D edge glow design\nMusic Sync: 6 Music Reactive Visualizer modes\nGame Sync: Razer Chroma and DreamView PC sync\nMounting: Damage-free 3M adhesive backing plates included",
                'description' => "Create head-turning 3D lighting murals on gaming room and home office walls with millions of flowing color gradients.",
                'images' => [
                    'https://images.unsplash.com/photo-1550985543-f47f38aeee65?w=1000&auto=format&fit=crop&q=80',
                ]
            ],

            // CATEGORY 5: Gaming & Esports (10)
            [
                'category' => 'Gaming & Esports',
                'name' => 'PlayStation 5 Pro 2TB Console',
                'price' => 115000.00,
                'original_price' => 125000.00,
                'cost_price' => 99000.00,
                'stock' => 14,
                'unit' => 'piece',
                'is_featured' => true,
                'short_description' => 'PlayStation Spectral Super Resolution (PSSR) AI upscaling with advanced ray tracing.',
                'sizes' => '2TB SSD Glacier White',
                'specifications' => "Storage: 2TB High-Speed Custom NVMe SSD\nGPU: Upgraded RDNA GPU with 67% more Compute Units\nUpscaling: PlayStation Spectral Super Resolution (PSSR) ML\nFrame Rates: Supports 4K 120Hz & 8K displays\nController: DualSense Wireless Controller with Haptic Feedback included",
                'description' => "The most powerful console ever designed by Sony. Play games at higher fidelity without choosing between Performance and Fidelity modes.",
                'images' => [
                    'https://images.unsplash.com/photo-1606813907291-d86efa9b94db?w=1000&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1607604276583-eef5d076aa5f?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Gaming & Esports',
                'name' => 'Logitech G Pro X Superlight 2 Lightspeed Mouse',
                'price' => 18500.00,
                'original_price' => 21000.00,
                'cost_price' => 14500.00,
                'stock' => 28,
                'unit' => 'piece',
                'is_featured' => true,
                'short_description' => '60-gram featherlight esports mouse with 44,000 DPI HERO 2 sensor and hybrid optical switches.',
                'sizes' => 'Matte Black, Pure White, Magenta Pink',
                'specifications' => "Weight: 60g Ultra-lightweight\nSensor: HERO 2 (44,000 DPI, 888 IPS, 88G acceleration)\nSwitches: LIGHTFORCE Hybrid Optical-Mechanical\nPolling Rate: 4000Hz / 8000Hz wireless polling\nBattery Life: Up to 95 hours constant motion",
                'description' => "Developed alongside elite counter-strike and valorant professionals to eliminate all drag and latency in twitch reflex gameplay.",
                'images' => [
                    'https://images.unsplash.com/photo-1615663245857-ac93bb7c39e7?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Gaming & Esports',
                'name' => 'Wooting 60HE+ Rapid Trigger Analog Keyboard',
                'price' => 29500.00,
                'original_price' => 33000.00,
                'cost_price' => 24000.00,
                'stock' => 15,
                'unit' => 'piece',
                'is_featured' => false,
                'short_description' => 'Hall Effect magnetic switches with 0.1mm adjustable actuation and instant Rapid Trigger reset.',
                'sizes' => 'Gateron Lekker Linear 60HE+',
                'specifications' => "Switches: Lekker Hall Effect Magnetic Analog Switches\nActuation Range: Adjustable from 0.1mm to 4.0mm in 0.1mm steps\nFeature: Rapid Trigger (instantaneous reset without travel limit)\nPolling: 1000Hz with sub-1ms matrix scan\nForm Factor: 60% Compact with aluminum switch plate",
                'description' => "Revolutionized tactical FPS movement. Perform counter-strafing with immediate mechanical stopping precision.",
                'images' => [
                    'https://images.unsplash.com/photo-1587829741301-dc798b83add3?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Gaming & Esports',
                'name' => 'SteelSeries Arctis Nova Pro Wireless Headset',
                'price' => 42000.00,
                'original_price' => 46500.00,
                'cost_price' => 34000.00,
                'stock' => 18,
                'unit' => 'piece',
                'is_featured' => false,
                'short_description' => 'Nova Pro Acoustic System with multi-system Base Station and hot-swappable dual battery system.',
                'sizes' => 'Standard Black (PC / PlayStation), Xbox Multi-System White',
                'specifications' => "Drivers: Premium High Fidelity neodymium drivers (10 - 40,000 Hz)\nWireless: Simultaneous 2.4GHz lossless & Bluetooth 5.0\nBattery: Infinity Power System (2 hot-swappable batteries, unlimited play)\nBase Station: OLED display with dual USB inputs for PC and Console switching\nMicrophone: ClearCast Gen 2 bidirectional noise-cancelling with AI Sonar",
                'description' => "Never plug in a cable to recharge. Swap the depleted ear-cup battery with the charged station battery in seconds mid-game.",
                'images' => [
                    'https://images.unsplash.com/photo-1546435770-a3e426bf472b?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Gaming & Esports',
                'name' => 'Nintendo Switch OLED Mario Red Edition',
                'price' => 38000.00,
                'original_price' => 41000.00,
                'cost_price' => 32000.00,
                'stock' => 24,
                'unit' => 'piece',
                'is_featured' => false,
                'short_description' => 'Vibrant 7-inch OLED screen with wide adjustable kickstand, 64GB storage, and wired LAN dock.',
                'sizes' => 'Mario Red Special Edition, Neon Blue/Red, White OLED',
                'specifications' => "Display: 7.0\" Multi-Touch OLED (1280 x 720 handheld / 1080p docked)\nInternal Storage: 64GB (expandable via MicroSD up to 2TB)\nAudio: Enhanced on-board speakers for handheld mode\nBattery: 4.5 to 9 hours gameplay depending on title\nWeight: 420g with Joy-Con attached",
                'description' => "Enjoy favorite couch co-op games and legendary adventures anytime, anywhere on a vibrant 7-inch OLED panel.",
                'images' => [
                    'https://images.unsplash.com/photo-1607604276583-eef5d076aa5f?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Gaming & Esports',
                'name' => 'Elgato Stream Deck MK.2 Production Console',
                'price' => 19500.00,
                'original_price' => 22000.00,
                'cost_price' => 15500.00,
                'stock' => 22,
                'unit' => 'piece',
                'is_featured' => false,
                'short_description' => '15 customizable LCD keys for one-touch studio switching, audio control, and macro actions.',
                'sizes' => 'Matte Black with 45-degree Desktop Stand, White Edition',
                'specifications' => "Keys: 15 customizable color LCD keys with tactile feedback\nFaceplate: Detachable magnetic faceplate for custom artwork\nInterface: USB 2.0 Type-C\nCompatibility: OBS Studio, Twitch, YouTube, Spotify, Discord, Philips Hue\nSoftware: Stream Deck 6.0 with multi-action macro chains",
                'description' => "Streamline live streaming and multimedia workflows. Trigger scenes, mute microphones, launch soundboards, and post social updates with single key taps.",
                'images' => [
                    'https://images.unsplash.com/photo-1615663245857-ac93bb7c39e7?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Gaming & Esports',
                'name' => 'Secretlab TITAN Evo 2024 Ergonomic Gaming Chair',
                'price' => 64000.00,
                'original_price' => 70000.00,
                'cost_price' => 52000.00,
                'stock' => 10,
                'unit' => 'piece',
                'is_featured' => true,
                'short_description' => 'NEO Hybrid Leatherette with 4-way L-ADAPT internal lumbar and magnetic head pillow.',
                'sizes' => 'Regular (Fits 170-189cm / <100kg), XL (Fits 181-205cm / 80-180kg)',
                'specifications' => "Upholstery: Secretlab NEO Hybrid Leatherette (12x more durable)\nLumbar: 4-Way L-ADAPT dynamic internal lumbar support system\nArmrests: Full-metal 4D armrests with CloudSwap magnetic replacement tops\nPillow: Magnetic memory foam head pillow with cooling gel layer\nRecline: 165-degree tilt mechanism with multi-tilt lock",
                'description' => "Engineered for 12-hour marathon esports sessions. Provides ergonomic spinal alignment and luxurious materials.",
                'images' => [
                    'https://images.unsplash.com/photo-1598550476439-6847785fcea6?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Gaming & Esports',
                'name' => 'Xbox Series X 1TB Velocity Console',
                'price' => 78000.00,
                'original_price' => 85000.00,
                'cost_price' => 67000.00,
                'stock' => 16,
                'unit' => 'piece',
                'is_featured' => false,
                'short_description' => '12 Teraflops of raw processing power with Quick Resume and 4K 120 FPS game pass access.',
                'sizes' => '1TB Carbon Black Standalone',
                'specifications' => "Performance: 12.15 TFLOPS AMD RDNA 2 GPU\nCPU: 8-Core AMD Zen 2 at 3.8 GHz\nMemory: 16GB GDDR6 with 320-bit wide bus\nStorage: 1TB Custom NVMe SSD with Velocity Architecture\nDrive: 4K UHD Blu-ray drive included",
                'description' => "Seamlessly switch between multiple games in seconds with Quick Resume. Backward compatible across four generations of Xbox titles.",
                'images' => [
                    'https://images.unsplash.com/photo-1606813907291-d86efa9b94db?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Gaming & Esports',
                'name' => 'Artisan Hayate Otsu FX Soft Gaming Mousepad',
                'price' => 9500.00,
                'original_price' => 11500.00,
                'cost_price' => 7200.00,
                'stock' => 35,
                'unit' => 'piece',
                'is_featured' => false,
                'short_description' => 'Japanese engineered jacquard woven cloth surface with locked stitched borders.',
                'sizes' => 'XL (490 x 420 x 4mm) Black, XL Wine Red',
                'specifications' => "Origin: Made in Japan\nSurface: High-density Jacquard weave (balanced speed and micro-stopping)\nMid-layer: Single-bubble closed cell rubber foam (Soft hardness)\nBase: Natural suction grip anti-slip foundation\nEdge: Ultra-fine precision stitched edge lower than surface",
                'description' => "Recognized by global FPS professionals as the finest mousepad in the world. Humidity-resistant glide guarantees uniform tracking across seasons.",
                'images' => [
                    'https://images.unsplash.com/photo-1615663245857-ac93bb7c39e7?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Gaming & Esports',
                'name' => 'DualSense Edge Wireless Pro Controller',
                'price' => 28500.00,
                'original_price' => 32000.00,
                'cost_price' => 23500.00,
                'stock' => 20,
                'unit' => 'piece',
                'is_featured' => false,
                'short_description' => 'Replaceable stick modules, remap back buttons, and adjustable trigger stops for PS5.',
                'sizes' => 'White/Black with Hard Carrying Case',
                'specifications' => "Modules: Replaceable analog stick modules (sold separately for lifetime wear)\nTriggers: 3-position adjustable trigger stop sliders\nBack Buttons: Two swappable back paddle sets (half-dome & lever)\nProfiles: On-the-fly dedicated Fn button profile switching\nAccessories: Braided USB cable with lockable connector housing",
                'description' => "Built specifically for high performance and customization. Tune stick deadzones, trigger sensitivity, and vibration strength precisely.",
                'images' => [
                    'https://images.unsplash.com/photo-1607604276583-eef5d076aa5f?w=1000&auto=format&fit=crop&q=80',
                ]
            ],

            // CATEGORY 6: Wearable & Health Tech (10)
            [
                'category' => 'Wearable & Health Tech',
                'name' => 'Apple Watch Ultra 2 Titanium Ocean Band',
                'price' => 112000.00,
                'original_price' => 124000.00,
                'cost_price' => 96000.00,
                'stock' => 16,
                'unit' => 'piece',
                'is_featured' => true,
                'short_description' => '49mm aerospace grade titanium case with 3000-nit screen and dual-frequency GPS.',
                'sizes' => '49mm Natural Titanium with White Ocean Band, 49mm with Black Trail Loop',
                'specifications' => "Case: 49mm Aerospace-grade Titanium\nDisplay: Sapphire crystal 3000 nits Always-On Retina\nGPS: Precision dual-frequency L1 & L5 GPS\nWaterproof: EN13319 scuba diving certified to 40 meters (WR100)\nBattery: Up to 36 hours normal use (72 hours Low Power Mode)",
                'description' => "Crafted for endurance athletes, outdoor adventurers, and deep ocean divers. Includes 86dB emergency siren and dive computer sensors.",
                'images' => [
                    'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=1000&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1546868871-7041f2a55e12?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Wearable & Health Tech',
                'name' => 'Galaxy Watch Ultra 47mm LTE Titanium',
                'price' => 84000.00,
                'original_price' => 92000.00,
                'cost_price' => 71000.00,
                'stock' => 18,
                'unit' => 'piece',
                'is_featured' => false,
                'short_description' => 'Cushion-design titanium body with BioActive sensor, dual-frequency GPS and 100-hour battery.',
                'sizes' => '47mm Titanium Gray with Marine Band, 47mm Titanium White',
                'specifications' => "Processor: Exynos W1000 (3nm 5-Core)\nSensors: BioActive Sensor (ECG, Blood Pressure, BIA body fat composition, Vascular AGEs)\nWater Resistance: 10 ATM + IP68 rating\nBattery: 590mAh (up to 100 hours power saving mode)\nOperating System: Wear OS 5 with One UI 6 Watch",
                'description' => "Rugged titanium defense engineered to withstand extreme temperatures from -20°C up to 55°C and altitudes up to 9000m.",
                'images' => [
                    'https://images.unsplash.com/photo-1508685096489-7aacd43bd3b1?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Wearable & Health Tech',
                'name' => 'Garmin Fenix 8 Solar Sapphire Multisport',
                'price' => 125000.00,
                'original_price' => 138000.00,
                'cost_price' => 108000.00,
                'stock' => 10,
                'unit' => 'piece',
                'is_featured' => false,
                'short_description' => 'Power Sapphire solar charging lens providing up to 28 days of uninterrupted battery.',
                'sizes' => '47mm Carbon Gray DLC Titanium, 51mm Titanium with Chestnut Leather',
                'specifications' => "Display: 1.3\" Always-on Memory-in-Pixel with solar absorption ring\nMaps: Preloaded TopoActive topographic maps with dynamic round-trip routing\nFlashlight: Built-in multi-LED variable white and red strobe flashlight\nSensors: Elevate Gen 5 Heart Rate, Pulse Ox, SatIQ multi-band GNSS\nMic & Speaker: On-board speaker and voice assistant control",
                'description' => "The premier expedition smartwatch. Harnesses ambient sunlight to prolong battery life for weeks in remote wilderness trails.",
                'images' => [
                    'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Wearable & Health Tech',
                'name' => 'Oura Ring Gen 4 Smart Health Ring',
                'price' => 45000.00,
                'original_price' => 49900.00,
                'cost_price' => 38000.00,
                'stock' => 20,
                'unit' => 'piece',
                'is_featured' => true,
                'short_description' => 'Lightweight titanium smart ring with continuous body temperature, sleep staging, and HRV score.',
                'sizes' => 'Size US 8 Brushed Silver, Size US 9 Stealth Black, Size US 10 Gold, Size US 11 Rose Gold',
                'specifications' => "Material: Lightweight Titanium with PVD coating (weighs under 5 grams)\nSensors: 18 Dual-color photoplethysmography (PPG) sensors\nBattery: 5 to 8 days per charge with wireless dock\nWater Resistance: 100 meters (swimming & sauna proof)\nMetrics: Sleep stages, Readiness score, Daytime stress, Cycle tracking, Cardiovascular age",
                'description' => "Discreet health monitoring on your finger where pulse readings are clearest. Free from screens and distracting vibrations.",
                'images' => [
                    'https://images.unsplash.com/photo-1605100804763-247f67b3557e?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Wearable & Health Tech',
                'name' => 'Whoop 4.0 12-Month Performance Strap',
                'price' => 32000.00,
                'original_price' => 35000.00,
                'cost_price' => 27000.00,
                'stock' => 25,
                'unit' => 'piece',
                'is_featured' => false,
                'short_description' => 'Screenless human performance tracker monitoring strain, recovery, and sleep debt.',
                'sizes' => 'Onyx Black SuperKnit Band with 12-Month Membership',
                'specifications' => "Sensor: 5 LEDs (3 green, 1 red, 1 infrared) + 4 photodiodes\nCharging: Wireless slide-on battery pack (charge while wearing)\nWeight: Ultra-light 28 grams\nMetrics: Daily Strain (0-21 score), Sleep Performance %, Recovery score\nWaterproof: IP68 rated to 10 meters",
                'description' => "Trusted by Olympic athletes and Formula 1 drivers to calibrate training exertion and prevent biological overtraining.",
                'images' => [
                    'https://images.unsplash.com/photo-1508685096489-7aacd43bd3b1?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Wearable & Health Tech',
                'name' => 'Apple Watch Series 10 Jet Black Aluminum',
                'price' => 64000.00,
                'original_price' => 69000.00,
                'cost_price' => 54000.00,
                'stock' => 22,
                'unit' => 'piece',
                'is_featured' => false,
                'short_description' => 'Thinnest Apple Watch ever with 40% brighter wide-angle OLED display and sleep apnea detection.',
                'sizes' => '42mm Jet Black Sport Band, 46mm Jet Black Sport Band, 46mm Rose Gold',
                'specifications' => "Thickness: 9.7 mm (10% thinner than Series 9)\nDisplay: Wide-angle OLED screen (brighter when viewed off-axis)\nHealth Features: Sleep Apnea notifications, ECG app, Blood Oxygen, Fall Detection\nCharging: 0 to 80% fast charging in just 30 minutes\nChip: S10 SiP with 4-core Neural Engine",
                'description' => "Redesigned with softer curved edges and a mirror-like Jet Black aluminum polish. Detects subtle sleep apnea patterns.",
                'images' => [
                    'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Wearable & Health Tech',
                'name' => 'Huawei Watch Ultimate Expedition Voyage',
                'price' => 98000.00,
                'original_price' => 108000.00,
                'cost_price' => 84000.00,
                'stock' => 8,
                'unit' => 'piece',
                'is_featured' => false,
                'short_description' => 'Zirconium-based liquid metal chassis with dual-color ceramic bezel and 100m dive rating.',
                'sizes' => 'Voyage Blue with Titanium Link Bracelet & Extra Rubber Strap',
                'specifications' => "Case Material: Zirconium-based Liquid Metal (4.5x stronger, 2.5x harder than titanium)\nBezel: Nano-tech Ceramic Bezel\nGlass: 2.3mm Sapphire Crystal cover\nDiving: 100-meter technical scuba diving with Buhlmann decompression model\nBattery: 14 days typical battery life",
                'description' => "Crafted from liquid metal alloy typically reserved for aerospace turbines. Combines haute horlogerie with extreme dive safety tools.",
                'images' => [
                    'https://images.unsplash.com/photo-1508685096489-7aacd43bd3b1?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Wearable & Health Tech',
                'name' => 'Xiaomi Smart Band 9 Pro AMOLED Tracker',
                'price' => 7500.00,
                'original_price' => 8900.00,
                'cost_price' => 5800.00,
                'stock' => 45,
                'unit' => 'piece',
                'is_featured' => false,
                'short_description' => '1.74-inch 60Hz AMOLED screen with built-in standalone GNSS satellite positioning.',
                'sizes' => 'Midnight Black, Moonlight Silver, Rose Gold',
                'specifications' => "Display: 1.74\" AMOLED 60Hz (1200 nits auto-brightness)\nGPS: Independent 5-satellite GNSS chip (run without phone)\nSensors: Upgraded 4-channel PPG sensor (heart rate & SpO2)\nBattery Life: Up to 21 days standard use\nWeight: 24.5g ultra-slim featherweight aluminum frame",
                'description' => "Offers flagship visual fluidity and independent GPS route tracking at an accessible price point.",
                'images' => [
                    'https://images.unsplash.com/photo-1546868871-7041f2a55e12?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Wearable & Health Tech',
                'name' => 'Withings ScanWatch 2 Medical Grade Hybrid',
                'price' => 46000.00,
                'original_price' => 51000.00,
                'cost_price' => 38000.00,
                'stock' => 12,
                'unit' => 'piece',
                'is_featured' => false,
                'short_description' => 'Mechanical watch hands over PMOLED screen with 24/7 baseline temperature and medical ECG.',
                'sizes' => '38mm White Face / Rose Gold, 42mm Black Face / Stainless Steel',
                'specifications' => "Sensors: TempTech24/7 module, 1-lead medical ECG (atrial fibrillation detection), SpO2\nHands: Real mechanical analog hands with sub-dial\nBattery Life: Up to 30 days on a single magnetic recharge\nWaterproof: 5 ATM (50 meters)\nApp: Withings Health Mate (clinically validated reports)",
                'description' => "Timeless Swiss-style luxury watch exterior concealing cutting-edge medical sensors certified to detect silent cardiac arrhythmias.",
                'images' => [
                    'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Wearable & Health Tech',
                'name' => 'Coros Pace 3 Lightweight Marathon GPS',
                'price' => 31000.00,
                'original_price' => 34500.00,
                'cost_price' => 25000.00,
                'stock' => 20,
                'unit' => 'piece',
                'is_featured' => false,
                'short_description' => 'Only 30g with nylon band, dual-frequency satellite tracking, and 38-hour full GPS battery.',
                'sizes' => 'White with Breathable Nylon Band, Black with Silicone Strap',
                'specifications' => "Weight: 30 grams with nylon strap (lightest in its class)\nGPS Battery: 38 hours continuous all-systems GPS tracking\nScreen: 1.2\" Transflective Memory LCD readable in direct bright sunlight\nSensors: Optical heart rate, barometric altimeter, pulse oximeter\nTraining: Coros EvoLab personalized race pace predictor",
                'description' => "The chosen tool for long-distance marathoners. Barely noticeable on the wrist while recording pinpoint GPS splits.",
                'images' => [
                    'https://images.unsplash.com/photo-1508685096489-7aacd43bd3b1?w=1000&auto=format&fit=crop&q=80',
                ]
            ],

            // CATEGORY 7: Cameras & Drones (10)
            [
                'category' => 'Cameras & Drones',
                'name' => 'DJI Mini 4 Pro Fly More Combo Plus Drone',
                'price' => 135000.00,
                'original_price' => 148000.00,
                'cost_price' => 116000.00,
                'stock' => 12,
                'unit' => 'set',
                'is_featured' => true,
                'short_description' => 'Omnidirectional obstacle sensing, 4K/60fps HDR true vertical video, and 45-min flight battery.',
                'sizes' => 'Fly More Combo with RC 2 Screen Controller & 3 Batteries',
                'specifications' => "Weight: Under 249 grams (regulatory friendly)\nCamera: 1/1.3\" CMOS sensor (4K/60fps HDR, 4K/100fps slow motion)\nObstacle Avoidance: Omnidirectional active obstacle sensing with APAS 5.0\nTransmission: DJI O4 HD video transmission up to 20 km range\nFlight Time: Up to 45 minutes with Intelligent Flight Battery Plus",
                'description' => "Capture breathtaking cinematic aerial perspectives. Compact folding design fits into a jacket pocket for lightweight hiking.",
                'images' => [
                    'https://images.unsplash.com/photo-1508614589041-895b88991e3e?w=1000&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1527977966376-1c8408f9f108?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Cameras & Drones',
                'name' => 'Sony Alpha 7 IV Full-Frame Hybrid Camera',
                'price' => 245000.00,
                'original_price' => 268000.00,
                'cost_price' => 218000.00,
                'stock' => 8,
                'unit' => 'piece',
                'is_featured' => true,
                'short_description' => '33MP Exmor R sensor with BIONZ XR processing, 4K 60p 10-bit 4:2:2 video, and real-time eye AF.',
                'sizes' => 'Body Only, Kit with 28-70mm Lens',
                'specifications' => "Sensor: 33.0 Megapixel Full-Frame Back-Illuminated Exmor R CMOS\nProcessor: BIONZ XR (8x processing power)\nAutofocus: 759 Phase-detection points with real-time human/animal/bird eye tracking\nVideo: 4K 60p recording, 10-bit 4:2:2, S-Cinetone color profile\nStabilization: 5.5-step 5-axis in-body image stabilization (IBIS)",
                'description' => "The definitive benchmark hybrid camera for professional wedding photographers, commercial videographers, and content creators.",
                'images' => [
                    'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Cameras & Drones',
                'name' => 'Fujifilm X100VI Digital Film Camera',
                'price' => 185000.00,
                'original_price' => 210000.00,
                'cost_price' => 165000.00,
                'stock' => 6,
                'unit' => 'piece',
                'is_featured' => true,
                'short_description' => '40.2MP X-Trans CMOS 5 HR with 6.0-stop IBIS, 23mm F2.0 prime lens, and 20 Film Simulations.',
                'sizes' => 'Classic Silver, Stealth Black Edition',
                'specifications' => "Sensor: 40.2MP X-Trans CMOS 5 HR sensor\nLens: Fixed 23mm F2.0 II (35mm full-frame equivalent)\nStabilization: In-body 5-axis 6.0 stops IBIS\nViewfinder: Hybrid Optical (OVF) and Electronic (EVF) viewfinder\nFilm Simulations: 20 built-in recipes including REALA ACE and Classic Chrome",
                'description' => "The most viral and sought-after street camera in the world. Delivers unmistakable analog film tones directly out of camera without editing.",
                'images' => [
                    'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Cameras & Drones',
                'name' => 'DJI Osmo Pocket 3 Creator Combo 4K/120',
                'price' => 68000.00,
                'original_price' => 74000.00,
                'cost_price' => 58000.00,
                'stock' => 18,
                'unit' => 'set',
                'is_featured' => false,
                'short_description' => '1-inch CMOS sensor with 2-inch rotatable OLED screen and 3-axis mechanical gimbal stabilization.',
                'sizes' => 'Creator Combo with DJI Mic 2 Transmitter & Battery Handle',
                'specifications' => "Sensor: 1-inch CMOS sensor (native 4K/120fps slow-motion)\nGimbal: 3-Axis mechanical stabilization (zero camera shake)\nScreen: 2-inch Rotatable OLED touchscreen (horizontal to vertical in 0.5s)\nColor Profile: 10-bit D-Log M and HLG\nAudio: Three-mic array with omnidirectional audio and wireless mic receiver",
                'description' => "Pocket-sized Hollywood stabilization. Rotate the OLED screen to power on and shoot horizontal YouTube or vertical TikTok videos instantly.",
                'images' => [
                    'https://images.unsplash.com/photo-1527977966376-1c8408f9f108?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Cameras & Drones',
                'name' => 'GoPro HERO 13 Black Action Camera',
                'price' => 48000.00,
                'original_price' => 53000.00,
                'cost_price' => 41000.00,
                'stock' => 20,
                'unit' => 'piece',
                'is_featured' => false,
                'short_description' => '5.3K 60fps video with HyperSmooth 6.0 stabilization and HB-Series automatic lens detection.',
                'sizes' => 'Standard Bundle with 1900mAh Enduro Battery',
                'specifications' => "Video Resolution: 5.3K 60fps, 4K 120fps, 2.7K 240fps\nSensor: 1/1.9\" 8:7 aspect ratio (reframe horizontal or vertical freely)\nStabilization: HyperSmooth 6.0 with 360-degree Horizon Lock\nWaterproofing: Rugged submersible to 10m (33ft) without waterproof housing\nGPS: Onboard GPS telemetry stickers supported",
                'description' => "Virtually indestructible action camera engineered for scuba diving, motocross jumps, and extreme downhill snowboarding.",
                'images' => [
                    'https://images.unsplash.com/photo-1527977966376-1c8408f9f108?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Cameras & Drones',
                'name' => 'Canon EOS R6 Mark II Mirrorless Camera',
                'price' => 260000.00,
                'original_price' => 285000.00,
                'cost_price' => 230000.00,
                'stock' => 7,
                'unit' => 'piece',
                'is_featured' => false,
                'short_description' => '24.2MP full-frame sensor capable of 40 fps continuous electronic shooting with Dual Pixel CMOS AF II.',
                'sizes' => 'Body Only Black',
                'specifications' => "Burst Shooting: Up to 40 fps electronic shutter with full AF/AE tracking\nVideo: 6K oversampled uncropped 4K 60p 10-bit Canon Log 3\nAF System: Dual Pixel CMOS AF II with deep learning subject recognition\nLow Light: AF operates down to -6.5 EV in pitch darkness\nSlots: Dual UHS-II SD card slots",
                'description' => "Freeze split-second wildlife action and high-speed sports with unprecedented 40 fps silent burst performance.",
                'images' => [
                    'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Cameras & Drones',
                'name' => 'DJI Air 3S Dual-Camera Travel Drone',
                'price' => 165000.00,
                'original_price' => 179000.00,
                'cost_price' => 142000.00,
                'stock' => 9,
                'unit' => 'set',
                'is_featured' => false,
                'short_description' => '1-inch CMOS primary camera paired with 70mm medium telephoto and nightscape LiDAR sensing.',
                'sizes' => 'Fly More Combo with RC 2 Controller',
                'specifications' => "Cameras: 1\" 50MP Wide (24mm) + 1/1.3\" 48MP Medium Telephoto (70mm 3x optical)\nNight Safety: Forward-facing LiDAR for obstacle sensing in pitch dark\nTransmission: DJI O4 10-bit video up to 20 km\nMax Flight Time: Up to 45 minutes per battery\nInternal Storage: 42GB built-in memory without needing SD card",
                'description' => "Offers two distinct camera perspectives from the sky. Compress subjects against mountain backdrops using the 3x medium telephoto lens.",
                'images' => [
                    'https://images.unsplash.com/photo-1508614589041-895b88991e3e?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Cameras & Drones',
                'name' => 'Insta360 X4 8K 360 Action Camera',
                'price' => 58000.00,
                'original_price' => 64000.00,
                'cost_price' => 49000.00,
                'stock' => 16,
                'unit' => 'piece',
                'is_featured' => false,
                'short_description' => 'Immersive 8K 30fps 360-degree capture with invisible selfie stick effect and removable lens guards.',
                'sizes' => 'Standard Bundle, Motorcycle Kit with Heavy Clamp',
                'specifications' => "Resolution: 8K 30fps / 5.7K 60fps 360-degree video\nSingle Lens Mode: 4K 60fps wide angle action camera operation\nBattery: 2290mAh battery (up to 135 minutes recording)\nDisplay: 2.5\" Gorilla Glass durable responsive touchscreen\nAudio: 4 Microphones with Wind Guard algorithm",
                'description' => "Shoot first, frame later in the mobile app. The invisible selfie stick disappears completely, creating third-person drone perspectives.",
                'images' => [
                    'https://images.unsplash.com/photo-1527977966376-1c8408f9f108?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Cameras & Drones',
                'name' => 'Sony FE 24-70mm F2.8 GM II G Master Lens',
                'price' => 220000.00,
                'original_price' => 239000.00,
                'cost_price' => 195000.00,
                'stock' => 10,
                'unit' => 'piece',
                'is_featured' => false,
                'short_description' => 'The world\'s lightest F2.8 standard zoom lens with four XD linear focus motors.',
                'sizes' => 'Sony E-Mount Full Frame',
                'specifications' => "Focal Length: 24-70mm standard zoom\nMax Aperture: Constant F2.8\nElements: 5 Aspherical (including 2 XA extreme aspherical) + 2 ED elements\nFocus Motors: Four XD (extreme dynamic) Linear Motors\nWeight: 695g (22% lighter than generation 1)",
                'description' => "Corner-to-corner resolving sharpness matching prime lenses across the entire zoom range. Virtually zero focus breathing during video.",
                'images' => [
                    'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Cameras & Drones',
                'name' => 'DJI RS 4 Pro Gimbal Stabilizer Combo',
                'price' => 88000.00,
                'original_price' => 96000.00,
                'cost_price' => 75000.00,
                'stock' => 11,
                'unit' => 'set',
                'is_featured' => false,
                'short_description' => 'Carbon fiber 3-axis camera gimbal with 4.5kg payload capacity and automated 2nd gen axis locks.',
                'sizes' => 'Pro Combo with Focus Pro Motor & Image Transmitter',
                'specifications' => "Payload Capacity: 4.5 kg (10 lbs) supports cinema rigs\nArms: Carbon fiber roll and pan axis arms with Teflon coating\nMotors: 20% torque increase over RS 3 Pro\nAuto-Locks: 2nd Gen automated axis locks power on/off in 1 second\nBattery: Up to 29 hours with high-capacity battery grip",
                'description' => "Smooth single-operator tracking shots with heavy cinema bodies, cinema zoom lenses, and wireless follow-focus motors.",
                'images' => [
                    'https://images.unsplash.com/photo-1508614589041-895b88991e3e?w=1000&auto=format&fit=crop&q=80',
                ]
            ],

            // CATEGORY 8: Cables & Charging Gear (10)
            [
                'category' => 'Cables & Charging Gear',
                'name' => 'Anker Prime 240W GaN Desktop Charging Station',
                'price' => 15500.00,
                'original_price' => 18000.00,
                'cost_price' => 12500.00,
                'stock' => 30,
                'unit' => 'piece',
                'is_featured' => true,
                'short_description' => '4 USB ports delivering up to 240W total power with PowerIQ 4.0 and real-time ActiveShield 2.0.',
                'sizes' => 'Standard Matte Black 240W',
                'specifications' => "Total Output: 240W Maximum Continuous Power\nPorts: 3x USB-C + 1x USB-A (Single USB-C output up to 140W)\nTechnology: Gallium Nitride (GaNPrime)\nSafety: ActiveShield 2.0 monitors temperature 3 million times per day\nCompatibility: MacBook Pro 16\", Dell XPS, iPad, iPhone, Galaxy",
                'description' => "Replaces four bulky wall chargers. Fast-charge two 16-inch laptops and two smartphones simultaneously at peak speeds.",
                'images' => [
                    'https://images.unsplash.com/photo-1583863788434-e58a36330cf0?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Cables & Charging Gear',
                'name' => 'Titanium Braided 240W USB-C to USB-C Fast Cable',
                'price' => 1850.00,
                'original_price' => 2400.00,
                'cost_price' => 1200.00,
                'stock' => 60,
                'unit' => 'meter',
                'is_featured' => false,
                'short_description' => 'E-Marker chip supporting 240W Power Delivery (48V/5A) with 40Gbps Thunderbolt data transfer.',
                'sizes' => '1.0 Meter / 28 AWG (Space Gray), 2.0 Meter / 24 AWG (Deep Black), 3.0 Meter / 20 AWG Heavy Duty (Titanium Gray)',
                'specifications' => "Length: 1m / 2m / 3m options\nWire Gauge: 20-24 AWG tinned copper core\nPower Delivery: 240W EPR (Extended Power Range 48V/5A)\nData Transfer: 40Gbps USB4 / Thunderbolt 4 compliant\nDurability: 35,000+ bend lifespan with Kevlar fiber core reinforcement",
                'description' => "Armored with double-braided nylon and zinc alloy housing. Handles laptop charging, 8K video output, and multi-gigabit SSD transfers.",
                'images' => [
                    'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?w=1000&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1583863788434-e58a36330cf0?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Cables & Charging Gear',
                'name' => 'Baseus Blade 100W Ultra-Thin Laptop Power Bank',
                'price' => 9500.00,
                'original_price' => 11500.00,
                'cost_price' => 7500.00,
                'stock' => 35,
                'unit' => 'piece',
                'is_featured' => false,
                'short_description' => '20,000mAh slim profile only 18mm thick with dual 100W bidirectional Type-C ports.',
                'sizes' => '20000mAh / 100W Black Blade',
                'specifications' => "Capacity: 20,000mAh / 74Wh (airline TSA flight approved)\nMax Output: 100W Power Delivery\nThickness: 18mm flat profile easily slips beside laptop in sleeve\nPorts: 2x USB-C + 2x USB-A (charge 4 devices at once)\nDigital Display: Real-time battery %, charging watts, and remaining time countdown",
                'description' => "Designed specifically to slide into flat laptop bags without awkward bulk. Charges a MacBook Pro from 0 to 50% in 30 minutes.",
                'images' => [
                    'https://images.unsplash.com/photo-1609592807664-473d09b68c91?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Cables & Charging Gear',
                'name' => 'UGREEN 8K HDMI 2.1 Ultra High Speed Cable',
                'price' => 2200.00,
                'original_price' => 2800.00,
                'cost_price' => 1500.00,
                'stock' => 50,
                'unit' => 'meter',
                'is_featured' => false,
                'short_description' => '48Gbps bandwidth certified for 8K 60Hz and 4K 120Hz HDR gaming with eARC and VRR.',
                'sizes' => '1.5 Meter / 28 AWG, 3.0 Meter / 26 AWG, 5.0 Meter / 24 AWG Heavy Shielded',
                'specifications' => "Standard: HDMI 2.1 Certified Ultra High Speed\nBandwidth: 48 Gbps uncompressed\nResolution: 8K 60Hz / 4K 120Hz / 4K 144Hz\nAudio: eARC (Enhanced Audio Return Channel with Dolby Atmos)\nShielding: Triple-layer aluminum foil and tin braid prevents EMI interference",
                'description' => "Official HDMI forum certified cable for PlayStation 5, Xbox Series X, and RTX 40-series gaming monitors with zero signal flicker.",
                'images' => [
                    'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Cables & Charging Gear',
                'name' => 'Apple 35W Dual USB-C Port Compact Power Adapter',
                'price' => 6500.00,
                'original_price' => 7500.00,
                'cost_price' => 5200.00,
                'stock' => 30,
                'unit' => 'piece',
                'is_featured' => false,
                'short_description' => 'Original Apple compact adapter with folding pins and dynamic intelligent dual port power splitting.',
                'sizes' => 'White Compact UK 3-Pin / US Folding',
                'specifications' => "Power: 35W Total\nPorts: Dual USB-C\nInput: 100-240V 50/60Hz\nProtection: Apple over-voltage and thermal surge sensor\nWeight: 85g compact travel profile",
                'description' => "Charge your iPhone and Apple Watch together using a single wall socket at home, the office, or when traveling.",
                'images' => [
                    'https://images.unsplash.com/photo-1583863788434-e58a36330cf0?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Cables & Charging Gear',
                'name' => 'Cat 8 Armored Ethernet High-Speed Network Cable',
                'price' => 1950.00,
                'original_price' => 2500.00,
                'cost_price' => 1300.00,
                'stock' => 45,
                'unit' => 'meter',
                'is_featured' => false,
                'short_description' => '40Gbps 2000MHz SSTP shielded copper network cable with gold-plated RJ45 connectors.',
                'sizes' => '2.0 Meter / 26 AWG, 5.0 Meter / 26 AWG, 10.0 Meter / 24 AWG Heavy Duty, 20.0 Meter / 24 AWG',
                'specifications' => "Speed: 40 Gbps data transmission\nFrequency: 2000 MHz bandwidth (4x faster than Cat 7)\nStructure: 4 Pairs 100% pure oxygen-free copper with individual foil shielding\nConnectors: 50-micron 24K Gold-plated RJ45 plugs\nJacket: UV-resistant nylon braided outer jacket",
                'description' => "Guarantees lowest possible ping for competitive online gaming and lightning file transfers in local NAS server networks.",
                'images' => [
                    'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Cables & Charging Gear',
                'name' => 'Anker MagGo 3-in-1 Foldable Qi2 Wireless Station',
                'price' => 13500.00,
                'original_price' => 15500.00,
                'cost_price' => 10500.00,
                'stock' => 25,
                'unit' => 'piece',
                'is_featured' => false,
                'short_description' => '15W Qi2 certified magnetic fast charging pad for iPhone, Apple Watch, and AirPods.',
                'sizes' => 'Foldable Shell White, Space Black',
                'specifications' => "Wireless Standard: Official Qi2 Certified (15W True MagSafe Fast Charge)\nCompatibility: iPhone 12 through 16, Apple Watch Series 7/8/9/10/Ultra, AirPods\nForm Factor: Folds down to the size of a deck of cards\nIncluded in Box: 40W USB-C PD wall charger + 1.5m braided cable\nWeight: 198g",
                'description' => "Clean your bedside table of messy cable clutter. Snaps magnetically into place and folds flat for luggage packing.",
                'images' => [
                    'https://images.unsplash.com/photo-1583863788434-e58a36330cf0?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Cables & Charging Gear',
                'name' => 'Baseus 65W GaN5 Pro Ultra-Mini Wall Charger',
                'price' => 3800.00,
                'original_price' => 4500.00,
                'cost_price' => 2900.00,
                'stock' => 40,
                'unit' => 'piece',
                'is_featured' => false,
                'short_description' => '5th generation GaN fast charger with 2 USB-C and 1 USB-A ports in a compact 100g body.',
                'sizes' => 'Standard Black with 100W Type-C Cable, Pure White',
                'specifications' => "Max Output: 65W Fast Charging\nPorts: 2x Type-C + 1x USB-A\nTechnology: GaN5 Pro + BPS II smart power distribution\nProtocols: PD 3.0, QC 4+, PPS, AFC, FCP\nWeight: 112 grams",
                'description' => "Sufficient to power a Dell XPS or MacBook Air while simultaneously rapid-charging an Android phone and smartwatch.",
                'images' => [
                    'https://images.unsplash.com/photo-1583863788434-e58a36330cf0?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Cables & Charging Gear',
                'name' => 'Thunderbolt 4 Pro Optical Active Cable',
                'price' => 8500.00,
                'original_price' => 9900.00,
                'cost_price' => 6800.00,
                'stock' => 20,
                'unit' => 'meter',
                'is_featured' => false,
                'short_description' => 'Intel-certified active chipset preserving full 40Gbps and 100W PD across extended lengths.',
                'sizes' => '2.0 Meter / Active Coaxial, 3.0 Meter / Optical Hybrid',
                'specifications' => "Speed: 40 Gbps bi-directional\nDisplay: Drives dual 4K 60Hz or single 8K 60Hz displays\nCharging: 100W Power Delivery\nCertification: Intel Thunderbolt 4 and USB-IF certified\nConnector: Nickel-plated USB Type-C with aluminum strain relief",
                'description' => "Active booster chipset ensures zero signal attenuation over longer desktop distances between eGPU units and workstations.",
                'images' => [
                    'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Cables & Charging Gear',
                'name' => 'Mcdodo Auto-Disconnect LED Lightning & Type-C Cable',
                'price' => 1450.00,
                'original_price' => 1800.00,
                'cost_price' => 950.00,
                'stock' => 50,
                'unit' => 'meter',
                'is_featured' => false,
                'short_description' => 'Intelligent chip cuts off power when phone reaches 100% to protect battery health.',
                'sizes' => '1.2 Meter Type-C Black, 1.8 Meter Type-C Black, 1.2 Meter Lightning Silver',
                'specifications' => "Function: Smart auto power-off after full charge (prevents overcharging)\nLED: 2-Color breathing LED indicator (Fast charging vs Trickle)\nPower: 66W / 6A Max fast charge\nJacket: High-density nylon braid with zinc alloy head\nWire: 19AWG thick copper core",
                'description' => "Leave your smartphone charging overnight without anxiety. Automatically stops power flow when your battery reaches full capacity.",
                'images' => [
                    'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?w=1000&auto=format&fit=crop&q=80',
                ]
            ],

            // CATEGORY 9: Fashion & Techwear (10)
            [
                'category' => 'Fashion & Techwear',
                'name' => 'Cyberpunk Waterproof Stealth Techwear Parka',
                'price' => 14500.00,
                'original_price' => 17500.00,
                'cost_price' => 10500.00,
                'stock' => 20,
                'unit' => 'piece',
                'is_featured' => true,
                'short_description' => '3-Layer Gore-Tex waterproof membrane with magnetic quick-release chest sling and storm hood.',
                'sizes' => 'S (Chest 38"), M (Chest 40"), L (Chest 42"), XL (Chest 44"), XXL (Chest 46")',
                'specifications' => "Fabric: 3-Layer GORE-TEX Pro with DWR water-repellent coating\nZippers: YKK Aquaguard taped waterproof zippers\nPockets: 8 Ergonomic utility pockets including hidden RFID sleeve\nBreathability: 28,000 g/m²/24h\nColorways: Matte Black, Stealth Charcoal, Olive Drab",
                'description' => "Engineered for harsh monsoon weather and cyberpunk urban aesthetics. Blocks monsoon rain while allowing body vapor to escape.",
                'images' => [
                    'https://images.unsplash.com/photo-1551028719-00167b16eac5?w=1000&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1512436991641-6745cdb1723f?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Fashion & Techwear',
                'name' => 'Apex Tactical Modular Cargo Pants',
                'price' => 6500.00,
                'original_price' => 7800.00,
                'cost_price' => 4500.00,
                'stock' => 35,
                'unit' => 'piece',
                'is_featured' => false,
                'short_description' => 'Ripstop stretch cotton with adjustable ankle cuffs and detachable MOLLE utility pouch.',
                'sizes' => 'Waist 30" (Length 30"), Waist 32" (Length 32"), Waist 34" (Length 32"), Waist 36" (Length 34")',
                'specifications' => "Material: 97% Military Ripstop Cotton, 3% Spandex stretch\nPockets: 6 Deep utility pockets + 2 zippered security pockets\nCuffs: Adjustable velcro drawstring tapered ankle cuffs\nHardware: Duraflex tactical D-rings and heavy duty belt loops\nCare: Machine wash cold, line dry",
                'description' => "Offers dynamic range of motion for urban exploration with deep pockets engineered to fit tablets and power banks comfortably.",
                'images' => [
                    'https://images.unsplash.com/photo-1624378439575-d8705ad7ae80?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Fashion & Techwear',
                'name' => 'Minimalist Heavyweight Cotton Oversized Tee',
                'price' => 2200.00,
                'original_price' => 2800.00,
                'cost_price' => 1400.00,
                'stock' => 50,
                'unit' => 'piece',
                'is_featured' => false,
                'short_description' => '280 GSM luxury combed cotton with drop-shoulder silhouette and ribbed thick collar.',
                'sizes' => 'S (Loose Fit), M (Loose Fit), L (Loose Fit), XL (Loose Fit)',
                'specifications' => "Fabric: 100% Premium Combed Ring-Spun Cotton\nWeight: 280 GSM Heavyweight Jersey\nFit: Relaxed drop-shoulder boxy streetwear cut\nCollar: 1.25\" Double-needle reinforced ribbed crewneck (no bacon collar)\nColors: Washed Vintage Black, Cloud White, Forest Sage",
                'description' => "Heavyweight structure that drapes cleanly without clinging. Pre-shrunk fabric maintains shape after repeated washing.",
                'images' => [
                    'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Fashion & Techwear',
                'name' => 'Therma-Core Fleece Tech Zip Hoodie',
                'price' => 7500.00,
                'original_price' => 8900.00,
                'cost_price' => 5200.00,
                'stock' => 28,
                'unit' => 'piece',
                'is_featured' => false,
                'short_description' => 'Double-faced spacer fabric trapping body heat with bonded arm zip pocket and scuba hood.',
                'sizes' => 'S, M, L, XL, XXL (Heather Gray & Jet Black)',
                'specifications' => "Fabric: 66% Cotton, 34% Polyester Tech Fleece\nHood: 4-Panel Scuba Hood with interior collar stand\nPockets: Bonded tape zippered sleeve pocket + kangaroo pouch\nZippers: Two-way smooth front zip closure\nWeight: 420 GSM Thermal Comfort",
                'description' => "Smooth on both sides, this thermal fleece provides lightweight insulation without looking bulky.",
                'images' => [
                    'https://images.unsplash.com/photo-1556905055-8f358a7a47b2?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Fashion & Techwear',
                'name' => 'Water-Resistant Aer Commuter Tech Backpack 24L',
                'price' => 12500.00,
                'original_price' => 14500.00,
                'cost_price' => 9000.00,
                'stock' => 20,
                'unit' => 'piece',
                'is_featured' => false,
                'short_description' => '1680D Cordura ballistic nylon with padded 16-inch laptop pocket and luggage pass-through.',
                'sizes' => '24 Liters Capacity Black Ballistic',
                'specifications' => "Material: 1680D Cordura Ballistic Nylon exterior\nLaptop Compartment: Suspended padded pocket fits up to 16\" MacBook Pro\nZippers: YKK weather-resistant AquaGuard\nStructure: Stands upright on its own base\nDimensions: 46 x 30.5 x 15 cm (weighs 1.25 kg)",
                'description' => "The quintessential everyday backpack for developers and tech travelers. Keeps gadgets organized in dedicated compartments.",
                'images' => [
                    'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Fashion & Techwear',
                'name' => 'Merino Wool All-Season Thermal Base Layer',
                'price' => 5800.00,
                'original_price' => 6800.00,
                'cost_price' => 4100.00,
                'stock' => 25,
                'unit' => 'piece',
                'is_featured' => false,
                'short_description' => '100% New Zealand 200 GSM Merino wool providing natural odor resistance and thermoregulation.',
                'sizes' => 'S, M, L, XL (Charcoal Black, Midnight Navy)',
                'specifications' => "Fabric: 100% 18.5-micron Ultra-Fine Merino Wool\nWeight: 200 GSM Midweight Jersey\nSeams: Flatlock anti-chafing stitching\nFeatures: Naturally antibacterial, anti-odor, moisture-wicking\nOrigin: New Zealand ethically sourced wool",
                'description' => "Regulates body temperature across both scorching outdoor heat and frosty air-conditioned server rooms without retaining body odor.",
                'images' => [
                    'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Fashion & Techwear',
                'name' => 'Fidlock Magnetic Quick-Release Utility Belt',
                'price' => 2800.00,
                'original_price' => 3500.00,
                'cost_price' => 1800.00,
                'stock' => 40,
                'unit' => 'piece',
                'is_featured' => false,
                'short_description' => 'German engineered Fidlock V-buckle with military-grade Mil-Spec nylon webbing.',
                'sizes' => 'One Size Fits All (Adjustable up to 44" Waist) Black / Gunmetal',
                'specifications' => "Buckle: German Fidlock V-Buckle magnetic mechanical lock\nWebbing: High-tensile strength nylon strap (supports up to 300kg)\nWidth: 38mm (1.5 inches)\nFeatures: Instant one-hand quick-pull release\nHardware: Matte stainless steel pull tab",
                'description' => "Snaps together magnetically with satisfying precision. Release instantly by pulling the lanyard forward.",
                'images' => [
                    'https://images.unsplash.com/photo-1624378439575-d8705ad7ae80?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Fashion & Techwear',
                'name' => 'Windproof Packable Ultralight Rain Windbreaker',
                'price' => 4500.00,
                'original_price' => 5400.00,
                'cost_price' => 3100.00,
                'stock' => 30,
                'unit' => 'piece',
                'is_featured' => false,
                'short_description' => 'Packs into its own chest pocket. Only 120 grams with water-repellent ripstop nylon shell.',
                'sizes' => 'S, M, L, XL, XXL (Obsidian Black, Neon Lime, Slate Teal)',
                'specifications' => "Weight: 120g Featherweight\nFabric: 20D Ripstop Nylon with DWR finish\nPackability: Compresses into self-contained interior pocket\nHood: Elastic drawcord hood with visor brim\nVenting: Laser-cut underarm ventilation holes",
                'description' => "Always be prepared for sudden rainstorms. Weighs practically nothing in your bag until unexpected weather hits.",
                'images' => [
                    'https://images.unsplash.com/photo-1551028719-00167b16eac5?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Fashion & Techwear',
                'name' => 'Tactical Crossbody EDC Tech Sling Bag',
                'price' => 3900.00,
                'original_price' => 4800.00,
                'cost_price' => 2600.00,
                'stock' => 35,
                'unit' => 'piece',
                'is_featured' => false,
                'short_description' => 'Water-resistant X-Pac fabric with magnetic Fidlock buckle and padded Nintendo Switch pocket.',
                'sizes' => '4 Liters Capacity Black',
                'specifications' => "Fabric: Dimension-Polyant X-Pac VX21 waterproof sailcloth\nStrap: Quick-adjust seatbelt webbing with magnetic buckle\nCapacity: 4 Liters with internal accordion dividers\nPockets: Secret passport pocket against body, key tether clip\nZippers: Waterproof YKK polyurethane coated",
                'description' => "Keeps daily carry essentials (smartphone, keys, power bank, sunglasses, passport) organized and instantly accessible.",
                'images' => [
                    'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Fashion & Techwear',
                'name' => 'Polarized UV400 Matte Black Wayfarer Sunglasses',
                'price' => 3200.00,
                'original_price' => 4200.00,
                'cost_price' => 2000.00,
                'stock' => 40,
                'unit' => 'pair',
                'is_featured' => false,
                'short_description' => 'TR90 flexible memory plastic frames with triacetate cellulose 9-layer polarized lenses.',
                'sizes' => 'Medium Universal Fit (52-18-145mm)',
                'specifications' => "Frame: Swiss EMS TR90 memory nylon (virtually unbreakable)\nLenses: TAC 9-Layer Polarized with UV400 protection\nAnti-Glare: Filters 99.9% horizontal road and water glare\nHinges: Stainless steel spring hinges flex outward up to 30 degrees\nWeight: 22g ultra-lightweight pressure-free bridge",
                'description' => "Classic timeless silhouette packed with modern glare-filtering polarization for driving and bright outdoor sunlight.",
                'images' => [
                    'https://images.unsplash.com/photo-1511499767150-a48a237f0083?w=1000&auto=format&fit=crop&q=80',
                ]
            ],

            // CATEGORY 10: Footwear & Performance (10)
            [
                'category' => 'Footwear & Performance',
                'name' => 'Nike Vaporfly 3 Carbon Plate Racing Shoes',
                'price' => 26500.00,
                'original_price' => 29500.00,
                'cost_price' => 21000.00,
                'stock' => 15,
                'unit' => 'pair',
                'is_featured' => true,
                'short_description' => 'Full-length Flyplate carbon fiber plate with ZoomX ultra-responsive foam for marathon PRs.',
                'sizes' => 'EU 40 (US 7.5), EU 41 (US 8), EU 42 (US 8.5), EU 43 (US 9.5), EU 44 (US 10), EU 45 (US 11)',
                'specifications' => "Plate: Full-length Flyplate Carbon Fiber\nMidsole: 100% ZoomX PEBA foam (85% energy return)\nWeight: 198g (Men's size 42)\nDrop: 8mm heel-to-toe drop (40mm heel stack height)\nUpper: Flyknit ultra-breathable engineered mesh",
                'description' => "Engineered specifically to break marathon personal records. Every stride propels you forward with explosive trampoline spring.",
                'images' => [
                    'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=1000&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1608231387042-66d1773070a5?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Footwear & Performance',
                'name' => 'Salomon XT-6 Gore-Tex Trail Sneaker',
                'price' => 23500.00,
                'original_price' => 26000.00,
                'cost_price' => 18500.00,
                'stock' => 18,
                'unit' => 'pair',
                'is_featured' => true,
                'short_description' => 'Iconic gorpcore trail sneaker with waterproof ePE GORE-TEX and Quicklace system.',
                'sizes' => 'EU 40, EU 41, EU 42, EU 43, EU 44, EU 45 (Black / Phantom)',
                'specifications' => "Waterproofing: PFC-free GORE-TEX ePE membrane\nOutsole: Mud Contagrip deep chevron rubber lugs\nLacing: Quicklace one-pull tightening system with lace garage\nChassis: ACS (Agile Chassis System) for downhill stability\nUpper: Abrasion-resistant TPU film welded over durable mesh",
                'description' => "Born on Alpine ultramarathons and embraced by global fashion runways. Completely impervious to monsoon rain and mud puddles.",
                'images' => [
                    'https://images.unsplash.com/photo-1549298916-b41d501d3772?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Footwear & Performance',
                'name' => 'Adidas Ultraboost Light Running Trainers',
                'price' => 19500.00,
                'original_price' => 22000.00,
                'cost_price' => 15500.00,
                'stock' => 24,
                'unit' => 'pair',
                'is_featured' => false,
                'short_description' => 'Light BOOST midsole offering 30% lighter weight than traditional Boost with Continental rubber.',
                'sizes' => 'EU 40, EU 41, EU 42, EU 43, EU 44, EU 45 (Core Black / White)',
                'specifications' => "Midsole: Light BOOST material\nUpper: Primeknit+ forged textile wrapping foot like a sock\nOutsole: Continental Better Rubber for wet tarmac grip\nTorsion: Linear Energy Push (LEP) system stabilizes transition\nSustainability: Minimum 50% recycled Parley Ocean Plastic",
                'description' => "Legendary cloud-like all-day cushioning whether you are putting in 10-kilometer daily jogs or standing during trade exhibitions.",
                'images' => [
                    'https://images.unsplash.com/photo-1584735935682-2f2b69dff9d2?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Footwear & Performance',
                'name' => 'Hoka Clifton 9 Plush Daily Road Runner',
                'price' => 17500.00,
                'original_price' => 19800.00,
                'cost_price' => 13500.00,
                'stock' => 20,
                'unit' => 'pair',
                'is_featured' => false,
                'short_description' => 'Maximalist compression molded EVA foam midsole with early stage Meta-Rocker geometry.',
                'sizes' => 'EU 41, EU 42, EU 43, EU 44, EU 45 (Triple Black, All White)',
                'specifications' => "Midsole: Compression-Molded EVA foam\nGeometry: Early-stage Meta-Rocker for smooth roll-through gait\nUpper: Breathable engineered jacquard knit\nWeight: 248g\nHeel Drop: 5mm (32mm heel / 27mm forefoot)",
                'description' => "Loved by doctors, runners, and marathoners worldwide for taking all impact shock away from knees and lower back joints.",
                'images' => [
                    'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Footwear & Performance',
                'name' => 'New Balance 990v6 Made in USA Heritage',
                'price' => 25000.00,
                'original_price' => 28000.00,
                'cost_price' => 20000.00,
                'stock' => 14,
                'unit' => 'pair',
                'is_featured' => false,
                'short_description' => 'Manufactured in the USA with premium pigskin suede, mesh underlays, and FuelCell foam.',
                'sizes' => 'EU 40, EU 41, EU 42, EU 43, EU 44, EU 45 (Iconic Grey)',
                'specifications' => "Origin: Made in USA (domestic value of 70% or more)\nMidsole: FuelCell foam + ENCAP midsole cushioning with polyurethane rim\nUpper: Genuine pigskin suede overlays and breathable mesh\nReflective: 3M reflective accents on heel and N logo\nFit: Generous forefoot toe box comfort",
                'description' => "Worn by supermodels in London and tech billionaires in Silicon Valley. Timeless heritage quality that lasts for years.",
                'images' => [
                    'https://images.unsplash.com/photo-1549298916-b41d501d3772?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Footwear & Performance',
                'name' => 'Nike Pegasus 41 ReactX High-Mileage Runner',
                'price' => 15500.00,
                'original_price' => 17500.00,
                'cost_price' => 12000.00,
                'stock' => 30,
                'unit' => 'pair',
                'is_featured' => false,
                'short_description' => 'ReactX foam delivering 13% more energy return with dual Air Zoom units in forefoot and heel.',
                'sizes' => 'EU 40, EU 41, EU 42, EU 43, EU 44, EU 45 (Volt / Black)',
                'specifications' => "Cushioning: ReactX foam midsole\nAir Units: Dual Zoom Air units (Forefoot and Heel)\nOutsole: Waffle-inspired rubber outsole for road and track durability\nUpper: Engineered mesh lighter and more breathable than Pegasus 40\nDrop: 10mm",
                'description' => "The workhorse with wings. Four decades of continuous refinement make it the most reliable training shoe on pavement.",
                'images' => [
                    'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Footwear & Performance',
                'name' => 'On Cloudmonster 2 Maximum Cushioning',
                'price' => 22000.00,
                'original_price' => 24500.00,
                'cost_price' => 17500.00,
                'stock' => 16,
                'unit' => 'pair',
                'is_featured' => false,
                'short_description' => 'Swiss-engineered monster CloudTec pods with nylon-blend Speedboard for springy takeoffs.',
                'sizes' => 'EU 41, EU 42, EU 43, EU 44, EU 45 (Undyed White / Flame)',
                'specifications' => "Technology: Monster CloudTec dual-density Helion superfoam\nSpeedboard: Nylon-blend explosive forward propulsion plate\nDrop: 6mm heel-to-toe drop\nUpper: 100% Recycled polyester mesh\nWeight: 295g",
                'description' => "Enormous CloudTec pods cushion your footstrike and reload energy into springy forward propulsion.",
                'images' => [
                    'https://images.unsplash.com/photo-1584735935682-2f2b69dff9d2?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Footwear & Performance',
                'name' => 'Asics Gel-Kayano 31 Stability Champion',
                'price' => 18500.00,
                'original_price' => 21000.00,
                'cost_price' => 14500.00,
                'stock' => 22,
                'unit' => 'pair',
                'is_featured' => false,
                'short_description' => '4D Guidance System providing adaptive stability with PureGEL rearfoot impact shock absorption.',
                'sizes' => 'EU 40, EU 41, EU 42, EU 43, EU 44, EU 45 (Black / Pure Silver)',
                'specifications' => "Guidance: 4D GUIDANCE SYSTEM adapts to your fatigue levels\nCushioning: FF BLAST PLUS ECO + PureGEL technology (65% softer than standard Gel)\nOutsole: HYBRID ASICSGRIP combines grip and road wear durability\nInsole: OrthoLite X-55 antimicrobial sockliner\nDrop: 10mm",
                'description' => "The premier stability running shoe in the industry. Prevents overpronation without feeling stiff or rigid.",
                'images' => [
                    'https://images.unsplash.com/photo-1549298916-b41d501d3772?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Footwear & Performance',
                'name' => 'Vans Knu Skool Chunky 90s Street Sneaker',
                'price' => 9500.00,
                'original_price' => 11000.00,
                'cost_price' => 7200.00,
                'stock' => 28,
                'unit' => 'pair',
                'is_featured' => false,
                'short_description' => 'Puffy tongue and ankle collar with 3D molded Sidestripe and vulcanized waffle sole.',
                'sizes' => 'EU 40, EU 41, EU 42, EU 43, EU 44 (Black / True White)',
                'specifications' => "Design: Reissued 90s chunky low-top shoe\nUpper: Sturdy suede with 3D diamond Sidestripe\nCollar: Overstuffed tongue and ankle lining for protection\nOutsole: Signature gum rubber waffle traction pattern\nClosure: Fat chunky cotton laces",
                'description' => "Nostalgic 1990s skate park aesthetics modernized for contemporary streetwear fashion.",
                'images' => [
                    'https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
            [
                'category' => 'Footwear & Performance',
                'name' => 'Nike Air Force 1 \'07 Triple White Classic',
                'price' => 12500.00,
                'original_price' => 14000.00,
                'cost_price' => 9500.00,
                'stock' => 35,
                'unit' => 'pair',
                'is_featured' => false,
                'short_description' => 'Crisp stitched leather overlays with encapsulated Air cushioning and metal AF-1 lace dubrae.',
                'sizes' => 'EU 40, EU 41, EU 42, EU 43, EU 44, EU 45 (Triple White Leather)',
                'specifications' => "Upper: 100% Genuine Stitched Leather\nCushioning: Encapsulated Nike Air unit in the heel\nCollar: Padded low-cut collar for all-day comfort\nOutsole: Non-marking pivot-circle rubber tread\nHardware: Metallic 'AF1' engraved lace lock",
                'description' => "The most recognized and iconic lifestyle sneaker in human history. Matches any outfit effortlessly.",
                'images' => [
                    'https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?w=1000&auto=format&fit=crop&q=80',
                ]
            ],
        ];

        // 4. Insert each product cleanly
        $this->command->info("Inserting 100 unique verified products for {$seller->store_name}...");
        
        $insertedCount = 0;
        foreach ($products as $index => $item) {
            $catModel = $categoryModels[$item['category']] ?? null;
            $sku = 'SN-APX-' . strtoupper(Str::slug(substr($item['category'], 0, 3))) . '-' . str_pad($index + 1, 3, '0', STR_PAD_LEFT);
            $slug = Str::slug($item['name']);

            // Avoid name collisions
            $existing = Product::where('slug', $slug)->first();
            if ($existing) {
                $slug = $slug . '-' . ($index + 1);
            }

            // Generate 3 Direct Local High-Resolution Images on Disk (Not external image links!)
            $directImage1 = $this->generateProductDirectImage($slug, $item['name'], $item['category'], 1, $item['short_description']);
            $directImage2 = $this->generateProductDirectImage($slug, $item['name'], $item['category'], 2, $item['sizes'] ?? '');
            $directImage3 = $this->generateProductDirectImage($slug, $item['name'], $item['category'], 3, $item['specifications'] ?? '');

            $directImages = [$directImage1, $directImage2, $directImage3];

            Product::updateOrCreate(
                ['name' => $item['name'], 'seller_id' => $seller->id],
                [
                    'seller_id' => $seller->id,
                    'category_id' => $catModel ? $catModel->id : null,
                    'category' => $item['category'],
                    'slug' => $slug,
                    'sku' => $sku,
                    'price' => $item['price'],
                    'original_price' => $item['original_price'],
                    'cost_price' => $item['cost_price'],
                    'stock' => $item['stock'],
                    'unit' => $item['unit'],
                    'short_description' => $item['short_description'],
                    'sizes' => $item['sizes'],
                    'specifications' => $item['specifications'],
                    'description' => $item['description'],
                    'image_url' => $directImage1,
                    'images' => $directImages,
                    'gallery_images' => json_encode($directImages),
                    'status' => 'active',
                    'is_featured' => $item['is_featured'] ?? false,
                    'rating_avg' => round(4.5 + (mt_rand(0, 5) / 10), 1),
                    'reviews_count' => mt_rand(4, 38),
                ]
            );
            $insertedCount++;
        }

        $this->command->info("Successfully created/updated {$insertedCount} unique products with 300 DIRECT LOCAL IMAGES for Apex Mega Tech Store across 10 categories!");
    }

    /**
     * Generate high-resolution, standalone direct SVG images saved on local disk in storage/app/public/products.
     * Completely local with zero external web dependencies or broken image links.
     */
    protected function generateProductDirectImage(string $slug, string $name, string $category, int $angle, string $extraInfo = ''): string
    {
        $dir = storage_path('app/public/products');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $filename = "apex_{$slug}_{$angle}.svg";
        $filePath = $dir . DIRECTORY_SEPARATOR . $filename;
        $webPath = "/storage/products/{$filename}";

        $safeName = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
        $safeCat = htmlspecialchars($category, ENT_QUOTES, 'UTF-8');
        $safeExtra = htmlspecialchars(Str::limit(str_replace("\n", " • ", $extraInfo), 75), ENT_QUOTES, 'UTF-8');

        // Color palettes & icons by category
        $themes = [
            'Cables & Charging Gear' => [
                'c1' => '#082f49', 'c2' => '#0c4a6e', 'c3' => '#0284c7', 'accent' => '#38bdf8', 'icon' => '🔌',
                'svgIcon' => '<path d="M360 280 L360 480 M440 280 L440 480 M320 380 L480 380" stroke="#38bdf8" stroke-width="12" stroke-linecap="round"/><circle cx="400" cy="400" r="140" fill="none" stroke="#38bdf8" stroke-width="8" stroke-dasharray="16 12"/>'
            ],
            'Fashion & Techwear' => [
                'c1' => '#18181b', 'c2' => '#27272a', 'c3' => '#3f3f46', 'accent' => '#fbbf24', 'icon' => '👕',
                'svgIcon' => '<path d="M340 300 L400 340 L460 300 L500 360 L460 400 L460 520 L340 520 L340 400 L300 360 Z" fill="none" stroke="#fbbf24" stroke-width="10" stroke-linejoin="round"/><line x1="400" y1="340" x2="400" y2="520" stroke="#fbbf24" stroke-width="6" stroke-dasharray="8 8"/>'
            ],
            'Smartphones & Gadgets' => [
                'c1' => '#0b0f19', 'c2' => '#1e1b4b', 'c3' => '#312e81', 'accent' => '#818cf8', 'icon' => '📱',
                'svgIcon' => '<rect x="330" y="270" width="140" height="260" rx="24" fill="none" stroke="#818cf8" stroke-width="10"/><circle cx="400" cy="300" r="6" fill="#818cf8"/><rect x="350" y="330" width="100" height="150" rx="8" fill="#818cf8" opacity="0.15"/>'
            ],
            'Laptops & Computers' => [
                'c1' => '#090d16', 'c2' => '#164e63', 'c3' => '#083344', 'accent' => '#22d3ee', 'icon' => '💻',
                'svgIcon' => '<rect x="320" y="300" width="160" height="110" rx="10" fill="none" stroke="#22d3ee" stroke-width="8"/><polygon points="290,440 510,440 480,410 320,410" fill="none" stroke="#22d3ee" stroke-width="8" stroke-linejoin="round"/>'
            ],
            'Footwear & Sneakers' => [
                'c1' => '#180808', 'c2' => '#450a0a', 'c3' => '#7f1d1d', 'accent' => '#f87171', 'icon' => '👟',
                'svgIcon' => '<path d="M300 440 Q320 400 360 400 L400 360 L450 360 L460 410 L490 430 Q510 450 490 460 L320 460 Z" fill="none" stroke="#f87171" stroke-width="9" stroke-linejoin="round"/><path d="M320 460 Q400 480 490 460" stroke="#f87171" stroke-width="6"/>'
            ],
            'Audio & Studio Sound' => [
                'c1' => '#0f051d', 'c2' => '#3b0764', 'c3' => '#581c87', 'accent' => '#c084fc', 'icon' => '🎧',
                'svgIcon' => '<path d="M320 400 A90 90 0 0 1 480 400" fill="none" stroke="#c084fc" stroke-width="12" stroke-linecap="round"/><rect x="300" y="380" width="35" height="70" rx="14" fill="#c084fc"/><rect x="465" y="380" width="35" height="70" rx="14" fill="#c084fc"/>'
            ],
            'Smart Home & Robotics' => [
                'c1' => '#042f2e', 'c2' => '#134e4a', 'c3' => '#0f172a', 'accent' => '#2dd4bf', 'icon' => '🤖',
                'svgIcon' => '<circle cx="400" cy="400" r="100" fill="none" stroke="#2dd4bf" stroke-width="10"/><circle cx="400" cy="380" r="30" fill="none" stroke="#2dd4bf" stroke-width="6"/><circle cx="400" cy="450" r="12" fill="#2dd4bf"/>'
            ],
            'Gaming & Esports' => [
                'c1' => '#180424', 'c2' => '#4a044e', 'c3' => '#701a75', 'accent' => '#e879f9', 'icon' => '🎮',
                'svgIcon' => '<rect x="310" y="330" width="180" height="110" rx="30" fill="none" stroke="#e879f9" stroke-width="9"/><circle cx="350" cy="385" r="18" fill="none" stroke="#e879f9" stroke-width="5"/><circle cx="450" cy="385" r="7" fill="#e879f9"/><circle cx="430" cy="370" r="7" fill="#e879f9"/>'
            ],
            'Wearable & Health Tech' => [
                'c1' => '#022c22', 'c2' => '#064e3b', 'c3' => '#14532d', 'accent' => '#4ade80', 'icon' => '⌚',
                'svgIcon' => '<rect x="340" y="340" width="120" height="130" rx="28" fill="none" stroke="#4ade80" stroke-width="10"/><path d="M370 340 L370 270 M430 340 L430 270 M370 470 L370 530 M430 470 L430 530" stroke="#4ade80" stroke-width="8" stroke-linecap="round"/><path d="M360 410 L380 410 L390 390 L405 425 L415 410 L440 410" fill="none" stroke="#4ade80" stroke-width="4" stroke-linecap="round"/>'
            ],
            'Cameras & Drones' => [
                'c1' => '#1c1917', 'c2' => '#44403c', 'c3' => '#78350f', 'accent' => '#fbbf24', 'icon' => '📸',
                'svgIcon' => '<rect x="320" y="340" width="160" height="110" rx="16" fill="none" stroke="#fbbf24" stroke-width="9"/><circle cx="400" cy="395" r="35" fill="none" stroke="#fbbf24" stroke-width="9"/><circle cx="445" cy="365" r="7" fill="#fbbf24"/>'
            ]
        ];

        $theme = $themes[$category] ?? [
            'c1' => '#0f172a', 'c2' => '#1e293b', 'c3' => '#334155', 'accent' => '#6366f1', 'icon' => '📦',
            'svgIcon' => '<rect x="330" y="330" width="140" height="140" rx="20" fill="none" stroke="#6366f1" stroke-width="10"/>'
        ];

        $angleLabels = [
            1 => 'HERO VIEW • PRIMARY SHOWCASE',
            2 => 'DETAIL ANGLE 02 • HARDWARE & BUILD',
            3 => 'SPECIFICATIONS & PERFORMANCE MATRIX'
        ];
        $angleLabel = $angleLabels[$angle] ?? "ANGLE {$angle}";

        $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 800" width="800" height="800">
  <defs>
    <linearGradient id="bgGrad" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="{$theme['c1']}" />
      <stop offset="60%" stop-color="{$theme['c2']}" />
      <stop offset="100%" stop-color="{$theme['c3']}" />
    </linearGradient>
    <linearGradient id="accentGrad" x1="0%" y1="0%" x2="100%" y2="0%">
      <stop offset="0%" stop-color="{$theme['accent']}" />
      <stop offset="100%" stop-color="#ffffff" />
    </linearGradient>
    <filter id="glow" x="-20%" y="-20%" width="140%" height="140%">
      <feGaussianBlur stdDeviation="35" result="blur" />
      <feComposite in="SourceGraphic" in2="blur" operator="over" />
    </filter>
  </defs>

  <!-- High-Tech Background Canvas -->
  <rect width="800" height="800" fill="url(#bgGrad)" />

  <!-- Ambient Ambient Glow Orbs -->
  <circle cx="400" cy="400" r="220" fill="{$theme['accent']}" opacity="0.18" filter="url(#glow)" />
  <circle cx="200" cy="180" r="160" fill="{$theme['accent']}" opacity="0.10" filter="url(#glow)" />
  <circle cx="650" cy="620" r="190" fill="{$theme['accent']}" opacity="0.08" filter="url(#glow)" />

  <!-- Technical Circuit Grid Lines -->
  <g opacity="0.12" stroke="#ffffff" stroke-width="1">
    <line x1="80" y1="120" x2="720" y2="120" />
    <line x1="80" y1="680" x2="720" y2="680" />
    <line x1="80" y1="120" x2="80" y2="680" />
    <line x1="720" y1="120" x2="720" y2="680" />
  </g>

  <!-- Top Header Pill: Brand & Department -->
  <g>
    <rect x="80" y="60" width="310" height="42" rx="21" fill="#ffffff" fill-opacity="0.12" stroke="#ffffff" stroke-opacity="0.25" stroke-width="1.5" />
    <circle cx="104" cy="81" r="7" fill="#10b981" />
    <text x="122" y="87" fill="#ffffff" font-size="13" font-family="-apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Helvetica, Arial, sans-serif" font-weight="800" letter-spacing="1.5">APEX MEGA TECH STORE</text>
  </g>

  <!-- Department & Angle Badge (Top Right) -->
  <g>
    <rect x="520" y="60" width="200" height="42" rx="21" fill="{$theme['accent']}" fill-opacity="0.2" stroke="{$theme['accent']}" stroke-opacity="0.4" stroke-width="1.5" />
    <text x="620" y="87" fill="{$theme['accent']}" font-size="12" font-family="-apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Helvetica, Arial, sans-serif" font-weight="800" text-anchor="middle" letter-spacing="1">{$angleLabel}</text>
  </g>

  <!-- Center Product Hologram Card -->
  <rect x="180" y="160" width="440" height="440" rx="40" fill="#ffffff" fill-opacity="0.05" stroke="#ffffff" stroke-opacity="0.15" stroke-width="2" />
  
  <!-- Outer Decorative Ring -->
  <circle cx="400" cy="380" r="170" fill="none" stroke="{$theme['accent']}" stroke-opacity="0.25" stroke-width="2" stroke-dasharray="10 8" />

  <!-- Center Category Vector Illustration -->
  <g>
    {$theme['svgIcon']}
  </g>

  <!-- Department Emoji Stamp -->
  <circle cx="400" cy="540" r="32" fill="#ffffff" fill-opacity="0.15" stroke="{$theme['accent']}" stroke-width="2" />
  <text x="400" y="551" font-size="28" text-anchor="middle">{$theme['icon']}</text>

  <!-- Product Title & Verified Label (Bottom Section) -->
  <g>
    <text x="400" y="635" fill="#ffffff" font-size="22" font-family="-apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Helvetica, Arial, sans-serif" font-weight="900" text-anchor="middle">{$safeName}</text>
    <text x="400" y="662" fill="{$theme['accent']}" font-size="14" font-family="-apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Helvetica, Arial, sans-serif" font-weight="700" text-anchor="middle">{$safeCat} • Genuine Product</text>
    <text x="400" y="725" fill="#94a3b8" font-size="12" font-family="-apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Helvetica, Arial, sans-serif" font-weight="600" text-anchor="middle">{$safeExtra}</text>
  </g>

  <!-- Certified Genuine Micro-Watermark -->
  <text x="80" y="755" fill="#64748b" font-size="11" font-family="monospace">DIRECT STORAGE ASSET: {$filename}</text>
  <text x="720" y="755" fill="#64748b" font-size="11" font-family="monospace" text-anchor="end">100% OFFLINE READY</text>
</svg>
SVG;

        file_put_contents($filePath, $svg);
        return $webPath;
    }
}

