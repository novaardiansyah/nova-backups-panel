<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property array<string, mixed>|null $prev_properties
 * @property array<string, mixed>|null $properties
 */
#[Fillable(['log_name', 'description', 'subject_id', 'subject_type', 'event', 'causer_id', 'causer_type', 'prev_properties', 'properties', 'batch_uuid', 'ip_address', 'user_agent'])]
class ActivityLog extends Model
{
  use SoftDeletes;

  protected $table = 'activity_logs';

  /** @return array<string, string> */
  protected function casts(): array
  {
    return [
      'prev_properties' => 'array',
      'properties' => 'array',
    ];
  }

  /** @return MorphTo<Model, $this> */
  public function subject(): MorphTo
  {
    return $this->morphTo();
  }

  /** @return MorphTo<Model, $this> */
  public function causer(): MorphTo
  {
    return $this->morphTo();
  }

  public static function getEventColor(?string $event): string
  {
    $colors = [
      'Updated' => 'info',
      'Created' => 'success',
      'Deleted' => 'danger',
      'Force Deleted' => 'danger',
      'Restored' => 'warning',
    ];

    return $colors[$event ?? ''] ?? 'primary';
  }

  public static function getLognameColor(?string $logName): string
  {
    $colors = [
      'Resource' => 'primary',
      'Notification' => 'success',
      'Console' => 'warning',
    ];

    return $colors[$logName ?? ''] ?? 'primary';
  }

  /** @return array<string, mixed>|null */
  public function getPropertiesStrAttribute(): ?array
  {
    return $this->formatPropertiesForDisplay($this->properties);
  }

  /** @return array<string, mixed>|null */
  public function getPrevPropertiesStrAttribute(): ?array
  {
    return $this->formatPropertiesForDisplay($this->prev_properties);
  }

  /**
   * @param array<string, mixed>|null $data
   * @return array<string, mixed>|null
   */
  private function formatPropertiesForDisplay(?array $data): ?array
  {
    if (! $data) {
      return null;
    }

    $result = [];
    foreach ($data as $key => $value) {
      $result[(string) $key] = is_array($value)
        ? json_encode($value, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
        : $value;
    }

    return $result;
  }
}
