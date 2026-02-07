<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Electronics',
                'description' => 'Electronic devices, gadgets, and accessories including smartphones, laptops, tablets, and audio equipment.',
                'is_active' => true,
            ],
            [
                'name' => 'Clothing',
                'description' => 'Apparel and fashion items including shirts, pants, dresses, shoes, and accessories.',
                'is_active' => true,
            ],
            [
                'name' => 'Books',
                'description' => 'Books, magazines, e-books, and educational materials across various genres and subjects.',
                'is_active' => true,
            ],
            [
                'name' => 'Home & Garden',
                'description' => 'Home improvement items, furniture, garden tools, and outdoor equipment.',
                'is_active' => true,
            ],
            [
                'name' => 'Sports & Outdoors',
                'description' => 'Sports equipment, outdoor gear, fitness accessories, and recreational items.',
                'is_active' => true,
            ],
            [
                'name' => 'Automotive',
                'description' => 'Car parts, accessories, tools, and automotive maintenance products.',
                'is_active' => true,
            ],
            [
                'name' => 'Health & Beauty',
                'description' => 'Personal care products, cosmetics, health supplements, and wellness items.',
                'is_active' => true,
            ],
            [
                'name' => 'Toys & Games',
                'description' => 'Children\'s toys, board games, video games, and entertainment products.',
                'is_active' => true,
            ],
            [
                'name' => 'Food & Beverages',
                'description' => 'Food products, beverages, snacks, and culinary ingredients.',
                'is_active' => false,
            ],
            [
                'name' => 'Office Supplies',
                'description' => 'Office equipment, stationery, paper products, and business accessories.',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['name' => $category['name']],
                $category
            );
        }
    }
}
