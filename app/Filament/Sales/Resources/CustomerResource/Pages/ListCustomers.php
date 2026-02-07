<?php

namespace App\Filament\Sales\Resources\CustomerResource\Pages;

use App\Filament\Sales\Resources\CustomerResource;
use Filament\Resources\Pages\ListRecords;

class ListCustomers extends ListRecords
{
    protected static string $resource = CustomerResource::class;
}
