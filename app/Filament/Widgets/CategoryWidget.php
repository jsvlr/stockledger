<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Categories\CategoryResource;
use App\Models\Category;
use Filament\Support\Enums\IconPosition;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class CategoryWidget extends StatsOverviewWidget
{

    protected ?string $pollingInterval = '30s';

    protected function getStats(): array
    {
        $count = Category::query()->where('business_id', filament()->auth()->user()->getAttribute('business_id'))->count();
        return [
            Stat::make('Categories', number_format($count))
                ->descriptionIcon(Heroicon::Squares2x2, IconPosition::After)
                ->description('Total category created')
                ->color($count > 0 ? 'success' : 'warning')
                ->url(CategoryResource::getUrl())
        ];
    }
}
