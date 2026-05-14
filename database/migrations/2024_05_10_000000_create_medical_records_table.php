<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medical_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // The Patient
            $table->string('type'); // lab, prescription, vaccine, visit, discharge, radiology, note
            $table->string('title');
            $table->text('content')->nullable(); // Encrypted via Model Cast
            $table->json('metadata')->nullable(); // Encrypted via Model Cast (for structured data like lab values)
            $table->string('attachment_path')->nullable(); // Path to PDF/Images
            $table->foreignId('created_by')->constrained('users'); // The Staff Member
            $table->timestamps();

            $table->index(['user_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medical_records');
    }
};