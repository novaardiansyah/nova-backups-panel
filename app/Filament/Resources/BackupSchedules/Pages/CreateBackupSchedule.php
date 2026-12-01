<?php

namespace App\Filament\Resources\BackupSchedules\Pages;

use App\Filament\Resources\BackupSchedules\BackupScheduleResource;
use App\Models\BackupSchedule;
use App\Services\BackupScheduleSyncService;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class CreateBackupSchedule extends CreateRecord
{
  protected static string $resource = BackupScheduleResource::class;

  /**
   * @param array<string, mixed> $data
   */
  protected function handleRecordCreation(array $data): Model
  {
    return DB::transaction(function () use ($data): BackupSchedule {
      $schedule = BackupSchedule::create([
        'user_id' => auth()->id(),
        'name' => trim((string) $data['name']),
        'description' => $data['description'] ?? null,
        'agent_id' => (int) $data['agent_id'],
        'source_type' => (string) ($data['source_type'] ?? 'files'),
        'is_active' => (bool) ($data['is_active'] ?? true),
      ]);

      app(BackupScheduleSyncService::class)->sync($schedule, $data, 1);

      return $schedule;
    });
  }
}
