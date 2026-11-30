<?php

namespace App\Filament\Resources\Agents\Pages;

use App\Filament\Resources\Agents\AgentResource;
use App\Models\Agent;
use App\Models\AgentCredential;
use Filament\Actions\CreateAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Enums\Width;

class ListAgents extends ListRecords
{
  protected static string $resource = AgentResource::class;

  protected function getHeaderActions(): array
  {
    return [
      CreateAction::make()
        ->modalWidth(Width::Medium)
        ->mutateDataUsing(function (array $data): array {
          $data['user_id'] = auth()->id();
          $data['name'] = trim((string) ($data['name'] ?? ''));
          $data['hostname'] = '-';
          $data['status'] = 'offline';

          return $data;
        })
        ->after(function (Agent $record): void {
          $apiKey = AgentCredential::issueForAgent($record, (int) $record->user_id);

          Notification::make()
            ->title(__('Agent :name created', ['name' => $record->name]))
            ->body(__('Set this in your agent .env file (shown only once):') . "\nAPI_KEY={$apiKey}")
            ->success()
            ->persistent()
            ->send();
        }),
    ];
  }
}
