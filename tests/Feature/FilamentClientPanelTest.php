<?php

use App\Models\ActivityLog;
use App\Models\Agent;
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
  $this->actingAs($user)->get('/client/activity-logs')->assertOk();
  $this->actingAs($user)->get('/client/account-settings')->assertOk();
});

test('activity observer logs created and updated model events', function () {
  $user = User::factory()->create([
    'email_verified_at' => now(),
  ]);

  $this->actingAs($user);

  $agent = Agent::create([
    'name' => 'Primary Agent',
    'hostname' => 'srv-01.local',
    'status' => 'offline',
  ]);

  $agent->update(['name' => 'Primary Agent Updated']);

  $createdLog = ActivityLog::query()
    ->where('subject_type', Agent::class)
    ->where('subject_id', $agent->id)
    ->where('event', 'Created')
    ->first();

  $updatedLog = ActivityLog::query()
    ->where('subject_type', Agent::class)
    ->where('subject_id', $agent->id)
    ->where('event', 'Updated')
    ->first();

  expect($createdLog)->not->toBeNull();
  expect($createdLog?->causer_id)->toBe($user->id);
  expect($updatedLog)->not->toBeNull();
  expect($updatedLog?->prev_properties)->toMatchArray(['name' => 'Primary Agent']);
  expect($updatedLog?->properties)->toMatchArray(['name' => 'Primary Agent Updated']);
});

test('users cannot view or edit another users agents or logs', function () {
  $owner = User::factory()->create(['email_verified_at' => now()]);
  $otherUser = User::factory()->create(['email_verified_at' => now()]);

  $agent = Agent::create([
    'user_id' => $owner->id,
    'name' => 'Owner Secret Agent',
    'hostname' => 'owner.local',
    'status' => 'offline',
  ]);

  $this->actingAs($otherUser)
    ->get('/client/agents')
    ->assertOk()
    ->assertDontSee('Owner Secret Agent');

  $this->actingAs($otherUser)
    ->get("/client/agents/{$agent->id}/edit")
    ->assertNotFound();
});
