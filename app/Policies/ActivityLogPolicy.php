<?php

namespace App\Policies;

use App\Models\ActivityLog;
use App\Models\Agent;
use App\Models\User;

class ActivityLogPolicy
{
  public function viewAny(User $user): bool
  {
    return $user->hasVerifiedEmail();
  }

  public function view(User $user, ActivityLog $activityLog): bool
  {
    if ($activityLog->causer_type === User::class && (int) $activityLog->causer_id === $user->id) {
      return true;
    }

    return $activityLog->subject_type === Agent::class
      && Agent::query()->where('id', $activityLog->subject_id)->where('user_id', $user->id)->exists();
  }

  public function create(User $user): bool
  {
    return false;
  }

  public function update(User $user, ActivityLog $activityLog): bool
  {
    return false;
  }

  public function delete(User $user, ActivityLog $activityLog): bool
  {
    return false;
  }
}
