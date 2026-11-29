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
        Section::make('General information')
          ->columns(3)
          ->schema([
            TextEntry::make('causer.name')
              ->label('Causer')
              ->placeholder('System'),
            TextEntry::make('subject_type')
              ->label('Subject')
              ->formatStateUsing(function (?string $state, ActivityLog $record): string {
                if (! $state) {
                  return '-';
                }

                return Str::of($state)->afterLast('\\')->headline() . ' # ' . $record->subject_id;
              }),
            TextEntry::make('created_at')
              ->dateTime()
              ->sinceTooltip(),
            TextEntry::make('log_name')
              ->label('Group')
              ->badge()
              ->color(fn (?string $state): string => ActivityLog::getLognameColor($state)),
            TextEntry::make('event')
              ->label('Event')
              ->badge()
              ->color(fn (?string $state): string => ActivityLog::getEventColor($state)),
            TextEntry::make('description')
              ->columnSpanFull(),
          ]),
        Section::make('Client information')
          ->columns(2)
          ->visible(fn (ActivityLog $record): bool => (bool) $record->ip_address)
          ->schema([
            TextEntry::make('ip_address')
              ->label('IP Address'),
            TextEntry::make('user_agent')
              ->label('User Agent'),
          ]),
        Section::make('Properties')
          ->visible(fn (ActivityLog $record): bool => (bool) ($record->properties || $record->prev_properties))
          ->schema([
            KeyValueEntry::make('properties_str')
              ->label('Properties')
              ->hidden(fn (mixed $state): bool => ! $state),
            KeyValueEntry::make('prev_properties_str')
              ->label('Previous properties')
              ->hidden(fn (mixed $state): bool => ! $state),
          ]),
      ]);
  }
}
