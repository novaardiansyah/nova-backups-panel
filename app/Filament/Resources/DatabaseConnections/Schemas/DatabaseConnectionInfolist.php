<?php

namespace App\Filament\Resources\DatabaseConnections\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DatabaseConnectionInfolist
{
  public static function configure(Schema $schema): Schema
  {
    return $schema
      ->components([
        Section::make(__('Connection Information'))
          ->columns(2)
          ->schema([
            TextEntry::make('uid')
              ->label('UID')
              ->copyable()
              ->badge()
              ->color('info'),
            TextEntry::make('name')
              ->label(__('Name')),
            TextEntry::make('host')
              ->label(__('Host / Container Service')),
            TextEntry::make('port')
              ->label(__('Port')),
            TextEntry::make('container_name')
              ->label(__('Docker Container Name'))
              ->placeholder('-'),
            TextEntry::make('username')
              ->label(__('Username')),
            TextEntry::make('mssql_backup_path')
              ->label(__('SQL Server Backup Path'))
              ->placeholder('-')
              ->columnSpanFull(),
          ]),
        Section::make(__('Status'))
          ->columns(1)
          ->schema([
            TextEntry::make('driver')
              ->label(__('Driver'))
              ->badge()
              ->color(fn (string $state): string => $state === 'sqlserver' ? 'warning' : 'info'),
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
