<?php

namespace App\Filament\Resources\BackupRuns\Tables;

use App\Models\AgentTask;
use App\Models\AuditLog;
use App\Models\BackupRun;
use App\Models\BackupRunAttempt;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class BackupRunsTable
{
  public static function configure(Table $table): Table
  {
    return $table
      ->columns([
        TextColumn::make('backupProfile.name')
          ->label(__('Backup Profile'))
          ->searchable()
          ->sortable(),
        TextColumn::make('agent.name')
          ->label(__('Agent'))
          ->searchable(),
        TextColumn::make('trigger_type')
          ->label(__('Trigger'))
          ->badge(),
        TextColumn::make('status')
          ->label(__('Status'))
          ->badge()
          ->color(fn (string $state): string => match ($state) {
            'completed' => 'success',
            'failed' => 'danger',
            'running' => 'info',
            default => 'warning',
          }),
        TextColumn::make('started_at')
          ->label(__('Started At'))
          ->dateTime()
          ->since()
          ->placeholder('-'),
        TextColumn::make('completed_at')
          ->label(__('Completed At'))
          ->dateTime()
          ->since()
          ->placeholder('-'),
      ])
      ->defaultSort('id', 'desc')
      ->recordActions([
        ActionGroup::make([
          ViewAction::make(),
          Action::make('retry')
            ->label(__('Retry'))
            ->icon(Heroicon::OutlinedArrowPath)
            ->color('warning')
            ->visible(fn (BackupRun $record): bool => $record->status === 'failed')
            ->requiresConfirmation()
            ->action(function (BackupRun $record): void {
              Gate::authorize('update', $record);

              DB::transaction(function () use ($record): void {
                $nextAttempt = ($record->attempts()->max('attempt_number') ?? 0) + 1;

                $record->update([
                  'status' => 'pending',
                  'error_message' => null,
                  'completed_at' => null,
                ]);

                BackupRunAttempt::create([
                  'backup_run_id' => $record->id,
                  'attempt_number' => $nextAttempt,
                  'status' => 'pending',
                ]);

                AgentTask::create([
                  'agent_id' => $record->agent_id,
                  'backup_run_id' => $record->id,
                  'task_type' => 'create_archive',
                  'status' => 'pending',
                  'priority' => 8,
                  'attempts' => 0,
                  'max_attempts' => 3,
                ]);

                AuditLog::create([
                  'user_id' => auth()->id(),
                  'action' => 'backup_run.retried',
                  'subject_type' => 'BackupRun',
                  'subject_id' => $record->id,
                  'ip_address' => request()->ip(),
                  'metadata' => ['attempt_number' => $nextAttempt],
                ]);
              });

              Notification::make()
                ->title('Backup run retry queued')
                ->success()
                ->send();
            }),
        ]),
      ]);
  }
}
