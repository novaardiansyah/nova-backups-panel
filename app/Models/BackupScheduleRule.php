<?php

namespace App\Models;

use App\Observers\UidObserver;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[ObservedBy([UidObserver::class])]
#[Fillable(['uid', 'backup_schedule_id', 'schedule_type', 'cron_expression', 'timezone', 'next_run_at', 'is_enabled'])]
class BackupScheduleRule extends Model
{
  public $timestamps = false;

  protected function casts(): array
  {
    return [
      'next_run_at' => 'datetime',
      'is_enabled' => 'boolean',
    ];
  }

  /** @return BelongsTo<BackupSchedule, $this> */
  public function backupSchedule(): BelongsTo
  {
    return $this->belongsTo(BackupSchedule::class);
  }
}
