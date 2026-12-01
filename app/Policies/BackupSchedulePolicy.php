<?php

namespace App\Policies;

use App\Models\BackupSchedule;
use App\Models\User;

class BackupSchedulePolicy
{
  public function viewAny(User $user): bool
  {
    return $user->hasVerifiedEmail();
  }

  public function view(User $user, BackupSchedule $backupSchedule): bool
  {
    return (int) $backupSchedule->user_id === (int) $user->id;
  }

  public function create(User $user): bool
  {
    return $user->hasVerifiedEmail();
  }

  public function update(User $user, BackupSchedule $backupSchedule): bool
  {
    return (int) $backupSchedule->user_id === (int) $user->id;
  }

  public function delete(User $user, BackupSchedule $backupSchedule): bool
  {
    return (int) $backupSchedule->user_id === (int) $user->id;
  }

  public function restore(User $user, BackupSchedule $backupSchedule): bool
  {
    return (int) $backupSchedule->user_id === (int) $user->id;
  }

  public function forceDelete(User $user, BackupSchedule $backupSchedule): bool
  {
    return (int) $backupSchedule->user_id === (int) $user->id;
  }
}
