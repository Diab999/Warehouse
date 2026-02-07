<?php

namespace App\Filament\Sales\Resources\SalesInvoiceResource\Pages;

use App\Filament\Sales\Resources\SalesInvoiceResource;
use Filament\Resources\Pages\ViewRecord;

class PreviewSalesInvoice extends ViewRecord
{
    protected static string $resource = SalesInvoiceResource::class;
    
    public function getView(): string
    {
        return 'filament.pages.invoice-preview';
    }
    
    public function getTitle(): string
    {
        return 'Invoice Preview - ' . $this->record->invoice_number;
    }
}
