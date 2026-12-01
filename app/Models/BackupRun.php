<?php

namespace App\Models;

use App\Observers\UidObserver;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[ObservedBy([UidObserver::class])]
#[Fillable(['uid', 'backup_schedule_id', 'schedule_version_id', 'agent_id', 'trigger_type', 'status', 'started_at', 'completed_at', 'error_message'])]
class BackupRun extends Model
{
  use SoftDeletes;

  protected function casts(): array
  {
    return [
      'started_at' => 'datetime',
      'completed_at' => 'datetime',
      'created_at' => 'datetime',
      'updated_at' => 'datetime',
      'deleted_at' => 'datetime',
    ];
  }

  /** @return BelongsTo<BackupSchedule, $this> */
  public function backupSchedule(): BelongsTo
  {
    return $this->belongsTo(BackupSchedule::class);
  }

  /** @return BelongsTo<BackupScheduleVersion, $this> */
  public function scheduleVersion(): BelongsTo
  {
    return $this->belongsTo(BackupScheduleVersion::class, 'schedule_version_id');
  }

  /** @return BelongsTo<Agent, $this> */
  public function agent(): BelongsTo
  {
    return $this->belongsTo(Agent::class);
  }

  /** @return HasMany<BackupRunDestination, $this> */
  public function destinations(): HasMany
  {
    return $this->hasMany(BackupRunDestination::class);
  }

  /** @return HasMany<BackupRunAttempt, $this> */
  public function attempts(): HasMany
  {
    return $this->hasMany(BackupRunAttempt::class);
  }

  /** @return HasMany<BackupArtifact, $this> */
  public function artifacts(): HasMany
  {
    return $this->hasMany(BackupArtifact::class);
  }

  /** @return HasMany<AgentTask, $this> */
  public function tasks(): HasMany
  {
    return $this->hasMany(AgentTask::class);
  }
}
