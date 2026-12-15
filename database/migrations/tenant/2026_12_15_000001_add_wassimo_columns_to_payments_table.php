<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->string('reference')->nullable()->unique()->after('transaction_ref');
            $table->uuid('wassimo_payment_id')->nullable()->unique()->after('reference');
            $table->uuid('provider_account_id')->nullable()->after('wassimo_payment_id');
            $table->uuid('attempt_id')->nullable()->after('provider_account_id');
            $table->string('method')->nullable()->after('attempt_id');
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn(['reference', 'wassimo_payment_id', 'provider_account_id', 'attempt_id', 'method']);
        });
    }
};
