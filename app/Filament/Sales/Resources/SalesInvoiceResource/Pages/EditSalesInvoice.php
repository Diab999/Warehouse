<?php

namespace App\Filament\Sales\Resources\SalesInvoiceResource\Pages;

use App\Filament\Sales\Resources\SalesInvoiceResource;
use Filament\Resources\Pages\EditRecord;
use Filament\Actions\ViewAction;
use Filament\Actions\DeleteAction;

class EditSalesInvoice extends EditRecord
{
    protected static string $resource = SalesInvoiceResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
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
        
        return $data;
    }

    protected function afterSave(): void
    {
        // Update customer balance
        $this->updateCustomerBalance();
    }

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }

    private function updateCustomerBalance(): void
    {
        $customer = $this->record->customer;
        if ($customer) {
            // Recalculate balance based on all invoices
            $totalPurchases = $customer->salesInvoices()->sum('total_amount');
            $totalPaid = $customer->salesInvoices()->sum('paid_amount');
            $balance = $totalPurchases - $totalPaid;
            
            $customer->update([
                'balance' => $balance,
                'total_purchases' => $totalPurchases,
            ]);
        }
    }
}
