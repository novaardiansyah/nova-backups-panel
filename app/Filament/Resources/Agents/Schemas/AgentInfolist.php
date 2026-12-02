<?php

namespace App\Filament\Resources\Agents\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AgentInfolist
{
  public static function configure(Schema $schema): Schema
  {
    return $schema
      ->components([
        Section::make(__('Agent Information'))
          ->columns(2)
          ->schema([
            TextEntry::make('uid')
              ->label('UID')
              ->copyable()
              ->badge()
              ->color('info'),
            TextEntry::make('name')
              ->label(__('Name')),
            TextEntry::make('hostname')
              ->label(__('Hostname'))
              ->placeholder('-'),
            TextEntry::make('agent_version')
              ->label(__('Version'))
              ->placeholder('-'),
            TextEntry::make('backup_schedules_count')
              ->state(fn ($record): int => $record->backupSchedules()->count())
              ->label(__('Schedules')),
          ]),
        Section::make(__('Status'))
          ->columns(2)
          ->schema([
            TextEntry::make('status')
              ->label(__('Status'))
              ->badge()
              ->color(fn (string $state): string => match ($state) {
                'online' => 'success',
                'offline' => 'gray',
                default => 'warning',
              }),
            TextEntry::make('last_seen_at')
              ->label(__('Last Seen'))
              ->dateTime()
              ->sinceTooltip()
              ->placeholder(__('Never')),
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
}
