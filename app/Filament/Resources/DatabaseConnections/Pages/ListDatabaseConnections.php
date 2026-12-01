<?php

namespace App\Filament\Resources\DatabaseConnections\Pages;

use App\Filament\Resources\DatabaseConnections\DatabaseConnectionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Enums\Width;

class ListDatabaseConnections extends ListRecords
{
  protected static string $resource = DatabaseConnectionResource::class;

  protected function getHeaderActions(): array
  {
    return [
      CreateAction::make()
        ->modalWidth(Width::TwoExtraLarge)
        ->mutateDataUsing(function (array $data): array {
          $data['user_id'] = auth()->id();
          $data['name'] = trim((string) ($data['name'] ?? ''));
          $data['host'] = trim((string) ($data['host'] ?? ''));
          $data['container_name'] = trim((string) ($data['container_name'] ?? '')) ?: null;
          $data['username'] = trim((string) ($data['username'] ?? ''));
          $data['mssql_backup_path'] = ($data['driver'] ?? '') === 'sqlserver'
            ? (trim((string) ($data['mssql_backup_path'] ?? '')) ?: '/var/opt/mssql/backup')
            : null;

          return $data;
        }),
    ];
  }
}
