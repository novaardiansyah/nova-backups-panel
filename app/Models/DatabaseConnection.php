<?php

namespace App\Models;

use App\Observers\UidObserver;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[ObservedBy([UidObserver::class])]
#[Fillable(['uid', 'user_id', 'name', 'driver', 'host', 'port', 'container_name', 'username', 'password_ciphertext', 'mssql_backup_path'])]
#[Hidden(['password_ciphertext'])]
class DatabaseConnection extends Model
{
  use SoftDeletes;

  protected function casts(): array
  {
    return [
      'port' => 'integer',
      'password_ciphertext' => 'encrypted',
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

  /** @return HasMany<BackupDatabaseSource, $this> */
  public function backupDatabaseSources(): HasMany
  {
    return $this->hasMany(BackupDatabaseSource::class);
  }
}
