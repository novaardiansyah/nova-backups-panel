<?php

namespace App\Providers\Filament;

use App\Enums\NavigationGroup;
use App\Filament\Pages\Dashboard;
use App\Http\Middleware\ApplyUserPreferences;
use App\Http\Middleware\RedirectUnauthenticatedToLogin;
use App\Models\User;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationItem;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Filament\View\PanelsRenderHook;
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
      ->maxContentWidth(Width::Full)
      ->topbar(false)
      ->resourceCreatePageRedirect('index')
      ->resourceEditPageRedirect('index')
      ->navigationGroups(NavigationGroup::class)
      ->colors([
        'primary' => Color::Cyan,
      ])
      ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
      ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
      ->pages([
        Dashboard::class,
      ])
      ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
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
          $themeEndpoint = json_encode(route('client.preferences.theme'), JSON_THROW_ON_ERROR);

          return new HtmlString("<script>
            (function () {
              var theme = {$themeJson};
              try { localStorage.setItem('theme', theme); } catch (e) {}
              var isDark = theme === 'dark' || (theme === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches);
              document.documentElement.classList.toggle('dark', isDark);

              if (!window.__novaThemeListenerAttached) {
                window.__novaThemeListenerAttached = true;
                window.addEventListener('theme-changed', function (event) {
                  if (window.__novaSyncingTheme) {
                    return;
                  }
                  var nextTheme = event && event.detail ? String(event.detail) : null;
                  if (nextTheme !== 'light' && nextTheme !== 'dark' && nextTheme !== 'system') {
                    return;
                  }
                  var tokenEl = document.querySelector('meta[name=\"csrf-token\"]');
                  var csrf = tokenEl ? tokenEl.getAttribute('content') : '';
                  fetch({$themeEndpoint}, {
                    method: 'POST',
                    headers: {
                      'Content-Type': 'application/json',
                      'Accept': 'application/json',
                      'X-CSRF-TOKEN': csrf || ''
                    },
                    body: JSON.stringify({ theme: nextTheme })
                  }).catch(function () {});
                  if (window.Livewire && typeof window.Livewire.dispatch === 'function') {
                    window.Livewire.dispatch('theme-synced', { theme: nextTheme });
                  }
                });
              }
            })();
          </script>");
        },
      )
      ->renderHook(
        PanelsRenderHook::HEAD_END,
        fn (): HtmlString => new HtmlString('
          <style>
            *::-webkit-scrollbar { display: none; }
            * { -ms-overflow-style: none; scrollbar-width: none; }
          </style>
        '),
      );
  }
}
