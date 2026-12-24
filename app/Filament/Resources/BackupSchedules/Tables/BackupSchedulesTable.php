<?php

namespace App\Filament\Resources\BackupSchedules\Tables;

use App\Filament\Resources\BackupSchedules\BackupScheduleResource;
use App\Models\BackupExclusion;
use App\Models\BackupSchedule;
use App\Models\BackupScheduleDestination;
use App\Models\BackupScheduleRule;
use App\Models\BackupScheduleVersion;
use App\Models\BackupSource;
use App\Models\BackupUpload;
use App\Services\BackupRunOrchestrator;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\ReplicateAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Number;

class BackupSchedulesTable
{
  public static function configure(Table $table): Table
  {
    $countQuery = BackupUpload::query()
      ->selectRaw('count(*)')
      ->join('backup_artifacts', 'backup_artifacts.id', '=', 'backup_uploads.backup_artifact_id')
      ->join('backup_runs', 'backup_runs.id', '=', 'backup_artifacts.backup_run_id')
      ->whereColumn('backup_runs.backup_schedule_id', 'backup_schedules.id')
      ->where('backup_uploads.status', 'completed');

    $sizeQuery = BackupUpload::query()
      ->selectRaw('coalesce(sum(backup_uploads.uploaded_size), 0)')
      ->join('backup_artifacts', 'backup_artifacts.id', '=', 'backup_uploads.backup_artifact_id')
      ->join('backup_runs', 'backup_runs.id', '=', 'backup_artifacts.backup_run_id')
      ->whereColumn('backup_runs.backup_schedule_id', 'backup_schedules.id')
      ->where('backup_uploads.status', 'completed');

    return $table
      ->modifyQueryUsing(fn (Builder $query): Builder => $query
        ->select('backup_schedules.*')
        ->with('rules')
        ->selectSub($countQuery, 'uploaded_backups_count')
        ->selectSub($sizeQuery, 'uploaded_backups_size'))
      ->columns([
        TextColumn::make('row_index')
          ->label('#')
          ->rowIndex(),
        TextColumn::make('name')
          ->label(__('Name'))
          ->searchable()
          ->sortable()
          ->toggleable(),
        TextColumn::make('agent.name')
          ->label(__('Agent'))
          ->searchable()
          ->toggleable(),
        IconColumn::make('is_active')
          ->label(__('Active'))
          ->boolean()
          ->toggleable(),
		TextColumn::make('uploaded_backups_count')
          ->label(__('Total Backups'))
          ->state(function (BackupSchedule $record): string {
            $count = (int) $record->getAttribute('uploaded_backups_count');
            $size = (int) $record->getAttribute('uploaded_backups_size');

            return "{$count} (" . Number::fileSize($size, precision: 2) . ')';
          })
          ->toggleable(),
        TextColumn::make('next_backup_at')
          ->label(__('Next Backup'))
          ->state(fn (BackupSchedule $record): ?Carbon => $record->nextBackupAt())
          ->dateTime()
          ->sinceTooltip()
          ->placeholder('-')
          ->toggleable(),
        TextColumn::make('sources_count')
          ->counts('sources')
          ->label(__('Sources'))
          ->toggleable(isToggledHiddenByDefault: true),
        TextColumn::make('destinations_count')
          ->counts('destinations')
          ->label(__('Destinations'))
          ->toggleable(isToggledHiddenByDefault: true),
        TextColumn::make('created_at')
          ->label(__('Created At'))
          ->dateTime()
          ->sinceTooltip()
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
        SelectFilter::make('is_active')
          ->label(__('Active'))
          ->options([
            '1' => __('Active'),
            '0' => __('Inactive'),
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
      ->recordUrl(null)
      ->recordAction('view')
      ->recordActions([
        ActionGroup::make([
          ViewAction::make()
            ->slideOver()
            ->modalWidth(Width::FourExtraLarge),
          Action::make('runNow')
            ->label(__('Backup Now'))
            ->icon(Heroicon::OutlinedPlay)
            ->color('success')
            ->visible(fn (BackupSchedule $record): bool => ! $record->trashed())
            ->requiresConfirmation()
            ->action(function (BackupSchedule $record): void {
              Gate::authorize('update', $record);

              if (! self::dispatchBackupNow($record)) {
                Notification::make()
                  ->title(__('Backup run skipped for :name', ['name' => $record->name]))
                  ->body(__('This schedule already has 2 pending backup runs.'))
                  ->warning()
                  ->send();

                return;
              }

              Notification::make()
                ->title(__('Backup run queued for :name', ['name' => $record->name]))
                ->success()
                ->send();
            }),
          Action::make('deactivate')
            ->label(__('Non-Active'))
            ->icon(Heroicon::OutlinedPauseCircle)
            ->color('warning')
            ->visible(fn (BackupSchedule $record): bool => ! $record->trashed() && $record->is_active)
            ->requiresConfirmation()
            ->action(function (BackupSchedule $record): void {
              Gate::authorize('update', $record);

              $record->update(['is_active' => false]);

              Notification::make()
                ->title(__(':name has been deactivated', ['name' => $record->name]))
                ->warning()
                ->send();
            }),
          Action::make('activate')
            ->label(__('Activate'))
            ->icon(Heroicon::OutlinedCheckCircle)
            ->color('success')
            ->visible(fn (BackupSchedule $record): bool => ! $record->trashed() && ! $record->is_active)
            ->requiresConfirmation()
            ->action(function (BackupSchedule $record): void {
              Gate::authorize('update', $record);

              $record->update(['is_active' => true]);

              Notification::make()
                ->title(__(':name has been activated', ['name' => $record->name]))
                ->success()
                ->send();
            }),
          EditAction::make(),
          ReplicateAction::make()
			->color('warning')
			->icon(Heroicon::OutlinedDocumentDuplicate)
            ->visible(fn (BackupSchedule $record): bool => ! $record->trashed())
            ->authorize(fn (BackupSchedule $record): bool => Gate::allows('create', BackupSchedule::class) && Gate::allows('view', $record))
			->requiresConfirmation()
            ->excludeAttributes(['uid', 'uploaded_backups_count', 'uploaded_backups_size', 'sources_count', 'destinations_count'])
            ->beforeReplicaSaved(function (BackupSchedule $replica): void {
              $replica->name = "{$replica->name} (Copy)";
              $replica->is_active = false;
            })
            ->after(function (BackupSchedule $record, BackupSchedule $replica): void {
              DB::transaction(function () use ($record, $replica): void {
                $record->loadMissing(['versions', 'sources.exclusions', 'destinations', 'rules']);

                /** @var BackupScheduleVersion|null $latestVersion */
                $latestVersion = $record->versions->sortByDesc('version')->first();
                BackupScheduleVersion::create([
                  'backup_schedule_id' => $replica->id,
                  'version' => 1,
                  'archive_format' => $latestVersion->archive_format ?? 'rar',
                  'compression_level' => $latestVersion->compression_level ?? 3,
                  'keep_local_default' => $latestVersion->keep_local_default ?? false,
                  'configuration' => $latestVersion->configuration ?? ['sources' => [], 'destinations' => []],
                ]);

                foreach ($record->sources as $source) {
                  $newSource = BackupSource::create([
                    'backup_schedule_id' => $replica->id,
                    'path' => $source->path,
                    'is_active' => $source->is_active,
                  ]);

                  foreach ($source->exclusions as $exclusion) {
                    BackupExclusion::create([
                      'backup_source_id' => $newSource->id,
                      'pattern' => $exclusion->pattern,
                      'pattern_type' => $exclusion->pattern_type,
                    ]);
                  }
                }

                foreach ($record->destinations as $destination) {
                  BackupScheduleDestination::create([
                    'backup_schedule_id' => $replica->id,
                    'storage_account_id' => $destination->storage_account_id,
                    'remote_folder_id' => $destination->remote_folder_id,
                    'filename' => $destination->filename,
                    'is_required' => $destination->is_required,
                  ]);
                }

                foreach ($record->rules as $rule) {
                  BackupScheduleRule::create([
                    'backup_schedule_id' => $replica->id,
                    'schedule_type' => $rule->schedule_type,
                    'cron_expression' => $rule->cron_expression,
                    'timezone' => $rule->timezone,
                    'next_run_at' => $rule->next_run_at,
                    'is_enabled' => $rule->is_enabled,
                  ]);
                }
              });
            })
            ->successRedirectUrl(fn (BackupSchedule $replica): string => BackupScheduleResource::getUrl('edit', ['record' => $replica])),
          DeleteAction::make(),
          RestoreAction::make(),
          ForceDeleteAction::make()
            ->before(function (ForceDeleteAction $action, BackupSchedule $record): void {
              if ($record->runs()->withTrashed()->exists()) {
                Notification::make()
                  ->title(__('Backup schedule cannot be deleted'))
                  ->body(__(':name has run history and cannot be permanently deleted.', ['name' => $record->name]))
                  ->warning()
                  ->send();

                $action->halt();
              }
            }),
        ]),
      ])
      ->toolbarActions([
        BulkActionGroup::make([
          BulkAction::make('backupNow')
            ->label(__('Backup Now'))
            ->icon(Heroicon::OutlinedPlay)
            ->color('success')
            ->requiresConfirmation()
            ->deselectRecordsAfterCompletion()
            ->action(function (Collection $records): void {
              $queued = 0;
              $skipped = 0;

              /** @var BackupSchedule $record */
              foreach ($records as $record) {
                Gate::authorize('update', $record);

                if ($record->trashed()) {
                  continue;
                }

                if (self::dispatchBackupNow($record)) {
                  $queued++;
                } else {
                  $skipped++;
                }
              }

              if ($queued === 0 && $skipped === 0) {
                Notification::make()
                  ->title(__('No active schedules selected'))
                  ->info()
                  ->send();

                return;
              }

              if ($queued > 0) {
                Notification::make()
                  ->title(__(':count backup run(s) queued', ['count' => $queued]))
                  ->body($skipped > 0 ? (string) __(':count schedule(s) skipped due to pending run limit.', ['count' => $skipped]) : null)
                  ->success()
                  ->send();

                return;
              }

              Notification::make()
                ->title(__('All selected schedules skipped'))
                ->body(__('Selected schedules already have 2 pending backup runs.'))
                ->warning()
                ->send();
            }),
          BulkAction::make('deactivate')
            ->label(__('Non-Active'))
            ->icon(Heroicon::OutlinedPauseCircle)
            ->color('warning')
            ->requiresConfirmation()
            ->deselectRecordsAfterCompletion()
            ->action(function (Collection $records): void {
              $updated = 0;

              /** @var BackupSchedule $record */
              foreach ($records as $record) {
                Gate::authorize('update', $record);

                if ($record->trashed() || ! $record->is_active) {
                  continue;
                }

                $record->update(['is_active' => false]);
                $updated++;
              }

              if ($updated === 0) {
                Notification::make()
                  ->title(__('No active schedules selected'))
                  ->info()
                  ->send();

                return;
              }

              Notification::make()
                ->title(__(':count schedule(s) deactivated', ['count' => $updated]))
                ->warning()
                ->send();
            }),
          BulkAction::make('activate')
            ->label(__('Activate'))
            ->icon(Heroicon::OutlinedCheckCircle)
            ->color('success')
            ->requiresConfirmation()
            ->deselectRecordsAfterCompletion()
            ->action(function (Collection $records): void {
              $updated = 0;

              /** @var BackupSchedule $record */
              foreach ($records as $record) {
                Gate::authorize('update', $record);

                if ($record->trashed() || $record->is_active) {
                  continue;
                }

                $record->update(['is_active' => true]);
                $updated++;
              }

              if ($updated === 0) {
                Notification::make()
                  ->title(__('No inactive schedules selected'))
                  ->info()
                  ->send();

                return;
              }

              Notification::make()
                ->title(__(':count schedule(s) activated', ['count' => $updated]))
                ->success()
                ->send();
            }),
          DeleteBulkAction::make(),
          RestoreBulkAction::make(),
          ForceDeleteBulkAction::make()
            ->before(function (ForceDeleteBulkAction $action, Collection $records): void {
              /** @var BackupSchedule $record */
              foreach ($records as $record) {
                if ($record->runs()->withTrashed()->exists()) {
                  Notification::make()
                    ->title(__('Backup schedule cannot be deleted'))
                    ->body(__(':name has run history and cannot be permanently deleted.', ['name' => $record->name]))
                    ->warning()
                    ->send();

                  $action->halt();
                }
              }
            }),
        ]),
      ]);
  }

  private static function dispatchBackupNow(BackupSchedule $record): bool
  {
    $userId = auth()->id();
    $run = app(BackupRunOrchestrator::class)->dispatch($record, 'manual', is_numeric($userId) ? (int) $userId : null, request()->ip());

    return $run !== null;
  }
}
