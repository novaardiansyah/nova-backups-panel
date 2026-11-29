<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('unauthenticated users are redirected from filament client panel to svelte login', function () {
  $this->get('/client')->assertRedirect(route('login'));
});

test('verified users can access filament client panel pages', function () {
  $user = User::factory()->create([
    'email_verified_at' => now(),
  ]);

  $this->actingAs($user)->get('/client')->assertOk();
  $this->actingAs($user)->get('/client/agents')->assertOk();
  $this->actingAs($user)->get('/client/storage-accounts')->assertOk();
  $this->actingAs($user)->get('/client/backup-profiles')->assertOk();
  $this->actingAs($user)->get('/client/backup-runs')->assertOk();
  $this->actingAs($user)->get('/client/audit-logs')->assertOk();
  $this->actingAs($user)->get('/client/account-settings')->assertOk();
});
