<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Categories
        $categories = [
            ['id' => 1, 'name' => 'BEVERAGES', 'slug' => 'beverages', 'sort_order' => 1],
            ['id' => 2, 'name' => 'PASTRY', 'slug' => 'pastry', 'sort_order' => 2],
            ['id' => 3, 'name' => 'FOODS', 'slug' => 'foods', 'sort_order' => 3],
        ];
        foreach ($categories as $cat) {
            DB::table('categories')->updateOrInsert(['id' => $cat['id']], array_merge($cat, ['created_at' => now(), 'updated_at' => now()]));
        }

        // 2. Subcategories (Beverages)
        $subcategories = [
            ['id' => 1, 'category_id' => 1, 'name' => 'Classic', 'slug' => 'classic', 'icon_svg' => 'cat_classic.svg', 'sort_order' => 1],
            ['id' => 2, 'category_id' => 1, 'name' => 'Slow Bar', 'slug' => 'slow_bar', 'icon_svg' => 'cat_slowbar.svg', 'sort_order' => 2],
            ['id' => 3, 'category_id' => 1, 'name' => 'Cloud Series', 'slug' => 'cloud_series', 'icon_svg' => 'cat_cloud.svg', 'sort_order' => 3],
            ['id' => 4, 'category_id' => 1, 'name' => 'Dirty Coffee', 'slug' => 'dirty_coffee', 'icon_svg' => 'cat_dirty.svg', 'sort_order' => 4],
            ['id' => 5, 'category_id' => 1, 'name' => 'Sparkling Coffee', 'slug' => 'sparkling_coffee', 'icon_svg' => 'cat_sparkling.svg', 'sort_order' => 5],
            ['id' => 6, 'category_id' => 1, 'name' => 'Tea', 'slug' => 'tea', 'icon_svg' => 'cat_tea.svg', 'sort_order' => 6],
        ];
        foreach ($subcategories as $sub) {
            DB::table('subcategories')->updateOrInsert(['id' => $sub['id']], array_merge($sub, ['created_at' => now(), 'updated_at' => now()]));
        }

        // 3. Products
        $products = [
            // Classic
            [
                'id' => 1, 'category_id' => 1, 'subcategory_id' => 1,
                'name' => 'Cafe Latte', 'slug' => 'cafe-latte',
                'description' => 'Espresso with velvety steamed fresh milk and thin microfoam.',
                'price' => 35000, 'image' => 'products/latte.jpg',
                'is_available' => true, 'badge' => 'Best Seller'
            ],
            [
                'id' => 2, 'category_id' => 1, 'subcategory_id' => 1,
                'name' => 'Americano', 'slug' => 'americano',
                'description' => 'Rich double espresso diluted with hot or cold mountain spring water.',
                'price' => 28000, 'image' => 'products/americano.jpg',
                'is_available' => true, 'badge' => null
            ],
            [
                'id' => 3, 'category_id' => 1, 'subcategory_id' => 1,
                'name' => 'Cappuccino', 'slug' => 'cappuccino',
                'description' => 'Balanced double shot espresso topped with equal parts steamed milk and dense milk foam.',
                'price' => 35000, 'image' => 'products/cappuccino.jpg',
                'is_available' => true, 'badge' => null
            ],
            [
                'id' => 4, 'category_id' => 1, 'subcategory_id' => 1,
                'name' => 'Caramel Macchiato', 'slug' => 'caramel-macchiato',
                'description' => 'Freshly steamed milk with vanilla-flavored syrup marked with espresso and topped with caramel drizzle.',
                'price' => 42000, 'image' => 'products/latte.jpg',
                'is_available' => true, 'badge' => 'Popular'
            ],
            // Slow Bar
            [
                'id' => 5, 'category_id' => 1, 'subcategory_id' => 2,
                'name' => 'V60 Single Origin', 'slug' => 'v60-single-origin',
                'description' => 'Hand-poured specialty beans with delicate floral and citrus tasting notes.',
                'price' => 45000, 'image' => 'products/slowbar_v60.jpg',
                'is_available' => true, 'badge' => 'Signature'
            ],
            [
                'id' => 6, 'category_id' => 1, 'subcategory_id' => 2,
                'name' => 'Aeropress Special', 'slug' => 'aeropress-special',
                'description' => 'Full-bodied immersion brew highlighting sweet chocolate and nut undertones.',
                'price' => 42000, 'image' => 'products/slowbar_v60.jpg',
                'is_available' => true, 'badge' => null
            ],
            // Cloud Series
            [
                'id' => 7, 'category_id' => 1, 'subcategory_id' => 3,
                'name' => 'Sea Salt Cloud Latte', 'slug' => 'sea-salt-cloud-latte',
                'description' => 'Signature iced espresso layered with rich velvety sea salt cream foam.',
                'price' => 45000, 'image' => 'products/cloud_latte.jpg',
                'is_available' => true, 'badge' => 'Signature'
            ],
            [
                'id' => 8, 'category_id' => 1, 'subcategory_id' => 3,
                'name' => 'Coconut Cloud Cold Brew', 'slug' => 'coconut-cloud-cold-brew',
                'description' => 'Slow-steeped 16h cold brew with naturally sweet coconut cream layer.',
                'price' => 48000, 'image' => 'products/cloud_latte.jpg',
                'is_available' => true, 'badge' => null
            ],
            // Dirty Coffee
            [
                'id' => 9, 'category_id' => 1, 'subcategory_id' => 4,
                'name' => 'D8 Dirty Espresso', 'slug' => 'd8-dirty-espresso',
                'description' => 'Double ristretto shot poured gently over chilled secret milk blend.',
                'price' => 38000, 'image' => 'products/dirty_coffee.jpg',
                'is_available' => true, 'badge' => 'Must Try'
            ],
            [
                'id' => 10, 'category_id' => 1, 'subcategory_id' => 4,
                'name' => 'Dirty Matcha Latte', 'slug' => 'dirty-matcha-latte',
                'description' => 'Premium Uji ceremonial matcha layered with cold fresh milk and espresso topper.',
                'price' => 42000, 'image' => 'products/dirty_coffee.jpg',
                'is_available' => true, 'badge' => null
            ],
            // Sparkling Coffee
            [
                'id' => 11, 'category_id' => 1, 'subcategory_id' => 5,
                'name' => 'Yuzu Sparkling Espresso', 'slug' => 'yuzu-sparkling-espresso',
                'description' => 'Japanese yuzu puree, effervescent soda, topped with crisp espresso shot.',
                'price' => 40000, 'image' => 'products/sparkling_coffee.jpg',
                'is_available' => true, 'badge' => 'Refreshing'
            ],
            [
                'id' => 12, 'category_id' => 1, 'subcategory_id' => 5,
                'name' => 'Berry Fizz Americano', 'slug' => 'berry-fizz-americano',
                'description' => 'Wild strawberry reduction, tonic water, and chilled single origin espresso.',
                'price' => 40000, 'image' => 'products/sparkling_coffee.jpg',
                'is_available' => true, 'badge' => null
            ],
            // Tea
            [
                'id' => 13, 'category_id' => 1, 'subcategory_id' => 6,
                'name' => 'Royal Earl Grey Latte', 'slug' => 'royal-earl-grey-latte',
                'description' => 'Bergamot-infused whole leaf black tea with creamy steamed milk.',
                'price' => 35000, 'image' => 'products/artisan_tea.jpg',
                'is_available' => true, 'badge' => null
            ],
            [
                'id' => 14, 'category_id' => 1, 'subcategory_id' => 6,
                'name' => 'Hibiscus Peach Iced Tea', 'slug' => 'hibiscus-peach-iced-tea',
                'description' => 'Refreshing cold brewed hibiscus flower tea infused with white peach syrup.',
                'price' => 32000, 'image' => 'products/artisan_tea.jpg',
                'is_available' => true, 'badge' => null
            ],
            // Pastry
            [
                'id' => 15, 'category_id' => 2, 'subcategory_id' => null,
                'name' => 'Butter Croissant', 'slug' => 'butter-croissant',
                'description' => 'French butter laminated pastry, flaky golden crust and tender honeycomb interior.',
                'price' => 28000, 'image' => 'products/croissant.jpg',
                'is_available' => true, 'badge' => 'Freshly Baked'
            ],
            [
                'id' => 16, 'category_id' => 2, 'subcategory_id' => null,
                'name' => 'Pain au Chocolat', 'slug' => 'pain-au-chocolat',
                'description' => 'Crisp multi-layered pastry filled with two batons of Belgian dark chocolate.',
                'price' => 32000, 'image' => 'products/pain_au_chocolat.jpg',
                'is_available' => true, 'badge' => null
            ],
            [
                'id' => 17, 'category_id' => 2, 'subcategory_id' => null,
                'name' => 'Cinnamon Roll', 'slug' => 'cinnamon-roll',
                'description' => 'Soft spiced brioche rolled with Korintje cinnamon and cream cheese glaze.',
                'price' => 30000, 'image' => 'products/croissant.jpg',
                'is_available' => true, 'badge' => null
            ],
            // Foods
            [
                'id' => 18, 'category_id' => 3, 'subcategory_id' => null,
                'name' => 'D8 Truffle Fries', 'slug' => 'd8-truffle-fries',
                'description' => 'Crispy shoe-string potatoes tossed in white truffle oil and grated parmesan.',
                'price' => 38000, 'image' => 'products/truffle_fries.jpg',
                'is_available' => true, 'badge' => 'Favorite'
            ],
            [
                'id' => 19, 'category_id' => 3, 'subcategory_id' => null,
                'name' => 'Smoked Beef Croissant Sandwich', 'slug' => 'smoked-beef-croissant-sandwich',
                'description' => 'Toasted croissant with premium smoked brisket, cheddar cheese, and dijon aioli.',
                'price' => 55000, 'image' => 'products/croissant.jpg',
                'is_available' => true, 'badge' => null
            ],
        ];

        foreach ($products as $p) {
            DB::table('products')->updateOrInsert(['id' => $p['id']], array_merge($p, ['created_at' => now(), 'updated_at' => now()]));
        }

        // 4. Product Options for Beverages (product_id 1 to 14)
        DB::table('product_options')->delete();
        $beverageIds = range(1, 14);
        foreach ($beverageIds as $pid) {
            $options = [
                // Temperature
                ['product_id' => $pid, 'option_type' => 'temperature', 'option_name' => 'Iced', 'extra_price' => 0, 'is_default' => true],
                ['product_id' => $pid, 'option_type' => 'temperature', 'option_name' => 'Hot', 'extra_price' => 0, 'is_default' => false],
                // Sweetness
                ['product_id' => $pid, 'option_type' => 'sweetness', 'option_name' => 'Normal Sweet (100%)', 'extra_price' => 0, 'is_default' => true],
                ['product_id' => $pid, 'option_type' => 'sweetness', 'option_name' => 'Less Sweet (70%)', 'extra_price' => 0, 'is_default' => false],
                ['product_id' => $pid, 'option_type' => 'sweetness', 'option_name' => 'Slight Sweet (50%)', 'extra_price' => 0, 'is_default' => false],
                ['product_id' => $pid, 'option_type' => 'sweetness', 'option_name' => 'No Sugar (0%)', 'extra_price' => 0, 'is_default' => false],
                // Milk
                ['product_id' => $pid, 'option_type' => 'milk', 'option_name' => 'Fresh Milk', 'extra_price' => 0, 'is_default' => true],
                ['product_id' => $pid, 'option_type' => 'milk', 'option_name' => 'Oat Milk (Oatly)', 'extra_price' => 10000, 'is_default' => false],
                ['product_id' => $pid, 'option_type' => 'milk', 'option_name' => 'Almond Milk', 'extra_price' => 10000, 'is_default' => false],
                // Extra
                ['product_id' => $pid, 'option_type' => 'extra', 'option_name' => 'Extra Espresso Shot', 'extra_price' => 8000, 'is_default' => false],
                ['product_id' => $pid, 'option_type' => 'extra', 'option_name' => 'Vanilla / Caramel Syrup', 'extra_price' => 5000, 'is_default' => false],
                ['product_id' => $pid, 'option_type' => 'extra', 'option_name' => 'Sea Salt Cream Foam', 'extra_price' => 8000, 'is_default' => false],
            ];
            foreach ($options as $opt) {
                DB::table('product_options')->insert(array_merge($opt, ['created_at' => now(), 'updated_at' => now()]));
            }
        }
    }
}
