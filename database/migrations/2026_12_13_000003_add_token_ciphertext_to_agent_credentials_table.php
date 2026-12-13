<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
  {
    if (! Schema::hasColumn('agent_credentials', 'token_ciphertext')) {
      Schema::table('agent_credentials', function (Blueprint $table): void {
        $table->text('token_ciphertext')->nullable()->after('token_hash');
      });
    }
  }

  public function down(): void
  {
    if (Schema::hasColumn('agent_credentials', 'token_ciphertext')) {
      Schema::table('agent_credentials', function (Blueprint $table): void {
        $table->dropColumn('token_ciphertext');
      });
    }
  }
};
