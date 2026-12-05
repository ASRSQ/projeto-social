<?php

namespace App\Providers\Filament;

use App\Filament\Auth\Pages\AdminProfile;
use App\Filament\Auth\Pages\AdminResetPassword;
use App\Filament\Auth\Pages\Login;
use App\Http\Middleware\AuthenticateFilamentPanel;
use App\Http\Middleware\SetPanelLocale;
use Filament\Auth\Pages\PasswordReset\RequestPasswordReset;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\View\PanelsRenderHook;
use Illuminate\Contracts\View\View;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login(Login::class)
            ->passwordReset(RequestPasswordReset::class, AdminResetPassword::class)
            ->profile(AdminProfile::class)
            ->databaseNotifications()
            ->colors([
                'primary' => '#2563EB',
            ])
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->brandName('Web Advertências')
            ->sidebarCollapsibleOnDesktop()
            ->navigationGroups(['Principal', 'Gestão escolar', 'Registros escolares', 'Administração'])
            ->darkMode()
            ->themeSwitcher(false)
            ->renderHook(
                PanelsRenderHook::GLOBAL_SEARCH_AFTER,
                fn (): View => view('filament.partials.theme-toggle'),
            )
            ->renderHook(
                PanelsRenderHook::SIMPLE_LAYOUT_START,
                fn (): View => view('filament.partials.theme-toggle', ['simpleLayout' => true]),
            )
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->middleware([SetPanelLocale::class], isPersistent: true)
            ->authMiddleware([
                AuthenticateFilamentPanel::class,
            ]);
    }
}
