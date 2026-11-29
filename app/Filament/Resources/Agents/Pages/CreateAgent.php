<?php

namespace App\Filament\Resources\Agents\Pages;

use App\Filament\Resources\Agents\AgentResource;
use App\Models\Agent;
use App\Models\AgentCredential;
use App\Models\AuditLog;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateAgent extends CreateRecord
{
  protected static string $resource = AgentResource::class;

  /** @param array<string, mixed> $data */
  protected function mutateFormDataBeforeCreate(array $data): array
  {
    $data['user_id'] = auth()->id();
    $data['name'] = trim((string) $data['name']);
    $data['hostname'] = trim((string) $data['hostname']);
    $data['status'] = 'offline';

    return $data;
  }

  protected function afterCreate(): void
  {
    /** @var Agent $agent */
    $agent = $this->record;
    $plainToken = 'nba_' . bin2hex(random_bytes(32));

    AgentCredential::create([
      'agent_id' => $agent->id,
      'token_hash' => hash('sha256', $plainToken),
      'expires_at' => now()->addYear(),
    ]);

    AuditLog::create([
      'user_id' => auth()->id(),
      'action' => 'agent.created',
      'subject_type' => 'Agent',
      'subject_id' => $agent->id,
      'ip_address' => request()->ip(),
      'metadata' => ['name' => $agent->name, 'hostname' => $agent->hostname],
    ]);

    Notification::make()
      ->title("Agent {$agent->name} created")
      ->body("Copy this API token now — it will not be shown again:\n{$plainToken}")
      ->success()
      ->persistent()
      ->send();
  }
}
