<?php

namespace App\Filament\Sales\Resources\SalesInvoiceResource\Pages;

use App\Filament\Sales\Resources\SalesInvoiceResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Notifications\Actions\Action as NotificationAction;
use Illuminate\Support\Facades\DB;

class CreateSalesInvoice extends CreateRecord
{
    protected static string $resource = SalesInvoiceResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Calculate totals
        $items = $data['salesInvoiceItems'] ?? [];
        $subtotal = 0;
        
        foreach ($items as $item) {
            $subtotal += ($item['subtotal'] ?? 0);
        }
        
        $total = $subtotal; // No tax for now
        $remaining = $total - ($data['paid_amount'] ?? 0);
        
        $data['total_amount'] = $total;
        $data['remaining_amount'] = $remaining;
        $data['created_by'] = auth()->id();
        $data['created_by_user_id'] = auth()->id();
        
        // Set invoice_date to today's date
        $data['invoice_date'] = now()->toDateString();
        
        // Set warehouse_id to user's first assigned warehouse
        $userWarehouses = auth()->user()->warehouses;
        if ($userWarehouses->isNotEmpty()) {
            $data['warehouse_id'] = $userWarehouses->first()->id;
        }
        
        // Generate invoice number
        $data['invoice_number'] = $this->generateInvoiceNumber();
        
        return $data;
    }

    protected function afterCreate(): void
    {
        // Update customer balance
        $this->updateCustomerBalance();
        
        // Update product stock
        $this->updateProductStock();
        
        // Show success notification with preview option
        Notification::make()
            ->title('Invoice Created')
            ->body('Invoice has been created successfully! Click "Preview Invoice" to view and print.')
            ->success()
            ->actions([
                NotificationAction::make('preview')
                    ->label('Preview Invoice')
                    ->button()
                    ->url(fn () => route('filament.sales.resources.sales-invoices.preview', $this->record))
            ])
            ->send();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('preview_invoice')
                ->label('Preview Invoice')
                ->icon('heroicon-o-eye')
                ->color('primary')
                ->visible(fn (): bool => $this->record !== null)
                ->modalHeading(fn () => 'Invoice Preview - ' . $this->record->invoice_number)
                ->modalContent(fn () => view('filament.modals.invoice-preview', [
                    'invoice' => $this->record->load(['customer', 'salesInvoiceItems.product', 'paymentMethod', 'createdBy'])
                ]))
                ->modalWidth('7xl')
                ->modalCancelActionLabel('Close')
                ->modalSubmitAction(false),
            
            Action::make('print_invoice')
                ->label('Print Invoice')
                ->icon('heroicon-o-printer')
                ->color('info')
                ->visible(fn (): bool => $this->record !== null)
                ->action(function () {
                    // TODO: Implement print functionality
                    Notification::make()
                        ->title('Print Ready')
                        ->body('Invoice is ready for printing!')
                        ->success()
                        ->send();
                }),
        ];
    }

    private function generateInvoiceNumber(): string
    {
        $today = now()->format('Ymd');
        $lastInvoice = \App\Models\SalesInvoice::whereDate('created_at', today())
            ->orderBy('id', 'desc')
            ->first();
        
        $incrementalId = $lastInvoice ? 
            (int) substr($lastInvoice->invoice_number, -4) + 1 : 1;
        
        return sprintf('INV-%s-%04d', $today, $incrementalId);
    }

    private function updateCustomerBalance(): void
    {
        $customer = $this->record->customer;
        if ($customer) {
            $customer->increment('balance', $this->record->remaining_amount);
            $customer->increment('total_purchases', $this->record->total_amount);
        }
    }

    private function updateProductStock(): void
    {
        foreach ($this->record->salesInvoiceItems as $item) {
            $product = $item->product;
            $warehouseIds = auth()->user()->warehouses->pluck('id');
            
            // Update stock in user's warehouses
            foreach ($warehouseIds as $warehouseId) {
                $currentStock = $product->warehouses()
                    ->wherePivot('warehouse_id', $warehouseId)
                    ->first()?->pivot?->quantity ?? 0;
                
                if ($currentStock >= $item->quantity) {
                    $product->warehouses()->updateExistingPivot($warehouseId, [
                        'quantity' => $currentStock - $item->quantity
                    ]);
                    break; // Deduct from first available warehouse
                }
            }
        }
    }
}
