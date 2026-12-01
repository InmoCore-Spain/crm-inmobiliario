<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('theme_settings', function (Blueprint $table) {
            $table->string('logo_mode', 20)->default('typography')->after('favicon'); // typography, image
            $table->string('brand_tagline')->nullable()->default('Madrid • Luxury Real Estate')->after('logo_mode');
            $table->integer('logo_height')->default(40)->after('brand_tagline');
            $table->string('coapi_number', 50)->nullable()->default('COAPI #2841')->after('logo_height');
            $table->string('rain_number', 50)->nullable()->default('RAIN-0492/2023')->after('coapi_number');
            $table->string('whatsapp_number', 50)->nullable()->default('+34600112233')->after('rain_number');
            $table->string('instagram_url')->nullable()->after('whatsapp_number');
            $table->string('linkedin_url')->nullable()->after('instagram_url');
            $table->string('youtube_url')->nullable()->after('linkedin_url');
            $table->boolean('show_coapi_badge')->default(true)->after('youtube_url');
            $table->boolean('show_pbc_badge')->default(true)->after('show_coapi_badge');
        });
    }

    public function down(): void
    {
        Schema::table('theme_settings', function (Blueprint $table) {
            $table->dropColumn([
                'logo_mode',
                'brand_tagline',
                'logo_height',
                'coapi_number',
                'rain_number',
                'whatsapp_number',
                'instagram_url',
                'linkedin_url',
                'youtube_url',
                'show_coapi_badge',
                'show_pbc_badge',
            ]);
        });
    }
};
