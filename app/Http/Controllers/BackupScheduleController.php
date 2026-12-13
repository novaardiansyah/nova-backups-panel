<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use App\Models\BackupSchedule;
use App\Models\User;
use App\Services\BackupScheduleSyncService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class BackupScheduleController extends Controller
{
  public function store(Request $request): RedirectResponse
  {
    /** @var User $user */
    $user = $request->user();

    $validated = $this->validateSchedule($request);

    /** @var Agent $agent */
    $agent = Agent::where('uid', $validated['agent_uid'])->where('user_id', $user->id)->firstOrFail();

    $schedule = DB::transaction(function () use ($validated, $agent, $user): BackupSchedule {
      $schedule = BackupSchedule::create([
        'user_id' => $user->id,
        'name' => trim((string) $validated['name']),
        'description' => $validated['description'] ?? null,
        'agent_id' => $agent->id,
        'is_active' => (bool) ($validated['is_active'] ?? true),
      ]);

      app(BackupScheduleSyncService::class)->sync($schedule, $validated, 1);

      return $schedule;
    });

    return back()->with('status', "Backup schedule {$schedule->name} created.");
  }

  public function update(Request $request, BackupSchedule $backupSchedule): RedirectResponse
  {
    Gate::authorize('update', $backupSchedule);

    /** @var User $user */
    $user = $request->user();

    $validated = $this->validateSchedule($request);

    /** @var Agent $agent */
    $agent = Agent::where('uid', $validated['agent_uid'])->where('user_id', $user->id)->firstOrFail();

    DB::transaction(function () use ($backupSchedule, $validated, $agent): void {
      $backupSchedule->update([
        'name' => trim((string) $validated['name']),
        'description' => $validated['description'] ?? null,
        'agent_id' => $agent->id,
        'is_active' => (bool) ($validated['is_active'] ?? true),
      ]);

      $latest = $backupSchedule->versions()->orderByDesc('version')->first();
      $nextVersion = ($latest->version ?? 0) + 1;

      app(BackupScheduleSyncService::class)->sync($backupSchedule, $validated, $nextVersion);
    });

    return back()->with('status', "Backup schedule {$backupSchedule->name} updated.");
  }

  public function destroy(Request $request, BackupSchedule $backupSchedule): RedirectResponse
  {
    Gate::authorize('delete', $backupSchedule);

    $name = $backupSchedule->name;
    $backupSchedule->delete();

    return back()->with('status', "Backup schedule {$name} deleted.");
  }

  /** @return array<string, mixed> */
  private function validateSchedule(Request $request): array
  {
    return $request->validate([
      'name' => ['required', 'string', 'max:150'],
      'description' => ['nullable', 'string'],
      'agent_uid' => ['required', 'string', 'exists:agents,uid'],
      'is_active' => ['boolean'],
      'compression_level' => ['integer', 'min:0', 'max:5'],
      'keep_local_default' => ['boolean'],
      'sources' => ['required', 'array', 'min:1'],
      'sources.*.path' => ['required', 'string', 'max:1000'],
      'sources.*.exclusions' => ['nullable', 'array'],
      'sources.*.exclusions.*' => ['string', 'max:1000'],
      'destinations' => Rule::when(! $request->boolean('keep_local_default'), ['required', 'array', 'min:1'], ['nullable', 'array']),
      'destinations.*.storage_account_id' => ['required_with:destinations', 'integer', 'exists:storage_accounts,id'],
      'destinations.*.remote_folder_id' => ['nullable', 'string', 'max:255'],
      'destinations.*.is_required' => ['boolean'],
      'schedule_enabled' => ['boolean'],
      'schedule_type' => ['nullable', 'string', 'in:minutes,hourly,daily,weekly,monthly,custom'],
      'cron_expression' => ['nullable', 'string', 'max:100'],
      'timezone' => ['nullable', 'string', 'max:100'],
    ]);
  }
}
