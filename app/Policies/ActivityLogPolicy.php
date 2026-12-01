<?php

namespace App\Policies;

use App\Models\ActivityLog;
use App\Models\User;

class ActivityLogPolicy
{
  public function viewAny(User $user): bool
  {
    return $user->hasVerifiedEmail();
  }

  public function view(User $user, ActivityLog $activityLog): bool
  {
    return $activityLog->causer_type === User::class && (int) $activityLog->causer_id === $user->id;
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
