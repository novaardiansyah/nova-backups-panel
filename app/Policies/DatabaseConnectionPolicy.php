<?php

namespace App\Policies;

use App\Models\DatabaseConnection;
use App\Models\User;

class DatabaseConnectionPolicy
{
  public function viewAny(User $user): bool
  {
    return $user->hasVerifiedEmail();
  }

  public function view(User $user, DatabaseConnection $databaseConnection): bool
  {
    return (int) $databaseConnection->user_id === (int) $user->id;
  }

  public function create(User $user): bool
  {
    return $user->hasVerifiedEmail();
  }

  public function update(User $user, DatabaseConnection $databaseConnection): bool
  {
    return (int) $databaseConnection->user_id === (int) $user->id;
  }

  public function delete(User $user, DatabaseConnection $databaseConnection): bool
  {
    return (int) $databaseConnection->user_id === (int) $user->id;
  }

  public function restore(User $user, DatabaseConnection $databaseConnection): bool
  {
    return (int) $databaseConnection->user_id === (int) $user->id;
  }

  public function forceDelete(User $user, DatabaseConnection $databaseConnection): bool
  {
    return (int) $databaseConnection->user_id === (int) $user->id;
  }
}
