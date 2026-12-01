<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_id')->constrained('agencies')->cascadeOnDelete();
            $table->foreignId('agent_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('reference', 50)->index();
            $table->string('cadastral_reference', 20)->nullable()->index(); // 20 caracteres Sede del Catastro
            $table->string('title');
            $table->string('slug')->index();
            $table->longText('description')->nullable();
            $table->enum('property_type', [
                'piso', 'atico', 'duplex', 'chalet', 'villa', 'finca', 'oficina', 'local', 'edificio'
            ])->default('piso');
            $table->enum('operation_type', ['venta', 'alquiler', 'traspaso'])->default('venta');
            $table->enum('status', [
                'disponible', 'reservado', 'arras', 'vendido', 'alquilado', 'baja'
            ])->default('disponible');
            $table->decimal('price', 12, 2);
            $table->decimal('original_price', 12, 2)->nullable();
            $table->decimal('community_fee_monthly', 8, 2)->nullable(); // Cuota mensual comunidad
            $table->decimal('ibi_annual', 8, 2)->nullable(); // IBI anual
            $table->decimal('agency_fee_percentage', 5, 2)->nullable()->default(4.00);
            $table->decimal('agency_fee_fixed', 10, 2)->nullable();
            $table->string('energy_certificate_rating', 15)->nullable()->default('en_tramite'); // A, B, C, D, E, F, G, en_tramite
            $table->decimal('energy_emissions', 6, 2)->nullable(); // kg CO2 / m² año
            $table->decimal('energy_consumption', 6, 2)->nullable(); // kWh / m² año
            $table->boolean('is_exclusive')->default(false);
            $table->date('exclusive_expires_at')->nullable();
            $table->string('registry_number')->nullable(); // Tomo, Libro, Folio, Finca Registral
            $table->integer('built_meters');
            $table->integer('usable_meters')->nullable();
            $table->integer('plot_meters')->nullable();
            $table->integer('bedrooms')->default(0);
            $table->integer('bathrooms')->default(0);
            $table->string('floor', 50)->nullable();
            $table->boolean('has_elevator')->default(false);
            $table->boolean('has_terrace')->default(false);
            $table->boolean('has_parking')->default(false);
            $table->boolean('has_storage_room')->default(false);
            $table->boolean('has_swimming_pool')->default(false);
            $table->boolean('has_air_conditioning')->default(false);
            $table->integer('year_built')->nullable();
            $table->enum('conservation_status', [
                'a_estrenar', 'muy_bueno', 'buen_estado', 'a_reformar'
            ])->default('buen_estado');
            $table->string('address')->nullable();
            $table->string('street_number', 30)->nullable();
            $table->string('neighborhood')->nullable(); // Salamanca, Chamberí, etc.
            $table->string('district')->nullable();
            $table->string('city')->default('Madrid');
            $table->string('province')->default('Madrid');
            $table->string('postal_code', 10)->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_public')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('property_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained('properties')->cascadeOnDelete();
            $table->string('url');
            $table->string('title')->nullable();
            $table->integer('order')->default(0);
            $table->boolean('is_main')->default(false);
            $table->timestamps();
        });

        Schema::create('property_features', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained('properties')->cascadeOnDelete();
            $table->string('category')->default('general');
            $table->string('feature_key'); // techos_altos_3m, chimenea_francesa, paso_carruajes, etc.
            $table->string('value')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('property_features');
        Schema::dropIfExists('property_images');
        Schema::dropIfExists('properties');
    }
};

