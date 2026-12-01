<?php

namespace App\Services;

use App\Models\BackupExclusion;
use App\Models\BackupProfile;
use App\Models\BackupProfileDestination;
use App\Models\BackupProfileVersion;
use App\Models\BackupSchedule;
use App\Models\BackupSource;
use Cron\CronExpression;
use Throwable;

class BackupProfileSyncService
{
  /**
   * @param array<string, mixed> $data
   */
  public function sync(BackupProfile $profile, array $data, int $version): void
  {
    $sources = is_array($data['sources'] ?? null) ? $data['sources'] : [];
    $destinations = is_array($data['destinations'] ?? null) ? $data['destinations'] : [];

    BackupProfileVersion::create([
      'backup_profile_id' => $profile->id,
      'version' => $version,
      'archive_format' => 'rar',
      'compression_level' => (int) ($data['compression_level'] ?? 3),
      'keep_local_default' => (bool) ($data['keep_local_default'] ?? false),
      'configuration' => [
        'sources' => $sources,
        'destinations' => $destinations,
      ],
    ]);

    $profile->sources()->delete();
    foreach ($sources as $sourceData) {
      if (! is_array($sourceData)) {
        continue;
      }

      $source = BackupSource::create([
        'backup_profile_id' => $profile->id,
        'path' => trim((string) ($sourceData['path'] ?? '')),
        'is_active' => true,
      ]);

      $exclusions = is_array($sourceData['exclusions'] ?? null) ? $sourceData['exclusions'] : [];
      foreach ($exclusions as $pattern) {
        $trimmed = trim((string) $pattern);
        if ($trimmed === '') {
          continue;
        }
        BackupExclusion::create([
          'backup_source_id' => $source->id,
          'pattern' => $trimmed,
          'pattern_type' => 'glob',
        ]);
      }
    }

    $profile->destinations()->delete();
    foreach ($destinations as $destData) {
      if (! is_array($destData) || empty($destData['storage_account_id'])) {
        continue;
      }

      BackupProfileDestination::create([
        'backup_profile_id' => $profile->id,
        'storage_account_id' => (int) $destData['storage_account_id'],
        'remote_folder_id' => trim((string) ($destData['remote_folder_id'] ?? '')),
        'is_required' => (bool) ($destData['is_required'] ?? true),
      ]);
    }

    $schedules = is_array($data['schedules'] ?? null) && $data['schedules'] !== []
      ? $data['schedules']
      : [$data];

    $profile->schedules()->delete();
    foreach ($schedules as $scheduleData) {
      if (! is_array($scheduleData)) {
        continue;
      }

      $enabled = (bool) ($scheduleData['schedule_enabled'] ?? $data['schedule_enabled'] ?? true);
      $scheduleType = (string) ($scheduleData['schedule_type'] ?? 'daily');
      $cronExpr = $this->resolveCronExpression($scheduleType, $scheduleData);
      $timezone = trim((string) ($scheduleData['timezone'] ?? $data['timezone'] ?? 'Asia/Jakarta'));
      $resolvedTimezone = $timezone !== '' ? $timezone : 'Asia/Jakarta';

      $nextRunAt = null;
      if ($enabled) {
        try {
          $cron = new CronExpression($cronExpr);
          $nextRunAt = $cron->getNextRunDate('now', 0, false, $resolvedTimezone);
        } catch (Throwable) {
          $nextRunAt = now()->addDay();
        }
      }

      BackupSchedule::create([
        'backup_profile_id' => $profile->id,
        'schedule_type' => $scheduleType,
        'cron_expression' => $cronExpr,
        'timezone' => $resolvedTimezone,
        'next_run_at' => $nextRunAt,
        'is_enabled' => $enabled,
      ]);
    }
  }

  /**
   * @param array<string, mixed> $data
   */
  private function resolveCronExpression(string $scheduleType, array $data): string
  {
    $rawCron = trim((string) ($data['cron_expression'] ?? ''));
    if ($scheduleType === 'custom' && $rawCron !== '') {
      return $rawCron;
    }

    if ($scheduleType === 'minutes') {
      $minutes = max(5, min(59, (int) ($data['schedule_interval_minutes'] ?? 5)));

      return "*/{$minutes} * * * *";
    }

    if ($scheduleType === 'hourly') {
      $hours = max(1, min(23, (int) ($data['schedule_interval_hours'] ?? 1)));

      return $hours === 1 ? '0 * * * *' : "0 */{$hours} * * *";
    }

    $timeParts = explode(':', trim((string) ($data['schedule_time'] ?? '09:00')));
    $hour = is_numeric($timeParts[0]) ? max(0, min(23, (int) $timeParts[0])) : 9;
    $minute = isset($timeParts[1]) && is_numeric($timeParts[1]) ? max(0, min(59, (int) $timeParts[1])) : 0;
    $dayOfWeek = isset($data['schedule_day_of_week']) && is_numeric($data['schedule_day_of_week']) ? ((int) $data['schedule_day_of_week'] % 7) : 1;
    $dayOfMonth = isset($data['schedule_day_of_month']) && is_numeric($data['schedule_day_of_month']) ? max(1, min(31, (int) $data['schedule_day_of_month'])) : 1;

    return match ($scheduleType) {
      'weekly' => "{$minute} {$hour} * * {$dayOfWeek}",
      'monthly' => "{$minute} {$hour} {$dayOfMonth} * *",
      default => "{$minute} {$hour} * * *",
    };
  }
}
