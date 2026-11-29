<?php

namespace App\Filament\Resources\BackupProfiles\Pages;

use App\Filament\Resources\BackupProfiles\BackupProfileResource;
use App\Models\AuditLog;
use App\Models\BackupProfile;
use App\Models\BackupProfileVersion;
use App\Services\BackupProfileSyncService;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class EditBackupProfile extends EditRecord
{
  protected static string $resource = BackupProfileResource::class;

  /**
   * @param array<string, mixed> $data
   * @return array<string, mixed>
   */
  protected function mutateFormDataBeforeFill(array $data): array
  {
    /** @var BackupProfile $profile */
    $profile = $this->record;
    $profile->loadMissing(['versions', 'sources.exclusions', 'destinations', 'schedules']);

    /** @var BackupProfileVersion|null $latest */
    $latest = $profile->versions->sortByDesc('version')->first();
    $schedule = $profile->schedules->first();

    $data['encrypt_archive'] = $latest->encrypt_archive ?? true;
    $data['encrypt_file_names'] = $latest->encrypt_file_names ?? true;
    $data['compression_level'] = $latest->compression_level ?? 5;
    $data['keep_local_default'] = $latest->keep_local_default ?? false;
    $data['sources'] = $profile->sources->map(fn ($source) => [
      'name' => $source->name,
      'path' => $source->path,
      'exclusions' => $source->exclusions->pluck('pattern')->values()->all(),
    ])->values()->all();
    $data['destinations'] = $profile->destinations->map(fn ($dest) => [
      'storage_account_id' => $dest->storage_account_id,
      'remote_folder_id' => $dest->remote_folder_id,
      'is_required' => $dest->is_required,
    ])->values()->all();
    $data['schedule_enabled'] = $schedule->is_enabled ?? false;
    $data['schedule_type'] = $schedule->schedule_type ?? 'daily';
    $data['cron_expression'] = $schedule->cron_expression ?? '0 2 * * *';
    $data['timezone'] = $schedule->timezone ?? 'Asia/Jakarta';

    return $data;
  }

  /**
   * @param array<string, mixed> $data
   */
  protected function handleRecordUpdate(Model $record, array $data): Model
  {
    /** @var BackupProfile $profile */
    $profile = $record;

    return DB::transaction(function () use ($profile, $data): BackupProfile {
      $profile->update([
        'name' => trim((string) $data['name']),
        'description' => $data['description'] ?? null,
        'agent_id' => (int) $data['agent_id'],
        'is_active' => (bool) ($data['is_active'] ?? true),
      ]);

      /** @var BackupProfileVersion|null $latest */
      $latest = $profile->versions()->orderByDesc('version')->first();
      $nextVersion = ($latest->version ?? 0) + 1;

      app(BackupProfileSyncService::class)->sync($profile, $data, $nextVersion, $latest?->password_ciphertext);

      AuditLog::create([
        'user_id' => auth()->id(),
        'action' => 'backup_profile.updated',
        'subject_type' => 'BackupProfile',
        'subject_id' => $profile->id,
        'ip_address' => request()->ip(),
        'metadata' => ['name' => $profile->name, 'version' => $nextVersion],
      ]);

      return $profile;
    });
  }
}
