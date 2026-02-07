<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CustomerResource\Pages;
use App\Filament\Resources\CustomerResource\RelationManagers\CustomerSalesRelationManager;
use App\Models\Customer;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\CreateAction;
use Illuminate\Database\Eloquent\Builder;

class CustomerResource extends Resource
{
    protected static ?string $model = Customer::class;

    protected static ?string $recordTitleAttribute = 'name';

    public static function getNavigationIcon(): string
    {
        return 'heroicon-o-user-group';
    }

    public static function getNavigationGroup(): string
    {
        return 'Customer Management';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255)
                    ->label('Customer Name'),
                
                TextInput::make('phone')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->tel()
                    ->label('Phone Number'),
                
                TextInput::make('email')
                    ->email()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255)
                    ->label('Email Address'),
                
                Select::make('customer_type_id')
                    ->relationship('customerType', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->label('Customer Type'),
                
                TextInput::make('balance')
                    ->numeric()
                    ->prefix('$')
                    ->step(0.01)
                    ->disabled()
                    ->dehydrated(false)
                    ->label('Account Balance')
                    ->helperText('Automatically calculated from purchases and payments'),
                
                TextInput::make('total_purchases')
                    ->numeric()
                    ->prefix('$')
                    ->step(0.01)
                    ->disabled()
                    ->dehydrated(false)
                    ->label('Total Purchases')
                    ->helperText('Automatically calculated from all purchases'),
                
                Toggle::make('is_active')
                    ->default(true)
                    ->label('Active')
                    ->helperText('Enable or disable this customer'),
                
                Textarea::make('notes')
                    ->rows(3)
                    ->label('Notes')
                    ->placeholder('Additional notes about this customer'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->label('Customer Name'),
                
                TextColumn::make('phone')
                    ->searchable()
                    ->sortable()
                    ->label('Phone'),
                
                TextColumn::make('email')
                    ->searchable()
                    ->sortable()
                    ->label('Email'),
                
                TextColumn::make('customerType.name')
                    ->searchable()
                    ->sortable()
                    ->label('Customer Type'),
                
                TextColumn::make('balance')
                    ->money('USD')
                    ->sortable()
                    ->label('Balance'),
                
                TextColumn::make('total_purchases')
                    ->money('USD')
                    ->sortable()
                    ->label('Total Purchases'),
                
                TextColumn::make('is_active')
                    ->badge()
                    ->color(fn (bool $state): string => $state ? 'success' : 'danger')
                    ->formatStateUsing(fn (bool $state): string => $state ? 'Active' : 'Inactive')
                    ->sortable()
                    ->label('Status'),
                
                TextColumn::make('createdBy.name')
                    ->badge()
                    ->color(fn ($state, $record): string => 
                        $record->created_by_user_id ? 'primary' : 'gray'
                    )
                    ->formatStateUsing(fn ($state, $record): string => 
                        $record->created_by_user_id ? $state : 'System Admin'
                    )
                    ->label('Created By')
                    ->sortable(),
                
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->label('Created At'),
            ])
            ->filters([
                SelectFilter::make('customer_type')
                    ->relationship('customerType', 'name')
                    ->searchable()
                    ->preload()
                    ->label('Customer Type'),
                
                TernaryFilter::make('is_active')
                    ->label('Status')
                    ->placeholder('All customers')
                    ->trueLabel('Active customers')
                    ->falseLabel('Inactive customers'),
            ])
            ->actions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->headerActions([
                CreateAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            CustomerSalesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCustomers::route('/'),
            'create' => Pages\CreateCustomer::route('/create'),
            'view' => Pages\ViewCustomer::route('/{record}'),
            'edit' => Pages\EditCustomer::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with('createdBy');
    }
}
