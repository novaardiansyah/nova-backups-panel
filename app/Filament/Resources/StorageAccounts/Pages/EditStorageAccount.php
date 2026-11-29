<?php

namespace App\Filament\Resources\StorageAccounts\Pages;

use App\Filament\Resources\StorageAccounts\StorageAccountResource;
use App\Models\AuditLog;
use App\Models\StorageAccount;
use Filament\Resources\Pages\EditRecord;

class EditStorageAccount extends EditRecord
{
  protected static string $resource = StorageAccountResource::class;

  /** @param array<string, mixed> $data */
  protected function mutateFormDataBeforeSave(array $data): array
  {
    $data['name'] = trim((string) $data['name']);

    return $data;
  }

  protected function afterSave(): void
  {
    /** @var StorageAccount $account */
    $account = $this->record;

    AuditLog::create([
      'user_id' => auth()->id(),
      'action' => 'storage_account.updated',
      'subject_type' => 'StorageAccount',
      'subject_id' => $account->id,
      'ip_address' => request()->ip(),
      'metadata' => ['name' => $account->name],
    ]);
  }
}
