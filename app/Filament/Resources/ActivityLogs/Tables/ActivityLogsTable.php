<?php

namespace App\Filament\Resources\ActivityLogs\Tables;

use App\Models\ActivityLog;
use Filament\Actions\ActionGroup;
use Filament\Actions\ViewAction;
use Filament\Support\Enums\Width;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class ActivityLogsTable
{
  public static function configure(Table $table): Table
  {
    return $table
      ->columns([
        TextColumn::make('#')
          ->label('#')
          ->rowIndex(),
        TextColumn::make('log_name')
          ->label('Group')
          ->badge()
          ->color(fn (?string $state): string => ActivityLog::getLognameColor($state))
          ->toggleable(),
        TextColumn::make('event')
          ->badge()
          ->color(fn (?string $state): string => ActivityLog::getEventColor($state))
          ->toggleable(),
        TextColumn::make('description')
          ->wrap()
          ->limit(80)
          ->searchable()
          ->toggleable(),
        TextColumn::make('subject_id')
          ->label('Subject')
          ->formatStateUsing(function (mixed $state, ActivityLog $record): string {
            if (! $state) {
              return '-';
            }

            return Str::of((string) $record->subject_type)->afterLast('\\')->headline() . ' # ' . $state;
          })
          ->toggleable(),
        TextColumn::make('causer.name')
          ->label('Causer')
          ->placeholder('System')
          ->toggleable(isToggledHiddenByDefault: true),
        TextColumn::make('created_at')
          ->dateTime()
          ->sinceTooltip()
          ->sortable()
          ->toggleable(),
      ])
      ->defaultSort('id', 'desc')
      ->recordUrl(null)
      ->recordActions([
        ActionGroup::make([
          ViewAction::make()
            ->modalHeading('View detail activity log')
            ->slideOver()
            ->modalWidth(Width::FiveExtraLarge),
        ]),
      ]);
  }
}
