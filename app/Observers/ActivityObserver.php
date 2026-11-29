<?php

namespace App\Observers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ActivityObserver
{
  public function created(Model $model): void
  {
    $this->record('Created', $model);
  }

  public function updated(Model $model): void
  {
    $this->record('Updated', $model);
  }

  public function deleted(Model $model): void
  {
    $this->record('Deleted', $model);
  }

  public function restored(Model $model): void
  {
    $this->record('Restored', $model);
  }

  public function forceDeleted(Model $model): void
  {
    $this->record('Force Deleted', $model);
  }

  private function record(string $event, Model $model): void
  {
    if ($model instanceof ActivityLog) {
      return;
    }

    $hidden = $model->getHidden();
    $changes = collect($model->getAttributes())->except($hidden)->all();
    $oldValues = [];

    if ($event === 'Updated') {
      $dirty = collect($model->getDirty())->except($hidden);
      if ($dirty->isEmpty()) {
        return;
      }

      $oldValues = $dirty->mapWithKeys(fn (mixed $value, string $key): array => [
        $key => $model->getOriginal($key),
      ])->all();
      $changes = $dirty->all();
    }

    $causer = auth()->user();
    $causerName = $causer instanceof User ? $causer->name : 'System';
    $modelLabel = Str::headline(class_basename($model));

    ActivityLog::create([
      'log_name' => 'Resource',
      'description' => "{$modelLabel} {$event} by {$causerName}",
      'event' => $event,
      'subject_type' => $model::class,
      'subject_id' => $model->getKey(),
      'causer_type' => $causer instanceof Model ? $causer::class : null,
      'causer_id' => $causer instanceof Model ? $causer->getKey() : null,
      'prev_properties' => $oldValues,
      'properties' => $changes,
      'ip_address' => app()->runningInConsole() ? null : request()->ip(),
      'user_agent' => app()->runningInConsole() ? null : request()->userAgent(),
    ]);
  }
}
