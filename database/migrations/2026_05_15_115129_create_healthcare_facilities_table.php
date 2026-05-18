<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('healthcare_facilities', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->enum('type', ['regional_hospital', 'general_hospital',
                                   'health_center', 'specialist_clinic',
                                   'diagnostic_center', 'referral_hospital'])
                  ->default('health_center');

            $table->string('region');   // Tanzania region e.g. "Mwanza", "Dar es Salaam"
            $table->string('district')->nullable();
            $table->string('address')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamps();

            // Fast lookup: search by name within a region
            $table->index(['region', 'is_active']);
            $table->fullText('name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('healthcare_facilities');
    }
};
