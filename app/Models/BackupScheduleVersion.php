<?php

namespace App\Models;

use App\Observers\UidObserver;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[ObservedBy([UidObserver::class])]
#[Fillable(['uid', 'backup_schedule_id', 'version', 'archive_format', 'compression_level', 'keep_local_default', 'configuration'])]
class BackupScheduleVersion extends Model
{
  public const ?string UPDATED_AT = null;

  protected function casts(): array
  {
    return [
      'version' => 'integer',
      'compression_level' => 'integer',
      'keep_local_default' => 'boolean',
      'configuration' => 'array',
      'created_at' => 'datetime',
    ];
  }

  /** @return BelongsTo<BackupSchedule, $this> */
  public function backupSchedule(): BelongsTo
  {
    return $this->belongsTo(BackupSchedule::class);
  }

  /** @return HasMany<BackupRun, $this> */
  public function runs(): HasMany
  {
    return $this->hasMany(BackupRun::class, 'schedule_version_id');
  }
}
