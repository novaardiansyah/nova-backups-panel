<?php

namespace App\Filament\Resources\BackupSchedules\Schemas;

use App\Models\Agent;
use App\Models\DatabaseConnection;
use App\Models\StorageAccount;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Number;

class BackupScheduleForm
{
  public static function configure(Schema $schema): Schema
  {
    return $schema
      ->components([
        Tabs::make('BackupScheduleTabs')
          ->columnSpanFull()
          ->persistTabInQueryString()
          ->tabs([
            Tab::make(__('General'))
              ->icon(Heroicon::OutlinedCog6Tooth)
              ->schema([
                Section::make(__('Schedule Details'))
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
                    Select::make('source_type')
                      ->label(__('Backup Type'))
                      ->options([
                        'files' => __('Files'),
                        'database' => __('Database (MySQL / SQL Server)'),
                      ])
                      ->native(false)
                      ->live()
                      ->default('files')
                      ->required()
                      ->columnSpanFull(),
                    Textarea::make('description')
                      ->label(__('Description'))
                      ->columnSpanFull()
                      ->rows(2),
                    Toggle::make('is_active')
                      ->label(__('Active'))
                      ->default(true),
                    Toggle::make('keep_local_default')
                      ->label(__('Keep Local Archive'))
                      ->default(false),
                  ]),
              ]),
            Tab::make(__('Schedules'))
              ->icon(Heroicon::OutlinedCalendarDays)
              ->badge(fn (Get $get): int => is_array($get('schedules')) ? count($get('schedules')) : 0)
              ->schema([
                Repeater::make('schedules')
                  ->hiddenLabel()
                  ->minItems(1)
                  ->defaultItems(1)
                  ->columns(3)
                  ->schema([
                    Select::make('schedule_type')
                      ->label(__('Schedule Type'))
                      ->options([
                        'minutes' => __('Minutes'),
                        'hourly' => __('Hourly'),
                        'daily' => __('Daily'),
                        'weekly' => __('Weekly'),
                        'monthly' => __('Monthly'),
                      ])
                      ->native(false)
                      ->live()
                      ->default('daily')
                      ->required(),
                    TextInput::make('schedule_interval_minutes')
                      ->label(__('Every (Minutes)'))
                      ->numeric()
                      ->integer()
                      ->minValue(5)
                      ->maxValue(59)
                      ->default(5)
                      ->suffix(__('minutes'))
                      ->visible(fn (Get $get): bool => $get('schedule_type') === 'minutes')
                      ->required(fn (Get $get): bool => $get('schedule_type') === 'minutes'),
                    TextInput::make('schedule_interval_hours')
                      ->label(__('Every (Hours)'))
                      ->numeric()
                      ->integer()
                      ->minValue(1)
                      ->maxValue(23)
                      ->default(1)
                      ->suffix(__('hours'))
                      ->visible(fn (Get $get): bool => $get('schedule_type') === 'hourly')
                      ->required(fn (Get $get): bool => $get('schedule_type') === 'hourly'),
                    Select::make('schedule_day_of_week')
                      ->label(__('Day of Week'))
                      ->options([
                        '1' => __('Monday'),
                        '2' => __('Tuesday'),
                        '3' => __('Wednesday'),
                        '4' => __('Thursday'),
                        '5' => __('Friday'),
                        '6' => __('Saturday'),
                        '0' => __('Sunday'),
                      ])
                      ->native(false)
                      ->default('1')
                      ->visible(fn (Get $get): bool => $get('schedule_type') === 'weekly')
                      ->required(fn (Get $get): bool => $get('schedule_type') === 'weekly'),
                    Select::make('schedule_day_of_month')
                      ->label(__('Day of Month'))
                      ->options(collect(range(1, 31))->mapWithKeys(fn (int $day): array => [(string) $day => (string) Number::ordinal($day)])->all())
                      ->native(false)
                      ->default('1')
                      ->visible(fn (Get $get): bool => $get('schedule_type') === 'monthly')
                      ->required(fn (Get $get): bool => $get('schedule_type') === 'monthly'),
                    TimePicker::make('schedule_time')
                      ->label(__('Time'))
                      ->seconds(false)
                      ->format('H:i')
                      ->default('09:00')
                      ->visible(fn (Get $get): bool => in_array($get('schedule_type'), ['daily', 'weekly', 'monthly'], true))
                      ->required(fn (Get $get): bool => in_array($get('schedule_type'), ['daily', 'weekly', 'monthly'], true)),
                  ]),
              ]),
            Tab::make(__('Backup Sources'))
              ->icon(Heroicon::OutlinedFolderOpen)
              ->badge(fn (Get $get): int => $get('source_type') === 'database'
                ? (is_array($get('database_sources')) ? count($get('database_sources')) : 0)
                : (is_array($get('sources')) ? count($get('sources')) : 0))
              ->schema([
                Repeater::make('sources')
                  ->hiddenLabel()
                  ->minItems(fn (Get $get): int => $get('source_type') !== 'database' ? 1 : 0)
                  ->defaultItems(1)
                  ->visible(fn (Get $get): bool => $get('source_type') !== 'database')
                  ->schema([
                    TextInput::make('path')
                      ->label(__('Path'))
                      ->required()
                      ->maxLength(1000)
                      ->placeholder('/var/www/app'),
                    TagsInput::make('exclusions')
                      ->label(__('Exclude Items'))
                      ->placeholder('Add glob pattern (e.g. *.log, node_modules)'),
                  ]),
                Repeater::make('database_sources')
                  ->hiddenLabel()
                  ->minItems(fn (Get $get): int => $get('source_type') === 'database' ? 1 : 0)
                  ->defaultItems(1)
                  ->columns(2)
                  ->visible(fn (Get $get): bool => $get('source_type') === 'database')
                  ->schema([
                    Select::make('database_connection_id')
                      ->label(__('Database Connection'))
                      ->options(fn (): array => DatabaseConnection::query()
                        ->where('user_id', auth()->id())
                        ->orderBy('name')
                        ->pluck('name', 'id')
                        ->all())
                      ->required()
                      ->searchable(),
                    TextInput::make('database_name')
                      ->label(__('Database Name'))
                      ->placeholder(__('Leave blank to backup all user databases'))
                      ->maxLength(150),
                  ]),
              ]),
            Tab::make(__('Destinations'))
              ->icon(Heroicon::OutlinedCloudArrowUp)
              ->badge(fn (Get $get): int => is_array($get('destinations')) ? count($get('destinations')) : 0)
              ->schema([
                Repeater::make('destinations')
                  ->hiddenLabel()
                  ->defaultItems(0)
                  ->columns(3)
                  ->schema([
                    Select::make('storage_account_id')
                      ->label(__('Storage Account'))
                      ->options(fn (): array => StorageAccount::query()->where('user_id', auth()->id())->orderBy('name')->pluck('name', 'id')->all())
                      ->required()
                      ->searchable(),
                    TextInput::make('remote_folder_id')
                      ->label(__('Google Drive Path'))
                      ->placeholder('/Backups')
                      ->maxLength(255),
                    TextInput::make('filename')
                      ->label(__('Filename'))
                      ->placeholder('my-backup')
                      ->helperText(__('Format: {filename}-Ymd-His.rar'))
                      ->maxLength(150),
                  ]),
              ]),
          ]),
      ]);
  }
}
