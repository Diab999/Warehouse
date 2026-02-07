<?php

namespace App\Filament\Sales\Resources;

use App\Filament\Sales\Resources\ProductResource\Pages\ListProducts;
use App\Filament\Sales\Resources\ProductResource\Pages\ViewProduct;
use App\Models\Product;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\TextInput;
use Filament\Actions\ViewAction;
use Illuminate\Database\Eloquent\Builder;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $recordTitleAttribute = 'name';

    public static function getNavigationIcon(): string
    {
        return 'heroicon-o-cube';
    }

    public static function getNavigationGroup(): string
    {
        return 'Inventory';
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->label('Image')
                    ->circular()
                    ->size(40)
                    ->defaultImageUrl(url('/images/placeholder-product.png'))
                    ->extraImgAttributes(['class' => 'object-cover']),
                
                TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->label('Product Name'),
                
                TextColumn::make('sku')
                    ->searchable()
                    ->sortable()
                    ->label('SKU')
                    ->placeholder('N/A'),
                
                TextColumn::make('category.name')
                    ->searchable()
                    ->sortable()
                    ->label('Category'),
                
                TextColumn::make('total_stock')
                    ->numeric()
                    ->sortable()
                    ->label('Quantity in Stock')
                    ->badge()
                    ->color(fn ($state): string => match (true) {
                        $state == 0 => 'danger',
                        $state < 10 => 'warning',
                        default => 'success'
                    })
                    ->formatStateUsing(fn ($state): string => match (true) {
                        $state == 0 => 'Out of Stock',
                        $state < 10 => 'Low Stock',
                        default => 'In Stock'
                    }),
                
                TextColumn::make('selling_price')
                    ->money('USD')
                    ->sortable()
                    ->label('Unit Price'),
                
                TextColumn::make('warehouses.name')
                    ->label('Warehouse Name')
                    ->badge()
                    ->separator(', '),
                
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->label('Last Updated At'),
            ])
            ->filters([
                SelectFilter::make('category')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload()
                    ->label('Category'),
                
                Filter::make('low_stock')
                    ->label('Low Stock (Quantity < 10)')
                    ->query(fn (Builder $query): Builder => $query->where('total_stock', '<', 10)),
            ])
            ->defaultSort('name', 'asc')
            ->actions([
                ViewAction::make(),
            ])
            ->bulkActions([
                // No bulk actions for read-only resource
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProducts::route('/'),
            'view' => ViewProduct::route('/{record}'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        
        // Filter products by user's assigned warehouses
        if (auth()->user()->hasRole('User')) {
            $warehouseIds = auth()->user()->warehouses->pluck('id');
            $query->whereHas('warehouses', function (Builder $query) use ($warehouseIds) {
                $query->whereIn('warehouses.id', $warehouseIds);
            });
        }
        
        // Super Admin and Admin see all products
        return $query->with(['category', 'warehouses']);
    }
}
