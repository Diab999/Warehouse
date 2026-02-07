<?php

namespace App\Filament\Resources\PurchaseResource\Pages;

use App\Filament\Resources\PurchaseResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPurchase extends EditRecord
{
    protected static string $resource = PurchaseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function afterSave(): void
    {
        $this->updateProductStock();
        $this->calculateTotals();
    }

    protected function updateProductStock(): void
    {
        $purchase = $this->record;
        
        foreach ($purchase->purchaseItems as $item) {
            $product = $item->product;
            
            // Get current stock from warehouse relationship
            $warehouseStock = $product->warehouses()
                ->where('warehouse_id', $purchase->warehouse_id)
                ->first();
            
            $oldQty = $warehouseStock ? $warehouseStock->pivot->quantity : 0;
            $oldPrice = $product->average_cost ?? $product->purchase_price ?? 0;
            
            $totalOldValue = $oldQty * $oldPrice;
            $totalNewValue = $item->quantity * $item->unit_price;
            
            $newTotalQty = $oldQty + $item->quantity;
            $newAverageCost = $newTotalQty > 0 ? ($totalOldValue + $totalNewValue) / $newTotalQty : $item->unit_price;
            
            // Update product average cost
            $product->update([
                'average_cost' => $newAverageCost,
            ]);
            
            // Update warehouse stock
            if ($warehouseStock) {
                $product->warehouses()->updateExistingPivot($purchase->warehouse_id, [
                    'quantity' => $newTotalQty
                ]);
            } else {
                $product->warehouses()->attach($purchase->warehouse_id, [
                    'quantity' => $newTotalQty
                ]);
            }
        }
    }

    protected function calculateTotals(): void
    {
        $this->record->calculateTotals();
        $this->record->updateStatus();
    }
}
