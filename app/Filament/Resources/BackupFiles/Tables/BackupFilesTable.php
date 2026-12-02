<?php

namespace App\Filament\Resources\BackupFiles\Tables;

use App\Models\BackupRun;
use Filament\Actions\ActionGroup;
use Filament\Actions\ViewAction;
use Filament\Support\Enums\Width;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Number;

class BackupFilesTable
{
  public static function configure(Table $table): Table
  {
    return $table
      ->columns([
        TextColumn::make('row_index')
          ->label('#')
          ->rowIndex(),
        TextColumn::make('file_name')
          ->label(__('File Name'))
          ->state(fn (BackupRun $record): string => $record->artifacts->first()->filename ?? '-')
          ->searchable(query: fn (Builder $query, string $search): Builder => $query->whereHas('artifacts', fn (Builder $q): Builder => $q->where('filename', 'like', "%{$search}%")))
          ->toggleable(),
        TextColumn::make('file_size')
          ->label(__('Size'))
          ->state(fn (BackupRun $record): string => Number::fileSize((int) $record->artifacts->sum('file_size'), precision: 2))
          ->toggleable(),
        TextColumn::make('backupSchedule.name')
          ->label(__('Backup Schedule'))
          ->searchable()
          ->toggleable(),
        TextColumn::make('completed_at')
          ->label(__('Backup At'))
          ->dateTime()
          ->sinceTooltip()
          ->sortable()
          ->placeholder('-')
          ->toggleable(),
        TextColumn::make('updated_at')
          ->label(__('Updated At'))
          ->dateTime()
          ->sinceTooltip()
          ->sortable()
          ->placeholder('-')
          ->toggleable(isToggledHiddenByDefault: true),
      ])
      ->defaultSort('completed_at', 'desc')
      ->recordActions([
        ActionGroup::make([
          ViewAction::make()
            ->slideOver()
            ->modalWidth(Width::FourExtraLarge),
        ]),
      ]);
  }
}
