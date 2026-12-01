<?php

namespace App\Filament\Pages;

use App\Enums\NavigationGroup;
use App\Models\User;
use App\Models\UserPreference;
use BackedEnum;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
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

  public bool $hasArchivePassword = false;

  public function mount(): void
  {
    /** @var User $user */
    $user = auth()->user();
    $user->loadMissing('preference');

    /** @var UserPreference|null $preference */
    $preference = $user->preference;
    $this->hasArchivePassword = filled($preference?->archive_password);

    $this->form->fill([
      'name' => $user->name,
      'theme' => $user->preferredTheme(),
      'locale' => $user->preferredLocale(),
      'encrypt_archive' => $preference->encrypt_archive ?? true,
      'encrypt_file_names' => $preference->encrypt_file_names ?? true,
      'archive_password' => null,
      'confirm_archive_password_change' => false,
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
        Section::make(__('Archive & Encryption'))
          ->columns(2)
          ->schema([
            Toggle::make('encrypt_archive')
              ->label(__('Encrypt Archive'))
              ->default(true)
              ->live(),
            Toggle::make('encrypt_file_names')
              ->label(__('Encrypt Filename(s)'))
              ->default(true),
            TextInput::make('archive_password')
              ->label(__('Archive Password'))
              ->password()
              ->revealable()
              ->minLength(4)
              ->live()
              ->required(fn (Get $get): bool => (bool) $get('encrypt_archive') && ! $this->hasArchivePassword)
              ->helperText(fn (): string => $this->hasArchivePassword
                ? __('Leave blank to keep existing archive password. Changing it will use a different password for new backups while older archives keep the previous password.')
                : __('Required when archive encryption is enabled.'))
              ->columnSpanFull(),
            Checkbox::make('confirm_archive_password_change')
              ->label(__('I understand that changing the Archive Password will encrypt new backups with the new password while older archives remain encrypted with the previous password.'))
              ->visible(fn (Get $get): bool => $this->hasArchivePassword && filled($get('archive_password')))
              ->accepted(fn (Get $get): bool => $this->hasArchivePassword && filled($get('archive_password')))
              ->dehydrated(false)
              ->columnSpanFull(),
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
    $user->loadMissing('preference');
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
    $encryptArchive = (bool) ($data['encrypt_archive'] ?? true);
    $encryptFileNames = (bool) ($data['encrypt_file_names'] ?? true);
    $newArchivePassword = $data['archive_password'] ?? null;

    $prefPayload = [
      'theme' => $theme,
      'locale' => $locale,
      'encrypt_archive' => $encryptArchive,
      'encrypt_file_names' => $encryptFileNames,
    ];

    if (is_string($newArchivePassword) && $newArchivePassword !== '') {
      $prefPayload['archive_password'] = $newArchivePassword;
    }

    /** @var UserPreference $preference */
    $preference = $user->preference()->updateOrCreate(
      ['user_id' => $user->id],
      $prefPayload,
    );

    $this->hasArchivePassword = filled($preference->archive_password);
    app()->setLocale($locale);

    $this->form->fill([
      'name' => $user->name,
      'theme' => $user->preferredTheme(),
      'locale' => $user->preferredLocale(),
      'encrypt_archive' => $preference->encrypt_archive,
      'encrypt_file_names' => $preference->encrypt_file_names,
      'archive_password' => null,
      'confirm_archive_password_change' => false,
    ]);

    Notification::make()
      ->title(__('Account saved'))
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
