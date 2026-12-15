<?php

namespace App\Filament\General\Pages;

use App\Filament\General\Widgets\CitasDelDia;
use App\Filament\General\Widgets\GeneralStats;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Widgets\AccountWidget;

class GeneralDashboard extends BaseDashboard
{
    protected static string $routePath = '/';

    protected static ?string $navigationIcon = 'heroicon-o-home';

    protected static ?string $title = 'Escritorio';

    protected static ?string $navigationLabel = 'Dashboard';

    protected static bool $shouldRegisterNavigation = false;

    public function getWidgets(): array
    {
        return [
            AccountWidget::class,
            GeneralStats::class,
            CitasDelDia::class,
        ];
    }
}
