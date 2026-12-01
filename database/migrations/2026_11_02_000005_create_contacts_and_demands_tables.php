<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contacts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_id')->constrained('agencies')->cascadeOnDelete();
            $table->foreignId('assigned_agent_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('type', [
                'particular', 'propietario', 'comprador', 'inversor', 'family_office'
            ])->default('particular');
            $table->string('first_name');
            $table->string('last_name')->nullable();
            $table->string('email')->nullable()->index();
            $table->string('phone')->nullable()->index();
            $table->string('dni_nie_cif')->nullable();
            $table->string('source')->nullable(); // Idealista, Fotocasa, Web, Recomendado
            $table->decimal('budget_max', 12, 2)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('demands', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_id')->constrained('agencies')->cascadeOnDelete();
            $table->foreignId('contact_id')->constrained('contacts')->cascadeOnDelete();
            $table->foreignId('assigned_agent_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('operation_type', ['venta', 'alquiler'])->default('venta');
            $table->json('property_types')->nullable(); // ['piso', 'atico']
            $table->json('preferred_locations')->nullable(); // ['Salamanca', 'Chamberí']
            $table->decimal('min_price', 12, 2)->nullable();
            $table->decimal('max_price', 12, 2)->nullable();
            $table->integer('min_bedrooms')->nullable()->default(1);
            $table->integer('min_bathrooms')->nullable()->default(1);
            $table->integer('min_meters')->nullable();
            $table->boolean('requires_elevator')->default(false);
            $table->boolean('requires_terrace')->default(false);
            $table->boolean('requires_parking')->default(false);
            $table->enum('status', ['activa', 'pausada', 'cerrada'])->default('activa');
            $table->integer('matched_properties_count')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('demands');
        Schema::dropIfExists('contacts');
    }
};

