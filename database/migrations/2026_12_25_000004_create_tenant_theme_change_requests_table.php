<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tenant_theme_change_requests', function (Blueprint $table) {
            $table->id();
            $table->string('tenant_id');
            $table->foreignId('current_template_id')->nullable()->constrained('templates')->nullOnDelete();
            $table->foreignId('current_palette_id')->nullable()->constrained('template_palettes')->nullOnDelete();
            $table->foreignId('requested_template_id')->constrained('templates')->cascadeOnDelete();
            $table->foreignId('requested_palette_id')->constrained('template_palettes')->cascadeOnDelete();
            $table->string('status', 20)->default('pending');
            $table->text('tenant_note')->nullable();
            $table->text('admin_note')->nullable();
            $table->unsignedBigInteger('requested_by_user_id')->nullable();
            $table->string('requested_by_name')->nullable();
            $table->string('requested_by_email')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();

            $table->index(['tenant_id', 'status']);
            $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tenant_theme_change_requests');
    }
};
