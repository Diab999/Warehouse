<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Brand;

class BrandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $brands = [
            [
                'name' => 'Apple',
                'description' => 'Technology company known for innovative consumer electronics.',
                'is_active' => true,
            ],
            [
                'name' => 'Samsung',
                'description' => 'Multinational conglomerate specializing in electronics and technology.',
                'is_active' => true,
            ],
            [
                'name' => 'Nike',
                'description' => 'Global athletic footwear and apparel company.',
                'is_active' => true,
            ],
            [
                'name' => 'Adidas',
                'description' => 'German multinational corporation that designs and manufactures shoes and clothing.',
                'is_active' => true,
            ],
            [
                'name' => 'Sony',
                'description' => 'Japanese multinational conglomerate corporation.',
                'is_active' => true,
            ],
            [
                'name' => 'Microsoft',
                'description' => 'American multinational technology corporation.',
                'is_active' => true,
            ],
            [
                'name' => 'Dell',
                'description' => 'American multinational computer technology company.',
                'is_active' => true,
            ],
            [
                'name' => 'HP',
                'description' => 'American multinational information technology company.',
                'is_active' => true,
            ],
            [
                'name' => 'Generic',
                'description' => 'Generic brand for unbranded products.',
                'is_active' => true,
            ],
            [
                'name' => 'Discontinued',
                'description' => 'Brand for discontinued products.',
                'is_active' => false,
            ],
        ];

        foreach ($brands as $brand) {
            Brand::firstOrCreate(
                ['name' => $brand['name']],
                $brand
            );
        }
    }
}
