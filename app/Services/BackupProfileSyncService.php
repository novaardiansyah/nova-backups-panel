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
  public function sync(BackupProfile $profile, array $data, int $version, ?string $fallbackPassword): void
  {
    $encryptArchive = (bool) ($data['encrypt_archive'] ?? true);
    $rawPassword = $data['rar_password'] ?? null;
    $password = is_string($rawPassword) && $rawPassword !== '' ? $rawPassword : $fallbackPassword;

    $sources = is_array($data['sources'] ?? null) ? $data['sources'] : [];
    $destinations = is_array($data['destinations'] ?? null) ? $data['destinations'] : [];

    BackupProfileVersion::create([
      'backup_profile_id' => $profile->id,
      'version' => $version,
      'archive_format' => 'rar',
      'encrypt_archive' => $encryptArchive,
      'encrypt_file_names' => (bool) ($data['encrypt_file_names'] ?? true),
      'password_ciphertext' => $encryptArchive ? $password : null,
      'compression_level' => (int) ($data['compression_level'] ?? 5),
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
        'name' => trim((string) ($sourceData['name'] ?? '')),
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

    $enabled = (bool) ($data['schedule_enabled'] ?? false);
    $scheduleType = (string) ($data['schedule_type'] ?? 'daily');
    $defaultCron = match ($scheduleType) {
      'hourly' => '0 * * * *',
      'weekly' => '0 2 * * 0',
      default => '0 2 * * *',
    };
    $rawCron = trim((string) ($data['cron_expression'] ?? ''));
    $cronExpr = $scheduleType === 'custom' && $rawCron !== '' ? $rawCron : ($rawCron !== '' && $scheduleType === 'daily' ? $rawCron : $defaultCron);
    $timezone = trim((string) ($data['timezone'] ?? 'Asia/Jakarta'));

    $nextRunAt = null;
    if ($enabled) {
      try {
        $cron = new CronExpression($cronExpr);
        $nextRunAt = $cron->getNextRunDate('now', 0, false, $timezone ?: 'UTC');
      } catch (Throwable) {
        $nextRunAt = now()->addDay();
      }
    }

    BackupSchedule::updateOrCreate(
      ['backup_profile_id' => $profile->id],
      [
        'schedule_type' => $scheduleType,
        'cron_expression' => $cronExpr,
        'timezone' => $timezone !== '' ? $timezone : 'Asia/Jakarta',
        'next_run_at' => $nextRunAt,
        'is_enabled' => $enabled,
      ],
    );
  }
}
