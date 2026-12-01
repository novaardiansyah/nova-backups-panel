<?php

namespace App\Filament\Resources\Agents\Tables;

use App\Models\Agent;
use App\Models\AgentCredential;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Gate;

class AgentsTable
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
        TextColumn::make('hostname')
          ->label(__('Hostname'))
          ->searchable()
          ->toggleable(),
        TextColumn::make('status')
          ->label(__('Status'))
          ->badge()
          ->color(fn (string $state): string => match ($state) {
            'online' => 'success',
            'offline' => 'gray',
            default => 'warning',
          })
          ->toggleable(),
        TextColumn::make('agent_version')
          ->label(__('Version'))
          ->placeholder('-')
          ->toggleable(),
        TextColumn::make('backup_schedules_count')
          ->counts('backupSchedules')
          ->label(__('Schedules'))
          ->toggleable(),
        TextColumn::make('last_seen_at')
          ->label(__('Last Seen'))
          ->dateTime()
          ->sinceTooltip()
          ->placeholder(__('Never'))
          ->toggleable(),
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
            ->modalWidth(Width::Medium)
            ->mutateDataUsing(function (array $data): array {
              $data['name'] = trim((string) ($data['name'] ?? ''));

              return $data;
            }),
          Action::make('rotateToken')
            ->label(__('Rotate API Key'))
            ->icon(Heroicon::OutlinedKey)
            ->color('warning')
            ->requiresConfirmation()
            ->modalDescription(__('This revokes all active API Keys for this agent and generates a new one.'))
            ->action(function (Agent $record): void {
              Gate::authorize('update', $record);

              $apiKey = AgentCredential::issueForAgent($record, (int) $record->user_id);

              Notification::make()
                ->title(__('New API Key for :name', ['name' => $record->name]))
                ->body(__('Set this in your agent .env file (shown only once):') . "\nAPI_KEY={$apiKey}")
                ->success()
                ->persistent()
                ->send();
            }),
          DeleteAction::make()
            ->before(function (DeleteAction $action, Agent $record): void {
              if ($record->backupSchedules()->exists() || $record->backupRuns()->exists()) {
                Notification::make()
                  ->title(__('Cannot delete agent'))
                  ->body(__('This agent is linked to backup schedules or runs.'))
                  ->danger()
                  ->send();

                $action->halt();
              }
            })
            ->after(function (Agent $record): void {
            }),
          RestoreAction::make(),
          ForceDeleteAction::make()
            ->before(function (ForceDeleteAction $action, Agent $record): void {
              if ($record->backupSchedules()->withTrashed()->exists() || $record->backupRuns()->withTrashed()->exists()) {
                Notification::make()
                  ->title(__('Cannot delete agent'))
                  ->body(__('This agent is linked to backup schedules or runs.'))
                  ->danger()
                  ->send();

                $action->halt();
              }
            }),
        ]),
      ]);
  }
}
