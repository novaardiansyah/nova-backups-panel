<?php

namespace App\Filament\Resources\StorageAccounts\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class StorageAccountInfolist
{
  public static function configure(Schema $schema): Schema
  {
    return $schema
      ->components([
        Section::make(__('Storage Account Information'))
          ->columns(2)
          ->schema([
            TextEntry::make('uid')
              ->label('UID')
              ->copyable()
              ->badge()
              ->color('info'),
            TextEntry::make('name')
              ->label(__('Name')),
            TextEntry::make('account_email')
              ->label(__('Email'))
              ->columnSpanFull(),
          ]),
        Section::make(__('Status'))
          ->columns(1)
          ->schema([
            TextEntry::make('status')
              ->label(__('Status'))
              ->badge()
              ->color(fn (string $state): string => $state === 'connected' ? 'success' : 'warning'),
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
