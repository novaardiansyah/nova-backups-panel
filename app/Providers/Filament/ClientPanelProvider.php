<?php

namespace App\Providers\Filament;

use App\Filament\Widgets\BackupStatsOverview;
use App\Http\Middleware\RedirectUnauthenticatedToLogin;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationItem;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\AccountWidget;
use Illuminate\Auth\Middleware\EnsureEmailIsVerified;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class ClientPanelProvider extends PanelProvider
{
  public function panel(Panel $panel): Panel
  {
    return $panel
      ->default()
      ->id('client')
      ->path('client')
      ->brandName('Nova Backups')
      ->brandLogo(asset('logo.png'))
      ->favicon(asset('favicon.ico'))
      ->sidebarCollapsibleOnDesktop()
      ->topbar(false)
      ->navigationGroups([
        'Infrastructure',
        'Backups',
        'Logs',
        'Settings',
      ])
      ->colors([
        'primary' => Color::Amber,
      ])
      ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
      ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
      ->pages([
        Dashboard::class,
      ])
      ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
      ->widgets([
        AccountWidget::class,
        BackupStatsOverview::class,
      ])
      ->navigationItems([
        NavigationItem::make('Back to Home')
          ->url('/')
          ->icon(Heroicon::OutlinedHome)
          ->group('Settings')
          ->sort(99),
      ])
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
      ->authMiddleware([
        RedirectUnauthenticatedToLogin::class,
        EnsureEmailIsVerified::class,
      ]);
  }
}
