<?php

namespace App\Policies;

use App\Models\BackupProfile;
use App\Models\User;

class BackupProfilePolicy
{
  public function viewAny(User $user): bool
  {
    return $user->hasVerifiedEmail();
  }

  public function view(User $user, BackupProfile $backupProfile): bool
  {
    return (int) $backupProfile->user_id === (int) $user->id;
  }

  public function create(User $user): bool
  {
    return $user->hasVerifiedEmail();
  }

  public function update(User $user, BackupProfile $backupProfile): bool
  {
    return (int) $backupProfile->user_id === (int) $user->id;
  }

  public function delete(User $user, BackupProfile $backupProfile): bool
  {
    return (int) $backupProfile->user_id === (int) $user->id;
  }

  public function restore(User $user, BackupProfile $backupProfile): bool
  {
    return (int) $backupProfile->user_id === (int) $user->id;
  }

  public function forceDelete(User $user, BackupProfile $backupProfile): bool
  {
    return (int) $backupProfile->user_id === (int) $user->id;
  }
}
