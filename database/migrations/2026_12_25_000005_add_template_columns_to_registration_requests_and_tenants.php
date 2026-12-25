<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('registration_requests', function (Blueprint $table) {
            $table->string('phone')->nullable()->after('email');
            $table->foreignId('template_id')->nullable()->after('plan_id')->constrained('templates')->nullOnDelete();
            $table->foreignId('template_palette_id')->nullable()->after('template_id')->constrained('template_palettes')->nullOnDelete();
        });

        Schema::table('tenants', function (Blueprint $table) {
            $table->string('company_name')->nullable()->after('id');
            $table->foreignId('template_id')->nullable()->after('company_name')->constrained('templates')->nullOnDelete();
            $table->foreignId('template_palette_id')->nullable()->after('template_id')->constrained('template_palettes')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('registration_requests', function (Blueprint $table) {
            $table->dropConstrainedForeignId('template_palette_id');
            $table->dropConstrainedForeignId('template_id');
            $table->dropColumn('phone');
        });

        Schema::table('tenants', function (Blueprint $table) {
            $table->dropConstrainedForeignId('template_palette_id');
            $table->dropConstrainedForeignId('template_id');
            $table->dropColumn('company_name');
        });
    }
};
