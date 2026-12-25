<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('template_palettes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('template_id')->constrained('templates')->cascadeOnDelete();
            $table->string('slug');
            $table->string('name');
            $table->string('color_mode', 10)->default('dark'); // dark | light
            $table->json('swatches'); // 4 hex preview colors
            $table->json('tokens'); // normalized semantic CSS variable map
            $table->boolean('is_default')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['template_id', 'slug']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('template_palettes');
    }
};
