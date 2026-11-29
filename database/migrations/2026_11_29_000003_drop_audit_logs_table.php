<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
  {
    Schema::dropIfExists('audit_logs');
  }

  public function down(): void
  {
    // Intentionally left empty; audit_logs was replaced by activity_logs.
  }
};
