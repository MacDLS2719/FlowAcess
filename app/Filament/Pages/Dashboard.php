<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\StatsDashboard;
use App\Filament\Widgets\CitasDelDia;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Widgets\AccountWidget;

class Dashboard extends BaseDashboard
{
    protected static ?string $navigationIcon = 'heroicon-o-home';

    protected static ?string $title = 'Escritorio';

    protected static ?string $navigationLabel = 'Dashboard';

    protected static bool $shouldRegisterNavigation = false;

    public function getWidgets(): array
    {
        return [
            AccountWidget::class,
            StatsDashboard::class,
            CitasDelDia::class,
        ];
    }
}
