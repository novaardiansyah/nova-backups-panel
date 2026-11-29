<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApplyUserPreferences
{
  public function handle(Request $request, Closure $next): Response
  {
    $user = $request->user();
    if ($user instanceof User) {
      $user->loadMissing('preference');
      app()->setLocale($user->preferredLocale());
    }

    return $next($request);
  }
}
