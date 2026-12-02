<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\CategoryWidget;
use BackedEnum;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Schemas\Components\Section;
use Filament\Support\Icons\Heroicon;
use Override;

class Dashboard extends BaseDashboard
{
    protected static ?string $title = 'Dashboard';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Square3Stack3d;

    public function getWidgets(): array
    {
        return [
            CategoryWidget::class,
        ];
    }

    #[Override]
    public function getColumns(): int|array
    {
        return [
            'default' => 1,
            'md' => 2,
            'xl' => 3,
        ];
    }
}
