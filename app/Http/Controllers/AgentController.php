<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use App\Models\AgentCredential;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class AgentController extends Controller
{
  public function store(Request $request): RedirectResponse
  {
    /** @var User $user */
    $user = $request->user();

    $validated = $request->validate([
      'name' => ['required', 'string', 'max:150'],
      'hostname' => ['nullable', 'string', 'max:255'],
    ]);

    $hostname = trim((string) ($validated['hostname'] ?? ''));

    $agent = Agent::create([
      'user_id' => $user->id,
      'name' => trim($validated['name']),
      'hostname' => $hostname !== '' ? $hostname : '-',
      'status' => 'offline',
    ]);

    $apiKey = AgentCredential::issueForAgent($agent, (int) $user->id);

    return back()
      ->with('status', "Agent {$agent->name} created.")
      ->with('agent_token', $apiKey);
  }

  public function update(Request $request, Agent $agent): RedirectResponse
  {
    Gate::authorize('update', $agent);

    $validated = $request->validate([
      'name' => ['required', 'string', 'max:150'],
      'hostname' => ['nullable', 'string', 'max:255'],
    ]);

    $hostname = trim((string) ($validated['hostname'] ?? ''));

    $agent->update([
      'name' => trim($validated['name']),
      'hostname' => $hostname !== '' ? $hostname : '-',
    ]);

    return back()->with('status', "Agent {$agent->name} updated.");
  }

  public function rotateToken(Request $request, Agent $agent): RedirectResponse
  {
    Gate::authorize('update', $agent);

    /** @var User $user */
    $user = $request->user();

    $apiKey = AgentCredential::issueForAgent($agent, (int) $user->id);

    return back()
      ->with('status', "New API Key generated for {$agent->name}.")
      ->with('agent_token', $apiKey);
  }

  public function destroy(Request $request, Agent $agent): RedirectResponse
  {
    Gate::authorize('delete', $agent);

    if ($agent->backupSchedules()->exists() || $agent->backupRuns()->exists()) {
      return back()->withErrors(['agent' => 'Cannot delete an agent that is linked to backup schedules or runs.']);
    }

    $name = $agent->name;
    $agent->delete();

    return back()->with('status', "Agent {$name} deleted.");
  }
}
