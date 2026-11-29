<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
  {
    Schema::table('agents', function (Blueprint $table) {
      $table->foreignId('user_id')->nullable()->after('uuid')->constrained('users')->noActionOnDelete();
      $table->index('user_id');
    });

    Schema::table('storage_accounts', function (Blueprint $table) {
      $table->foreignId('user_id')->nullable()->after('uuid')->constrained('users')->noActionOnDelete();
      $table->index('user_id');
    });

    Schema::table('backup_profiles', function (Blueprint $table) {
      $table->foreignId('user_id')->nullable()->after('uuid')->constrained('users')->noActionOnDelete();
      $table->index('user_id');
    });
  }

  public function down(): void
  {
    Schema::table('backup_profiles', function (Blueprint $table) {
      $table->dropForeign(['user_id']);
      $table->dropIndex(['user_id']);
      $table->dropColumn('user_id');
    });

    Schema::table('storage_accounts', function (Blueprint $table) {
      $table->dropForeign(['user_id']);
      $table->dropIndex(['user_id']);
      $table->dropColumn('user_id');
    });

    Schema::table('agents', function (Blueprint $table) {
      $table->dropForeign(['user_id']);
      $table->dropIndex(['user_id']);
      $table->dropColumn('user_id');
    });
  }
};
