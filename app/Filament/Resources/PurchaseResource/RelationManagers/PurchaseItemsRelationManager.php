<?php

namespace App\Filament\Resources\PurchaseResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Repeater;
use Filament\Schemas\Schema;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Models\Product;
use App\Models\Warehouse;

class PurchaseItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'purchaseItems';
    protected static ?string $recordTitleAttribute = 'product.name';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('product_id')
                    ->relationship('product', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->label('Product'),
                
                TextInput::make('quantity')
                    ->numeric()
                    ->required()
                    ->step(0.01)
                    ->label('Total Quantity')
                    ->helperText('This is the total quantity for this product. Distribute it across warehouses below.'),
                
                TextInput::make('unit_price')
                    ->numeric()
                    ->required()
                    ->prefix('$')
                    ->step(0.01)
                    ->label('Unit Price'),
                
                Repeater::make('warehouse_quantities')
                    ->label('Warehouse Distribution')
                    ->schema([
                                Select::make('warehouse_id')
                                    ->options(function () {
                                        // Get warehouses from the main Purchase form
                                        $purchaseWarehouseIds = $this->ownerRecord->warehouse_ids ?? [];
                                        
                                        if (empty($purchaseWarehouseIds)) {
                                            // Fallback to user's warehouses if no purchase warehouses set
                                            if (auth()->user()->isAdmin()) {
                                                return auth()->user()->warehouses->pluck('name', 'id');
                                            }
                                            return \App\Models\Warehouse::pluck('name', 'id');
                                        }
                                        
                                        // Only show warehouses selected in the main Purchase form
                                        return \App\Models\Warehouse::whereIn('id', $purchaseWarehouseIds)
                                            ->pluck('name', 'id');
                                    })
                                    ->required()
                                    ->label('Warehouse')
                                    ->searchable()
                                    ->preload(),
                        
                                TextInput::make('quantity')
                                    ->numeric()
                                    ->required()
                                    ->step(0.01)
                                    ->label('Quantity for this Warehouse'),
                    ])
                    ->columns(2)
                    ->addActionLabel('Add Warehouse')
                    ->collapsible()
                    ->itemLabel(fn (array $state): ?string => 
                        isset($state['warehouse_id']) ? 
                        \App\Models\Warehouse::find($state['warehouse_id'])?->name : 
                        null
                    )
                    ->collapsible(),
                
                TextInput::make('quantity_summary')
                    ->label('Quantity Distribution Summary')
                    ->disabled()
                    ->dehydrated(false)
                    ->placeholder('⚠️ CRITICAL: Sum of warehouse quantities must EXACTLY equal total quantity (no more, no less)')
                    ->visible(fn ($get) => !empty($get('warehouse_quantities'))),
                
                TextInput::make('auto_distribute_helper')
                    ->label('Distribution Tips')
                    ->disabled()
                    ->dehydrated(false)
                    ->placeholder('💡 Tip: Ensure sum of warehouse quantities equals total quantity')
                    ->visible(function ($get) {
                        $warehouseIds = $this->ownerRecord->warehouse_ids ?? [];
                        $totalProductQty = $get('quantity') ?? 0;
                        return count($warehouseIds) > 1 && $totalProductQty > 0;
                    }),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('product.name')
            ->columns([
                Tables\Columns\TextColumn::make('product.name')
                    ->searchable()
                    ->sortable()
                    ->label('Product'),
                
                Tables\Columns\TextColumn::make('quantity')
                    ->numeric()
                    ->sortable()
                    ->label('Total Quantity'),
                
                Tables\Columns\TextColumn::make('unit_price')
                    ->money('USD')
                    ->sortable()
                    ->label('Unit Price'),
                
                Tables\Columns\TextColumn::make('subtotal')
                    ->money('USD')
                    ->sortable()
                    ->label('Subtotal'),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label('Created At'),
            ])
            ->filters([
                //
            ])
                    ->headerActions([
                        CreateAction::make()
                            ->mutateFormDataUsing(function (array $data): array {
                                $data['purchase_id'] = $this->ownerRecord->id;
                                return $data;
                            })
                            ->before(function (array $data) {
                                // Additional validation to prevent over-allocation and under-allocation
                                $totalQuantity = $data['quantity'] ?? 0;
                                $warehouseQuantities = $data['warehouse_quantities'] ?? [];
                                
                                if (!empty($warehouseQuantities) && $totalQuantity > 0) {
                                    $totalDistributed = collect($warehouseQuantities)->sum('quantity');
                                    
                                    // Check for over-allocation
                                    if ($totalDistributed > $totalQuantity) {
                                        \Filament\Notifications\Notification::make()
                                            ->title('Validation Error')
                                            ->body("The total warehouse quantities ({$totalDistributed}) cannot exceed the total quantity ({$totalQuantity}).")
                                            ->danger()
                                            ->send();
                                        
                                        throw new \Illuminate\Validation\ValidationException(
                                            validator([], []),
                                            ['warehouse_quantities' => ["The total warehouse quantities ({$totalDistributed}) cannot exceed the total quantity ({$totalQuantity})."]]
                                        );
                                    }
                                    
                                    // Check for under-allocation
                                    if ($totalDistributed < $totalQuantity) {
                                        \Filament\Notifications\Notification::make()
                                            ->title('Validation Error')
                                            ->body("The total distributed quantity ({$totalDistributed}) must equal the total quantity ({$totalQuantity}). Please distribute all quantities.")
                                            ->danger()
                                            ->send();
                                        
                                        throw new \Illuminate\Validation\ValidationException(
                                            validator([], []),
                                            ['warehouse_quantities' => ["The total distributed quantity ({$totalDistributed}) must equal the total quantity ({$totalQuantity}). Please distribute all quantities."]]
                                        );
                                    }
                                }
                            })
                            ->after(function () {
                                $this->updateProductStock();
                                $this->ownerRecord->calculateTotals();
                                $this->ownerRecord->updateStatus();
                            }),
                    ])
            ->actions([
                EditAction::make()
                    ->fillForm(function (array $data, $record): array {
                        // Load existing warehouse quantities for editing
                        $purchaseItem = $record;
                        $product = $purchaseItem->product;
                        
                        // Ensure basic fields are loaded from the record
                        $data['product_id'] = $purchaseItem->product_id;
                        $data['quantity'] = $purchaseItem->quantity;
                        $data['unit_price'] = $purchaseItem->unit_price;
                        
                        if ($product && $product->warehouses()->exists()) {
                            $warehouseQuantities = [];
                            
                            // Get the purchase's warehouse IDs
                            $purchaseWarehouseIds = $this->ownerRecord->warehouse_ids ?? [];
                            
                            // For each warehouse in the purchase, calculate the quantity
                            foreach ($product->warehouses as $warehouse) {
                                // Only include warehouses that were part of this purchase
                                if (in_array($warehouse->id, $purchaseWarehouseIds)) {
                                    // For now, distribute equally among warehouses
                                    // This is a simplified approach - in a real system you might want to store per-purchase-item distribution
                                    $quantityPerWarehouse = $purchaseItem->quantity / count($purchaseWarehouseIds);
                                    
                                    $warehouseQuantities[] = [
                                        'warehouse_id' => $warehouse->id,
                                        'quantity' => round($quantityPerWarehouse, 2),
                                    ];
                                }
                            }
                            
                            $data['warehouse_quantities'] = $warehouseQuantities;
                        }
                        
                        return $data;
                    })
                    ->before(function (array $data) {
                        // Additional validation to prevent over-allocation and under-allocation
                        $totalQuantity = $data['quantity'] ?? 0;
                        $warehouseQuantities = $data['warehouse_quantities'] ?? [];
                        
                        if (!empty($warehouseQuantities) && $totalQuantity > 0) {
                            $totalDistributed = collect($warehouseQuantities)->sum('quantity');
                            
                            // Check for over-allocation
                            if ($totalDistributed > $totalQuantity) {
                                \Filament\Notifications\Notification::make()
                                    ->title('Validation Error')
                                    ->body("The total warehouse quantities ({$totalDistributed}) cannot exceed the total quantity ({$totalQuantity}).")
                                    ->danger()
                                    ->send();
                                
                                throw new \Illuminate\Validation\ValidationException(
                                    validator([], []),
                                    ['warehouse_quantities' => ["The total warehouse quantities ({$totalDistributed}) cannot exceed the total quantity ({$totalQuantity})."]]
                                );
                            }
                            
                            // Check for under-allocation
                            if ($totalDistributed < $totalQuantity) {
                                \Filament\Notifications\Notification::make()
                                    ->title('Validation Error')
                                    ->body("The total distributed quantity ({$totalDistributed}) must equal the total quantity ({$totalQuantity}). Please distribute all quantities.")
                                    ->danger()
                                    ->send();
                                
                                throw new \Illuminate\Validation\ValidationException(
                                    validator([], []),
                                    ['warehouse_quantities' => ["The total distributed quantity ({$totalDistributed}) must equal the total quantity ({$totalQuantity}). Please distribute all quantities."]]
                                );
                            }
                        }
                    })
                    ->after(function () {
                        $this->updateProductStock();
                        $this->ownerRecord->calculateTotals();
                        $this->ownerRecord->updateStatus();
                    }),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    protected function updateProductStock(): void
    {
        $purchase = $this->ownerRecord;
        
        foreach ($purchase->purchaseItems as $item) {
            $product = $item->product;
            
            // Check if warehouse_ids is set (multi-warehouse mode)
            $warehouseIds = $purchase->warehouse_ids ?? [];
            
            if (!empty($warehouseIds) && count($warehouseIds) > 1) {
                // Handle multiple warehouse distribution
                $this->updateProductStockMultipleWarehouses($item, $product, $warehouseIds);
            } else {
                // Handle single warehouse (existing logic)
                $warehouseId = $warehouseIds[0] ?? $purchase->warehouse_id;
                $this->updateProductStockSingleWarehouse($item, $product, $warehouseId);
            }
        }
    }

    protected function updateProductStockSingleWarehouse($item, $product, $warehouseId): void
    {
        // Get current stock from warehouse relationship
        $warehouseStock = $product->warehouses()
            ->where('warehouse_id', $warehouseId)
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
            $product->warehouses()->updateExistingPivot($warehouseId, [
                'quantity' => $newTotalQty
            ]);
        } else {
            $product->warehouses()->attach($warehouseId, [
                'quantity' => $newTotalQty
            ]);
        }
    }

    protected function updateProductStockMultipleWarehouses($item, $product, $warehouseIds): void
    {
        // For now, distribute equally across selected warehouses
        // In the future, this could be enhanced to use specific warehouse quantities
        $this->distributeEqually($item, $product, $warehouseIds);
    }

    protected function distributeEqually($item, $product, $warehouseIds): void
    {
        $quantityPerWarehouse = $item->quantity / count($warehouseIds);
        $totalValue = $item->quantity * $item->unit_price;
        
        foreach ($warehouseIds as $warehouseId) {
            // Get current stock from warehouse relationship
            $warehouseStock = $product->warehouses()
                ->where('warehouse_id', $warehouseId)
                ->first();
            
            $oldQty = $warehouseStock ? $warehouseStock->pivot->quantity : 0;
            $newTotalQty = $oldQty + $quantityPerWarehouse;
            
            // Update warehouse stock
            if ($warehouseStock) {
                $product->warehouses()->updateExistingPivot($warehouseId, [
                    'quantity' => $newTotalQty
                ]);
            } else {
                $product->warehouses()->attach($warehouseId, [
                    'quantity' => $newTotalQty
                ]);
            }
        }
        
        // Update product average cost using weighted average
        $oldPrice = $product->average_cost ?? $product->purchase_price ?? 0;
        $oldQty = $product->warehouses()->sum('product_warehouse.quantity') - $item->quantity;
        $totalOldValue = $oldQty * $oldPrice;
        
        $newTotalQty = $oldQty + $item->quantity;
        $newAverageCost = $newTotalQty > 0 ? ($totalOldValue + $totalValue) / $newTotalQty : $item->unit_price;
        
        $product->update([
            'average_cost' => $newAverageCost,
        ]);
    }
}
