<?php

namespace App\Filament\Sales\Resources;

use App\Filament\Sales\Resources\CustomerResource\Pages;
use App\Filament\Sales\Resources\CustomerResource\RelationManagers\CustomerInvoicesRelationManager;
use App\Models\Customer;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Actions\ViewAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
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
        return 'heroicon-o-users';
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
                    ->default(0)
                    ->label('Account Balance'),
                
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
                
                TextColumn::make('customerType.name')
                    ->searchable()
                    ->sortable()
                    ->label('Customer Type'),
                
                TextColumn::make('balance')
                    ->money('USD')
                    ->sortable()
                    ->label('Balance'),
                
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
                
                Filter::make('balance_range')
                    ->form([
                        TextInput::make('balance_from')
                            ->numeric()
                            ->prefix('$')
                            ->label('Balance From'),
                        TextInput::make('balance_to')
                            ->numeric()
                            ->prefix('$')
                            ->label('Balance To'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['balance_from'],
                                fn (Builder $query, $amount): Builder => $query->where('balance', '>=', $amount),
                            )
                            ->when(
                                $data['balance_to'],
                                fn (Builder $query, $amount): Builder => $query->where('balance', '<=', $amount),
                            );
                    })
                    ->label('Balance Range'),
            ])
            ->actions([
                ViewAction::make(),
                EditAction::make()
                    ->visible(fn ($record): bool => auth()->user()->can('update', $record)),
                DeleteAction::make()
                    ->visible(fn ($record): bool => auth()->user()->can('delete', $record)),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->visible(fn (): bool => auth()->user()->can('delete_customers')),
                ]),
            ])
            ->headerActions([
                CreateAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            CustomerInvoicesRelationManager::class,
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
        // All users (Sales Users, Admins, Super Admins) can see all customers
        // Ownership restrictions are handled by the CustomerPolicy for edit/delete actions
        return parent::getEloquentQuery()->with('createdBy');
    }
}
