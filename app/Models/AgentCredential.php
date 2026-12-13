<?php

namespace App\Models;

use App\Observers\UidObserver;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

#[ObservedBy([UidObserver::class])]
#[Fillable(['uid', 'agent_id', 'token_hash', 'token_ciphertext', 'expires_at', 'revoked_at'])]
#[Hidden(['token_hash', 'token_ciphertext'])]
class AgentCredential extends Model
{
  public $timestamps = false;

  protected function casts(): array
  {
    return [
      'token_ciphertext' => 'encrypted',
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

  public static function activeForAgent(Agent $agent): ?self
  {
    return static::query()
      ->where('agent_id', $agent->id)
      ->whereNull('revoked_at')
      ->orderByDesc('id')
      ->first();
  }

  public static function issueForAgent(Agent $agent, int $userId, ?DateTimeInterface $expiresAt = null): string
  {
    static::query()
      ->where('agent_id', $agent->id)
      ->whereNull('revoked_at')
      ->update(['revoked_at' => now()]);

    $apiKey = static::generateApiKey($userId);

    static::create([
      'agent_id' => $agent->id,
      'token_hash' => hash('sha256', $apiKey),
      'token_ciphertext' => $apiKey,
      'expires_at' => $expiresAt ?? now()->addYear(),
    ]);

    return $apiKey;
  }
}
