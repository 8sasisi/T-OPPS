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
            
            // Using text for encrypted fields due to base64 overhead of AES-256
            $table->text('service_type'); 
            $table->string('facility_id')->nullable();
            $table->text('preferred_date');
            $table->text('preferred_time')->nullable();
            
            $table->string('status')->default('pending'); // pending, confirmed, cancelled, completed
            $table->string('queue_number')->nullable();
            $table->text('reason')->nullable();
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};