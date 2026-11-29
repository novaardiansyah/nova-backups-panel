<?php

namespace App\Filament\Resources\Agents\Pages;

use App\Filament\Resources\Agents\AgentResource;
use App\Models\Agent;
use App\Models\AgentCredential;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateAgent extends CreateRecord
{
  protected static string $resource = AgentResource::class;

  /** @param array<string, mixed> $data */
  protected function mutateFormDataBeforeCreate(array $data): array
  {
    $hostname = trim((string) ($data['hostname'] ?? ''));

    $data['user_id'] = auth()->id();
    $data['name'] = trim((string) $data['name']);
    $data['hostname'] = $hostname !== '' ? $hostname : '-';
    $data['status'] = 'offline';

    return $data;
  }

  protected function afterCreate(): void
  {
    /** @var Agent $agent */
    $agent = $this->record;
    $apiKey = AgentCredential::issueForAgent($agent, (int) $agent->user_id);

    Notification::make()
      ->title(__('Agent :name created', ['name' => $agent->name]))
      ->body(__('Set this in your agent .env file (shown only once):') . "\nAPI_KEY={$apiKey}")
      ->success()
      ->persistent()
      ->send();
  }
}
