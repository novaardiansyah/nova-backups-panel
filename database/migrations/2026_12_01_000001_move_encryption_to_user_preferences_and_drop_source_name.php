<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
  {
    Schema::table('user_preferences', function (Blueprint $table): void {
      if (! Schema::hasColumn('user_preferences', 'encrypt_archive')) {
        $table->boolean('encrypt_archive')->default(true)->after('locale');
      }
      if (! Schema::hasColumn('user_preferences', 'encrypt_file_names')) {
        $table->boolean('encrypt_file_names')->default(true)->after('encrypt_archive');
      }
      if (! Schema::hasColumn('user_preferences', 'archive_password')) {
        $table->text('archive_password')->nullable()->after('encrypt_file_names');
      }
    });

    if (Schema::hasColumn('backup_sources', 'name')) {
      Schema::table('backup_sources', function (Blueprint $table): void {
        $table->dropColumn('name');
      });
    }

    $versionCols = array_values(array_filter(
      ['encrypt_archive', 'encrypt_file_names', 'password_ciphertext'],
      fn (string $col): bool => Schema::hasColumn('backup_profile_versions', $col),
    ));

    if ($versionCols !== []) {
      Schema::table('backup_profile_versions', function (Blueprint $table) use ($versionCols): void {
        $table->dropColumn($versionCols);
      });
    }
  }

  public function down(): void
  {
    Schema::table('backup_profile_versions', function (Blueprint $table): void {
      if (! Schema::hasColumn('backup_profile_versions', 'encrypt_archive')) {
        $table->boolean('encrypt_archive')->default(true);
      }
      if (! Schema::hasColumn('backup_profile_versions', 'encrypt_file_names')) {
        $table->boolean('encrypt_file_names')->default(true);
      }
      if (! Schema::hasColumn('backup_profile_versions', 'password_ciphertext')) {
        $table->text('password_ciphertext')->nullable();
      }
    });

    if (! Schema::hasColumn('backup_sources', 'name')) {
      Schema::table('backup_sources', function (Blueprint $table): void {
        $table->string('name', 150)->default('');
      });
    }

    $prefCols = array_values(array_filter(
      ['encrypt_archive', 'encrypt_file_names', 'archive_password'],
      fn (string $col): bool => Schema::hasColumn('user_preferences', $col),
    ));

    if ($prefCols !== []) {
      Schema::table('user_preferences', function (Blueprint $table) use ($prefCols): void {
        $table->dropColumn($prefCols);
      });
    }
  }
};
