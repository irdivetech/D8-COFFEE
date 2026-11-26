<?php

namespace App\Models;

class Product
{
    private static array $products = [
        // BEVERAGES - Classic
        [
            'id' => 1,
            'name' => 'Cappucino',
            'category' => 'BEVERAGES',
            'subcategory' => 'classic',
            'description' => 'A bold and concentrated shot of coffee with rich steamed milk foam.',
            'price' => 25000.00,
            'image' => 'products/cappuccino.jpg',
            'available' => true,
            'options' => [
                'temperature' => ['Hot', 'Iced'],
                'sweetness' => ['Normal (100%)', 'Less Sweet (70%)', 'Half Sweet (50%)', 'Unsweetened (0%)'],
                'dairy' => ['Regular Fresh Milk', 'Oat Milk (+Rp 6.000)', 'Almond Milk (+Rp 6.000)'],
                'extra' => ['Extra Espresso Shot (+Rp 5.000)', 'Vanilla Syrup (+Rp 4.000)']
            ]
        ],
        [
            'id' => 2,
            'name' => 'Americano',
            'category' => 'BEVERAGES',
            'subcategory' => 'classic',
            'description' => 'Rich espresso diluted with pure hot or ice water for a clean, nuanced finish.',
            'price' => 22000.00,
            'image' => 'products/americano.jpg',
            'available' => true,
            'options' => [
                'temperature' => ['Hot', 'Iced'],
                'sweetness' => ['Unsweetened (0%)', 'Normal (100%)', 'Less Sweet (70%)'],
                'extra' => ['Extra Espresso Shot (+Rp 5.000)']
            ]
        ],
        [
            'id' => 3,
            'name' => 'Caffe Latte',
            'category' => 'BEVERAGES',
            'subcategory' => 'classic',
            'description' => 'Velvety micro-foamed milk poured over our signature double espresso.',
            'price' => 26000.00,
            'image' => 'products/latte.jpg',
            'available' => true,
            'options' => [
                'temperature' => ['Hot', 'Iced'],
                'sweetness' => ['Normal (100%)', 'Less Sweet (70%)', 'Half Sweet (50%)', 'Unsweetened (0%)'],
                'dairy' => ['Regular Fresh Milk', 'Oat Milk (+Rp 6.000)'],
                'extra' => ['Caramel Syrup (+Rp 4.000)', 'Hazelnut Syrup (+Rp 4.000)']
            ]
        ],
        [
            'id' => 4,
            'name' => 'Flat White',
            'category' => 'BEVERAGES',
            'subcategory' => 'classic',
            'description' => 'Stronger espresso ratio combined with smooth microfoam for true coffee purists.',
            'price' => 27000.00,
            'image' => 'products/flat_white.jpg',
            'available' => true,
            'options' => [
                'temperature' => ['Hot', 'Iced'],
                'sweetness' => ['Unsweetened (0%)', 'Normal (100%)']
            ]
        ],

        // BEVERAGES - Slow Bar
        [
            'id' => 5,
            'name' => 'V60 Single Origin',
            'category' => 'BEVERAGES',
            'subcategory' => 'slow_bar',
            'description' => 'Manual pour-over highlighting delicate floral, citrus and berry aromatics.',
            'price' => 32000.00,
            'image' => 'products/slowbar_v60.jpg',
            'available' => true,
            'options' => [
                'temperature' => ['Hot', 'Iced'],
                'beans' => ['Ethiopia Yirgacheffe', 'Colombia Huila Geisha', 'Sumatra Kerinci Natural']
            ]
        ],
        [
            'id' => 6,
            'name' => 'Japanese Iced Drip',
            'category' => 'BEVERAGES',
            'subcategory' => 'slow_bar',
            'description' => 'Filter coffee dripped directly over ice cubes for vibrant and crisp acidity.',
            'price' => 34000.00,
            'image' => 'products/slowbar_v60.jpg',
            'available' => true,
            'options' => [
                'temperature' => ['Iced'],
                'sweetness' => ['Unsweetened (0%)', 'Light Simple Syrup']
            ]
        ],

        // BEVERAGES - Cloud Series
        [
            'id' => 7,
            'name' => 'Sea Salt Cloud Latte',
            'category' => 'BEVERAGES',
            'subcategory' => 'cloud_series',
            'description' => 'Iced espresso latte topped with thick, velvety sea-salt cream cloud.',
            'price' => 29000.00,
            'image' => 'products/cloud_latte.jpg',
            'available' => true,
            'options' => [
                'temperature' => ['Iced'],
                'sweetness' => ['Normal (100%)', 'Less Sweet (70%)'],
                'ice' => ['Normal Ice', 'Less Ice']
            ]
        ],
        [
            'id' => 8,
            'name' => 'Cloud Biscoff Espresso',
            'category' => 'BEVERAGES',
            'subcategory' => 'cloud_series',
            'description' => 'Special iced coffee with crunchy caramelised Lotus Biscoff crumble & cloud foam.',
            'price' => 32000.00,
            'image' => 'promotions/hero-slide-3.jpg',
            'available' => true,
            'options' => [
                'temperature' => ['Iced'],
                'sweetness' => ['Normal (100%)', 'Less Sweet (70%)']
            ]
        ],

        // BEVERAGES - Dirty Coffee
        [
            'id' => 9,
            'name' => 'Signature Dirty Coffee',
            'category' => 'BEVERAGES',
            'subcategory' => 'dirty_coffee',
            'description' => 'Double ristretto extracted directly onto ice-cold sweet layered milk.',
            'price' => 28000.00,
            'image' => 'products/dirty_coffee.jpg',
            'available' => true,
            'options' => [
                'temperature' => ['Chilled (No Ice)'],
                'sweetness' => ['Fixed Recipe (Sweet Cream & Milk)']
            ]
        ],

        // BEVERAGES - Sparkling Coffee
        [
            'id' => 10,
            'name' => 'Sparkling Lemon Cold Brew',
            'category' => 'BEVERAGES',
            'subcategory' => 'sparkling_coffee',
            'description' => 'Refreshing artisanal tonic, fresh Sicilian lemon juice, and dark roast cold brew.',
            'price' => 30000.00,
            'image' => 'products/sparkling_coffee.jpg',
            'available' => true,
            'options' => [
                'temperature' => ['Iced'],
                'sweetness' => ['Normal (100%)', 'Less Sweet (70%)']
            ]
        ],

        // BEVERAGES - Tea
        [
            'id' => 11,
            'name' => 'Kyoto Matcha Latte',
            'category' => 'BEVERAGES',
            'subcategory' => 'tea',
            'description' => 'First harvest ceremonial Kyoto green tea whisked with creamy milk.',
            'price' => 28000.00,
            'image' => 'promotions/hero-slide-2.jpg',
            'available' => true,
            'options' => [
                'temperature' => ['Hot', 'Iced'],
                'sweetness' => ['Normal (100%)', 'Less Sweet (70%)', 'Unsweetened (0%)']
            ]
        ],
        [
            'id' => 12,
            'name' => 'Artisan Earl Grey Reserve',
            'category' => 'BEVERAGES',
            'subcategory' => 'tea',
            'description' => 'Handpicked Ceylon black tea infused with natural Italian bergamot oil.',
            'price' => 24000.00,
            'image' => 'products/artisan_tea.jpg',
            'available' => true,
            'options' => [
                'temperature' => ['Hot', 'Iced'],
                'sweetness' => ['Unsweetened (0%)', 'Light Honey']
            ]
        ],

        // PASTRY
        [
            'id' => 13,
            'name' => 'Butter French Croissant',
            'category' => 'PASTRY',
            'subcategory' => null,
            'description' => 'Golden flaky 100% Normandy butter croissant baked fresh every morning.',
            'price' => 22000.00,
            'image' => 'products/croissant.jpg',
            'available' => true,
            'options' => [
                'serving' => ['Warmed', 'Room Temperature'],
                'addon' => ['Extra Strawberry Jam (+Rp 3.000)', 'Salted Butter (+Rp 3.000)']
            ]
        ],
        [
            'id' => 14,
            'name' => 'Pain Au Chocolat',
            'category' => 'PASTRY',
            'subcategory' => null,
            'description' => 'Multi-layered butter puff pastry filled with twin bars of Valrhona dark chocolate.',
            'price' => 26000.00,
            'image' => 'products/pain_au_chocolat.jpg',
            'available' => true,
            'options' => [
                'serving' => ['Warmed', 'Room Temperature']
            ]
        ],

        // FOODS
        [
            'id' => 15,
            'name' => 'Truffle Parmesan Fries',
            'category' => 'FOODS',
            'subcategory' => null,
            'description' => 'Crisp straight-cut potato fries drizzled with white truffle oil & aged parmesan.',
            'price' => 32000.00,
            'image' => 'products/truffle_fries.jpg',
            'available' => true,
            'options' => [
                'dip' => ['Garlic Aioli', 'Spicy Mayo', 'Tomato Ketchup']
            ]
        ],
        [
            'id' => 16,
            'name' => 'Creamy Smoked Carbonara',
            'category' => 'FOODS',
            'subcategory' => null,
            'description' => 'Spaghetti al dente with smoked beef brisket, egg yolk emulsion and cracked pepper.',
            'price' => 45000.00,
            'image' => 'products/carbonara.jpg',
            'available' => true,
            'options' => [
                'spiciness' => ['Mild', 'Medium', 'Extra Hot'],
                'extra' => ['Extra Smoked Beef (+Rp 8.000)']
            ]
        ],
        [
            'id' => 17,
            'name' => 'D8 Wagyu Burger',
            'category' => 'FOODS',
            'subcategory' => null,
            'description' => 'Juicy wagyu beef patty, cheddar melt, caramelized onions in artisanal brioche bun.',
            'price' => 52000.00,
            'image' => 'products/d8_burger.jpg',
            'available' => true,
            'options' => [
                'doneness' => ['Medium Well', 'Well Done'],
                'extra' => ['Extra Cheddar Cheese (+Rp 5.000)', 'Sunny Side Up Egg (+Rp 5.000)']
            ]
        ]
    ];

    public static function all(): array
    {
        return self::$products;
    }

    public static function find(int $id): ?array
    {
        foreach (self::$products as $product) {
            if ($product['id'] === $id) {
                return $product;
            }
        }
        return null;
    }

    public static function getByCategory(string $category, ?string $subcategory = null): array
    {
        $filtered = [];
        $category = strtoupper($category);

        foreach (self::$products as $product) {
            if ($product['category'] === $category) {
                if ($subcategory !== null && !empty($subcategory) && $subcategory !== 'all') {
                    if (($product['subcategory'] ?? '') === $subcategory) {
                        $filtered[] = $product;
                    }
                } else {
                    $filtered[] = $product;
                }
            }
        }
        return $filtered;
    }

    public static function search(string $keyword): array
    {
        $keyword = strtolower(trim($keyword));
        if ($keyword === '') {
            return self::all();
        }

        $results = [];
        foreach (self::$products as $product) {
            $inName = str_contains(strtolower($product['name']), $keyword);
            $inDesc = str_contains(strtolower($product['description']), $keyword);
            $inCat = str_contains(strtolower($product['category']), $keyword);
            $inSub = str_contains(strtolower($product['subcategory'] ?? ''), $keyword);

            if ($inName || $inDesc || $inCat || $inSub) {
                $results[] = $product;
            }
        }
        return $results;
    }
}
