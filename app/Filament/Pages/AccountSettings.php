<?php

namespace App\Filament\Pages;

use App\Enums\NavigationGroup;
use App\Models\User;
use BackedEnum;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
use UnitEnum;

/**
 * @property-read Schema $form
 */
class AccountSettings extends Page
{
  protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

  protected static string|UnitEnum|null $navigationGroup = NavigationGroup::Settings;

  protected static ?int $navigationSort = 6;

  public static function getNavigationLabel(): string
  {
    return __('General Setting');
  }

  public function getTitle(): string
  {
    return __('General Setting');
  }

  protected string $view = 'filament.pages.account-settings';

  /** @var array<string, mixed>|null */
  public ?array $data = [];

  public function mount(): void
  {
    /** @var User $user */
    $user = auth()->user();
    $user->loadMissing('preference');

    $this->form->fill([
      'name' => $user->name,
      'theme' => $user->preferredTheme(),
      'locale' => $user->preferredLocale(),
    ]);
  }

  public function form(Schema $schema): Schema
  {
    /** @var User $user */
    $user = auth()->user();

    return $schema
      ->statePath('data')
      ->components([
        Section::make(__('Profile'))
          ->columns(2)
          ->schema([
            TextInput::make('name')
              ->label(__('Name'))
              ->required()
              ->maxLength(255),
            TextInput::make('email')
              ->label(__('Email'))
              ->default($user->email)
              ->disabled()
              ->dehydrated(false),
          ]),
        Section::make(__('Password'))
          ->columns(3)
          ->schema([
            TextInput::make('current_password')
              ->label(__('Current Password'))
              ->password()
              ->revealable()
              ->visible($user->hasPassword())
              ->requiredWith('password'),
            TextInput::make('password')
              ->label(__('New Password'))
              ->password()
              ->revealable()
              ->minLength(8)
              ->confirmed(),
            TextInput::make('password_confirmation')
              ->label(__('Confirm Password'))
              ->password()
              ->revealable()
              ->requiredWith('password'),
          ]),
        Section::make(__('Preferences'))
          ->columns(2)
          ->schema([
            Select::make('theme')
              ->label(__('Theme'))
              ->options([
                'system' => __('System'),
                'light' => __('Light'),
                'dark' => __('Dark'),
              ])
              ->native(false)
              ->searchable()
              ->preload()
              ->required(),
            Select::make('locale')
              ->label(__('Locale'))
              ->options([
                'en' => 'English',
                'id' => 'Bahasa Indonesia',
              ])
              ->native(false)
              ->searchable()
              ->preload()
              ->required(),
          ]),
      ]);
  }

  public function save(): void
  {
    /** @var User $user */
    $user = auth()->user();
    $data = $this->form->getState();

    $newPassword = $data['password'] ?? null;
    if (is_string($newPassword) && $newPassword !== '') {
      if ($user->hasPassword() && ! Hash::check((string) ($data['current_password'] ?? ''), (string) $user->password)) {
        throw ValidationException::withMessages([
          'data.current_password' => 'The current password is incorrect.',
        ]);
      }

      $user->password = Hash::make($newPassword);
    }

    $user->name = trim((string) $data['name']);
    $user->save();

    $theme = (string) $data['theme'];
    $locale = (string) $data['locale'];

    $user->preference()->updateOrCreate(
      ['user_id' => $user->id],
      [
        'theme' => $theme,
        'locale' => $locale,
      ],
    );

    app()->setLocale($locale);

    $this->form->fill([
      'name' => $user->name,
      'theme' => $user->preferredTheme(),
      'locale' => $user->preferredLocale(),
    ]);

    Notification::make()
      ->title('Account saved')
      ->success()
      ->send();

    $themeJson = json_encode($theme, JSON_THROW_ON_ERROR);
    $this->js("window.__novaSyncingTheme = true; localStorage.setItem('theme', {$themeJson}); window.dispatchEvent(new CustomEvent('theme-changed', { detail: {$themeJson} })); window.__novaSyncingTheme = false; window.location.reload();");
  }

  #[On('theme-synced')]
  public function syncThemeFromSwitcher(string $theme): void
  {
    if (! in_array($theme, ['light', 'dark', 'system'], true)) {
      return;
    }

    if (is_array($this->data)) {
      $this->data['theme'] = $theme;
    }
  }
}
