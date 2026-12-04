<?php

namespace App\Providers\Filament;

use DiogoGPinto\AuthUIEnhancer\AuthUIEnhancerPlugin;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\MenuItem;
use Filament\Navigation\NavigationGroup;
use Filament\Pages;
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

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->brandName('CMS WEB MAN 2')
            ->brandLogo(asset('assets/img/header-cms.png'))
            ->brandLogoHeight('3rem')
            ->favicon(asset('assets/img/icon-man2.png'))
            ->id('admin')
            ->path('admin')
            ->login()
            ->profile()
            ->spa()
            ->darkMode(true)
            ->font('Plus Jakarta Sans')
            ->viteTheme('resources/css/filament/admin/app.css')
            ->sidebarFullyCollapsibleOnDesktop()
            ->globalSearchKeyBindings(['command+k', 'ctrl+k'])
            ->colors([
                'primary' => Color::hex('#08915e'),
                'info' => Color::Amber,
                'warning' => Color::Amber,
            ])
            ->userMenuItems([
                MenuItem::make()
                    ->label('Lihat Website Publik')
                    ->url(fn (): string => url('/'), shouldOpenInNewTab: true)
                    ->icon('heroicon-o-globe-alt'),
                MenuItem::make()
                    ->label('Bersihkan Cache Publik')
                    ->postAction(fn (): string => route('admin.cache.flush'))
                    ->icon('heroicon-o-arrow-path'),
            ])
            ->plugins([
                AuthUIEnhancerPlugin::make()
                    ->formPanelPosition('right')
                    ->formPanelWidth('44%')
                    ->emptyPanelView('filament.auth.empty-panel'),
            ])
            ->navigationGroups([
                NavigationGroup::make('Beranda & Profil'),
                NavigationGroup::make('Publikasi & Media'),
                NavigationGroup::make('SDM & Fasilitas'),
                NavigationGroup::make('Informasi Kontak'),
                NavigationGroup::make('Sistem & Keamanan'),
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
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
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
