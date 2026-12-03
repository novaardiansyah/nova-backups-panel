<?php

namespace App\Console\Commands;

use App\Models\BackupRun;
use App\Models\BackupScheduleRule;
use App\Services\BackupRunOrchestrator;
use Cron\CronExpression;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Throwable;

class DispatchScheduledBackupsCommand extends Command
{
  protected $signature = 'backup:dispatch-scheduled';

  protected $description = 'Dispatch due backup schedules to agent tasks';

  public function handle(BackupRunOrchestrator $orchestrator): int
  {
    $cleaned = $this->cleanupStaleRuns();
    if ($cleaned > 0) {
      $this->info("Marked {$cleaned} stale backup run(s) as failed.");
    }

    $dueRules = BackupScheduleRule::query()
      ->where('is_enabled', true)
      ->where(function ($query): void {
        $query->whereNull('next_run_at')->orWhere('next_run_at', '<=', now());
      })
      ->with('backupSchedule')
      ->get();

    $dispatched = 0;

    foreach ($dueRules as $rule) {
      $schedule = $rule->backupSchedule;
      if ($schedule === null || ! $schedule->is_active) {
        continue;
      }

      try {
        if ($rule->next_run_at !== null && $rule->next_run_at->lte(now())) {
          if ($orchestrator->dispatch($schedule, 'scheduled') !== null) {
            $dispatched++;
          }
        }

        $cron = new CronExpression($rule->cron_expression);
        $nextRun = $cron->getNextRunDate('now', 0, false, $rule->timezone ?: 'UTC');
        $rule->update(['next_run_at' => $nextRun]);
      } catch (Throwable $e) {
        report($e);
      }
    }

    $this->info("Dispatched {$dispatched} scheduled backup run(s).");

    return self::SUCCESS;
  }

  private function cleanupStaleRuns(): int
  {
    $staleRuns = BackupRun::query()
      ->where('status', 'running')
      ->where('started_at', '<=', now()->subHours(3))
      ->get();

    $cleaned = 0;
    $reason = 'Backup run timed out after exceeding 3 hours.';

    foreach ($staleRuns as $run) {
      DB::transaction(function () use ($run, $reason): void {
        $run->update([
          'status' => 'failed',
          'completed_at' => now(),
          'error_message' => $reason,
        ]);

        $run->attempts()
          ->whereIn('status', ['pending', 'running'])
          ->update([
            'status' => 'failed',
            'completed_at' => now(),
            'error_message' => $reason,
          ]);

        $run->tasks()
          ->whereIn('status', ['pending', 'leased'])
          ->update([
            'status' => 'failed',
            'completed_at' => now(),
            'last_error' => $reason,
          ]);
      });

      $cleaned++;
    }

    return $cleaned;
  }
}
