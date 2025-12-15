<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Table;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Categories
        $categories = [
            [
                'name' => 'Makanan Utama',
                'slug' => 'makanan-utama',
                'icon' => '🍽️',
                'description' => 'Hidangan utama yang menggugah selera',
                'sort_order' => 1,
            ],
            [
                'name' => 'Minuman',
                'slug' => 'minuman',
                'icon' => '🥤',
                'description' => 'Berbagai pilihan minuman segar',
                'sort_order' => 2,
            ],
            [
                'name' => 'Appetizer',
                'slug' => 'appetizer',
                'icon' => '🥗',
                'description' => 'Hidangan pembuka yang lezat',
                'sort_order' => 3,
            ],
            [
                'name' => 'Dessert',
                'slug' => 'dessert',
                'icon' => '🍰',
                'description' => 'Aneka hidangan penutup manis',
                'sort_order' => 4,
            ],
            [
                'name' => 'Snack',
                'slug' => 'snack',
                'icon' => '🍟',
                'description' => 'Cemilan ringan untuk menemani',
                'sort_order' => 5,
            ],
        ];

        foreach ($categories as $categoryData) {
            Category::create($categoryData);
        }

        // Create Menu Items
        $menuItems = [
            // Makanan Utama
            [
                'category_id' => 1,
                'name' => 'Nasi Goreng Spesial',
                'slug' => 'nasi-goreng-spesial',
                'description' => 'Nasi goreng dengan telur, ayam, dan sayuran segar',
                'price' => 35000,
                'is_available' => true,
                'is_featured' => true,
                'is_popular' => true,
                'preparation_time' => 15,
            ],
            [
                'category_id' => 1,
                'name' => 'Mie Goreng Seafood',
                'slug' => 'mie-goreng-seafood',
                'description' => 'Mie goreng dengan udang, cumi, dan kerang pilihan',
                'price' => 42000,
                'is_available' => true,
                'is_featured' => true,
                'preparation_time' => 15,
            ],
            [
                'category_id' => 1,
                'name' => 'Ayam Bakar Madu',
                'slug' => 'ayam-bakar-madu',
                'description' => 'Ayam bakar dengan olesan madu dan bumbu rahasia',
                'price' => 45000,
                'discount_price' => 39000,
                'is_available' => true,
                'is_popular' => true,
                'preparation_time' => 20,
            ],
            [
                'category_id' => 1,
                'name' => 'Ikan Bakar Sambal Matah',
                'slug' => 'ikan-bakar-sambal-matah',
                'description' => 'Ikan gurame bakar dengan sambal matah khas Bali',
                'price' => 65000,
                'is_available' => true,
                'is_featured' => true,
                'preparation_time' => 25,
            ],
            [
                'category_id' => 1,
                'name' => 'Sate Ayam Madura',
                'slug' => 'sate-ayam-madura',
                'description' => '10 tusuk sate ayam dengan bumbu kacang',
                'price' => 35000,
                'is_available' => true,
                'is_popular' => true,
                'preparation_time' => 15,
            ],

            // Minuman
            [
                'category_id' => 2,
                'name' => 'Es Teh Manis',
                'slug' => 'es-teh-manis',
                'description' => 'Teh manis segar dengan es',
                'price' => 8000,
                'is_available' => true,
                'preparation_time' => 3,
            ],
            [
                'category_id' => 2,
                'name' => 'Jus Alpukat',
                'slug' => 'jus-alpukat',
                'description' => 'Jus alpukat segar dengan susu dan coklat',
                'price' => 25000,
                'is_available' => true,
                'is_popular' => true,
                'preparation_time' => 5,
            ],
            [
                'category_id' => 2,
                'name' => 'Es Kopi Susu',
                'slug' => 'es-kopi-susu',
                'description' => 'Kopi espresso dengan susu segar dan gula aren',
                'price' => 22000,
                'is_available' => true,
                'is_featured' => true,
                'preparation_time' => 5,
            ],
            [
                'category_id' => 2,
                'name' => 'Lemon Tea',
                'slug' => 'lemon-tea',
                'description' => 'Teh dengan perasan lemon segar',
                'price' => 15000,
                'is_available' => true,
                'preparation_time' => 3,
            ],

            // Appetizer
            [
                'category_id' => 3,
                'name' => 'Lumpia Goreng',
                'slug' => 'lumpia-goreng',
                'description' => '5 pcs lumpia isi sayuran dengan saus manis',
                'price' => 18000,
                'is_available' => true,
                'preparation_time' => 10,
            ],
            [
                'category_id' => 3,
                'name' => 'Salad Buah',
                'slug' => 'salad-buah',
                'description' => 'Potongan buah segar dengan saus yogurt',
                'price' => 25000,
                'is_available' => true,
                'is_featured' => true,
                'preparation_time' => 5,
            ],
            [
                'category_id' => 3,
                'name' => 'Sup Jagung',
                'slug' => 'sup-jagung',
                'description' => 'Sup krim jagung hangat dengan telur',
                'price' => 20000,
                'is_available' => true,
                'preparation_time' => 8,
            ],

            // Dessert
            [
                'category_id' => 4,
                'name' => 'Es Krim Sundae',
                'slug' => 'es-krim-sundae',
                'description' => 'Es krim vanilla dengan topping coklat dan kacang',
                'price' => 28000,
                'is_available' => true,
                'is_featured' => true,
                'preparation_time' => 5,
            ],
            [
                'category_id' => 4,
                'name' => 'Pancake Coklat',
                'slug' => 'pancake-coklat',
                'description' => 'Pancake lembut dengan saus coklat dan buah',
                'price' => 32000,
                'is_available' => true,
                'is_popular' => true,
                'preparation_time' => 10,
            ],
            [
                'category_id' => 4,
                'name' => 'Pisang Goreng Keju',
                'slug' => 'pisang-goreng-keju',
                'description' => 'Pisang goreng crispy dengan taburan keju',
                'price' => 22000,
                'is_available' => true,
                'preparation_time' => 8,
            ],

            // Snack
            [
                'category_id' => 5,
                'name' => 'French Fries',
                'slug' => 'french-fries',
                'description' => 'Kentang goreng renyah dengan saus sambal dan mayo',
                'price' => 20000,
                'is_available' => true,
                'is_popular' => true,
                'preparation_time' => 8,
            ],
            [
                'category_id' => 5,
                'name' => 'Chicken Wings',
                'slug' => 'chicken-wings',
                'description' => '6 pcs sayap ayam goreng dengan bumbu BBQ',
                'price' => 35000,
                'is_available' => true,
                'is_featured' => true,
                'preparation_time' => 12,
            ],
            [
                'category_id' => 5,
                'name' => 'Onion Rings',
                'slug' => 'onion-rings',
                'description' => 'Bawang goreng tepung renyah',
                'price' => 18000,
                'is_available' => true,
                'preparation_time' => 8,
            ],
        ];

        foreach ($menuItems as $itemData) {
            MenuItem::create($itemData);
        }

        // Create Tables (1-30)
        for ($i = 1; $i <= 30; $i++) {
            Table::create([
                'table_number' => (string) $i,
                'capacity' => $i <= 10 ? 2 : ($i <= 20 ? 4 : 6),
                'location' => $i <= 15 ? 'Indoor' : 'Outdoor',
                'status' => 'available',
                'is_active' => true,
            ]);
        }
    }
}
