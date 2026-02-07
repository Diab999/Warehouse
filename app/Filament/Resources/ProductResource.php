<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Filament\Resources\ProductResource\RelationManagers\WarehousesRelationManager;
use App\Models\Product;
use App\Models\Warehouse;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Toggle;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    public static function getNavigationIcon(): string
    {
        return 'heroicon-o-cube';
    }

    public static function getNavigationGroup(): string
    {
        return 'Products Management';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255)
                    ->label('Product Name'),
                
                TextInput::make('sku')
                    ->unique(ignoreRecord: true)
                    ->maxLength(255)
                    ->label('SKU'),
                
                TextInput::make('barcode')
                    ->maxLength(255)
                    ->label('Barcode'),
                
                FileUpload::make('image')
                    ->image()
                    ->directory('products')
                    ->visibility('public')
                    ->label('Product Image'),
                
                Select::make('category_id')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->label('Category'),
                
                Select::make('brand_id')
                    ->relationship('brand', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->label('Brand'),
                
                Select::make('unit_id')
                    ->relationship('unit', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->label('Unit'),
                
                TextInput::make('purchase_price')
                    ->numeric()
                    ->prefix('$')
                    ->step(0.01)
                    ->label('Purchase Price (Estimated)')
                    ->helperText('Initial estimated price before any purchases'),
                
                TextInput::make('average_cost')
                    ->numeric()
                    ->prefix('$')
                    ->step(0.01)
                    ->disabled()
                    ->dehydrated(false)
                    ->label('Average Cost')
                    ->helperText('Automatically calculated from purchases'),
                
                TextInput::make('selling_price')
                    ->required()
                    ->numeric()
                    ->prefix('$')
                    ->step(0.01)
                    ->label('Selling Price'),
                
                TextInput::make('minimum_stock_threshold')
                    ->numeric()
                    ->default(0)
                    ->label('Minimum Stock Threshold'),
                
                TextInput::make('reorder_quantity')
                    ->numeric()
                    ->default(0)
                    ->label('Reorder Quantity'),
                
                Toggle::make('is_active')
                    ->default(true)
                    ->label('Active'),
                
                Textarea::make('description')
                    ->rows(3)
                    ->label('Description'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->circular()
                    ->size(40)
                    ->label('Image'),
                
                TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->label('Product Name'),
                
                TextColumn::make('sku')
                    ->searchable()
                    ->sortable()
                    ->label('SKU'),
                
                TextColumn::make('category.name')
                    ->searchable()
                    ->sortable()
                    ->label('Category'),
                
                TextColumn::make('brand.name')
                    ->searchable()
                    ->sortable()
                    ->label('Brand'),
                
                TextColumn::make('unit.name')
                    ->searchable()
                    ->sortable()
                    ->label('Unit'),
                
                TextColumn::make('warehouse_stock')
                    ->label(auth()->user()->isAdmin() ? 'Quantity in Your Warehouse' : 'Total Stock')
                    ->getStateUsing(function ($record) {
                        if (auth()->user()->isAdmin()) {
                            $warehouseIds = auth()->user()->warehouses->pluck('id');
                            $totalQty = 0;
                            foreach ($record->warehouses as $warehouse) {
                                if (in_array($warehouse->id, $warehouseIds->toArray())) {
                                    $totalQty += $warehouse->pivot->quantity ?? 0;
                                }
                            }
                            return $totalQty;
                        }
                        return $record->total_stock;
                    })
                    ->sortable()
                    ->color(function ($record) {
                        if (auth()->user()->isAdmin()) {
                            $warehouseIds = auth()->user()->warehouses->pluck('id');
                            $totalQty = 0;
                            foreach ($record->warehouses as $warehouse) {
                                if (in_array($warehouse->id, $warehouseIds->toArray())) {
                                    $totalQty += $warehouse->pivot->quantity ?? 0;
                                }
                            }
                            return $totalQty < $record->minimum_stock_threshold ? 'danger' : 'success';
                        }
                        return $record->isBelowMinimumThreshold() ? 'danger' : 'success';
                    }),
                
                TextColumn::make('average_cost')
                    ->money('USD')
                    ->sortable()
                    ->label('Average Cost'),
                
                TextColumn::make('minimum_stock_threshold')
                    ->label('Min Threshold')
                    ->sortable(),
                
                TextColumn::make('reorder_quantity')
                    ->label('Reorder Qty')
                    ->sortable(),
                
                TextColumn::make('is_active')
                    ->badge()
                    ->color(fn (bool $state): string => $state ? 'success' : 'danger')
                    ->formatStateUsing(fn (bool $state): string => $state ? 'Active' : 'Inactive')
                    ->sortable()
                    ->label('Status'),
                
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label('Created At'),
            ])
            ->filters([
                SelectFilter::make('category')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload()
                    ->label('Category'),
                
                SelectFilter::make('brand')
                    ->relationship('brand', 'name')
                    ->searchable()
                    ->preload()
                    ->label('Brand'),
                
                TernaryFilter::make('is_active')
                    ->label('Status')
                    ->placeholder('All products')
                    ->trueLabel('Active products')
                    ->falseLabel('Inactive products'),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            WarehousesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        if (auth()->user()->isAdmin()) {
            $warehouseIds = auth()->user()->warehouses->pluck('id');
            $query->whereHas('warehouses', function($q) use ($warehouseIds) {
                $q->whereIn('warehouses.id', $warehouseIds);
            });
        }

        return $query;
    }

    public static function canViewAny(): bool
    {
        return auth()->user()->can('view products');
    }

    public static function canCreate(): bool
    {
        return auth()->user()->can('create products');
    }

    public static function canEdit($record): bool
    {
        if (!auth()->user()->can('edit products')) {
            return false;
        }

        // Admin can only edit products in their assigned warehouses
        if (auth()->user()->isAdmin()) {
            $warehouseIds = auth()->user()->warehouses->pluck('id');
            return $record->warehouses()->whereIn('warehouses.id', $warehouseIds)->exists();
        }

        return true; // Super Admin can edit all products
    }

    public static function canDelete($record): bool
    {
        if (!auth()->user()->can('delete products')) {
            return false;
        }

        // Admin can only delete products in their assigned warehouses
        if (auth()->user()->isAdmin()) {
            $warehouseIds = auth()->user()->warehouses->pluck('id');
            return $record->warehouses()->whereIn('warehouses.id', $warehouseIds)->exists();
        }

        return true; // Super Admin can delete all products
    }
}
