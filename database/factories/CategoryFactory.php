<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = [
            'Electronics',
            'Clothing',
            'Books',
            'Home & Garden',
            'Sports & Outdoors',
            'Automotive',
            'Health & Beauty',
            'Toys & Games',
            'Food & Beverages',
            'Office Supplies',
            'Furniture',
            'Jewelry',
            'Tools & Hardware',
            'Pet Supplies',
            'Musical Instruments',
        ];

        $categoryName = $this->faker->randomElement($categories);
        
        return [
            'name' => $categoryName,
            'description' => $this->faker->optional()->paragraph(),
            'is_active' => $this->faker->boolean(85), // 85% chance of being active
        ];
    }
}
