<?php

namespace App\Policies;

use App\Models\StorageAccount;
use App\Models\User;

class StorageAccountPolicy
{
  public function viewAny(User $user): bool
  {
    return $user->hasVerifiedEmail();
  }

  public function view(User $user, StorageAccount $storageAccount): bool
  {
    return (int) $storageAccount->user_id === (int) $user->id;
  }

  public function create(User $user): bool
  {
    return false;
  }

  public function update(User $user, StorageAccount $storageAccount): bool
  {
    return (int) $storageAccount->user_id === (int) $user->id;
  }

  public function delete(User $user, StorageAccount $storageAccount): bool
  {
    return (int) $storageAccount->user_id === (int) $user->id;
  }

  public function restore(User $user, StorageAccount $storageAccount): bool
  {
    return (int) $storageAccount->user_id === (int) $user->id;
  }

  public function forceDelete(User $user, StorageAccount $storageAccount): bool
  {
    return (int) $storageAccount->user_id === (int) $user->id;
  }
}
