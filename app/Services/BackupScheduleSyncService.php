<?php

namespace App\Services;

use App\Models\BackupDatabaseSource;
use App\Models\BackupExclusion;
use App\Models\BackupSchedule;
use App\Models\BackupScheduleDestination;
use App\Models\BackupScheduleRule;
use App\Models\BackupScheduleVersion;
use App\Models\BackupSource;
use Cron\CronExpression;
use Throwable;

class BackupScheduleSyncService
{
  /**
   * @param array<string, mixed> $data
   */
  public function sync(BackupSchedule $schedule, array $data, int $version): void
  {
    $sourceType = (string) ($data['source_type'] ?? $schedule->source_type ?? 'files');
    $sources = $sourceType === 'files' && is_array($data['sources'] ?? null) ? $data['sources'] : [];
    $databaseSources = $sourceType === 'database' && is_array($data['database_sources'] ?? null) ? $data['database_sources'] : [];
    $destinations = is_array($data['destinations'] ?? null) ? $data['destinations'] : [];

    BackupScheduleVersion::create([
      'backup_schedule_id' => $schedule->id,
      'version' => $version,
      'archive_format' => 'rar',
      'compression_level' => (int) ($data['compression_level'] ?? 3),
      'keep_local_default' => (bool) ($data['keep_local_default'] ?? false),
      'configuration' => [
        'source_type' => $sourceType,
        'sources' => $sources,
        'database_sources' => $databaseSources,
        'destinations' => $destinations,
      ],
    ]);

    $schedule->sources()->delete();
    foreach ($sources as $sourceData) {
      if (! is_array($sourceData)) {
        continue;
      }

      $source = BackupSource::create([
        'backup_schedule_id' => $schedule->id,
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

    $schedule->databaseSources()->delete();
    foreach ($databaseSources as $dbSourceData) {
      if (! is_array($dbSourceData) || empty($dbSourceData['database_connection_id'])) {
        continue;
      }

      $dbName = trim((string) ($dbSourceData['database_name'] ?? ''));

      BackupDatabaseSource::create([
        'backup_schedule_id' => $schedule->id,
        'database_connection_id' => (int) $dbSourceData['database_connection_id'],
        'database_name' => $dbName !== '' ? $dbName : null,
        'is_active' => true,
      ]);
    }

    $schedule->destinations()->delete();
    foreach ($destinations as $destData) {
      if (! is_array($destData) || empty($destData['storage_account_id'])) {
        continue;
      }

      $filename = trim((string) ($destData['filename'] ?? ''));

      BackupScheduleDestination::create([
        'backup_schedule_id' => $schedule->id,
        'storage_account_id' => (int) $destData['storage_account_id'],
        'remote_folder_id' => trim((string) ($destData['remote_folder_id'] ?? '')),
        'filename' => $filename !== '' ? $filename : null,
        'is_required' => (bool) ($destData['is_required'] ?? true),
      ]);
    }

    $rules = is_array($data['schedules'] ?? null) && $data['schedules'] !== []
      ? $data['schedules']
      : [$data];

    $schedule->rules()->delete();
    foreach ($rules as $ruleData) {
      if (! is_array($ruleData)) {
        continue;
      }

      $enabled = (bool) ($ruleData['schedule_enabled'] ?? $data['schedule_enabled'] ?? true);
      $scheduleType = (string) ($ruleData['schedule_type'] ?? 'daily');
      $cronExpr = $this->resolveCronExpression($scheduleType, $ruleData);
      $timezone = trim((string) ($ruleData['timezone'] ?? $data['timezone'] ?? 'Asia/Jakarta'));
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

      BackupScheduleRule::create([
        'backup_schedule_id' => $schedule->id,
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
