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
            $table->string('footer_editorial_text', 500)->nullable()->default('El arte de vivir en las direcciones más codiciadas de España.')->after('footer_layout_preset');
            $table->string('footer_editorial_badge', 190)->nullable()->default('Firma Inmobiliaria Prime')->after('footer_editorial_text');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('theme_settings', function (Blueprint $table) {
            $table->dropColumn(['footer_editorial_text', 'footer_editorial_badge']);
        });
    }
};
