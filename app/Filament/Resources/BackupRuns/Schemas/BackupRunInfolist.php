<?php

namespace App\Filament\Resources\BackupRuns\Schemas;

use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class BackupRunInfolist
{
  public static function configure(Schema $schema): Schema
  {
    return $schema
      ->components([
        Section::make('Run Overview')
          ->columns(3)
          ->schema([
            TextEntry::make('backupProfile.name')
              ->label('Backup Profile'),
            TextEntry::make('agent.name')
              ->label('Agent'),
            TextEntry::make('status')
              ->badge()
              ->color(fn (string $state): string => match ($state) {
                'completed' => 'success',
                'failed' => 'danger',
                'running' => 'info',
                default => 'warning',
              }),
            TextEntry::make('trigger_type')
              ->label('Trigger')
              ->badge(),
            TextEntry::make('started_at')
              ->dateTime()
              ->placeholder('-'),
            TextEntry::make('completed_at')
              ->dateTime()
              ->placeholder('-'),
            TextEntry::make('error_message')
              ->columnSpanFull()
              ->placeholder('None'),
          ]),
        Section::make('Artifacts & Uploads')
          ->schema([
            RepeatableEntry::make('artifacts')
              ->columns(4)
              ->schema([
                TextEntry::make('filename'),
                TextEntry::make('file_size')
                  ->label('Size (bytes)'),
                TextEntry::make('checksum_sha256')
                  ->label('SHA-256')
                  ->copyable(),
                TextEntry::make('local_status')
                  ->badge(),
              ]),
          ]),
      ]);
  }
}
