<?php

namespace App\Models;

use App\Observers\UidObserver;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

#[ObservedBy([UidObserver::class])]
#[Fillable(['uid', 'user_id', 'name', 'provider', 'account_email', 'status'])]
class StorageAccount extends Model
{
	use SoftDeletes;

	protected function casts(): array
	{
		return [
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

	/** @return HasOne<StorageCredential, $this> */
	public function credential(): HasOne
	{
		return $this->hasOne(StorageCredential::class);
	}

	/** @return HasMany<BackupScheduleDestination, $this> */
	public function scheduleDestinations(): HasMany
	{
		return $this->hasMany(BackupScheduleDestination::class);
	}

	/** @return HasMany<BackupRunDestination, $this> */
	public function runDestinations(): HasMany
	{
		return $this->hasMany(BackupRunDestination::class);
	}

	/** @return HasMany<BackupUpload, $this> */
	public function uploads(): HasMany
	{
		return $this->hasMany(BackupUpload::class);
	}
}
