<?php

namespace App\Filament\Resources\BackupProfiles\Schemas;

use App\Models\Agent;
use App\Models\StorageAccount;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class BackupProfileForm
{
  public static function configure(Schema $schema): Schema
  {
    return $schema
      ->components([
        Section::make(__('Profile Details'))
          ->columns(2)
          ->schema([
            TextInput::make('name')
              ->label(__('Name'))
              ->required()
              ->maxLength(150),
            Select::make('agent_id')
              ->label(__('Agent'))
              ->options(fn (): array => Agent::query()->where('user_id', auth()->id())->orderBy('name')->pluck('name', 'id')->all())
              ->required()
              ->searchable(),
            Textarea::make('description')
              ->label(__('Description'))
              ->columnSpanFull()
              ->rows(2),
            Toggle::make('is_active')
              ->label(__('Active'))
              ->default(true),
          ]),
        Section::make(__('Encryption & Archive'))
          ->columns(2)
          ->schema([
            Toggle::make('encrypt_archive')
              ->label(__('Encrypt RAR Archive'))
              ->default(true)
              ->live(),
            Toggle::make('encrypt_file_names')
              ->label(__('Encrypt File Names'))
              ->default(true),
            TextInput::make('rar_password')
              ->label(__('RAR Encryption Password'))
              ->password()
              ->revealable()
              ->minLength(4)
              ->required(fn (string $operation, Get $get): bool => $operation === 'create' && (bool) $get('encrypt_archive'))
              ->helperText(__('Leave blank when editing to keep existing password.')),
            Select::make('compression_level')
              ->label(__('Compression Level'))
              ->options([
                0 => '0 - Store (no compression)',
                1 => '1 - Fastest',
                2 => '2 - Fast',
                3 => '3 - Normal',
                4 => '4 - Good',
                5 => '5 - Best',
              ])
              ->default(5)
              ->required(),
            Toggle::make('keep_local_default')
              ->label(__('Keep local archive copy after upload'))
              ->default(false),
          ]),
        Section::make(__('Backup Sources'))
          ->schema([
            Repeater::make('sources')
              ->minItems(1)
              ->defaultItems(1)
              ->columns(2)
              ->schema([
                TextInput::make('name')
                  ->label(__('Name'))
                  ->required()
                  ->maxLength(150),
                TextInput::make('path')
                  ->label(__('Path'))
                  ->required()
                  ->maxLength(1000)
                  ->placeholder('/var/www/app'),
                TagsInput::make('exclusions')
                  ->label(__('Glob Exclusions'))
                  ->placeholder('Add glob pattern (e.g. *.log, node_modules)')
                  ->columnSpanFull(),
              ]),
          ]),
        Section::make(__('Destinations'))
          ->schema([
            Repeater::make('destinations')
              ->defaultItems(0)
              ->columns(3)
              ->schema([
                Select::make('storage_account_id')
                  ->label(__('Storage Account'))
                  ->options(fn (): array => StorageAccount::query()->where('user_id', auth()->id())->orderBy('name')->pluck('name', 'id')->all())
                  ->required()
                  ->searchable(),
                TextInput::make('remote_folder_id')
                  ->label(__('Google Drive Folder ID'))
                  ->required()
                  ->maxLength(255),
                Toggle::make('is_required')
                  ->label(__('Required'))
                  ->default(true),
              ]),
          ]),
        Section::make(__('Schedule'))
          ->columns(2)
          ->schema([
            Toggle::make('schedule_enabled')
              ->label(__('Enable Automatic Schedule'))
              ->default(false)
              ->columnSpanFull(),
            Select::make('schedule_type')
              ->label(__('Schedule Type'))
              ->options([
                'hourly' => __('Hourly'),
                'daily' => __('Daily'),
                'weekly' => __('Weekly'),
                'custom' => __('Custom Cron'),
              ])
              ->native(false)
              ->live()
              ->afterStateUpdated(function (?string $state, Set $set): void {
                $preset = match ($state) {
                  'hourly' => '0 * * * *',
                  'daily' => '0 2 * * *',
                  'weekly' => '0 2 * * 0',
                  default => null,
                };
                if ($preset !== null) {
                  $set('cron_expression', $preset);
                }
              })
              ->default('daily'),
            TextInput::make('cron_expression')
              ->label(__('Cron Expression'))
              ->default('0 2 * * *')
              ->disabled(fn (Get $get): bool => $get('schedule_type') !== 'custom')
              ->dehydrated()
              ->maxLength(100),
            TextInput::make('timezone')
              ->label(__('Timezone'))
              ->default('Asia/Jakarta')
              ->maxLength(100),
          ]),
      ]);
  }
}
