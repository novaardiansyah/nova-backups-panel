<?php

namespace App\Filament\Resources\ActivityLogs\Schemas;

use App\Models\ActivityLog;
use Filament\Infolists\Components\KeyValueEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ActivityLogInfolist
{
  public static function configure(Schema $schema): Schema
  {
    return $schema
      ->components([
        Section::make(__('General information'))
          ->columnSpanFull()
          ->columns(2)
          ->schema([
            TextEntry::make('causer.name')
              ->label(__('Causer'))
              ->placeholder(__('System')),
            TextEntry::make('subject_type')
              ->label(__('Subject'))
              ->formatStateUsing(function (?string $state, ActivityLog $record): string {
                if (! $state) {
                  return '-';
                }

                return Str::of($state)->afterLast('\\')->headline() . ' # ' . $record->subject_id;
              }),
            TextEntry::make('description')
              ->label(__('Description'))
              ->columnSpanFull(),
          ]),
        Section::make(__('Status'))
          ->columnSpanFull()
          ->columns(2)
          ->schema([
            TextEntry::make('log_name')
              ->label(__('Group'))
              ->badge()
              ->color(fn (?string $state): string => ActivityLog::getLognameColor($state)),
            TextEntry::make('event')
              ->label(__('Event'))
              ->badge()
              ->color(fn (?string $state): string => ActivityLog::getEventColor($state)),
          ]),
        Section::make(__('Client information'))
          ->columnSpanFull()
          ->columns(1)
          ->visible(fn (ActivityLog $record): bool => (bool) $record->ip_address)
          ->schema([
            TextEntry::make('ip_address')
              ->label(__('IP Address')),
            TextEntry::make('user_agent')
              ->label(__('User Agent')),
          ]),
        Section::make(__('Properties'))
          ->columnSpanFull()
          ->visible(fn (ActivityLog $record): bool => (bool) ($record->properties || $record->prev_properties))
          ->schema([
            KeyValueEntry::make('properties_str')
              ->label(__('Properties'))
              ->hidden(fn (mixed $state): bool => ! $state),
            KeyValueEntry::make('prev_properties_str')
              ->label(__('Previous properties'))
              ->hidden(fn (mixed $state): bool => ! $state),
          ]),
        Section::make(__('Timestamps'))
          ->columnSpanFull()
          ->columns(2)
          ->schema([
            TextEntry::make('created_at')
              ->label(__('Created At'))
              ->dateTime()
              ->sinceTooltip(),
            TextEntry::make('updated_at')
              ->label(__('Updated At'))
              ->dateTime()
              ->sinceTooltip()
              ->placeholder('-'),
          ]),
      ]);
  }
}
