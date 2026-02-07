<?php

namespace App\Filament\Resources\CustomerResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Placeholder;
use Filament\Schemas\Schema;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Models\SalesInvoice;

class CustomerSalesRelationManager extends RelationManager
{
    protected static string $relationship = 'salesInvoices';
    protected static ?string $recordTitleAttribute = 'invoice_number';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('invoice_number')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255)
                    ->label('Invoice Number'),
                
                Select::make('warehouse_id')
                    ->relationship('warehouse', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->label('Warehouse'),
                
                DatePicker::make('invoice_date')
                    ->required()
                    ->default(now())
                    ->label('Invoice Date'),
                
                TextInput::make('paid_amount')
                    ->numeric()
                    ->prefix('$')
                    ->default(0)
                    ->step(0.01)
                    ->label('Paid Amount'),
                
                Select::make('payment_method_id')
                    ->relationship('paymentMethod', 'name')
                    ->searchable()
                    ->preload()
                    ->label('Payment Method'),
                
                Textarea::make('notes')
                    ->rows(3)
                    ->nullable()
                    ->label('Notes'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('invoice_number')
            ->columns([
                Tables\Columns\TextColumn::make('invoice_number')
                    ->searchable()
                    ->sortable()
                    ->label('Invoice #'),
                
                Tables\Columns\TextColumn::make('invoice_date')
                    ->date()
                    ->sortable()
                    ->label('Invoice Date'),
                
                Tables\Columns\TextColumn::make('warehouse.name')
                    ->searchable()
                    ->sortable()
                    ->label('Warehouse'),
                
                Tables\Columns\TextColumn::make('total_amount')
                    ->money('USD')
                    ->sortable()
                    ->label('Total Amount'),
                
                Tables\Columns\TextColumn::make('paid_amount')
                    ->money('USD')
                    ->sortable()
                    ->label('Paid Amount'),
                
                Tables\Columns\TextColumn::make('remaining_amount')
                    ->money('USD')
                    ->sortable()
                    ->label('Remaining Amount'),
                
                Tables\Columns\TextColumn::make('payment_status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'paid' => 'success',
                        'partially_paid' => 'warning',
                        'unpaid' => 'danger',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'paid' => 'Paid',
                        'partially_paid' => 'Partially Paid',
                        'unpaid' => 'Unpaid',
                    })
                    ->sortable()
                    ->label('Payment Status'),
                
                Tables\Columns\TextColumn::make('paymentMethod.name')
                    ->searchable()
                    ->sortable()
                    ->label('Payment Method'),
                
                Tables\Columns\TextColumn::make('createdBy.name')
                    ->badge()
                    ->color(fn ($state, $record): string => 
                        $record->created_by_user_id ? 'primary' : 'gray'
                    )
                    ->formatStateUsing(fn ($state, $record): string => 
                        $record->created_by_user_id ? $state : 'System Admin'
                    )
                    ->label('Created By')
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label('Created At'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('payment_status')
                    ->options(SalesInvoice::getPaymentStatusOptions())
                    ->label('Payment Status'),
                
                Tables\Filters\Filter::make('invoice_date')
                    ->form([
                        Forms\Components\DatePicker::make('from')
                            ->label('From Date'),
                        Forms\Components\DatePicker::make('until')
                            ->label('Until Date'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('invoice_date', '>=', $date),
                            )
                            ->when(
                                $data['until'],
                                fn (Builder $query, $date): Builder => $query->whereDate('invoice_date', '<=', $date),
                            );
                    })
                    ->label('Date Range'),
            ])
            ->headerActions([
                CreateAction::make()
                    ->mutateFormDataUsing(function (array $data): array {
                        $data['customer_id'] = $this->ownerRecord->id;
                        $data['created_by'] = auth()->id();
                        $data['total_amount'] = 0.00; // Set default total_amount to 0
                        $data['remaining_amount'] = 0.00; // Set default remaining_amount to 0
                        $data['payment_status'] = 'unpaid';
                        return $data;
                    })
                    ->after(function () {
                        $this->ownerRecord->salesInvoices()->latest()->first()->updatePaymentStatus();
                    }),
            ])
            ->actions([
                Action::make('view_invoice_details')
                    ->label('View Invoice Details')
                    ->icon('heroicon-o-eye')
                    ->color('info')
                    ->modalHeading(fn ($record) => 'Invoice Details - ' . $record->invoice_number)
                    ->modalContent(fn ($record) => view('filament.modals.invoice-details', [
                        'invoice' => $record->load(['salesInvoiceItems.product', 'warehouse', 'paymentMethod', 'creator'])
                    ]))
                    ->modalWidth('7xl')
                    ->modalCancelActionLabel('Close')
                    ->modalSubmitAction(false),
                EditAction::make()
                    ->visible(fn ($record): bool => auth()->user()->can('update', $record))
                    ->after(function () {
                        $this->record->updatePaymentStatus();
                    }),
                DeleteAction::make()
                    ->visible(fn ($record): bool => auth()->user()->can('delete', $record)),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->visible(fn (): bool => auth()->user()->hasRole(['Admin', 'Super Admin'])),
                ]),
            ])
            ->modifyQueryUsing(function (Builder $query) {
                // Restrict Admin users to only view invoices from their assigned warehouses
                if (auth()->user()->isAdmin()) {
                    $warehouseIds = auth()->user()->warehouses->pluck('id');
                    $query->whereIn('warehouse_id', $warehouseIds);
                }
                
                return $query;
            });
    }
}
