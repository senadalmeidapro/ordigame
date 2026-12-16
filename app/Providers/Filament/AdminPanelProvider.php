<?php

namespace App\Providers\Filament;

use Filament\Enums\DatabaseNotificationsPosition;
use Filament\Enums\GlobalSearchPosition;
use Filament\Auth\MultiFactor\App\AppAuthentication;
use Filament\Auth\MultiFactor\Email\EmailAuthentication;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Filament\FontProviders\LocalFontProvider;
use App\Http\Middleware\UseAdminGuard;
use App\Notifications\FilamentEmailTwoFactorCode;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Illuminate\Foundation\Vite;
use Illuminate\Support\HtmlString;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->authGuard('admin')
            ->login()
            ->profile()
            ->multiFactorAuthentication([
                AppAuthentication::make()
                    ->brandName('OrdiGame')
                    ->recoverable(),
                EmailAuthentication::make()
                    ->codeExpiryMinutes(3)
                    ->codeNotification(FilamentEmailTwoFactorCode::class),
            ], isRequired: true)
            ->databaseNotifications()
//            ->databaseNotifications(position: DatabaseNotificationsPosition::Sidebar)
            ->brandName('OrdiGame')
            ->homeUrl(config('app.url'))
            ->viteTheme('resources/css/filament/admin.css')
            ->font('Inter', provider: LocalFontProvider::class)
            ->darkMode()
            ->themeSwitcher()
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): HtmlString => new HtmlString(
                    app(Vite::class)->fonts().'<style>.ordigame-centered-tabs > .fi-tabs { width: 100%; justify-content: center; }</style>',
                ),
            )
            ->colors([
                'primary' => Color::hex('#4263EB'),
            ])
            ->navigationGroups([
                'Catalogue',
                'Ventes',
                'Paiements',
                'Finance',
                'Bibliothèque',
                'Clients',
                'Support',
                'Contenu et communication',
                'Équipe et accès',
                'Paramètres',
                'Système et audit',
            ])

/*            ->globalSearch(
                position: GlobalSearchPosition::Sidebar
            )*/
            ->discoverResources(in: app_path('Filament/Resources/Catalog'), for: 'App\Filament\Resources\Catalog')
            ->discoverResources(in: app_path('Filament/Resources/Feedback'), for: 'App\Filament\Resources\Feedback')
            ->discoverResources(in: app_path('Filament/Resources/Commerce'), for: 'App\Filament\Resources\Commerce')
            ->discoverResources(in: app_path('Filament/Resources/Payments'), for: 'App\Filament\Resources\Payments')
            ->discoverResources(in: app_path('Filament/Resources/Finance'), for: 'App\Filament\Resources\Finance')
            ->discoverResources(in: app_path('Filament/Resources/Library'), for: 'App\Filament\Resources\Library')
            ->discoverResources(in: app_path('Filament/Resources/Support'), for: 'App\Filament\Resources\Support')
            ->discoverResources(in: app_path('Filament/Resources/Clients'), for: 'App\Filament\Resources\Clients')
            ->discoverResources(in: app_path('Filament/Resources/Identity'), for: 'App\Filament\Resources\Identity')
            ->discoverResources(in: app_path('Filament/Resources/Platform'), for: 'App\Filament\Resources\Platform')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                UseAdminGuard::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
