<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Electronics',
                'slug' => 'electronics',
                'description' => 'Electronic devices, gadgets, and accessories',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Clothing & Fashion',
                'slug' => 'clothing-fashion',
                'description' => 'Apparel, shoes, and fashion accessories',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Home & Garden',
                'slug' => 'home-garden',
                'description' => 'Home improvement, furniture, and garden supplies',
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Books & Education',
                'slug' => 'books-education',
                'description' => 'Books, educational materials, and learning resources',
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'Sports & Recreation',
                'slug' => 'sports-recreation',
                'description' => 'Sports equipment, outdoor gear, and recreational items',
                'is_active' => true,
                'sort_order' => 5,
            ],
            [
                'name' => 'Health & Beauty',
                'slug' => 'health-beauty',
                'description' => 'Health products, cosmetics, and personal care items',
                'is_active' => true,
                'sort_order' => 6,
            ],
            [
                'name' => 'Food & Beverages',
                'slug' => 'food-beverages',
                'description' => 'Food items, beverages, and culinary products',
                'is_active' => true,
                'sort_order' => 7,
            ],
            [
                'name' => 'Automotive',
                'slug' => 'automotive',
                'description' => 'Car parts, accessories, and automotive supplies',
                'is_active' => true,
                'sort_order' => 8,
            ],
            [
                'name' => 'Arts & Crafts',
                'slug' => 'arts-crafts',
                'description' => 'Art supplies, craft materials, and creative tools',
                'is_active' => true,
                'sort_order' => 9,
            ],
            [
                'name' => 'Toys & Games',
                'slug' => 'toys-games',
                'description' => 'Toys, games, and entertainment products for all ages',
                'is_active' => true,
                'sort_order' => 10,
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }

        $this->command->info('Categories seeded successfully!');
    }
}
