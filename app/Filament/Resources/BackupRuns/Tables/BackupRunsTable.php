<?php

namespace App\Filament\Resources\BackupRuns\Tables;

use App\Filament\Resources\BackupSchedules\BackupScheduleResource;
use App\Models\AgentTask;
use App\Models\BackupRun;
use App\Models\BackupRunAttempt;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Number;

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
        TextColumn::make('file_name')
          ->label(__('File Name'))
          ->state(fn (BackupRun $record): string => $record->artifacts->first()->filename ?? '-')
          ->searchable(query: fn (Builder $query, string $search): Builder => $query->whereHas('artifacts', fn (Builder $q): Builder => $q->where('filename', 'like', "%{$search}%")))
          ->toggleable(isToggledHiddenByDefault: true),
        TextColumn::make('file_size')
          ->label(__('Size'))
          ->state(fn (BackupRun $record): string => Number::fileSize((int) $record->artifacts->sum('file_size'), precision: 2))
          ->toggleable(isToggledHiddenByDefault: true),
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
        TextColumn::make('deleted_at')
          ->label(__('Deleted At'))
          ->dateTime()
          ->sinceTooltip()
          ->sortable()
          ->toggleable(isToggledHiddenByDefault: true),
      ])
      ->filters([
        SelectFilter::make('trigger_type')
          ->label(__('Trigger'))
          ->options([
            'manual' => __('Manual'),
            'scheduled' => __('Scheduled'),
          ])
          ->native(false),
        SelectFilter::make('status')
          ->label(__('Status'))
          ->options([
            'pending' => __('Pending'),
            'running' => __('Running'),
            'completed' => __('Completed'),
            'failed' => __('Failed'),
          ])
          ->native(false),
        SelectFilter::make('agent')
          ->label(__('Agent'))
          ->relationship(
            name: 'agent',
            titleAttribute: 'name',
            modifyQueryUsing: fn (Builder $query): Builder => $query->where('user_id', auth()->id()),
          )
          ->searchable()
          ->preload()
          ->native(false),
        TrashedFilter::make()
          ->native(false),
      ])
      ->defaultSort('id', 'desc')
      ->recordActions([
        ActionGroup::make([
          ViewAction::make()
            ->slideOver()
            ->modalWidth(Width::FourExtraLarge),
          Action::make('edit_schedule')
            ->label(__('Edit'))
            ->icon(Heroicon::OutlinedPencilSquare)
			->color('primary')
            ->url(fn (BackupRun $record): string => BackupScheduleResource::getUrl('edit', ['record' => $record->backup_schedule_id]))
            ->visible(fn (BackupRun $record): bool => $record->backupSchedule !== null && ! $record->backupSchedule->trashed()),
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
            ->color('warning')
            ->visible(fn (BackupRun $record): bool => ! $record->trashed() && in_array($record->status, ['pending', 'running'], true))
            ->requiresConfirmation()
            ->action(function (BackupRun $record): void {
              Gate::authorize('update', $record);

              self::cancelRun($record);

              Notification::make()
                ->title(__('Backup run cancelled'))
                ->warning()
                ->send();
            }),
          DeleteAction::make(),
          RestoreAction::make(),
        ]),
      ])
      ->toolbarActions([
        BulkActionGroup::make([
          BulkAction::make('cancel')
            ->label(__('Cancel Selected'))
            ->icon(Heroicon::OutlinedXCircle)
            ->color('warning')
            ->requiresConfirmation()
            ->deselectRecordsAfterCompletion()
            ->action(function (Collection $records): void {
              $cancelled = 0;

              /** @var BackupRun $record */
              foreach ($records as $record) {
                Gate::authorize('update', $record);

                if ($record->trashed() || ! in_array($record->status, ['pending', 'running'], true)) {
                  continue;
                }

                self::cancelRun($record);
                $cancelled++;
              }

              if ($cancelled === 0) {
                Notification::make()
                  ->title(__('No pending or running backup runs selected'))
                  ->info()
                  ->send();

                return;
              }

              Notification::make()
                ->title(__(':count backup run(s) cancelled', ['count' => $cancelled]))
                ->warning()
                ->send();
            }),
          DeleteBulkAction::make(),
          RestoreBulkAction::make(),
        ]),
      ]);
  }

  private static function cancelRun(BackupRun $record): void
  {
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
  }
}
