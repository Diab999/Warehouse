<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PurchaseResource\Pages;
use App\Filament\Resources\PurchaseResource\RelationManagers\PurchaseItemsRelationManager;
use App\Models\Purchase;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\MultiSelect;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class PurchaseResource extends Resource
{
    protected static ?string $model = Purchase::class;

    public static function getNavigationIcon(): string
    {
        return 'heroicon-o-shopping-cart';
    }

    public static function getNavigationGroup(): string
    {
        return 'Purchasing';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('supplier_id')
                    ->relationship('supplier', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->label('Supplier'),
                
                MultiSelect::make('warehouse_ids')
                    ->options(function () {
                        if (auth()->user()->isAdmin()) {
                            return auth()->user()->warehouses->pluck('name', 'id');
                        }
                        return \App\Models\Warehouse::pluck('name', 'id');
                    })
                    ->required()
                    ->label('Warehouse(s)')
                    ->helperText(auth()->user()->isAdmin() ? 'You can only select warehouses assigned to you' : 'Select one or more warehouses')
                    ->multiple()
                    ->searchable()
                    ->preload(),
                
                TextInput::make('invoice_number')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255)
                    ->label('Invoice Number'),
                
                DatePicker::make('purchase_date')
                    ->required()
                    ->default(now())
                    ->label('Purchase Date'),
                
                TextInput::make('paid_amount')
                    ->numeric()
                    ->prefix('$')
                    ->step(0.01)
                    ->default(0)
                    ->label('Paid Amount'),
                
                Textarea::make('notes')
                    ->rows(3)
                    ->label('Notes'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),
                
                TextColumn::make('invoice_number')
                    ->searchable()
                    ->sortable()
                    ->label('Invoice Number'),
                
                TextColumn::make('supplier.name')
                    ->searchable()
                    ->sortable()
                    ->label('Supplier'),
                
                TextColumn::make('warehouse.name')
                    ->searchable()
                    ->sortable()
                    ->label('Warehouse'),
                
                TextColumn::make('purchase_date')
                    ->date()
                    ->sortable()
                    ->label('Purchase Date'),
                
                TextColumn::make('total_amount')
                    ->money('USD')
                    ->sortable()
                    ->label('Total Amount'),
                
                TextColumn::make('paid_amount')
                    ->money('USD')
                    ->sortable()
                    ->label('Paid Amount'),
                
                TextColumn::make('remaining_amount')
                    ->money('USD')
                    ->sortable()
                    ->label('Remaining Amount'),
                
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'paid' => 'success',
                        'partially_paid' => 'warning',
                        'unpaid' => 'danger',
                    })
                    ->sortable()
                    ->label('Status'),
                
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label('Created At'),
            ])
            ->filters([
                SelectFilter::make('supplier')
                    ->relationship('supplier', 'name')
                    ->searchable()
                    ->preload()
                    ->label('Supplier'),
                
                SelectFilter::make('warehouse')
                    ->relationship('warehouse', 'name')
                    ->searchable()
                    ->preload()
                    ->label('Warehouse'),
                
                SelectFilter::make('status')
                    ->options(Purchase::getStatusOptions())
                    ->label('Status'),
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
            PurchaseItemsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPurchases::route('/'),
            'create' => Pages\CreatePurchase::route('/create'),
            'edit' => Pages\EditPurchase::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery();
    }

    public static function canViewAny(): bool
    {
        return auth()->user()->can('view purchase orders');
    }

    public static function canCreate(): bool
    {
        return auth()->user()->can('create purchase orders');
    }

    public static function canEdit($record): bool
    {
        return auth()->user()->can('edit purchase orders');
    }

    public static function canDelete($record): bool
    {
        return auth()->user()->can('delete purchase orders');
    }
}
