<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Unit;
use App\Models\Warehouse;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::all();
        $brands = Brand::all();
        $units = Unit::all();
        $warehouses = Warehouse::all();

        if ($categories->isEmpty() || $brands->isEmpty() || $units->isEmpty() || $warehouses->isEmpty()) {
            $this->command->warn('Required data (categories, brands, units, warehouses) not found. Please run their seeders first.');
            return;
        }

        $products = [
            [
                'name' => 'iPhone 15 Pro',
                'sku' => 'IPH15PRO-128',
                'barcode' => '1234567890123',
                'category_id' => $categories->where('name', 'Electronics')->first()->id,
                'brand_id' => $brands->where('name', 'Apple')->first()->id,
                'unit_id' => $units->where('name', 'Piece')->first()->id,
                'purchase_price' => 899.00,
                'selling_price' => 999.00,
                'minimum_stock_threshold' => 5,
                'reorder_quantity' => 20,
                'description' => 'Latest iPhone with advanced camera system and titanium design.',
                'is_active' => true,
            ],
            [
                'name' => 'Samsung Galaxy S24',
                'sku' => 'SGS24-256',
                'barcode' => '1234567890124',
                'category_id' => $categories->where('name', 'Electronics')->first()->id,
                'brand_id' => $brands->where('name', 'Samsung')->first()->id,
                'unit_id' => $units->where('name', 'Piece')->first()->id,
                'purchase_price' => 699.00,
                'selling_price' => 799.00,
                'minimum_stock_threshold' => 3,
                'reorder_quantity' => 15,
                'description' => 'Premium Android smartphone with AI-powered features.',
                'is_active' => true,
            ],
            [
                'name' => 'Nike Air Max 270',
                'sku' => 'NAM270-BLK-10',
                'barcode' => '1234567890125',
                'category_id' => $categories->where('name', 'Clothing')->first()->id,
                'brand_id' => $brands->where('name', 'Nike')->first()->id,
                'unit_id' => $units->where('name', 'Pair')->first()->id,
                'purchase_price' => 120.00,
                'selling_price' => 150.00,
                'minimum_stock_threshold' => 10,
                'reorder_quantity' => 50,
                'description' => 'Comfortable running shoes with Max Air cushioning.',
                'is_active' => true,
            ],
            [
                'name' => 'MacBook Pro 16"',
                'sku' => 'MBP16-M3-512',
                'barcode' => '1234567890126',
                'category_id' => $categories->where('name', 'Electronics')->first()->id,
                'brand_id' => $brands->where('name', 'Apple')->first()->id,
                'unit_id' => $units->where('name', 'Piece')->first()->id,
                'purchase_price' => 1999.00,
                'selling_price' => 2199.00,
                'minimum_stock_threshold' => 2,
                'reorder_quantity' => 10,
                'description' => 'Professional laptop with M3 chip and Liquid Retina XDR display.',
                'is_active' => true,
            ],
            [
                'name' => 'Office Chair Ergonomic',
                'sku' => 'OCE-BLK',
                'barcode' => '1234567890127',
                'category_id' => $categories->where('name', 'Office Supplies')->first()->id,
                'brand_id' => $brands->where('name', 'Generic')->first()->id,
                'unit_id' => $units->where('name', 'Piece')->first()->id,
                'purchase_price' => 89.99,
                'selling_price' => 129.99,
                'minimum_stock_threshold' => 5,
                'reorder_quantity' => 25,
                'description' => 'Comfortable ergonomic office chair with lumbar support.',
                'is_active' => true,
            ],
        ];

        foreach ($products as $productData) {
            $product = Product::create($productData);
            
            // Assign random quantities to warehouses
            foreach ($warehouses as $warehouse) {
                $quantity = rand(0, 50);
                $product->warehouses()->attach($warehouse->id, ['quantity' => $quantity]);
            }
        }
    }
}
