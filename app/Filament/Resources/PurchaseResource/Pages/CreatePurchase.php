<?php

namespace App\Filament\Resources\PurchaseResource\Pages;

use App\Filament\Resources\PurchaseResource;
use Filament\Resources\Pages\CreateRecord;
use App\Models\Product;

class CreatePurchase extends CreateRecord
{
    protected static string $resource = PurchaseResource::class;

    protected function afterCreate(): void
    {
        // Set warehouse_id to the first warehouse for backward compatibility
        $warehouseIds = $this->data['warehouse_ids'] ?? [];
        if (!empty($warehouseIds)) {
            $this->record->update([
                'warehouse_id' => $warehouseIds[0]
            ]);
        }
        
        $this->calculateTotals();
    }

    protected function updateProductStock(): void
    {
        // This method is no longer needed as purchase items are handled via RelationManager
        // The stock update logic will be moved to the PurchaseItem model or RelationManager
    }

    protected function updateProductStockSingleWarehouse($item, $product, $warehouseId): void
    {
        // This method is no longer needed as purchase items are handled via RelationManager
    }

    protected function updateProductStockMultipleWarehouses($item, $product, $warehouseIds): void
    {
        // This method is no longer needed as purchase items are handled via RelationManager
    }

    protected function distributeEqually($item, $product, $warehouseIds): void
    {
        // This method is no longer needed as purchase items are handled via RelationManager
    }

    protected function calculateTotals(): void
    {
        $this->record->calculateTotals();
        $this->record->updateStatus();
    }
}
