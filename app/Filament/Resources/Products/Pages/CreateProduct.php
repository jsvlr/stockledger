<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use App\Models\User;
use Filament\Resources\Pages\CreateRecord;
use LogicException;

class CreateProduct extends CreateRecord
{
    protected static string $resource = ProductResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $user = auth()->user();
        $businessId = $user instanceof User ? $user->getAttribute('business_id') : null;

        if (! \is_string($businessId)) {
            throw new LogicException('A business user is required to create products.');
        }

        $data['business_id'] = $businessId;

        return $data;
    }
}
