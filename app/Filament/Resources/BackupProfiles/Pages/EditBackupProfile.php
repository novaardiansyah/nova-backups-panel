<?php

namespace App\Filament\Resources\BackupProfiles\Pages;

use App\Filament\Resources\BackupProfiles\BackupProfileResource;
use App\Models\BackupProfile;
use App\Models\BackupProfileVersion;
use App\Models\BackupSchedule;
use App\Services\BackupProfileSyncService;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class EditBackupProfile extends EditRecord
{
  protected static string $resource = BackupProfileResource::class;

  /**
   * @param array<string, mixed> $data
   * @return array<string, mixed>
   */
  protected function mutateFormDataBeforeFill(array $data): array
  {
    /** @var BackupProfile $profile */
    $profile = $this->record;
    $profile->loadMissing(['versions', 'sources.exclusions', 'destinations', 'schedules']);

    /** @var BackupProfileVersion|null $latest */
    $latest = $profile->versions->sortByDesc('version')->first();

    $data['keep_local_default'] = $latest->keep_local_default ?? false;
    $data['sources'] = $profile->sources->map(fn ($source) => [
      'path' => $source->path,
      'exclusions' => $source->exclusions->pluck('pattern')->values()->all(),
    ])->values()->all();
    $data['destinations'] = $profile->destinations->map(fn ($dest) => [
      'storage_account_id' => $dest->storage_account_id,
      'remote_folder_id' => $dest->remote_folder_id,
      'is_required' => $dest->is_required,
    ])->values()->all();

    $schedules = $profile->schedules->map(fn (BackupSchedule $schedule): array => $this->mapScheduleToForm($schedule))->values()->all();
    $data['schedules'] = $schedules !== [] ? $schedules : [[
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
  private function mapScheduleToForm(BackupSchedule $schedule): array
  {
    $scheduleType = in_array($schedule->schedule_type, ['minutes', 'hourly', 'daily', 'weekly', 'monthly'], true)
      ? $schedule->schedule_type
      : 'daily';

    $cronParts = preg_split('/\s+/', trim((string) $schedule->cron_expression)) ?: [];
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
    /** @var BackupProfile $profile */
    $profile = $record;

    return DB::transaction(function () use ($profile, $data): BackupProfile {
      $profile->update([
        'name' => trim((string) $data['name']),
        'description' => $data['description'] ?? null,
        'agent_id' => (int) $data['agent_id'],
        'is_active' => (bool) ($data['is_active'] ?? true),
      ]);

      /** @var BackupProfileVersion|null $latest */
      $latest = $profile->versions()->orderByDesc('version')->first();
      $nextVersion = ($latest->version ?? 0) + 1;

      app(BackupProfileSyncService::class)->sync($profile, $data, $nextVersion);

      return $profile;
    });
  }
}
