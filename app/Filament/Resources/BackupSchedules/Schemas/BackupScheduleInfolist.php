<?php

namespace App\Filament\Resources\BackupSchedules\Schemas;

use App\Models\BackupSchedule;
use App\Models\BackupScheduleRule;
use App\Models\BackupUpload;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Number;

class BackupScheduleInfolist
{
  public static function configure(Schema $schema): Schema
  {
    return $schema
      ->components([
        Section::make(__('Schedule Details'))
          ->columns(2)
          ->schema([
            TextEntry::make('uid')
              ->label('UID')
              ->copyable()
              ->badge()
              ->color('info'),
            TextEntry::make('name')
              ->label(__('Name')),
            TextEntry::make('agent.name')
              ->label(__('Agent'))
              ->placeholder('-'),
            TextEntry::make('total_backups')
              ->label(__('Total Backups'))
              ->state(function (BackupSchedule $record): string {
                $stats = BackupUpload::query()
                  ->join('backup_artifacts', 'backup_artifacts.id', '=', 'backup_uploads.backup_artifact_id')
                  ->join('backup_runs', 'backup_runs.id', '=', 'backup_artifacts.backup_run_id')
                  ->where('backup_runs.backup_schedule_id', $record->id)
                  ->where('backup_uploads.status', 'completed')
                  ->selectRaw('count(*) as total_count, coalesce(sum(backup_uploads.uploaded_size), 0) as total_size')
                  ->first();

                $count = (int) ($stats?->getAttribute('total_count') ?? 0);
                $size = (int) ($stats?->getAttribute('total_size') ?? 0);

                return "{$count} (" . Number::fileSize($size, precision: 2) . ')';
              }),
            TextEntry::make('description')
              ->label(__('Description'))
              ->placeholder('-')
              ->columnSpanFull(),
          ]),
        Section::make(__('Status'))
          ->columns(2)
          ->schema([
            TextEntry::make('source_type')
              ->label(__('Backup Type'))
              ->badge()
              ->formatStateUsing(fn (string $state): string => $state === 'database' ? __('Database') : __('Files')),
            IconEntry::make('is_active')
              ->label(__('Active'))
              ->boolean(),
          ]),
        Section::make(__('Schedules'))
          ->schema([
            RepeatableEntry::make('rules')
              ->hiddenLabel()
              ->columns(3)
              ->schema([
                TextEntry::make('schedule_type')
                  ->label(__('Schedule Type'))
                  ->badge()
                  ->formatStateUsing(fn (string $state): string => ucfirst($state)),
                TextEntry::make('cron_expression')
                  ->label(__('Schedule'))
                  ->formatStateUsing(fn (string $state, BackupScheduleRule $record): string => self::formatRule($record)),
                TextEntry::make('next_run_at')
                  ->label(__('Next Run'))
                  ->dateTime()
                  ->sinceTooltip()
                  ->placeholder('-'),
              ]),
          ]),
        Section::make(__('Backup Sources'))
          ->visible(fn (BackupSchedule $record): bool => $record->source_type !== 'database')
          ->schema([
            RepeatableEntry::make('sources')
              ->hiddenLabel()
              ->columns(2)
              ->schema([
                TextEntry::make('path')
                  ->label(__('Path')),
                TextEntry::make('exclusions.pattern')
                  ->label(__('Exclude Items'))
                  ->badge()
                  ->placeholder('-'),
              ]),
          ]),
        Section::make(__('Database Sources'))
          ->visible(fn (BackupSchedule $record): bool => $record->source_type === 'database')
          ->schema([
            RepeatableEntry::make('databaseSources')
              ->hiddenLabel()
              ->columns(2)
              ->schema([
                TextEntry::make('databaseConnection.name')
                  ->label(__('Database Connection')),
                TextEntry::make('database_name')
                  ->label(__('Database Name'))
                  ->placeholder(__('All user databases')),
              ]),
          ]),
        Section::make(__('Destinations'))
          ->schema([
            RepeatableEntry::make('destinations')
              ->hiddenLabel()
              ->columns(3)
              ->schema([
                TextEntry::make('storageAccount.name')
                  ->label(__('Storage Account')),
                TextEntry::make('remote_folder_id')
                  ->label(__('Google Drive Path'))
                  ->placeholder('/'),
                TextEntry::make('filename')
                  ->label(__('Filename'))
                  ->placeholder('-'),
              ]),
          ]),
        Section::make(__('Timestamps'))
          ->columns(3)
          ->schema([
            TextEntry::make('created_at')
              ->label(__('Created At'))
              ->dateTime()
              ->sinceTooltip()
              ->placeholder('-'),
            TextEntry::make('updated_at')
              ->label(__('Updated At'))
              ->dateTime()
              ->sinceTooltip()
              ->placeholder('-'),
            TextEntry::make('deleted_at')
              ->label(__('Deleted At'))
              ->dateTime()
              ->sinceTooltip()
              ->placeholder(__('Active')),
          ]),
      ])
      ->columns(1);
  }

  private static function formatRule(BackupScheduleRule $rule): string
  {
    $parts = preg_split('/\s+/', trim((string) $rule->cron_expression)) ?: [];
    $minPart = $parts[0] ?? '0';
    $hourPart = $parts[1] ?? '9';
    $domPart = $parts[2] ?? '1';
    $dowPart = $parts[4] ?? '1';

    $time = sprintf(
      '%02d:%02d',
      is_numeric($hourPart) ? max(0, min(23, (int) $hourPart)) : 9,
      is_numeric($minPart) ? max(0, min(59, (int) $minPart)) : 0,
    );

    if ($rule->schedule_type === 'minutes') {
      $mins = preg_match('/^\*\/(\d+)$/', $minPart, $m) === 1 ? (int) $m[1] : 5;

      return __('Every :count minutes', ['count' => $mins]);
    }

    if ($rule->schedule_type === 'hourly') {
      $hours = preg_match('/^\*\/(\d+)$/', $hourPart, $m) === 1 ? (int) $m[1] : 1;

      return $hours === 1 ? __('Every hour') : __('Every :count hours', ['count' => $hours]);
    }

    if ($rule->schedule_type === 'weekly') {
      $days = [
        0 => __('Sunday'),
        1 => __('Monday'),
        2 => __('Tuesday'),
        3 => __('Wednesday'),
        4 => __('Thursday'),
        5 => __('Friday'),
        6 => __('Saturday'),
      ];
      $day = $days[is_numeric($dowPart) ? ((int) $dowPart % 7) : 1] ?? __('Monday');

      return "{$day} {$time}";
    }

    if ($rule->schedule_type === 'monthly') {
      $dom = is_numeric($domPart) ? max(1, min(31, (int) $domPart)) : 1;

      return Number::ordinal($dom) . " {$time}";
    }

    return $time;
  }
}
