<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SupplierResource\Pages;
use App\Filament\Resources\SupplierResource\RelationManagers\PurchasesRelationManager;
use App\Models\Supplier;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Illuminate\Database\Eloquent\Builder;

class SupplierResource extends Resource
{
    protected static ?string $model = Supplier::class;

    public static function getNavigationIcon(): string
    {
        return 'heroicon-o-truck';
    }

    public static function getNavigationGroup(): string
    {
        return 'Suppliers';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255)
                    ->label('Supplier Name'),
                
                TextInput::make('phone')
                    ->required()
                    ->maxLength(255)
                    ->label('Phone Number'),
                
                TextInput::make('email')
                    ->email()
                    ->maxLength(255)
                    ->label('Email Address'),
                
                TextInput::make('company_name')
                    ->maxLength(255)
                    ->label('Company Name'),
                
                TextInput::make('address')
                    ->maxLength(255)
                    ->label('Address'),
                
                TextInput::make('tax_number')
                    ->maxLength(255)
                    ->label('Tax Number'),
                
                Select::make('status')
                    ->options(Supplier::getStatusOptions())
                    ->default('active')
                    ->required()
                    ->label('Status'),
                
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
                
                TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->label('Supplier Name'),
                
                TextColumn::make('phone')
                    ->searchable()
                    ->sortable()
                    ->label('Phone'),
                
                TextColumn::make('email')
                    ->searchable()
                    ->sortable()
                    ->label('Email'),
                
                TextColumn::make('company_name')
                    ->searchable()
                    ->sortable()
                    ->label('Company'),
                
                TextColumn::make('tax_number')
                    ->searchable()
                    ->sortable()
                    ->label('Tax Number'),
                
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'active' => 'success',
                        'inactive' => 'danger',
                    })
                    ->sortable()
                    ->label('Status'),
                
                TextColumn::make('creator.name')
                    ->searchable()
                    ->sortable()
                    ->label('Created By'),
                
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label('Created At'),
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
            PurchasesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSuppliers::route('/'),
            'create' => Pages\CreateSupplier::route('/create'),
            'edit' => Pages\EditSupplier::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery();
    }

    public static function canViewAny(): bool
    {
        return auth()->user()->can('view suppliers');
    }

    public static function canCreate(): bool
    {
        return auth()->user()->can('create suppliers');
    }

    public static function canEdit($record): bool
    {
        return auth()->user()->can('edit suppliers');
    }

    public static function canDelete($record): bool
    {
        return auth()->user()->can('delete suppliers');
    }
}
