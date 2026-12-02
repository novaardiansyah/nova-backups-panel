<?php

namespace App\Filament\Resources\BackupRuns\Schemas;

use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Number;

class BackupRunInfolist
{
  public static function configure(Schema $schema): Schema
  {
    return $schema
      ->components([
        Section::make(__('Run Overview'))
          ->columns(3)
          ->schema([
            TextEntry::make('backupSchedule.name')
              ->label(__('Backup Schedule')),
            TextEntry::make('agent.name')
              ->label(__('Agent')),
            TextEntry::make('status')
              ->label(__('Status'))
              ->badge()
              ->color(fn (string $state): string => match ($state) {
                'completed' => 'success',
                'failed' => 'danger',
                'running' => 'info',
                default => 'warning',
              }),
            TextEntry::make('trigger_type')
              ->label(__('Trigger'))
              ->badge(),
            TextEntry::make('started_at')
              ->label(__('Started At'))
              ->dateTime()
              ->sinceTooltip()
              ->placeholder('-'),
            TextEntry::make('completed_at')
              ->label(__('Completed At'))
              ->dateTime()
              ->sinceTooltip()
              ->placeholder('-'),
            TextEntry::make('error_message')
              ->label(__('Error Message'))
              ->columnSpanFull()
              ->placeholder(__('None')),
          ]),
        Section::make(__('Artifacts & Uploads'))
          ->schema([
            RepeatableEntry::make('artifacts')
              ->columns(3)
              ->schema([
                TextEntry::make('filename')
                  ->label(__('Filename')),
                TextEntry::make('file_size')
                  ->label(__('Size'))
                  ->formatStateUsing(fn (mixed $state): string => Number::fileSize(is_numeric($state) ? (int) $state : 0, precision: 2)),
				TextEntry::make('local_status')
                  ->label(__('Local Status'))
                  ->badge(),
                TextEntry::make('checksum_sha256')
                  ->label(__('SHA-256'))
                  ->copyable()
				  ->columnSpanFull(),
                RepeatableEntry::make('uploads')
                  ->label(__('Uploads'))
                  ->columnSpanFull()
                  ->columns(3)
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
                      ->placeholder('-'),
                  ]),
              ]),
          ]),
      ])
	  ->columns(1);
  }
}
