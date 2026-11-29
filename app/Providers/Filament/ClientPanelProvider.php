<?php

namespace App\Providers\Filament;

use App\Enums\NavigationGroup;
use App\Filament\Widgets\BackupStatsOverview;
use App\Http\Middleware\ApplyUserPreferences;
use App\Http\Middleware\RedirectUnauthenticatedToLogin;
use App\Models\User;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationItem;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;
use Filament\View\PanelsRenderHook;
use Filament\Widgets\AccountWidget;
use Illuminate\Auth\Middleware\EnsureEmailIsVerified;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\HtmlString;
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
      ->favicon(asset('favicon.ico'))
      ->sidebarCollapsibleOnDesktop()
      ->topbar(false)
      ->navigationGroups(NavigationGroup::class)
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
          ->label(fn (): string => __('Back to Home'))
          ->url('/')
          ->icon(Heroicon::OutlinedHome)
          ->group(NavigationGroup::Settings)
          ->sort(99),
      ])
      ->middleware([
        EncryptCookies::class,
        AddQueuedCookiesToResponse::class,
        StartSession::class,
        AuthenticateSession::class,
        ApplyUserPreferences::class,
        ShareErrorsFromSession::class,
        PreventRequestForgery::class,
        SubstituteBindings::class,
        DisableBladeIconComponents::class,
        DispatchServingFilamentEvent::class,
      ])
      ->persistentMiddleware([
        ApplyUserPreferences::class,
      ])
      ->authMiddleware([
        RedirectUnauthenticatedToLogin::class,
        EnsureEmailIsVerified::class,
      ])
      ->renderHook(
        PanelsRenderHook::HEAD_END,
        function (): HtmlString {
          $user = auth()->user();
          $theme = $user instanceof User ? $user->preferredTheme() : 'system';
          $themeJson = json_encode($theme, JSON_THROW_ON_ERROR);

          return new HtmlString("<script>
            (function () {
              var theme = {$themeJson};
              try { localStorage.setItem('theme', theme); } catch (e) {}
              var isDark = theme === 'dark' || (theme === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches);
              document.documentElement.classList.toggle('dark', isDark);
            })();
          </script>");
        },
      );
  }
}
