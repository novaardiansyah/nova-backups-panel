<?php

namespace App\Policies;

use App\Models\Agent;
use App\Models\User;

class AgentPolicy
{
  public function viewAny(User $user): bool
  {
    return $user->hasVerifiedEmail();
  }

  public function view(User $user, Agent $agent): bool
  {
    return (int) $agent->user_id === (int) $user->id;
  }

  public function create(User $user): bool
  {
    return $user->hasVerifiedEmail();
  }

  public function update(User $user, Agent $agent): bool
  {
    return (int) $agent->user_id === (int) $user->id;
  }

  public function delete(User $user, Agent $agent): bool
  {
    return (int) $agent->user_id === (int) $user->id;
  }

  public function restore(User $user, Agent $agent): bool
  {
    return (int) $agent->user_id === (int) $user->id;
  }

  public function forceDelete(User $user, Agent $agent): bool
  {
    return (int) $agent->user_id === (int) $user->id;
  }
}
