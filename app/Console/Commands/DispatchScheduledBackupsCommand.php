<?php

namespace App\Console\Commands;

use App\Models\BackupScheduleRule;
use App\Services\BackupRunOrchestrator;
use Cron\CronExpression;
use Illuminate\Console\Command;
use Throwable;

class DispatchScheduledBackupsCommand extends Command
{
  protected $signature = 'backup:dispatch-scheduled';

  protected $description = 'Dispatch due backup schedules to agent tasks';

  public function handle(BackupRunOrchestrator $orchestrator): int
  {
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
          $orchestrator->dispatch($schedule, 'scheduled');
          $dispatched++;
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
}
