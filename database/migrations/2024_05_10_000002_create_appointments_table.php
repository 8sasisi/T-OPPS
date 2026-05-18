<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            $table->string('service_type');
            $table->string('facility_name')->nullable();
            $table->string('facility_region')->nullable();
            $table->date('preferred_date');
            $table->string('preferred_time')->nullable();

            $table->string('status')->default('pending');
            $table->string('queue_number')->nullable()->unique();
            $table->text('reason')->nullable();

            $table->timestamps();

            $table->index('user_id');
            $table->index('preferred_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
