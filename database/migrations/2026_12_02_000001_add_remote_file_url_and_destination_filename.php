<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
  {
    if (! Schema::hasColumn('backup_uploads', 'remote_file_url')) {
      Schema::table('backup_uploads', function (Blueprint $table): void {
        $table->string('remote_file_url', 1000)->nullable()->after('remote_file_id');
      });
    }

    if (! Schema::hasColumn('backup_schedule_destinations', 'filename')) {
      Schema::table('backup_schedule_destinations', function (Blueprint $table): void {
        $table->string('filename', 150)->nullable()->after('remote_folder_id');
      });
    }

    if (! Schema::hasColumn('backup_run_destinations', 'filename')) {
      Schema::table('backup_run_destinations', function (Blueprint $table): void {
        $table->string('filename', 150)->nullable()->after('remote_folder_id');
      });
    }
  }

  public function down(): void
  {
    if (Schema::hasColumn('backup_run_destinations', 'filename')) {
      Schema::table('backup_run_destinations', function (Blueprint $table): void {
        $table->dropColumn('filename');
      });
    }

    if (Schema::hasColumn('backup_schedule_destinations', 'filename')) {
      Schema::table('backup_schedule_destinations', function (Blueprint $table): void {
        $table->dropColumn('filename');
      });
    }

    if (Schema::hasColumn('backup_uploads', 'remote_file_url')) {
      Schema::table('backup_uploads', function (Blueprint $table): void {
        $table->dropColumn('remote_file_url');
      });
    }
  }
};
