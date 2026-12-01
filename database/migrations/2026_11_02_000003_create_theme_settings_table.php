<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('theme_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_id')->unique()->constrained('agencies')->cascadeOnDelete();
            $table->string('theme_preset')->default('heritage'); // heritage, modern, mediterranean, corporate, urban, rustic
            $table->string('logo_light')->nullable();
            $table->string('logo_dark')->nullable();
            $table->string('logo_icon')->nullable();
            $table->string('favicon')->nullable();
            $table->string('color_primary', 30)->default('#0F172A');
            $table->string('color_secondary', 30)->default('#334155');
            $table->string('color_accent', 30)->default('#C5A059');
            $table->string('color_surface', 30)->default('#FFFFFF');
            $table->string('color_surface_soft', 30)->default('#F8F8F5');
            $table->string('font_heading')->default('Playfair Display');
            $table->string('font_body')->default('Plus Jakarta Sans');
            $table->json('active_sections')->nullable();
            $table->text('custom_css')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('theme_settings');
    }
};

