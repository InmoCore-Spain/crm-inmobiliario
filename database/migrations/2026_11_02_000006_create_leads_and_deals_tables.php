<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_id')->constrained('agencies')->cascadeOnDelete();
            $table->foreignId('assigned_agent_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('contact_id')->nullable()->constrained('contacts')->nullOnDelete();
            $table->foreignId('property_id')->nullable()->constrained('properties')->nullOnDelete();
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('origin')->default('web_portal'); // web_portal, idealista, fotocasa, telefono, oficina
            $table->text('message')->nullable();
            $table->enum('status', ['nuevo', 'contactado', 'descartado', 'convertido'])->default('nuevo');
            $table->timestamps();
        });

        Schema::create('deals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_id')->constrained('agencies')->cascadeOnDelete();
            $table->foreignId('lead_id')->nullable()->constrained('leads')->nullOnDelete();
            $table->foreignId('contact_id')->constrained('contacts')->cascadeOnDelete();
            $table->foreignId('property_id')->nullable()->constrained('properties')->nullOnDelete();
            $table->foreignId('assigned_agent_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->enum('stage', [
                'nueva_solicitud',
                'contactado',
                'calificado',
                'visita_concertada',
                'propuesta_reserva',
                'contrato_arras',
                'firma_notarial',
                'cerrado_ganado',
                'cerrado_perdido'
            ])->default('nueva_solicitud');
            $table->integer('stage_order')->default(0);
            $table->decimal('estimated_value', 12, 2)->nullable();
            $table->decimal('estimated_commission', 10, 2)->nullable();
            $table->date('expected_close_date')->nullable();
            $table->decimal('deposit_amount', 10, 2)->nullable(); // Importe de señal / reserva
            $table->decimal('arras_amount', 10, 2)->nullable(); // Importe contrato de arras
            $table->string('notary_office')->nullable(); // Notaría asignada
            $table->string('lost_reason')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deals');
        Schema::dropIfExists('leads');
    }
};

