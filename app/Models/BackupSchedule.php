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
#[Fillable(['uid', 'user_id', 'name', 'description', 'agent_id', 'source_type', 'is_active'])]
class BackupSchedule extends Model
{
  use SoftDeletes;

  protected function casts(): array
  {
    return [
      'is_active' => 'boolean',
      'created_at' => 'datetime',
      'updated_at' => 'datetime',
      'deleted_at' => 'datetime',
    ];
  }

  protected static function booted(): void
  {
    static::deleting(function (BackupSchedule $schedule): void {
      AgentTask::query()
        ->whereIn('backup_run_id', $schedule->runs()->select('id'))
        ->where('status', 'pending')
        ->update(['status' => 'cancelled']);
    });
  }

  /** @return BelongsTo<User, $this> */
  public function user(): BelongsTo
  {
    return $this->belongsTo(User::class);
  }

  /** @return BelongsTo<Agent, $this> */
  public function agent(): BelongsTo
  {
    return $this->belongsTo(Agent::class);
  }

  /** @return HasMany<BackupScheduleVersion, $this> */
  public function versions(): HasMany
  {
    return $this->hasMany(BackupScheduleVersion::class);
  }

  /** @return HasMany<BackupSource, $this> */
  public function sources(): HasMany
  {
    return $this->hasMany(BackupSource::class);
  }

  /** @return HasMany<BackupDatabaseSource, $this> */
  public function databaseSources(): HasMany
  {
    return $this->hasMany(BackupDatabaseSource::class);
  }

  /** @return HasMany<BackupScheduleDestination, $this> */
  public function destinations(): HasMany
  {
    return $this->hasMany(BackupScheduleDestination::class);
  }

  /** @return HasMany<BackupScheduleRule, $this> */
  public function rules(): HasMany
  {
    return $this->hasMany(BackupScheduleRule::class);
  }

  /** @return HasMany<BackupRun, $this> */
  public function runs(): HasMany
  {
    return $this->hasMany(BackupRun::class);
  }
}
