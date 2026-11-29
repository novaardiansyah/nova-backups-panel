<?php

namespace App\Filament\Resources\BackupProfiles\Pages;

use App\Filament\Resources\BackupProfiles\BackupProfileResource;
use App\Models\AuditLog;
use App\Models\BackupProfile;
use App\Services\BackupProfileSyncService;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class CreateBackupProfile extends CreateRecord
{
  protected static string $resource = BackupProfileResource::class;

  /**
   * @param array<string, mixed> $data
   */
  protected function handleRecordCreation(array $data): Model
  {
    return DB::transaction(function () use ($data): BackupProfile {
      $profile = BackupProfile::create([
        'user_id' => auth()->id(),
        'name' => trim((string) $data['name']),
        'description' => $data['description'] ?? null,
        'agent_id' => (int) $data['agent_id'],
        'is_active' => (bool) ($data['is_active'] ?? true),
      ]);

      app(BackupProfileSyncService::class)->sync($profile, $data, 1, null);

      AuditLog::create([
        'user_id' => auth()->id(),
        'action' => 'backup_profile.created',
        'subject_type' => 'BackupProfile',
        'subject_id' => $profile->id,
        'ip_address' => request()->ip(),
        'metadata' => ['name' => $profile->name],
      ]);

      return $profile;
    });
  }
}
