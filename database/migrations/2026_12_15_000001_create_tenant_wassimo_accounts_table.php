<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tenant_wassimo_accounts', function (Blueprint $table) {
            $table->id();
            $table->string('tenant_id')->unique();
            $table->string('environment', 20)->default('live');
            $table->text('api_token')->nullable();
            $table->text('webhook_secret')->nullable();
            $table->uuid('provider_account_id')->nullable();
            $table->string('payment_method')->nullable();
            $table->json('supported_currencies')->nullable();
            $table->json('supported_methods')->nullable();
            $table->string('status', 20)->default('pending')->index();
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tenant_wassimo_accounts');
    }
};
