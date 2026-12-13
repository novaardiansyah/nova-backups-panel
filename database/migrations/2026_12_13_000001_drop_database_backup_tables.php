<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
  {
    Schema::dropIfExists('backup_database_sources');

    if (Schema::hasColumn('backup_schedules', 'source_type')) {
      Schema::table('backup_schedules', function (Blueprint $table): void {
        $table->dropColumn('source_type');
      });
    }

    Schema::dropIfExists('database_connections');
  }

  public function down(): void
  {
    if (! Schema::hasTable('database_connections')) {
      Schema::create('database_connections', function (Blueprint $table): void {
        $table->id();
        $table->uuid('uid')->unique();
        $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
        $table->string('name', 150);
        $table->string('driver', 20);
        $table->string('host', 255);
        $table->unsignedInteger('port')->default(3306);
        $table->string('container_name', 150)->nullable();
        $table->string('username', 150);
        $table->text('password_ciphertext');
        $table->string('mssql_backup_path', 500)->nullable();
        $table->dateTime('created_at')->nullable();
        $table->dateTime('updated_at')->nullable();
        $table->dateTime('deleted_at')->nullable();
      });
    }

    if (! Schema::hasColumn('backup_schedules', 'source_type')) {
      Schema::table('backup_schedules', function (Blueprint $table): void {
        $table->string('source_type', 20)->default('files')->after('agent_id');
      });
    }

    if (! Schema::hasTable('backup_database_sources')) {
      Schema::create('backup_database_sources', function (Blueprint $table): void {
        $table->id();
        $table->uuid('uid')->unique();
        $table->foreignId('backup_schedule_id')->constrained('backup_schedules')->cascadeOnDelete();
        $table->foreignId('database_connection_id')->constrained('database_connections')->noActionOnDelete();
        $table->string('database_name', 150)->nullable();
        $table->boolean('is_active')->default(true);
      });
    }
  }
};
