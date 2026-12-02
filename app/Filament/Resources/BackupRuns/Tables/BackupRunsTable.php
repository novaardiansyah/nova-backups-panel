<?php

namespace App\Filament\Resources\BackupRuns\Tables;

use App\Models\AgentTask;
use App\Models\BackupRun;
use App\Models\BackupRunAttempt;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Support\Enums\Width;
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
        TextColumn::make('row_index')
          ->label('#')
          ->rowIndex(),
        TextColumn::make('backupSchedule.name')
          ->label(__('Backup Schedule'))
          ->searchable()
          ->sortable()
          ->toggleable(),
        TextColumn::make('agent.name')
          ->label(__('Agent'))
          ->searchable()
          ->toggleable(),
        TextColumn::make('trigger_type')
          ->label(__('Trigger'))
          ->badge()
          ->toggleable(),
        TextColumn::make('status')
          ->label(__('Status'))
          ->badge()
          ->color(fn (string $state): string => match ($state) {
            'completed' => 'success',
            'failed' => 'danger',
            'running' => 'info',
            default => 'warning',
          })
          ->toggleable(),
        TextColumn::make('started_at')
          ->label(__('Started At'))
          ->dateTime()
          ->sinceTooltip()
          ->placeholder('-')
          ->toggleable(),
        TextColumn::make('completed_at')
          ->label(__('Completed At'))
          ->dateTime()
          ->sinceTooltip()
          ->placeholder('-')
          ->toggleable(),
        TextColumn::make('updated_at')
          ->label(__('Updated At'))
          ->dateTime()
          ->sinceTooltip()
          ->sortable()
          ->placeholder('-')
          ->toggleable(),
      ])
      ->defaultSort('id', 'desc')
      ->recordActions([
        ActionGroup::make([
          ViewAction::make()
            ->slideOver()
            ->modalWidth(Width::FourExtraLarge),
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

              });

              Notification::make()
                ->title('Backup run retry queued')
                ->success()
                ->send();
            }),
          Action::make('cancel')
            ->label(__('Cancel'))
            ->icon(Heroicon::OutlinedXCircle)
            ->color('danger')
            ->visible(fn (BackupRun $record): bool => in_array($record->status, ['pending', 'running'], true))
            ->requiresConfirmation()
            ->action(function (BackupRun $record): void {
              Gate::authorize('update', $record);

              DB::transaction(function () use ($record): void {
                $reason = 'Cancelled manually by user.';

                $record->update([
                  'status' => 'failed',
                  'completed_at' => now(),
                  'error_message' => $reason,
                ]);

                $record->attempts()
                  ->whereIn('status', ['pending', 'running'])
                  ->update([
                    'status' => 'failed',
                    'completed_at' => now(),
                    'error_message' => $reason,
                  ]);

                $record->tasks()
                  ->whereIn('status', ['pending', 'leased'])
                  ->update([
                    'status' => 'cancelled',
                    'completed_at' => now(),
                    'last_error' => $reason,
                  ]);
              });

              Notification::make()
                ->title(__('Backup run cancelled'))
                ->warning()
                ->send();
            }),
        ]),
      ]);
  }
}
