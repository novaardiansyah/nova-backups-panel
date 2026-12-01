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
#[Fillable(['uid', 'user_id', 'name', 'hostname', 'status', 'agent_version', 'last_seen_at'])]
class Agent extends Model
{
  use SoftDeletes;

  protected function casts(): array
  {
    return [
      'last_seen_at' => 'datetime',
      'created_at' => 'datetime',
      'updated_at' => 'datetime',
      'deleted_at' => 'datetime',
    ];
  }

  /** @return BelongsTo<User, $this> */
  public function user(): BelongsTo
  {
    return $this->belongsTo(User::class);
  }

  /** @return HasMany<AgentCredential, $this> */
  public function credentials(): HasMany
  {
    return $this->hasMany(AgentCredential::class);
  }

  /** @return HasMany<BackupSchedule, $this> */
  public function backupSchedules(): HasMany
  {
    return $this->hasMany(BackupSchedule::class);
  }

  /** @return HasMany<BackupRun, $this> */
  public function backupRuns(): HasMany
  {
    return $this->hasMany(BackupRun::class);
  }

  /** @return HasMany<AgentTask, $this> */
  public function tasks(): HasMany
  {
    return $this->hasMany(AgentTask::class);
  }

  /** @return HasMany<AgentEvent, $this> */
  public function events(): HasMany
  {
    return $this->hasMany(AgentEvent::class);
  }
}
