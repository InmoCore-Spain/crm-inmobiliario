<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('theme_settings', function (Blueprint $table) {
            $table->string('footer_layout_preset', 50)->default('grid_divided')->after('footer_custom_copyright');
            $table->string('footer_bg_style', 50)->default('obsidian_dark')->after('footer_layout_preset');
            $table->json('footer_blocks')->nullable()->after('footer_bg_style');
            $table->boolean('footer_prefooter_enabled')->default(false)->after('footer_blocks');
            $table->string('footer_prefooter_type', 50)->default('cta_banner')->after('footer_prefooter_enabled');
            $table->string('footer_prefooter_badge')->nullable()->after('footer_prefooter_type');
            $table->string('footer_prefooter_title')->nullable()->after('footer_prefooter_badge');
            $table->text('footer_prefooter_subtitle')->nullable()->after('footer_prefooter_title');
            $table->string('footer_prefooter_btn_text', 100)->nullable()->after('footer_prefooter_subtitle');
            $table->string('footer_prefooter_btn_link')->nullable()->after('footer_prefooter_btn_text');
            $table->boolean('footer_show_watermark')->default(true)->after('footer_prefooter_btn_link');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('theme_settings', function (Blueprint $table) {
            $table->dropColumn([
                'footer_layout_preset',
                'footer_bg_style',
                'footer_blocks',
                'footer_prefooter_enabled',
                'footer_prefooter_type',
                'footer_prefooter_badge',
                'footer_prefooter_title',
                'footer_prefooter_subtitle',
                'footer_prefooter_btn_text',
                'footer_prefooter_btn_link',
                'footer_show_watermark',
            ]);
        });
    }
};
