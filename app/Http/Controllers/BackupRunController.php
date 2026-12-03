<?php

namespace App\Http\Controllers;

use App\Models\AgentTask;
use App\Models\BackupRun;
use App\Models\BackupRunAttempt;
use App\Models\BackupSchedule;
use App\Models\User;
use App\Services\BackupRunOrchestrator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class BackupRunController extends Controller
{
  public function store(Request $request, BackupSchedule $backupSchedule, BackupRunOrchestrator $orchestrator): RedirectResponse
  {
    Gate::authorize('update', $backupSchedule);

    /** @var User $user */
    $user = $request->user();

    $run = $orchestrator->dispatch($backupSchedule, 'manual', $user->id, $request->ip());

    if ($run === null) {
      return back()->with('status', "Skipped: {$backupSchedule->name} already has " . BackupRunOrchestrator::MAX_PENDING_PER_SCHEDULE . ' pending backup runs.');
    }

    return back()->with('status', "Backup run queued for {$backupSchedule->name}.");
  }

  public function retry(Request $request, BackupRun $backupRun): RedirectResponse
  {
    Gate::authorize('update', $backupRun);

    /** @var User $user */
    $user = $request->user();

    if ($backupRun->status !== 'failed') {
      return back()->withErrors(['run' => 'Only failed backup runs can be retried.']);
    }

    DB::transaction(function () use ($backupRun): void {
      $nextAttempt = ($backupRun->attempts()->max('attempt_number') ?? 0) + 1;

      $backupRun->update([
        'status' => 'pending',
        'error_message' => null,
        'completed_at' => null,
      ]);

      BackupRunAttempt::create([
        'backup_run_id' => $backupRun->id,
        'attempt_number' => $nextAttempt,
        'status' => 'pending',
      ]);

      AgentTask::create([
        'agent_id' => $backupRun->agent_id,
        'backup_run_id' => $backupRun->id,
        'task_type' => 'create_archive',
        'status' => 'pending',
        'priority' => 8,
        'attempts' => 0,
        'max_attempts' => 3,
      ]);

    });

    return back()->with('status', 'Backup run retry queued.');
  }
}
