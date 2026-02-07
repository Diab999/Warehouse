<?php

namespace App\Filament\Sales\Resources\CustomerResource\Pages;

use App\Filament\Sales\Resources\CustomerResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCustomer extends CreateRecord
{
    protected static string $resource = CustomerResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Automatically assign the current user as the creator
        $data['created_by_user_id'] = auth()->id();
        
        return $data;
    }
}
