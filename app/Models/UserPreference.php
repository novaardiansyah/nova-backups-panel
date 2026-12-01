<?php

namespace App\Models;

use App\Models\Concerns\HasUid;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'uid', 'theme', 'locale', 'encrypt_archive', 'encrypt_file_names', 'archive_password'])]
#[Hidden(['archive_password'])]
class UserPreference extends Model
{
  use HasUid;

  protected function casts(): array
  {
    return [
      'encrypt_archive' => 'boolean',
      'encrypt_file_names' => 'boolean',
      'archive_password' => 'encrypted',
    ];
  }

  /** @return BelongsTo<User, $this> */
  public function user(): BelongsTo
  {
    return $this->belongsTo(User::class);
  }
}
