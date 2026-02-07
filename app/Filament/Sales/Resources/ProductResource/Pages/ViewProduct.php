<?php

namespace App\Filament\Sales\Resources\ProductResource\Pages;

use App\Filament\Sales\Resources\ProductResource;
use Filament\Resources\Pages\ViewRecord;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Image;
use Filament\Forms\Components\Badge;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Group;
use Filament\Schemas\Schema;

class ViewProduct extends ViewRecord
{
    protected static string $resource = ProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // No actions for read-only view
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Load additional relationships if needed
        $this->record->load(['category', 'brand', 'unit', 'warehouses']);
        
        return $data;
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Product Information')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Group::make([
                                    Placeholder::make('image')
                                        ->label('Product Image')
                                        ->content(function ($record) {
                                            if ($record->image) {
                                                return view('filament.components.product-image', [
                                                    'image' => $record->image,
                                                    'name' => $record->name
                                                ]);
                                            }
                                            return view('filament.components.product-placeholder', [
                                                'name' => $record->name
                                            ]);
                                        }),
                                ]),
                                
                                Group::make([
                                    Placeholder::make('name')
                                        ->label('Product Name')
                                        ->content(fn ($record) => $record->name),
                                    
                                    Placeholder::make('sku')
                                        ->label('SKU')
                                        ->content(fn ($record) => $record->sku ?: 'N/A'),
                                    
                                    Placeholder::make('category')
                                        ->label('Category')
                                        ->content(fn ($record) => $record->category?->name ?: 'N/A'),
                                    
                                    Placeholder::make('brand')
                                        ->label('Brand')
                                        ->content(fn ($record) => $record->brand?->name ?: 'N/A'),
                                ]),
                            ]),
                        
                        Placeholder::make('description')
                            ->label('Description')
                            ->content(fn ($record) => $record->description ?: 'No description available'),
                    ])
                    ->columns(1),
                
                Section::make('Pricing & Inventory')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                Placeholder::make('selling_price')
                                    ->label('Unit Price')
                                    ->content(fn ($record) => '$' . number_format($record->selling_price, 2)),
                                
                                Placeholder::make('total_stock')
                                    ->label('Quantity in Stock')
                                    ->content(function ($record) {
                                        $stock = $record->total_stock;
                                        $color = match (true) {
                                            $stock == 0 => 'danger',
                                            $stock < 10 => 'warning',
                                            default => 'success'
                                        };
                                        return view('filament.components.stock-badge', [
                                            'stock' => $stock,
                                            'color' => $color
                                        ]);
                                    }),
                                
                                Placeholder::make('minimum_stock_threshold')
                                    ->label('Minimum Stock Threshold')
                                    ->content(fn ($record) => $record->minimum_stock_threshold),
                            ]),
                    ]),
                
                Section::make('Warehouse & Supplier Information')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Placeholder::make('warehouses')
                                    ->label('Warehouse(s)')
                                    ->content(function ($record) {
                                        $warehouses = $record->warehouses->pluck('name')->toArray();
                                        if (empty($warehouses)) {
                                            return 'No warehouses assigned';
                                        }
                                        return implode(', ', $warehouses);
                                    }),
                                
                                Placeholder::make('supplier')
                                    ->label('Supplier')
                                    ->content('Supplier information is managed through purchase records'),
                            ]),
                    ]),
                
                Section::make('System Information')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Placeholder::make('created_at')
                                    ->label('Created At')
                                    ->content(fn ($record) => $record->created_at?->format('M d, Y H:i:s') ?: 'N/A'),
                                
                                Placeholder::make('updated_at')
                                    ->label('Last Updated At')
                                    ->content(fn ($record) => $record->updated_at?->format('M d, Y H:i:s') ?: 'N/A'),
                            ]),
                    ]),
            ]);
    }
}