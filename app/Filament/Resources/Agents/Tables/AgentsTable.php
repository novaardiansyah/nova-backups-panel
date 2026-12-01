<?php

namespace App\Filament\Resources\Agents\Tables;

use App\Models\Agent;
use App\Models\AgentCredential;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Gate;

class AgentsTable
{
  public static function configure(Table $table): Table
  {
    return $table
      ->columns([
        TextColumn::make('name')
          ->label(__('Name'))
          ->searchable()
          ->sortable(),
        TextColumn::make('hostname')
          ->label(__('Hostname'))
          ->searchable(),
        TextColumn::make('status')
          ->label(__('Status'))
          ->badge()
          ->color(fn (string $state): string => match ($state) {
            'online' => 'success',
            'offline' => 'gray',
            default => 'warning',
          }),
        TextColumn::make('agent_version')
          ->label(__('Version'))
          ->placeholder('-'),
        TextColumn::make('backup_profiles_count')
          ->counts('backupProfiles')
          ->label(__('Schedules')),
        TextColumn::make('last_seen_at')
          ->label(__('Last Seen'))
          ->dateTime()
          ->since()
          ->placeholder(__('Never')),
      ])
      ->defaultSort('id', 'desc')
      ->recordActions([
        ActionGroup::make([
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
              if ($record->backupProfiles()->exists() || $record->backupRuns()->exists()) {
                Notification::make()
                  ->title(__('Cannot delete agent'))
                  ->body(__('This agent is linked to backup profiles or runs.'))
                  ->danger()
                  ->send();

                $action->halt();
              }
            })
            ->after(function (Agent $record): void {
            }),
        ]),
      ]);
  }
}
