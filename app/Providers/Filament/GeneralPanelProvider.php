<?php

namespace App\Providers\Filament;

use App\Filament\General\Pages\GeneralDashboard;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class GeneralPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('general')
            ->path('general')
            ->login()
            ->brandName('Martina’s Closets')
            ->favicon(asset('images/logo.png'))
            ->colors([
                'primary' => Color::Cyan,
            ])
            ->discoverResources(in: app_path('Filament/General/Resources'), for: 'App\\Filament\\General\\Resources')
            ->discoverPages(in: app_path('Filament/General/Pages'), for: 'App\\Filament\\General\\Pages')
            ->pages([
                GeneralDashboard::class,
                \App\Filament\Pages\AgendaCalendario::class,
                \App\Filament\Pages\CustomerTracking::class,
                \App\Filament\Pages\Reportes::class,
            ])
            ->discoverWidgets(in: app_path('Filament/General/Widgets'), for: 'App\\Filament\\General\\Widgets')
            ->widgets([
                Widgets\AccountWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->resources([
                \App\Filament\Resources\UserResource::class,
                \App\Filament\Resources\AvailabilityResource::class,
                \App\Filament\Resources\CustomerResource::class,
                \App\Filament\Resources\CustomerEntregaResource::class,
            ])
            ->authMiddleware([
                'role:General', 
            ]);
    }
}
