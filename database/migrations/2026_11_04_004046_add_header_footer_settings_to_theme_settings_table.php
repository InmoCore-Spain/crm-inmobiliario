<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('theme_settings', function (Blueprint $table) {
            $table->boolean('header_sticky')->default(true)->after('show_pbc_badge');
            $table->json('header_nav_links')->nullable()->after('header_sticky');
            $table->string('header_cta_text', 50)->default('Vender Inmueble')->after('header_nav_links');
            $table->string('header_cta_action', 50)->default('valuation')->after('header_cta_text');
            $table->json('footer_legal_links')->nullable()->after('header_cta_action');
            $table->string('footer_custom_copyright')->nullable()->after('footer_legal_links');
        });
    }

    public function down(): void
    {
        Schema::table('theme_settings', function (Blueprint $table) {
            $table->dropColumn([
                'header_sticky',
                'header_nav_links',
                'header_cta_text',
                'header_cta_action',
                'footer_legal_links',
                'footer_custom_copyright',
            ]);
        });
    }
};
