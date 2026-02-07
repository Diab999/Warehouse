<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Unit;

class UnitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $units = [
            ['name' => 'Piece', 'symbol' => 'pc'],
            ['name' => 'Pair', 'symbol' => 'pair'],
            ['name' => 'Kilogram', 'symbol' => 'kg'],
            ['name' => 'Gram', 'symbol' => 'g'],
            ['name' => 'Liter', 'symbol' => 'L'],
            ['name' => 'Meter', 'symbol' => 'm'],
            ['name' => 'Box', 'symbol' => 'box'],
            ['name' => 'Pack', 'symbol' => 'pack'],
            ['name' => 'Dozen', 'symbol' => 'doz'],
            ['name' => 'Gallon', 'symbol' => 'gal'],
            ['name' => 'Pound', 'symbol' => 'lb'],
            ['name' => 'Ton', 'symbol' => 't'],
            ['name' => 'Milliliter', 'symbol' => 'ml'],
            ['name' => 'Centimeter', 'symbol' => 'cm'],
            ['name' => 'Inch', 'symbol' => 'in'],
            ['name' => 'Foot', 'symbol' => 'ft'],
        ];

        foreach ($units as $unit) {
            Unit::firstOrCreate(
                ['name' => $unit['name']],
                $unit
            );
        }
    }
}
