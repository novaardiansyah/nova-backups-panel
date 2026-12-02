<?php

namespace App\Filament\Resources\BackupFiles\Schemas;

use App\Models\BackupRun;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Number;

class BackupFileInfolist
{
  public static function configure(Schema $schema): Schema
  {
    return $schema
      ->components([
        Section::make(__('Backup Overview'))
          ->columns(2)
          ->schema([
            TextEntry::make('backupSchedule.name')
              ->label(__('Backup Schedule'))
              ->placeholder('-'),
            TextEntry::make('agent.name')
              ->label(__('Agent'))
              ->placeholder('-'),
            TextEntry::make('total_size')
              ->label(__('Size'))
              ->state(fn (BackupRun $record): string => Number::fileSize((int) $record->artifacts->sum('file_size'), precision: 2)),
            TextEntry::make('storage_targets')
              ->label(__('Destinations'))
              ->state(function (BackupRun $record): string {
                $names = $record->artifacts
                  ->flatMap(fn ($artifact) => $artifact->uploads->map(fn ($upload) => $upload->storageAccount?->name))
                  ->filter()
                  ->unique()
                  ->values()
                  ->all();

                return $names !== [] ? implode(', ', $names) : '-';
              }),
          ]),
        Section::make(__('Status'))
          ->columns(4)
          ->schema([
            TextEntry::make('trigger_type')
              ->label(__('Trigger'))
              ->badge(),
            TextEntry::make('status')
              ->label(__('Status'))
              ->badge()
              ->color(fn (string $state): string => match ($state) {
                'completed' => 'success',
                'failed' => 'danger',
                'running' => 'info',
                default => 'warning',
              }),
            TextEntry::make('artifact_status')
              ->label(__('Status Artifact'))
              ->state(fn (BackupRun $record): string => $record->artifacts->first()?->uploads->first()->status ?? $record->status)
              ->badge()
              ->color(fn (string $state): string => match ($state) {
                'completed' => 'success',
                'failed' => 'danger',
                default => 'warning',
              }),
            TextEntry::make('local_status')
              ->label(__('Local Status'))
              ->state(fn (BackupRun $record): string => $record->artifacts->first()->local_status ?? '-')
              ->badge()
              ->color(fn (string $state): string => match ($state) {
                'available' => 'success',
                'deleted' => 'gray',
                default => 'warning',
              }),
          ]),
        Section::make(__('File Details'))
          ->columns(1)
          ->schema([
            TextEntry::make('filename')
              ->label(__('Filename'))
              ->state(fn (BackupRun $record): string => $record->artifacts->first()->filename ?? '-')
              ->copyable(),
            TextEntry::make('remote_file_url')
              ->label(__('Google Drive URL'))
              ->state(fn (BackupRun $record): ?string => $record->artifacts->first()?->uploads->first()?->remote_file_url)
              ->url(fn (?string $state): ?string => $state)
              ->openUrlInNewTab()
              ->copyable()
              ->placeholder('-'),
            TextEntry::make('checksum_sha256')
              ->label(__('SHA-256'))
              ->state(fn (BackupRun $record): ?string => $record->artifacts->first()?->checksum_sha256)
              ->copyable()
              ->placeholder('-'),
            TextEntry::make('error_message')
              ->label(__('Error Message'))
              ->placeholder(__('None')),
          ]),
        Section::make(__('Uploads'))
          ->visible(fn (BackupRun $record): bool => $record->artifacts->flatMap->uploads->count() > 1)
          ->schema([
            RepeatableEntry::make('artifacts')
              ->hiddenLabel()
              ->schema([
                RepeatableEntry::make('uploads')
                  ->hiddenLabel()
                  ->columns(2)
                  ->schema([
                    TextEntry::make('storageAccount.name')
                      ->label(__('Storage Account')),
                    TextEntry::make('status')
                      ->label(__('Status'))
                      ->badge()
                      ->color(fn (string $state): string => $state === 'completed' ? 'success' : 'danger'),
                    TextEntry::make('remote_file_url')
                      ->label(__('Google Drive URL'))
                      ->url(fn (?string $state): ?string => $state)
                      ->openUrlInNewTab()
                      ->copyable()
                      ->placeholder('-')
                      ->columnSpanFull(),
                  ]),
              ]),
          ]),
        Section::make(__('Timestamps'))
          ->columns(3)
          ->schema([
            TextEntry::make('started_at')
              ->label(__('Started At'))
              ->dateTime()
              ->sinceTooltip()
              ->placeholder('-'),
            TextEntry::make('completed_at')
              ->label(__('Backup At'))
              ->dateTime()
              ->sinceTooltip()
              ->placeholder('-'),
            TextEntry::make('updated_at')
              ->label(__('Updated At'))
              ->dateTime()
              ->sinceTooltip()
              ->placeholder('-'),
          ]),
      ])
      ->columns(1);
  }
}
