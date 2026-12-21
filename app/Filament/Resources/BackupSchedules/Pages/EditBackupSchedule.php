<?php

namespace App\Filament\Resources\BackupSchedules\Pages;

use App\Filament\Resources\BackupSchedules\BackupScheduleResource;
use App\Models\BackupSchedule;
use App\Models\BackupScheduleRule;
use App\Models\BackupScheduleVersion;
use App\Services\BackupScheduleSyncService;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class EditBackupSchedule extends EditRecord
{
  protected static string $resource = BackupScheduleResource::class;

  protected function getHeaderActions(): array
  {
    return [
      DeleteAction::make(),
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
      RestoreAction::make(),
    ];
  }

  /**
   * @param array<string, mixed> $data
   * @return array<string, mixed>
   */
  protected function mutateFormDataBeforeFill(array $data): array
  {
    /** @var BackupSchedule $schedule */
    $schedule = $this->record;
    $schedule->loadMissing(['versions', 'sources.exclusions', 'destinations', 'rules']);

    /** @var BackupScheduleVersion|null $latest */
    $latest = $schedule->versions->sortByDesc('version')->first();

    $data['keep_local_default'] = $latest->keep_local_default ?? false;
    $data['sources'] = $schedule->sources->map(fn ($source) => [
      'path' => $source->path,
      'exclusions' => $source->exclusions->pluck('pattern')->values()->all(),
    ])->values()->all();
    $data['destinations'] = $schedule->destinations->map(fn ($dest) => [
      'storage_account_id' => $dest->storage_account_id,
      'remote_folder_id' => $dest->remote_folder_id,
      'filename' => $dest->filename,
      'is_required' => $dest->is_required,
    ])->values()->all();

    $rules = $schedule->rules->map(fn (BackupScheduleRule $rule): array => $this->mapRuleToForm($rule))->values()->all();
    $data['schedules'] = $rules !== [] ? $rules : [[
      'schedule_type' => 'daily',
      'schedule_interval_minutes' => 5,
      'schedule_interval_hours' => 1,
      'schedule_day_of_week' => '1',
      'schedule_day_of_month' => '1',
      'schedule_time' => '09:00',
    ]];

    return $data;
  }

  /**
   * @return array<string, int|string>
   */
  private function mapRuleToForm(BackupScheduleRule $rule): array
  {
    $scheduleType = in_array($rule->schedule_type, ['minutes', 'hourly', 'daily', 'weekly', 'monthly'], true)
      ? $rule->schedule_type
      : 'daily';

    $cronParts = preg_split('/\s+/', trim((string) $rule->cron_expression)) ?: [];
    $minPart = $cronParts[0] ?? '0';
    $hourPart = $cronParts[1] ?? '9';
    $domPart = $cronParts[2] ?? '1';
    $dowPart = $cronParts[4] ?? '1';

    $intervalMinutes = 5;
    if (preg_match('/^\*\/(\d+)$/', $minPart, $matches) === 1) {
      $intervalMinutes = max(5, min(59, (int) $matches[1]));
    }

    $intervalHours = 1;
    if (preg_match('/^\*\/(\d+)$/', $hourPart, $matches) === 1) {
      $intervalHours = max(1, min(23, (int) $matches[1]));
    }

    $minute = is_numeric($minPart) ? max(0, min(59, (int) $minPart)) : 0;
    $hour = is_numeric($hourPart) ? max(0, min(23, (int) $hourPart)) : 9;
    $dayOfMonth = is_numeric($domPart) ? max(1, min(31, (int) $domPart)) : 1;
    $dayOfWeek = is_numeric($dowPart) ? ((int) $dowPart % 7) : 1;

    return [
      'schedule_type' => $scheduleType,
      'schedule_interval_minutes' => $intervalMinutes,
      'schedule_interval_hours' => $intervalHours,
      'schedule_day_of_week' => (string) $dayOfWeek,
      'schedule_day_of_month' => (string) $dayOfMonth,
      'schedule_time' => sprintf('%02d:%02d', $hour, $minute),
    ];
  }

  /**
   * @param array<string, mixed> $data
   */
  protected function handleRecordUpdate(Model $record, array $data): Model
  {
    /** @var BackupSchedule $schedule */
    $schedule = $record;

    return DB::transaction(function () use ($schedule, $data): BackupSchedule {
      $schedule->update([
        'name' => trim((string) $data['name']),
        'description' => $data['description'] ?? null,
        'agent_id' => (int) $data['agent_id'],
        'is_active' => (bool) ($data['is_active'] ?? true),
      ]);

      /** @var BackupScheduleVersion|null $latest */
      $latest = $schedule->versions()->orderByDesc('version')->first();
      $nextVersion = ($latest->version ?? 0) + 1;

      app(BackupScheduleSyncService::class)->sync($schedule, $data, $nextVersion);

      return $schedule;
    });
  }
}
