<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
  {
    foreach (['agents', 'storage_accounts', 'backup_profiles'] as $tableName) {
      Schema::table($tableName, function (Blueprint $table) use ($tableName): void {
        if (! Schema::hasColumn($tableName, 'updated_at')) {
          $table->dateTime('updated_at')->nullable()->after('created_at');
        }
        if (! Schema::hasColumn($tableName, 'deleted_at')) {
          $table->dateTime('deleted_at')->nullable();
        }
      });
    }

    Schema::table('backup_runs', function (Blueprint $table): void {
      if (! Schema::hasColumn('backup_runs', 'created_at')) {
        $table->dateTime('created_at')->nullable();
      }
      if (! Schema::hasColumn('backup_runs', 'updated_at')) {
        $table->dateTime('updated_at')->nullable();
      }
      if (! Schema::hasColumn('backup_runs', 'deleted_at')) {
        $table->dateTime('deleted_at')->nullable();
      }
    });
  }

  public function down(): void
  {
    foreach (['agents', 'storage_accounts', 'backup_profiles'] as $tableName) {
      $cols = array_values(array_filter(
        ['updated_at', 'deleted_at'],
        fn (string $col): bool => Schema::hasColumn($tableName, $col),
      ));

      if ($cols !== []) {
        Schema::table($tableName, function (Blueprint $table) use ($cols): void {
          $table->dropColumn($cols);
        });
      }
    }

    $runCols = array_values(array_filter(
      ['created_at', 'updated_at', 'deleted_at'],
      fn (string $col): bool => Schema::hasColumn('backup_runs', $col),
    ));

    if ($runCols !== []) {
      Schema::table('backup_runs', function (Blueprint $table) use ($runCols): void {
        $table->dropColumn($runCols);
      });
    }
  }
};
