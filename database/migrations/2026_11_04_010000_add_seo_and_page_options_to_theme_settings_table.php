<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('theme_settings', function (Blueprint $table) {
            $table->string('seo_title')->nullable()->after('custom_css');
            $table->text('seo_description')->nullable()->after('seo_title');
            $table->string('og_image')->nullable()->after('seo_description');
            
            $table->unsignedSmallInteger('catalog_per_page')->default(12)->after('og_image');
            $table->string('catalog_default_sort', 30)->default('latest')->after('catalog_per_page');
            
            $table->boolean('property_show_calculator')->default(true)->after('catalog_default_sort');
            $table->boolean('property_show_pdf_dossier')->default(true)->after('property_show_calculator');
            $table->boolean('property_show_agent')->default(true)->after('property_show_pdf_dossier');
        });
    }

    public function down(): void
    {
        Schema::table('theme_settings', function (Blueprint $table) {
            $table->dropColumn([
                'seo_title',
                'seo_description',
                'og_image',
                'catalog_per_page',
                'catalog_default_sort',
                'property_show_calculator',
                'property_show_pdf_dossier',
                'property_show_agent',
            ]);
        });
    }
};

