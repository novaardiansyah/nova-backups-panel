<?php

namespace App\Filament\Resources\Agents\Pages;

use App\Filament\Resources\Agents\AgentResource;
use App\Models\Agent;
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

  }
}
