<?php

namespace App\Filament\Resources\Agents\Pages;

use App\Filament\Resources\Agents\AgentResource;
use App\Models\Agent;
use App\Models\AuditLog;
use Filament\Resources\Pages\EditRecord;

class EditAgent extends EditRecord
{
  protected static string $resource = AgentResource::class;

  /** @param array<string, mixed> $data */
  protected function mutateFormDataBeforeSave(array $data): array
  {
    $data['name'] = trim((string) $data['name']);
    $data['hostname'] = trim((string) $data['hostname']);

    return $data;
  }

  protected function afterSave(): void
  {
    /** @var Agent $agent */
    $agent = $this->record;

    AuditLog::create([
      'user_id' => auth()->id(),
      'action' => 'agent.updated',
      'subject_type' => 'Agent',
      'subject_id' => $agent->id,
      'ip_address' => request()->ip(),
      'metadata' => ['name' => $agent->name],
    ]);
  }
}
