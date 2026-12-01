<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agencies', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('commercial_name')->nullable();
            $table->string('slug')->unique()->index();
            $table->string('cif_nif')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('address')->nullable();
            $table->string('city')->default('Madrid');
            $table->string('province')->default('Madrid');
            $table->string('postal_code')->nullable();
            $table->string('plan')->default('pro');
            $table->string('subscription_status')->default('active');
            $table->decimal('default_commission_percentage', 5, 2)->default(4.00);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('domains', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_id')->constrained('agencies')->cascadeOnDelete();
            $table->string('domain')->unique()->index();
            $table->enum('type', ['subdomain', 'custom'])->default('subdomain');
            $table->boolean('is_verified')->default(true);
            $table->boolean('ssl_active')->default(false);
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('domains');
        Schema::dropIfExists('agencies');
    }
};

