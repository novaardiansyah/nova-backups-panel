<?php

namespace App\Models;

use App\Observers\UidObserver;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

#[ObservedBy([UidObserver::class])]
#[Fillable(['uid', 'agent_id', 'token_hash', 'expires_at', 'revoked_at'])]
#[Hidden(['token_hash'])]
class AgentCredential extends Model
{
  public $timestamps = false;

  protected function casts(): array
  {
    return [
      'expires_at' => 'datetime',
      'revoked_at' => 'datetime',
    ];
  }

  /** @return BelongsTo<Agent, $this> */
  public function agent(): BelongsTo
  {
    return $this->belongsTo(Agent::class);
  }

  public static function generateApiKey(int $userId): string
  {
    $uuid = str_replace('-', '', (string) Str::uuid7());

    return 'NB' . now()->format('ymd') . $userId . '-' . $uuid;
  }

  public static function issueForAgent(Agent $agent, int $userId): string
  {
    static::query()
      ->where('agent_id', $agent->id)
      ->whereNull('revoked_at')
      ->update(['revoked_at' => now()]);

    $apiKey = static::generateApiKey($userId);

    static::create([
      'agent_id' => $agent->id,
      'token_hash' => hash('sha256', $apiKey),
      'expires_at' => now()->addYear(),
    ]);

    return $apiKey;
  }
}
