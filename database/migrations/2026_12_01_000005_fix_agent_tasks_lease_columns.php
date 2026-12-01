<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
  {
    Schema::table('agent_tasks', function (Blueprint $table): void {
      if (Schema::hasColumn('agent_tasks', 'leased_until')) {
        $table->dropColumn('leased_until');
      }
      if (! Schema::hasColumn('agent_tasks', 'lease_expires_at')) {
        $table->dateTime('lease_expires_at')->nullable()->after('lease_token');
      }
      if (! Schema::hasColumn('agent_tasks', 'started_at')) {
        $table->dateTime('started_at')->nullable()->after('lease_expires_at');
      }
    });
  }

  public function down(): void
  {
    Schema::table('agent_tasks', function (Blueprint $table): void {
      if (Schema::hasColumn('agent_tasks', 'lease_expires_at')) {
        $table->dropColumn('lease_expires_at');
      }
      if (Schema::hasColumn('agent_tasks', 'started_at')) {
        $table->dropColumn('started_at');
      }
      if (! Schema::hasColumn('agent_tasks', 'leased_until')) {
        $table->dateTime('leased_until')->nullable();
      }
    });
  }
};
