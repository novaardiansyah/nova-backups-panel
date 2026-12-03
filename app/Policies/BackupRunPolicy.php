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
    return $this->ownsRun($user, $backupRun);
  }

  public function create(User $user): bool
  {
    return false;
  }

  public function update(User $user, BackupRun $backupRun): bool
  {
    return $this->ownsRun($user, $backupRun);
  }

  public function delete(User $user, BackupRun $backupRun): bool
  {
    return $this->ownsRun($user, $backupRun);
  }

  public function restore(User $user, BackupRun $backupRun): bool
  {
    return $this->ownsRun($user, $backupRun);
  }

  public function forceDelete(User $user, BackupRun $backupRun): bool
  {
    return false;
  }

  private function ownsRun(User $user, BackupRun $backupRun): bool
  {
    return (int) $backupRun->backupSchedule()->withTrashed()->first()?->user_id === (int) $user->id;
  }
}
