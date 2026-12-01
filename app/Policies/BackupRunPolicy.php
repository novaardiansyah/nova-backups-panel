<?php

namespace App\Policies;

use App\Models\BackupRun;
use App\Models\User;

class BackupRunPolicy
{
  public function viewAny(User $user): bool
  {
    return $user->hasVerifiedEmail();
  }

  public function view(User $user, BackupRun $backupRun): bool
  {
    return (int) $backupRun->backupSchedule()->withTrashed()->first()?->user_id === (int) $user->id;
  }

  public function create(User $user): bool
  {
    return false;
  }

  public function update(User $user, BackupRun $backupRun): bool
  {
    return (int) $backupRun->backupSchedule()->withTrashed()->first()?->user_id === (int) $user->id;
  }

  public function delete(User $user, BackupRun $backupRun): bool
  {
    return false;
  }

  public function restore(User $user, BackupRun $backupRun): bool
  {
    return false;
  }

  public function forceDelete(User $user, BackupRun $backupRun): bool
  {
    return false;
  }
}
