<?php

namespace App\Models;

use App\Observers\UidObserver;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[ObservedBy([UidObserver::class])]
#[Fillable(['uid', 'backup_schedule_id', 'database_connection_id', 'database_name', 'is_active'])]
class BackupDatabaseSource extends Model
{
  public $timestamps = false;

  protected function casts(): array
  {
    return [
      'is_active' => 'boolean',
    ];
  }

  /** @return BelongsTo<BackupSchedule, $this> */
  public function backupSchedule(): BelongsTo
  {
    return $this->belongsTo(BackupSchedule::class);
  }

  /** @return BelongsTo<DatabaseConnection, $this> */
  public function databaseConnection(): BelongsTo
  {
    return $this->belongsTo(DatabaseConnection::class);
  }
}
