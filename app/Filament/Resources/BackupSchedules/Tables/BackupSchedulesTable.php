<?php

namespace App\Filament\Resources\BackupSchedules\Tables;

use App\Models\BackupSchedule;
use App\Models\BackupUpload;
use App\Services\BackupRunOrchestrator;
use Carbon\Carbon;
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
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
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
            ->label(__('Run Now'))
            ->icon(Heroicon::OutlinedPlay)
            ->color('success')
            ->requiresConfirmation()
            ->action(function (BackupSchedule $record): void {
              Gate::authorize('update', $record);

              $userId = auth()->id();
              $run = app(BackupRunOrchestrator::class)->dispatch($record, 'manual', is_numeric($userId) ? (int) $userId : null, request()->ip());

              if ($run === null) {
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
          EditAction::make(),
          DeleteAction::make(),
          RestoreAction::make(),
          ForceDeleteAction::make()
            ->before(function (ForceDeleteAction $action, BackupSchedule $record): void {
              if ($record->runs()->withTrashed()->exists()) {
                Notification::make()
                  ->title('Backup schedule cannot be deleted')
                  ->body("{$record->name} has run history and cannot be permanently deleted.")
                  ->warning()
                  ->send();

                $action->halt();
              }
            }),
        ]),
      ]);
  }
}
