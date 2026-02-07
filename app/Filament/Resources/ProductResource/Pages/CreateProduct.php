<?php

namespace App\Filament\Resources\ProductResource\Pages;

use App\Filament\Resources\ProductResource;
use Filament\Resources\Pages\CreateRecord;

class CreateProduct extends CreateRecord
{
    protected static string $resource = ProductResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Set initial average_cost to purchase_price if no purchases exist yet
        if (isset($data['purchase_price']) && $data['purchase_price'] > 0) {
            $data['average_cost'] = $data['purchase_price'];
        }
        
        return $data;
    }
}
