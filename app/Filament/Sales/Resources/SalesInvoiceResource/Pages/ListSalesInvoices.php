<?php

namespace App\Filament\Sales\Resources\SalesInvoiceResource\Pages;

use App\Filament\Sales\Resources\SalesInvoiceResource;
use Filament\Resources\Pages\ListRecords;
use Filament\Actions\CreateAction;

class ListSalesInvoices extends ListRecords
{
    protected static string $resource = SalesInvoiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('New Invoice'),
        ];
    }
}
