<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('theme_settings', 'legal_pages_content')) {
            Schema::table('theme_settings', function (Blueprint $table) {
                $table->json('legal_pages_content')->nullable()->after('footer_legal_links');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('theme_settings', 'legal_pages_content')) {
            Schema::table('theme_settings', function (Blueprint $table) {
                $table->dropColumn('legal_pages_content');
            });
        }
    }
};
