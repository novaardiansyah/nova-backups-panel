<?php

namespace App\Filament\Resources\Agents\Tables;

use App\Models\Agent;
use App\Models\AgentCredential;
use App\Models\AuditLog;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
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
          ->label(__('Profiles')),
        TextColumn::make('last_seen_at')
          ->label(__('Last Seen'))
          ->dateTime()
          ->since()
          ->placeholder(__('Never')),
      ])
      ->defaultSort('id', 'desc')
      ->recordActions([
        ActionGroup::make([
          EditAction::make(),
          Action::make('rotateToken')
            ->label(__('Rotate Token'))
            ->icon(Heroicon::OutlinedKey)
            ->color('warning')
            ->requiresConfirmation()
            ->modalDescription(__('This revokes all active API tokens for this agent and generates a new one.'))
            ->action(function (Agent $record): void {
              Gate::authorize('update', $record);

              AgentCredential::where('agent_id', $record->id)
                ->whereNull('revoked_at')
                ->update(['revoked_at' => now()]);

              $plainToken = 'nba_' . bin2hex(random_bytes(32));

              AgentCredential::create([
                'agent_id' => $record->id,
                'token_hash' => hash('sha256', $plainToken),
                'expires_at' => now()->addYear(),
              ]);

              AuditLog::create([
                'user_id' => auth()->id(),
                'action' => 'agent.token_rotated',
                'subject_type' => 'Agent',
                'subject_id' => $record->id,
                'ip_address' => request()->ip(),
              ]);

              Notification::make()
                ->title("New API token for {$record->name}")
                ->body("Copy this token now — it will not be shown again:\n{$plainToken}")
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
              AuditLog::create([
                'user_id' => auth()->id(),
                'action' => 'agent.deleted',
                'subject_type' => 'Agent',
                'subject_id' => $record->id,
                'ip_address' => request()->ip(),
                'metadata' => ['name' => $record->name],
              ]);
            }),
        ]),
      ]);
  }
}
