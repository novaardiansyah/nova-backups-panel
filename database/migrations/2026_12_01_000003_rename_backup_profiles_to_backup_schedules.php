<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
  {
    Schema::dropIfExists('backup_job_events');
    Schema::dropIfExists('agent_tasks');
    Schema::dropIfExists('backup_uploads');
    Schema::dropIfExists('backup_artifacts');
    Schema::dropIfExists('backup_run_attempts');
    Schema::dropIfExists('backup_run_destinations');
    Schema::dropIfExists('backup_runs');
    Schema::dropIfExists('backup_schedule_rules');
    Schema::dropIfExists('backup_schedules');
    Schema::dropIfExists('backup_schedule_destinations');
    Schema::dropIfExists('backup_profile_destinations');
    Schema::dropIfExists('backup_exclusions');
    Schema::dropIfExists('backup_sources');
    Schema::dropIfExists('backup_schedule_versions');
    Schema::dropIfExists('backup_profile_versions');
    Schema::dropIfExists('backup_profiles');

    Schema::create('backup_schedules', function (Blueprint $table): void {
      $table->id();
      $table->uuid('uid')->unique();
      $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
      $table->foreignId('agent_id')->constrained('agents')->noActionOnDelete();
      $table->string('name', 150);
      $table->text('description')->nullable();
      $table->boolean('is_active')->default(true);
      $table->dateTime('created_at')->nullable();
      $table->dateTime('updated_at')->nullable();
      $table->dateTime('deleted_at')->nullable();
    });

    Schema::create('backup_schedule_versions', function (Blueprint $table): void {
      $table->id();
      $table->uuid('uid')->unique();
      $table->foreignId('backup_schedule_id')->constrained('backup_schedules')->cascadeOnDelete();
      $table->integer('version');
      $table->string('archive_format', 10)->default('rar');
      $table->unsignedTinyInteger('compression_level')->default(3);
      $table->boolean('keep_local_default')->default(false);
      $table->text('configuration')->nullable();
      $table->dateTime('created_at')->nullable();

      $table->unique(['backup_schedule_id', 'version']);
    });

    Schema::create('backup_sources', function (Blueprint $table): void {
      $table->id();
      $table->uuid('uid')->unique();
      $table->foreignId('backup_schedule_id')->constrained('backup_schedules')->cascadeOnDelete();
      $table->string('path', 1000);
      $table->boolean('is_active')->default(true);
    });

    Schema::create('backup_exclusions', function (Blueprint $table): void {
      $table->id();
      $table->uuid('uid')->unique();
      $table->foreignId('backup_source_id')->constrained('backup_sources')->cascadeOnDelete();
      $table->string('pattern', 1000);
      $table->string('pattern_type', 20)->default('glob');
    });

    Schema::create('backup_schedule_destinations', function (Blueprint $table): void {
      $table->id();
      $table->uuid('uid')->unique();
      $table->foreignId('backup_schedule_id')->constrained('backup_schedules')->cascadeOnDelete();
      $table->foreignId('storage_account_id')->constrained('storage_accounts')->noActionOnDelete();
      $table->string('remote_folder_id', 255);
      $table->boolean('is_required')->default(true);
    });

    Schema::create('backup_schedule_rules', function (Blueprint $table): void {
      $table->id();
      $table->uuid('uid')->unique();
      $table->foreignId('backup_schedule_id')->constrained('backup_schedules')->cascadeOnDelete();
      $table->string('schedule_type', 20)->default('daily');
      $table->string('cron_expression', 100);
      $table->string('timezone', 100)->default('Asia/Jakarta');
      $table->dateTime('next_run_at')->nullable();
      $table->boolean('is_enabled')->default(true);
    });

    Schema::create('backup_runs', function (Blueprint $table): void {
      $table->id();
      $table->uuid('uid')->unique();
      $table->foreignId('backup_schedule_id')->constrained('backup_schedules')->noActionOnDelete();
      $table->foreignId('schedule_version_id')->constrained('backup_schedule_versions')->noActionOnDelete();
      $table->foreignId('agent_id')->constrained('agents')->noActionOnDelete();
      $table->string('trigger_type', 20)->default('scheduled');
      $table->string('status', 20)->default('pending');
      $table->dateTime('started_at')->nullable();
      $table->dateTime('completed_at')->nullable();
      $table->text('error_message')->nullable();
      $table->dateTime('created_at')->nullable();
      $table->dateTime('updated_at')->nullable();
      $table->dateTime('deleted_at')->nullable();
    });

    Schema::create('backup_run_destinations', function (Blueprint $table): void {
      $table->id();
      $table->uuid('uid')->unique();
      $table->foreignId('backup_run_id')->constrained('backup_runs')->cascadeOnDelete();
      $table->foreignId('storage_account_id')->constrained('storage_accounts')->noActionOnDelete();
      $table->string('remote_folder_id', 255);
      $table->boolean('is_required')->default(true);
    });

    Schema::create('backup_run_attempts', function (Blueprint $table): void {
      $table->id();
      $table->uuid('uid')->unique();
      $table->foreignId('backup_run_id')->constrained('backup_runs')->cascadeOnDelete();
      $table->integer('attempt_number')->default(1);
      $table->string('status', 20)->default('pending');
      $table->dateTime('started_at')->nullable();
      $table->dateTime('completed_at')->nullable();
      $table->text('error_message')->nullable();
    });

    Schema::create('backup_artifacts', function (Blueprint $table): void {
      $table->id();
      $table->uuid('uid')->unique();
      $table->foreignId('backup_run_id')->constrained('backup_runs')->cascadeOnDelete();
      $table->string('filename', 255);
      $table->string('local_path', 1000)->nullable();
      $table->unsignedBigInteger('file_size')->default(0);
      $table->string('checksum_sha256', 64)->nullable();
      $table->boolean('keep_local')->default(false);
      $table->string('local_status', 20)->default('available');
      $table->dateTime('created_at')->nullable();
    });

    Schema::create('backup_uploads', function (Blueprint $table): void {
      $table->id();
      $table->uuid('uid')->unique();
      $table->foreignId('backup_artifact_id')->constrained('backup_artifacts')->cascadeOnDelete();
      $table->foreignId('storage_account_id')->constrained('storage_accounts')->noActionOnDelete();
      $table->string('status', 20)->default('pending');
      $table->string('remote_file_id', 255)->nullable();
      $table->string('remote_filename', 255)->nullable();
      $table->unsignedBigInteger('uploaded_size')->default(0);
      $table->dateTime('uploaded_at')->nullable();
      $table->text('error_message')->nullable();
    });

    Schema::create('agent_tasks', function (Blueprint $table): void {
      $table->id();
      $table->uuid('uid')->unique();
      $table->foreignId('agent_id')->constrained('agents')->noActionOnDelete();
      $table->foreignId('backup_run_id')->constrained('backup_runs')->cascadeOnDelete();
      $table->string('task_type', 30)->default('create_archive');
      $table->string('status', 20)->default('pending');
      $table->integer('priority')->default(5);
      $table->string('lease_token', 100)->nullable();
      $table->dateTime('lease_expires_at')->nullable();
      $table->integer('attempts')->default(0);
      $table->integer('max_attempts')->default(3);
      $table->text('last_error')->nullable();
      $table->dateTime('started_at')->nullable();
      $table->dateTime('created_at')->nullable();
      $table->dateTime('completed_at')->nullable();

      $table->index(['agent_id', 'status', 'priority']);
    });

    Schema::create('backup_job_events', function (Blueprint $table): void {
      $table->id();
      $table->uuid('uid')->unique();
      $table->foreignId('agent_task_id')->constrained('agent_tasks')->cascadeOnDelete();
      $table->string('event_type', 50);
      $table->text('message');
      $table->text('metadata')->nullable();
      $table->dateTime('created_at')->nullable();
    });
  }

  public function down(): void
  {
    Schema::dropIfExists('backup_job_events');
    Schema::dropIfExists('agent_tasks');
    Schema::dropIfExists('backup_uploads');
    Schema::dropIfExists('backup_artifacts');
    Schema::dropIfExists('backup_run_attempts');
    Schema::dropIfExists('backup_run_destinations');
    Schema::dropIfExists('backup_runs');
    Schema::dropIfExists('backup_schedule_rules');
    Schema::dropIfExists('backup_schedule_destinations');
    Schema::dropIfExists('backup_exclusions');
    Schema::dropIfExists('backup_sources');
    Schema::dropIfExists('backup_schedule_versions');
    Schema::dropIfExists('backup_schedules');
  }
};
