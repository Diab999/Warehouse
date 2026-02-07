<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Supplier;
use App\Models\Warehouse;
use App\Models\Product;

class PurchaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $suppliers = Supplier::all();
        $warehouses = Warehouse::all();
        $products = Product::all();

        if ($suppliers->isEmpty() || $warehouses->isEmpty() || $products->isEmpty()) {
            $this->command->warn('Required data (suppliers, warehouses, products) not found. Please run their seeders first.');
            return;
        }

        // Create sample purchases
        $purchases = [
            [
                'supplier_id' => $suppliers->first()->id,
                'warehouse_id' => $warehouses->first()->id,
                'invoice_number' => 'INV-001',
                'purchase_date' => now()->subDays(5),
                'paid_amount' => 0,
                'notes' => 'Initial stock purchase for electronics',
            ],
            [
                'supplier_id' => $suppliers->skip(1)->first()->id,
                'warehouse_id' => $warehouses->skip(1)->first()->id,
                'invoice_number' => 'INV-002',
                'purchase_date' => now()->subDays(3),
                'paid_amount' => 500.00,
                'notes' => 'Partial payment made for office supplies',
            ],
            [
                'supplier_id' => $suppliers->first()->id,
                'warehouse_id' => $warehouses->first()->id,
                'invoice_number' => 'INV-003',
                'purchase_date' => now()->subDays(1),
                'paid_amount' => 1200.00,
                'notes' => 'Fully paid purchase order',
            ],
        ];

        foreach ($purchases as $purchaseData) {
            $purchase = Purchase::create($purchaseData);
            
            // Add 2-3 random products to each purchase
            $randomProducts = $products->random(rand(2, 3));
            
            foreach ($randomProducts as $product) {
                $quantity = rand(1, 10);
                $unitPrice = $product->purchase_price + rand(-50, 50); // Vary price slightly
                
                PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'subtotal' => $quantity * $unitPrice,
                ]);
            }
            
            // Calculate totals and update status
            $purchase->calculateTotals();
            $purchase->updateStatus();
        }
    }
}
