<?php

namespace App\Services;

use App\Jobs\PublishOutboxMessagesJob;
use App\Models\AgentTask;
use App\Models\BackupRun;
use App\Models\BackupRunAttempt;
use App\Models\BackupRunDestination;
use App\Models\BackupSchedule;
use App\Models\BackupScheduleVersion;
use App\Models\OutboxMessage;
use Illuminate\Support\Facades\DB;

class BackupRunOrchestrator
{
  public const MAX_PENDING_PER_SCHEDULE = 2;

  public function dispatch(BackupSchedule $schedule, string $triggerType = 'manual', ?int $userId = null, ?string $ipAddress = null): ?BackupRun
  {
    $schedule->loadMissing(['versions', 'destinations']);

    /** @var BackupScheduleVersion|null $latestVersion */
    $latestVersion = $schedule->versions->sortByDesc('version')->first();

    if ($latestVersion === null) {
      throw new \RuntimeException("Backup schedule [{$schedule->uid}] has no version configuration.");
    }

    /** @var BackupRun|null $run */
    $run = DB::transaction(function () use ($schedule, $latestVersion, $triggerType): ?BackupRun {
      $pendingCount = BackupRun::query()
        ->where('backup_schedule_id', $schedule->id)
        ->where('status', 'pending')
        ->count();

      if ($pendingCount >= self::MAX_PENDING_PER_SCHEDULE) {
        return null;
      }

      $run = BackupRun::create([
        'backup_schedule_id' => $schedule->id,
        'schedule_version_id' => $latestVersion->id,
        'agent_id' => $schedule->agent_id,
        'trigger_type' => $triggerType,
        'status' => 'pending',
      ]);

      foreach ($schedule->destinations as $destination) {
        BackupRunDestination::create([
          'backup_run_id' => $run->id,
          'storage_account_id' => $destination->storage_account_id,
          'remote_folder_id' => $destination->remote_folder_id,
          'filename' => $destination->filename,
          'is_required' => $destination->is_required,
        ]);
      }

      BackupRunAttempt::create([
        'backup_run_id' => $run->id,
        'attempt_number' => 1,
        'status' => 'pending',
      ]);

      AgentTask::create([
        'agent_id' => $schedule->agent_id,
        'backup_run_id' => $run->id,
        'task_type' => 'create_archive',
        'status' => 'pending',
        'priority' => 5,
        'attempts' => 0,
        'max_attempts' => 3,
      ]);

      OutboxMessage::create([
        'event_type' => 'backup_run.created',
        'aggregate_type' => 'BackupRun',
        'aggregate_id' => $run->id,
        'payload' => [
          'backup_run_uid' => $run->uid,
          'backup_schedule_uid' => $schedule->uid,
          'trigger_type' => $triggerType,
        ],
        'status' => 'pending',
      ]);

      return $run;
    });

    if ($run !== null) {
      PublishOutboxMessagesJob::dispatch();
    }

    return $run;
  }
}
