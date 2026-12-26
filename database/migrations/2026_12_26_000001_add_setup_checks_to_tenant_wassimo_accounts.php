<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tenant_wassimo_accounts', function (Blueprint $table) {
            $table->timestamp('connection_tested_at')->nullable();
            $table->timestamp('webhook_tested_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('tenant_wassimo_accounts', function (Blueprint $table) {
            $table->dropColumn(['connection_tested_at', 'webhook_tested_at']);
        });
    }
};
