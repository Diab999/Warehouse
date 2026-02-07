<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Unit>
 */
class UnitFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $units = [
            ['name' => 'Piece', 'symbol' => 'pc'],
            ['name' => 'Kilogram', 'symbol' => 'kg'],
            ['name' => 'Gram', 'symbol' => 'g'],
            ['name' => 'Liter', 'symbol' => 'L'],
            ['name' => 'Meter', 'symbol' => 'm'],
            ['name' => 'Box', 'symbol' => 'box'],
            ['name' => 'Pack', 'symbol' => 'pack'],
            ['name' => 'Dozen', 'symbol' => 'doz'],
            ['name' => 'Gallon', 'symbol' => 'gal'],
            ['name' => 'Pound', 'symbol' => 'lb'],
        ];

        $unit = $this->faker->randomElement($units);
        
        return [
            'name' => $unit['name'],
            'symbol' => $unit['symbol'],
        ];
    }
}
