<?php

namespace App\Filament\Sales\Resources;

use App\Filament\Sales\Resources\SalesInvoiceResource\Pages\CreateSalesInvoice;
use App\Filament\Sales\Resources\SalesInvoiceResource\Pages\EditSalesInvoice;
use App\Filament\Sales\Resources\SalesInvoiceResource\Pages\ListSalesInvoices;
use App\Filament\Sales\Resources\SalesInvoiceResource\Pages\PreviewSalesInvoice;
use App\Models\SalesInvoice;
use App\Models\Customer;
use App\Models\Product;
use App\Models\PaymentMethod;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\DatePicker as FormDatePicker;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Actions\Action as TableAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class SalesInvoiceResource extends Resource
{
    protected static ?string $model = SalesInvoice::class;

    protected static ?string $recordTitleAttribute = 'invoice_number';

    public static function getNavigationIcon(): string
    {
        return 'heroicon-o-document-text';
    }

    public static function getNavigationGroup(): string
    {
        return 'Sales Management';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Invoice Information')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextInput::make('invoice_number')
                                    ->label('Invoice Number')
                                    ->disabled()
                                    ->dehydrated(false)
                                    ->default(function () {
                                        return self::generateInvoiceNumber();
                                    }),
                                
                                DatePicker::make('invoice_date')
                                    ->label('Invoice Date')
                                    ->default(now())
                                    ->disabled()
                                    ->dehydrated(false),
                                
                                TextInput::make('created_by_name')
                                    ->label('Created By')
                                    ->default(auth()->user()->name)
                                    ->disabled()
                                    ->dehydrated(false),
                            ]),
                    ]),
                
                Section::make('Customer Information')
                    ->schema([
                        Select::make('customer_id')
                            ->label('Customer')
                            ->relationship('customer', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->createOptionForm([
                                TextInput::make('name')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('phone')
                                    ->required()
                                    ->tel()
                                    ->unique('customers', 'phone'),
                                TextInput::make('email')
                                    ->email()
                                    ->unique('customers', 'email'),
                                Select::make('customer_type_id')
                                    ->relationship('customerType', 'name')
                                    ->required(),
                            ])
                            ->createOptionUsing(function (array $data): int {
                                $data['created_by_user_id'] = auth()->id();
                                return Customer::create($data)->getKey();
                            }),
                    ]),
                
                Section::make('Invoice Items')
                    ->schema([
                        Repeater::make('salesInvoiceItems')
                            ->relationship('salesInvoiceItems')
                            ->schema([
                                Grid::make(5)
                                    ->schema([
                                        Select::make('product_id')
                                            ->label('Product')
                                            ->options(function () {
                                                $warehouseIds = auth()->user()->warehouses->pluck('id');
                                                return Product::whereHas('warehouses', function (Builder $query) use ($warehouseIds) {
                                                    $query->whereIn('warehouses.id', $warehouseIds);
                                                })->pluck('name', 'id');
                                            })
                                            ->searchable()
                                            ->required()
                                            ->live()
                                            ->afterStateUpdated(function ($state, $set, $get) {
                                                if ($state) {
                                                    $product = Product::find($state);
                                                    if ($product) {
                                                        $warehouseIds = auth()->user()->warehouses->pluck('id');
                                                        $stock = $product->warehouses()
                                                            ->whereIn('warehouses.id', $warehouseIds)
                                                            ->sum('product_warehouse.quantity');
                                                        
                                                        $set('available_stock', $stock);
                                                        $set('unit_price', $product->selling_price);
                                                        $set('quantity', 1);
                                                        $set('subtotal', $product->selling_price);
                                                    }
                                                }
                                            }),
                                        
                                        TextInput::make('available_stock')
                                            ->label('Available Stock')
                                            ->numeric()
                                            ->disabled()
                                            ->dehydrated(false),
                                        
                                        TextInput::make('unit_price')
                                            ->label('Unit Price')
                                            ->numeric()
                                            ->prefix('$')
                                            ->disabled()
                                            ->dehydrated(true),
                                        
                                        TextInput::make('quantity')
                                            ->label('Quantity')
                                            ->numeric()
                                            ->required()
                                            ->minValue(1)
                                            ->live()
                                            ->afterStateUpdated(function ($state, $set, $get) {
                                                $unitPrice = $get('unit_price') ?? 0;
                                                $quantity = $state ?? 0;
                                                $subtotal = $unitPrice * $quantity;
                                                $set('subtotal', $subtotal);
                                            }),
                                        
                                        TextInput::make('subtotal')
                                            ->label('Total')
                                            ->numeric()
                                            ->prefix('$')
                                            ->disabled()
                                            ->dehydrated(true),
                                    ]),
                            ])
                            ->columns(1)
                            ->addActionLabel('Add Product')
                            ->reorderable()
                            ->collapsible(),
                        
                        Placeholder::make('invoice_totals')
                            ->label('Invoice Totals')
                            ->content(function ($get) {
                                $items = $get('salesInvoiceItems') ?? [];
                                $subtotal = 0;
                                
                                foreach ($items as $item) {
                                    $subtotal += ($item['subtotal'] ?? 0);
                                }
                                
                                $tax = 0; // No tax for now
                                $total = $subtotal + $tax;
                                
                                return view('filament.components.invoice-totals', [
                                    'subtotal' => $subtotal,
                                    'tax' => $tax,
                                    'total' => $total
                                ]);
                            }),
                    ]),
                
                Section::make('Payment Information')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextInput::make('paid_amount')
                                    ->label('Paid Amount')
                                    ->numeric()
                                    ->prefix('$')
                                    ->default(0)
                                    ->live()
                                    ->afterStateUpdated(function ($state, $set, $get) {
                                        $total = self::calculateTotal($get);
                                        $remaining = $total - ($state ?? 0);
                                        $set('remaining_amount', $remaining);
                                        
                                        // Update payment status
                                        $paid = $state ?? 0;
                                        if ($paid == 0) {
                                            $set('payment_status', 'unpaid');
                                        } elseif ($paid >= $total) {
                                            $set('payment_status', 'paid');
                                        } else {
                                            $set('payment_status', 'partially_paid');
                                        }
                                    }),
                                
                                TextInput::make('remaining_amount')
                                    ->label('Remaining Amount')
                                    ->numeric()
                                    ->prefix('$')
                                    ->disabled()
                                    ->dehydrated(false),
                                
                                Select::make('payment_method_id')
                                    ->label('Payment Method')
                                    ->relationship('paymentMethod', 'name')
                                    ->searchable()
                                    ->preload(),
                            ]),
                        
                        Hidden::make('payment_status')
                            ->default('unpaid'),
                        
                        Hidden::make('total_amount')
                            ->default(0),
                        
                        Hidden::make('remaining_amount')
                            ->default(0),
                        
                        Hidden::make('created_by')
                            ->default(auth()->id()),
                        
                        Hidden::make('created_by_user_id')
                            ->default(auth()->id()),
                        
                        Textarea::make('notes')
                            ->label('Notes')
                            ->rows(3)
                            ->placeholder('Additional notes for this invoice'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('invoice_number')
                    ->searchable()
                    ->sortable()
                    ->label('Invoice #'),
                
                TextColumn::make('customer.name')
                    ->searchable()
                    ->sortable()
                    ->label('Customer'),
                
                TextColumn::make('invoice_date')
                    ->date()
                    ->sortable()
                    ->label('Date'),
                
                TextColumn::make('total_amount')
                    ->money('USD')
                    ->sortable()
                    ->label('Total'),
                
                TextColumn::make('paid_amount')
                    ->money('USD')
                    ->sortable()
                    ->label('Paid'),
                
                TextColumn::make('remaining_amount')
                    ->money('USD')
                    ->sortable()
                    ->label('Remaining'),
                
                BadgeColumn::make('payment_status')
                    ->label('Status')
                    ->colors([
                        'success' => 'paid',
                        'warning' => 'partially_paid',
                        'danger' => 'unpaid',
                    ])
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'paid' => 'Paid',
                        'partially_paid' => 'Partial',
                        'unpaid' => 'Unpaid',
                    }),
                
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label('Created At'),
            ])
            ->filters([
                SelectFilter::make('payment_status')
                    ->options([
                        'paid' => 'Paid',
                        'partially_paid' => 'Partially Paid',
                        'unpaid' => 'Unpaid',
                    ])
                    ->label('Payment Status'),
                
                Filter::make('invoice_date')
                    ->form([
                        FormDatePicker::make('from')
                            ->label('From Date'),
                        FormDatePicker::make('until')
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
            ->actions([
                TableAction::make('preview')
                    ->label('Preview')
                    ->icon('heroicon-o-eye')
                    ->color('primary')
                    ->modalHeading(fn ($record) => 'Invoice Preview - ' . $record->invoice_number)
                    ->modalContent(fn ($record) => view('filament.modals.invoice-preview', [
                        'invoice' => $record->load(['customer', 'salesInvoiceItems.product', 'paymentMethod', 'createdBy'])
                    ]))
                    ->modalWidth('7xl')
                    ->modalCancelActionLabel('Close')
                    ->modalSubmitAction(false),
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('invoice_date', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSalesInvoices::route('/'),
            'create' => CreateSalesInvoice::route('/create'),
            'preview' => PreviewSalesInvoice::route('/{record}/preview'),
            'edit' => EditSalesInvoice::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        
        // Filter invoices by user's created invoices
        if (auth()->user()->hasRole('User')) {
            $query->where('created_by_user_id', auth()->id());
        }
        
        // Super Admin and Admin see all invoices
        return $query->with(['customer', 'paymentMethod', 'salesInvoiceItems.product']);
    }

    private static function generateInvoiceNumber(): string
    {
        $today = now()->format('Ymd');
        $lastInvoice = SalesInvoice::whereDate('created_at', today())
            ->orderBy('id', 'desc')
            ->first();
        
        $incrementalId = $lastInvoice ? 
            (int) substr($lastInvoice->invoice_number, -4) + 1 : 1;
        
        return sprintf('INV-%s-%04d', $today, $incrementalId);
    }

    private static function calculateTotal($get): float
    {
        $items = $get('salesInvoiceItems') ?? [];
        $subtotal = 0;
        
        foreach ($items as $item) {
            $subtotal += ($item['subtotal'] ?? 0);
        }
        
        return $subtotal;
    }
}
