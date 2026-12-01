<?php

namespace App\Filament\Resources\DatabaseConnections\Tables;

use App\Models\DatabaseConnection;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Support\Enums\Width;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class DatabaseConnectionsTable
{
  public static function configure(Table $table): Table
  {
    return $table
      ->columns([
        TextColumn::make('row_index')
          ->label('#')
          ->rowIndex(),
        TextColumn::make('name')
          ->label(__('Name'))
          ->searchable()
          ->sortable()
          ->toggleable(),
        TextColumn::make('driver')
          ->label(__('Driver'))
          ->badge()
          ->color(fn (string $state): string => $state === 'sqlserver' ? 'warning' : 'info')
          ->toggleable(),
        TextColumn::make('host')
          ->label(__('Host / Container Service'))
          ->searchable()
          ->toggleable(),
        TextColumn::make('port')
          ->label(__('Port'))
          ->toggleable(),
        TextColumn::make('username')
          ->label(__('Username'))
          ->toggleable(),
        TextColumn::make('created_at')
          ->label(__('Created At'))
          ->dateTime()
          ->sinceTooltip()
          ->sortable()
          ->toggleable(isToggledHiddenByDefault: true),
        TextColumn::make('updated_at')
          ->label(__('Updated At'))
          ->dateTime()
          ->sinceTooltip()
          ->sortable()
          ->placeholder('-')
          ->toggleable(),
        TextColumn::make('deleted_at')
          ->label(__('Deleted At'))
          ->dateTime()
          ->sinceTooltip()
          ->sortable()
          ->toggleable(isToggledHiddenByDefault: true),
      ])
      ->filters([
        TrashedFilter::make()
          ->native(false),
      ])
      ->defaultSort('id', 'desc')
      ->recordActions([
        ActionGroup::make([
          ViewAction::make()
            ->slideOver()
            ->modalWidth(Width::ThreeExtraLarge),
          EditAction::make()
            ->modalWidth(Width::TwoExtraLarge)
            ->mutateDataUsing(function (array $data): array {
              $data['name'] = trim((string) ($data['name'] ?? ''));
              $data['host'] = trim((string) ($data['host'] ?? ''));
              $data['container_name'] = trim((string) ($data['container_name'] ?? '')) ?: null;
              $data['username'] = trim((string) ($data['username'] ?? ''));
              $data['mssql_backup_path'] = ($data['driver'] ?? '') === 'sqlserver'
                ? (trim((string) ($data['mssql_backup_path'] ?? '')) ?: '/var/opt/mssql/backup')
                : null;

              return $data;
            }),
          DeleteAction::make()
            ->before(function (DeleteAction $action, DatabaseConnection $record): void {
              if ($record->backupDatabaseSources()->exists()) {
                Notification::make()
                  ->title(__('Cannot delete database connection'))
                  ->body(__('This connection is used by backup schedules.'))
                  ->danger()
                  ->send();

                $action->halt();
              }
            }),
          RestoreAction::make(),
          ForceDeleteAction::make()
            ->before(function (ForceDeleteAction $action, DatabaseConnection $record): void {
              if ($record->backupDatabaseSources()->exists()) {
                Notification::make()
                  ->title(__('Cannot delete database connection'))
                  ->body(__('This connection is used by backup schedules.'))
                  ->danger()
                  ->send();

                $action->halt();
              }
            }),
        ]),
      ]);
  }
}
