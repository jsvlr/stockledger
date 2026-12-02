<?php

namespace App\Filament\Resources\Categories\Pages;

use App\Filament\Resources\Categories\CategoryResource;
use App\Filament\Widgets\CategoryWidget;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;
use Filament\Support\Icons\Heroicon;
use Override;

class ManageCategories extends ManageRecords
{
    protected static string $resource = CategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->icon(Heroicon::Plus)
                ->mutateDataUsing(function (array $data): array {
                    $data['business_id'] = filament()->auth()->user()->getAttribute('business_id');
                    return $data;
                }),
        ];
    }

    #[Override]
    protected function getHeaderWidgets(): array
    {
        return [
            CategoryWidget::class
        ];
    }
}
