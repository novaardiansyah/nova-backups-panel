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
    return $backupProfile->user_id === $user->id;
  }

  public function create(User $user): bool
  {
    return $user->hasVerifiedEmail();
  }

  public function update(User $user, BackupProfile $backupProfile): bool
  {
    return $backupProfile->user_id === $user->id;
  }

  public function delete(User $user, BackupProfile $backupProfile): bool
  {
    return $backupProfile->user_id === $user->id;
  }
}
