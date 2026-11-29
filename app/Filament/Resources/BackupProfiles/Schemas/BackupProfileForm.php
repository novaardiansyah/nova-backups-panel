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
use Filament\Schemas\Schema;

class BackupProfileForm
{
  public static function configure(Schema $schema): Schema
  {
    return $schema
      ->components([
        Section::make('Profile Details')
          ->columns(2)
          ->schema([
            TextInput::make('name')
              ->required()
              ->maxLength(150),
            Select::make('agent_id')
              ->label('Agent')
              ->options(fn (): array => Agent::query()->orderBy('name')->pluck('name', 'id')->all())
              ->required()
              ->searchable(),
            Textarea::make('description')
              ->columnSpanFull()
              ->rows(2),
            Toggle::make('is_active')
              ->label('Active')
              ->default(true),
          ]),
        Section::make('Encryption & Archive')
          ->columns(2)
          ->schema([
            Toggle::make('encrypt_archive')
              ->label('Encrypt RAR Archive')
              ->default(true)
              ->live(),
            Toggle::make('encrypt_file_names')
              ->label('Encrypt File Names')
              ->default(true),
            TextInput::make('rar_password')
              ->label('RAR Encryption Password')
              ->password()
              ->revealable()
              ->minLength(4)
              ->required(fn (string $operation, Get $get): bool => $operation === 'create' && (bool) $get('encrypt_archive'))
              ->helperText('Leave blank when editing to keep existing password.'),
            Select::make('compression_level')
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
              ->label('Keep local archive copy after upload')
              ->default(false),
          ]),
        Section::make('Backup Sources')
          ->schema([
            Repeater::make('sources')
              ->minItems(1)
              ->defaultItems(1)
              ->columns(2)
              ->schema([
                TextInput::make('name')
                  ->required()
                  ->maxLength(150),
                TextInput::make('path')
                  ->required()
                  ->maxLength(1000)
                  ->placeholder('/var/www/app'),
                TagsInput::make('exclusions')
                  ->label('Glob Exclusions')
                  ->placeholder('Add glob pattern (e.g. *.log, node_modules)')
                  ->columnSpanFull(),
              ]),
          ]),
        Section::make('Destinations')
          ->schema([
            Repeater::make('destinations')
              ->defaultItems(0)
              ->columns(3)
              ->schema([
                Select::make('storage_account_id')
                  ->label('Storage Account')
                  ->options(fn (): array => StorageAccount::query()->orderBy('name')->pluck('name', 'id')->all())
                  ->required()
                  ->searchable(),
                TextInput::make('remote_folder_id')
                  ->label('Google Drive Folder ID')
                  ->required()
                  ->maxLength(255),
                Toggle::make('is_required')
                  ->label('Required')
                  ->default(true),
              ]),
          ]),
        Section::make('Schedule')
          ->columns(2)
          ->schema([
            Toggle::make('schedule_enabled')
              ->label('Enable Automatic Schedule')
              ->default(false)
              ->columnSpanFull(),
            Select::make('schedule_type')
              ->options([
                'hourly' => 'Hourly',
                'daily' => 'Daily',
                'weekly' => 'Weekly',
                'custom' => 'Custom Cron',
              ])
              ->default('daily'),
            TextInput::make('cron_expression')
              ->label('Cron Expression')
              ->default('0 2 * * *')
              ->maxLength(100),
            TextInput::make('timezone')
              ->default('Asia/Jakarta')
              ->maxLength(100),
          ]),
      ]);
  }
}
