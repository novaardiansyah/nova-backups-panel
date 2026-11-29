<?php

namespace App\Filament\Resources\Agents\Pages;

use App\Filament\Resources\Agents\AgentResource;
use Filament\Resources\Pages\EditRecord;

class EditAgent extends EditRecord
{
  protected static string $resource = AgentResource::class;

  /** @param array<string, mixed> $data */
  protected function mutateFormDataBeforeSave(array $data): array
  {
    $hostname = trim((string) ($data['hostname'] ?? ''));

    $data['name'] = trim((string) $data['name']);
    $data['hostname'] = $hostname !== '' ? $hostname : '-';

    return $data;
  }
}
