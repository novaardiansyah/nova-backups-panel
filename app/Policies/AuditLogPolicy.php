<?php

namespace App\Policies;

use App\Models\AuditLog;
use App\Models\User;

class AuditLogPolicy
{
  public function viewAny(User $user): bool
  {
    return $user->hasVerifiedEmail();
  }

  public function view(User $user, AuditLog $auditLog): bool
  {
    return (int) $auditLog->user_id === (int) $user->id;
  }

  public function create(User $user): bool
  {
    return false;
  }

  public function update(User $user, AuditLog $auditLog): bool
  {
    return false;
  }

  public function delete(User $user, AuditLog $auditLog): bool
  {
    return false;
  }
}
