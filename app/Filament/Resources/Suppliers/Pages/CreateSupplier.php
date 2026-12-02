<?php

namespace App\Filament\Resources\Suppliers\Pages;

use App\Filament\Resources\Suppliers\SupplierResource;
use App\Models\User;
use Filament\Resources\Pages\CreateRecord;
use LogicException;

class CreateSupplier extends CreateRecord
{
    protected static string $resource = SupplierResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $user = auth()->user();
        $businessId = $user instanceof User ? $user->getAttribute('business_id') : null;

        if (! \is_string($businessId)) {
            throw new LogicException('A business user is required to create suppliers.');
        }

        $data['business_id'] = $businessId;

        return $data;
    }
}
