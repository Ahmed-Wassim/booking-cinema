<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tenant_template_purchases', function (Blueprint $table) {
            $table->id();
            $table->string('tenant_id');
            $table->foreignId('template_id')->constrained('templates')->cascadeOnDelete();
            $table->foreignId('payment_id')->nullable()->constrained('payments')->nullOnDelete();
            $table->decimal('amount', 10, 2);
            $table->string('currency', 3)->default('AED');
            $table->string('status', 20)->default('paid')->index();
            $table->timestamp('purchased_at')->nullable();
            $table->timestamps();

            $table->unique(['tenant_id', 'template_id']);
            $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tenant_template_purchases');
    }
};
