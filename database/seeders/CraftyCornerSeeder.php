<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Category;
use App\Models\SellerProfile;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\DeliveryAddress;
use App\Models\Review;
use App\Models\Comment;
use App\Models\Notification;
use App\Models\Wishlist;
use App\Models\Coupon;
use App\Models\ShippingMethod;

class CraftyCornerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin user
        $admin = User::create([
            'first_name' => 'Admin',
            'last_name' => 'CraftyCorner',
            'email' => 'admin@craftycorner.co.tz',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone_number' => '+255712345678',
            'role' => 'admin',
            'status' => 'active',
        ]);

        // Create Categories
        $categories = [
            [
                'name' => 'Basketry & Weaving',
                'slug' => 'basketry-weaving',
                'description' => 'Traditional sisal and palm leaf baskets, woven crafts',
                'icon' => 'fas fa-basket-shopping',
                'is_active' => true,
                'sort_order' => 1
            ],
            [
                'name' => 'Pottery & Ceramics',
                'slug' => 'pottery-ceramics',
                'description' => 'Handcrafted clay pots, bowls, and decorative items',
                'icon' => 'fas fa-vase',
                'is_active' => true,
                'sort_order' => 2
            ],
            [
                'name' => 'Wood Crafts',
                'slug' => 'wood-crafts',
                'description' => 'Makonde carvings, furniture, and wooden sculptures',
                'icon' => 'fas fa-tree',
                'is_active' => true,
                'sort_order' => 3
            ],
            [
                'name' => 'Jewelry & Beadwork',
                'slug' => 'jewelry-beadwork',
                'description' => 'Maasai beadwork and traditional jewelry',
                'icon' => 'fas fa-gem',
                'is_active' => true,
                'sort_order' => 4
            ],
            [
                'name' => 'Textiles & Fabrics',
                'slug' => 'textiles-fabrics',
                'description' => 'Vitenge, kitenge, batik, and traditional fabrics',
                'icon' => 'fas fa-tshirt',
                'is_active' => true,
                'sort_order' => 5
            ],
            [
                'name' => 'Leather Goods',
                'slug' => 'leather-goods',
                'description' => 'Sandals, shoes, bags, chairs, and accessories',
                'icon' => 'fas fa-shoe-prints',
                'is_active' => true,
                'sort_order' => 6
            ],
        ];

        foreach ($categories as $categoryData) {
            Category::create($categoryData);
        }

        // Create Seller Users
        $sellers = [
            [
                'first_name' => 'Fadhila',
                'last_name' => 'Mdachi',
                'email' => 'fadhila.mdachi@gmail.com',
                'phone_number' => '+255754123456',
                'shop_name' => 'Fadhila Textiles',
                'business_description' => 'Traditional Tanzanian textiles and kitenge fabrics with authentic patterns',
            ],
            [
                'first_name' => 'Ambrose',
                'last_name' => 'Julius',
                'email' => 'ambrose.julius@gmail.com',
                'phone_number' => '+255765234567',
                'shop_name' => 'Julius Leather Works',
                'business_description' => 'Premium handcrafted leather goods including sandals, shoes, and furniture',
            ],
            [
                'first_name' => 'Maximillian',
                'last_name' => 'William',
                'email' => 'max.william@gmail.com',
                'phone_number' => '+255776345678',
                'shop_name' => 'Makonde Masters',
                'business_description' => 'Authentic Makonde wood sculptures and traditional carvings',
            ],
            [
                'first_name' => 'Heri',
                'last_name' => 'Ngorinde',
                'email' => 'heri.ngorinde@gmail.com',
                'phone_number' => '+255787456789',
                'shop_name' => 'Heritage Pottery & Beads',
                'business_description' => 'Traditional clay pottery and Maasai beadwork jewelry',
            ],
        ];

        foreach ($sellers as $sellerData) {
            $user = User::create([
                'first_name' => $sellerData['first_name'],
                'last_name' => $sellerData['last_name'],
                'email' => $sellerData['email'],
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
                'phone_number' => $sellerData['phone_number'],
                'role' => 'seller',
                'status' => 'active',
            ]);

            SellerProfile::create([
                'user_id' => $user->id,
                'shop_name' => $sellerData['shop_name'],
                'shop_slug' => Str::slug($sellerData['shop_name']),
                'business_description' => $sellerData['business_description'],
                'approval_status' => 'approved',
                'approval_date' => now(),
                'approved_by' => $admin->id,
                'wallet_balance_tsh' => rand(50000, 500000),
                'lifetime_sales_tsh' => rand(1000000, 5000000),
                'total_products' => rand(10, 50),
                'total_orders' => rand(50, 200),
                'average_rating' => round(rand(40, 50) / 10, 1),
                'is_active' => true,
            ]);
        }

        // Create additional sellers
        for ($i = 5; $i <= 10; $i++) {
            $user = User::create([
                'first_name' => fake()->firstName(),
                'last_name' => fake()->lastName(),
                'email' => "seller{$i}@craftycorner.co.tz",
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
                'phone_number' => '+255' . rand(700000000, 799999999),
                'role' => 'seller',
                'status' => 'active',
            ]);

            SellerProfile::create([
                'user_id' => $user->id,
                'shop_name' => fake()->company() . ' Crafts',
                'shop_slug' => Str::slug(fake()->company() . ' Crafts') . '-' . $i,
                'business_description' => fake()->text(200),
                'approval_status' => 'approved',
                'approval_date' => now(),
                'approved_by' => $admin->id,
                'wallet_balance_tsh' => rand(10000, 200000),
                'lifetime_sales_tsh' => rand(100000, 1000000),
                'total_products' => rand(5, 30),
                'total_orders' => rand(10, 100),
                'average_rating' => round(rand(35, 50) / 10, 1),
                'is_active' => true,
            ]);
        }

        // Create Buyer Users
        for ($i = 1; $i <= 50; $i++) {
            User::create([
                'first_name' => fake()->firstName(),
                'last_name' => fake()->lastName(),
                'email' => "buyer{$i}@example.com",
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
                'phone_number' => '+255' . rand(700000000, 799999999),
                'role' => 'buyer',
                'status' => 'active',
            ]);
        }

        // Create Products
        $sellers = User::where('role', 'seller')->get();
        $categories = Category::all();
        
        $productTemplates = [
            // Textiles
            ['name' => 'Handwoven Kitenge Fabric', 'category' => 'textiles-fabrics', 'price_range' => [45000, 85000]],
            ['name' => 'Traditional Batik Wall Hanging', 'category' => 'textiles-fabrics', 'price_range' => [35000, 65000]],
            ['name' => 'Vitenge Dress Material', 'category' => 'textiles-fabrics', 'price_range' => [40000, 70000]],
            
            // Pottery
            ['name' => 'Traditional Clay Water Pot', 'category' => 'pottery-ceramics', 'price_range' => [30000, 50000]],
            ['name' => 'Decorative Clay Vase', 'category' => 'pottery-ceramics', 'price_range' => [25000, 45000]],
            ['name' => 'Clay Serving Bowl Set', 'category' => 'pottery-ceramics', 'price_range' => [20000, 40000]],
            
            // Leather
            ['name' => 'Handcrafted Leather Sandals', 'category' => 'leather-goods', 'price_range' => [60000, 100000]],
            ['name' => 'Premium Leather Shoes', 'category' => 'leather-goods', 'price_range' => [80000, 150000]],
            ['name' => 'Leather Messenger Bag', 'category' => 'leather-goods', 'price_range' => [70000, 120000]],
            ['name' => 'Traditional Leather Chair', 'category' => 'leather-goods', 'price_range' => [200000, 400000]],
            
            // Wood Crafts
            ['name' => 'Makonde Ebony Sculpture', 'category' => 'wood-crafts', 'price_range' => [100000, 300000]],
            ['name' => 'Wooden Coffee Table', 'category' => 'wood-crafts', 'price_range' => [150000, 350000]],
            ['name' => 'Hand-carved Decorative Mask', 'category' => 'wood-crafts', 'price_range' => [50000, 150000]],
            
            // Basketry
            ['name' => 'Sisal Basket Set', 'category' => 'basketry-weaving', 'price_range' => [40000, 80000]],
            ['name' => 'Palm Leaf Storage Basket', 'category' => 'basketry-weaving', 'price_range' => [30000, 60000]],
            
            // Jewelry
            ['name' => 'Maasai Beaded Necklace', 'category' => 'jewelry-beadwork', 'price_range' => [35000, 70000]],
            ['name' => 'Traditional Bracelet Set', 'category' => 'jewelry-beadwork', 'price_range' => [25000, 50000]],
        ];

        $productCount = 0;
        foreach ($productTemplates as $template) {
            $category = $categories->where('slug', $template['category'])->first();
            
            // Create 3-5 variations of each product template
            for ($i = 1; $i <= rand(3, 5); $i++) {
                $productCount++;
                $seller = $sellers->random();
                $price = rand($template['price_range'][0], $template['price_range'][1]);
                $hasDiscount = rand(0, 1);
                $originalPrice = $hasDiscount ? $price + rand(5000, 15000) : null;
                
                $product = Product::create([
                    'seller_id' => $seller->id,
                    'category_id' => $category->id,
                    'name' => $template['name'] . ' - Style ' . $i,
                    'slug' => Str::slug($template['name'] . ' Style ' . $i) . '-' . $productCount,
                    'description' => fake()->text(500),
                    'short_description' => fake()->text(150),
                    'price_tsh' => $price,
                    'original_price_tsh' => $originalPrice,
                    'stock_quantity' => rand(5, 50),
                    'minimum_order_quantity' => 1,
                    'sku' => 'CC-' . strtoupper(Str::random(8)),
                    'thumbnail' => 'https://images.unsplash.com/photo-' . rand(1500000000000, 1700000000000) . '?w=400',
                    'specifications' => [
                        'material' => fake()->word(),
                        'origin' => 'Tanzania',
                        'handmade' => true,
                    ],
                    'weight_kg' => rand(1, 20) / 10,
                    'dimensions' => rand(10, 100) . 'cm x ' . rand(10, 100) . 'cm',
                    'is_active' => true,
                    'is_featured' => rand(0, 1),
                    'views_count' => rand(10, 1000),
                    'sales_count' => rand(0, 50),
                    'average_rating' => round(rand(35, 50) / 10, 1),
                    'reviews_count' => rand(0, 20),
                ]);

                // Create product images
                for ($j = 1; $j <= rand(2, 5); $j++) {
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image_url' => 'https://images.unsplash.com/photo-' . rand(1500000000000, 1700000000000) . '?w=600',
                        'alt_text' => $product->name . ' - Image ' . $j,
                        'sort_order' => $j,
                        'is_primary' => $j === 1,
                    ]);
                }
            }
        }

        // Create Delivery Addresses
        $buyers = User::where('role', 'buyer')->get();
        $tanzanianRegions = [
            ['region' => 'Dar es Salaam', 'districts' => ['Kinondoni', 'Ilala', 'Temeke', 'Ubungo', 'Kigamboni']],
            ['region' => 'Mwanza', 'districts' => ['Nyamagana', 'Ilemela']],
            ['region' => 'Arusha', 'districts' => ['Arusha City', 'Arusha Rural']],
            ['region' => 'Dodoma', 'districts' => ['Dodoma Urban', 'Dodoma Rural']],
            ['region' => 'Mbeya', 'districts' => ['Mbeya City', 'Mbeya Rural']],
        ];

        foreach ($buyers->take(30) as $buyer) {
            $regionData = fake()->randomElement($tanzanianRegions);
            DeliveryAddress::create([
                'user_id' => $buyer->id,
                'receiver_name' => $buyer->full_name,
                'receiver_phone' => $buyer->phone_number,
                'region' => $regionData['region'],
                'district' => fake()->randomElement($regionData['districts']),
                'ward' => fake()->word() . ' Ward',
                'street_address' => fake()->streetAddress(),
                'landmark' => 'Near ' . fake()->company(),
                'is_default' => true,
                'delivery_instructions' => fake()->optional()->sentence(),
            ]);
        }

        // Create Reviews
        $products = Product::all();
        foreach ($buyers->take(25) as $buyer) {
            $reviewCount = rand(1, 5);
            $reviewedProducts = $products->random($reviewCount);
            
            foreach ($reviewedProducts as $product) {
                Review::create([
                    'buyer_id' => $buyer->id,
                    'product_id' => $product->id,
                    'rating' => rand(3, 5),
                    'title' => fake()->sentence(4),
                    'review_text' => fake()->text(300),
                    'is_verified_purchase' => rand(0, 1),
                    'is_approved' => true,
                    'approved_at' => now(),
                    'approved_by' => $admin->id,
                    'helpful_votes' => rand(0, 10),
                ]);
            }
        }

        // Create Comments
        foreach ($buyers->take(20) as $buyer) {
            $commentCount = rand(1, 3);
            $commentedProducts = $products->random($commentCount);
            
            foreach ($commentedProducts as $product) {
                Comment::create([
                    'user_id' => $buyer->id,
                    'product_id' => $product->id,
                    'comment_text' => fake()->text(200),
                    'is_approved' => true,
                    'approved_at' => now(),
                    'approved_by' => $admin->id,
                    'likes_count' => rand(0, 5),
                ]);
            }
        }

        // Create Shipping Methods
        $shippingMethods = [
            [
                'name' => 'Standard Delivery',
                'code' => 'standard',
                'description' => 'Regular delivery within 3-7 business days',
                'base_cost_tsh' => 5000,
                'cost_per_kg_tsh' => 1000,
                'estimated_days_min' => 3,
                'estimated_days_max' => 7,
                'available_regions' => json_encode(['Dar es Salaam', 'Mwanza', 'Arusha', 'Dodoma']),
                'max_weight_kg' => 50,
                'is_active' => true,
                'sort_order' => 1
            ],
            [
                'name' => 'Express Delivery',
                'code' => 'express',
                'description' => 'Fast delivery within 1-3 business days',
                'base_cost_tsh' => 10000,
                'cost_per_kg_tsh' => 2000,
                'estimated_days_min' => 1,
                'estimated_days_max' => 3,
                'available_regions' => json_encode(['Dar es Salaam', 'Mwanza', 'Arusha']),
                'max_weight_kg' => 30,
                'is_active' => true,
                'sort_order' => 2
            ],
            [
                'name' => 'Pickup from Store',
                'code' => 'pickup',
                'description' => 'Free pickup from seller location',
                'base_cost_tsh' => 0,
                'estimated_days_min' => 0,
                'estimated_days_max' => 1,
                'available_regions' => json_encode(['All Regions']),
                'is_active' => true,
                'sort_order' => 3
            ],
        ];

        foreach ($shippingMethods as $methodData) {
            ShippingMethod::create($methodData);
        }

        // Create Sample Coupons
        $coupons = [
            [
                'code' => 'WELCOME10',
                'name' => 'Welcome Discount',
                'description' => '10% off for new customers',
                'type' => 'percentage',
                'value' => 10,
                'minimum_amount_tsh' => 50000,
                'maximum_discount_tsh' => 20000,
                'usage_limit' => 1000,
                'usage_limit_per_user' => 1,
                'is_active' => true,
                'starts_at' => now(),
                'expires_at' => now()->addMonths(6),
                'created_by' => $admin->id,
            ],
            [
                'code' => 'CRAFTS20',
                'name' => 'Craft Lovers Discount',
                'description' => '20000 TZS off on orders above 100000 TZS',
                'type' => 'fixed_amount',
                'value' => 20000,
                'minimum_amount_tsh' => 100000,
                'usage_limit' => 500,
                'usage_limit_per_user' => 2,
                'is_active' => true,
                'starts_at' => now(),
                'expires_at' => now()->addMonths(3),
                'created_by' => $admin->id,
            ],
        ];

        foreach ($coupons as $couponData) {
            Coupon::create($couponData);
        }

        // Create Wishlists
        foreach ($buyers->take(20) as $buyer) {
            $wishlistCount = rand(3, 8);
            $wishlistProducts = $products->random($wishlistCount);
            
            foreach ($wishlistProducts as $product) {
                Wishlist::create([
                    'user_id' => $buyer->id,
                    'product_id' => $product->id,
                ]);
            }
        }
        $allUsers = User::all();
        foreach ($allUsers->take(30) as $user) {
            Notification::create([
                'recipient_id' => $user->id,
                'sender_id' => $admin->id,
                'title' => 'Welcome to CraftyCorner!',
                'message' => 'Thank you for joining our community of authentic Tanzanian craft lovers.',
                'type' => 'account',
                'data' => json_encode(['welcome' => true]),
                'is_read' => rand(0, 1),
                'read_at' => rand(0, 1) ? now() : null,
                'priority' => 'medium',
            ]);
        }

        $this->command->info('CraftyCorner database seeded successfully!');
        $this->command->info('Admin: admin@craftycorner.co.tz / password');
        $this->command->info('Sellers: fadhila.mdachi@gmail.com, ambrose.julius@gmail.com, etc. / password');
        $this->command->info('Buyers: buyer1@example.com, buyer2@example.com, etc. / password');
    }
}