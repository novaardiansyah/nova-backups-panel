<?php

namespace App\Filament\Pages;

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
use UnitEnum;

/**
 * @property-read Schema $form
 */
class AccountSettings extends Page
{
  protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

  protected static string|UnitEnum|null $navigationGroup = 'Settings';

  protected static ?int $navigationSort = 6;

  protected static ?string $navigationLabel = 'Account & Preferences';

  protected static ?string $title = 'Account & Preferences';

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
        Section::make('Profile')
          ->columns(2)
          ->schema([
            TextInput::make('name')
              ->required()
              ->maxLength(255),
            TextInput::make('email')
              ->default($user->email)
              ->disabled()
              ->dehydrated(false),
          ]),
        Section::make('Password')
          ->columns(3)
          ->schema([
            TextInput::make('current_password')
              ->password()
              ->revealable()
              ->visible($user->hasPassword())
              ->requiredWith('password'),
            TextInput::make('password')
              ->label('New Password')
              ->password()
              ->revealable()
              ->minLength(8)
              ->confirmed(),
            TextInput::make('password_confirmation')
              ->label('Confirm Password')
              ->password()
              ->revealable()
              ->requiredWith('password'),
          ]),
        Section::make('Preferences')
          ->columns(2)
          ->schema([
            Select::make('theme')
              ->options([
                'system' => 'System',
                'light' => 'Light',
                'dark' => 'Dark',
              ])
              ->required(),
            Select::make('locale')
              ->options([
                'en' => 'English',
                'id' => 'Bahasa Indonesia',
              ])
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

    $user->preference()->updateOrCreate(
      ['user_id' => $user->id],
      [
        'theme' => (string) $data['theme'],
        'locale' => (string) $data['locale'],
      ],
    );

    app()->setLocale((string) $data['locale']);

    $this->form->fill([
      'name' => $user->name,
      'theme' => $user->preferredTheme(),
      'locale' => $user->preferredLocale(),
    ]);

    Notification::make()
      ->title('Account & preferences saved')
      ->success()
      ->send();
  }
}
