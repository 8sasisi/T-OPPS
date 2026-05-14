<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('patient_profiles', function (Blueprint $table) {
            // Drop the old full_name column if it exists
            if (Schema::hasColumn('patient_profiles', 'full_name')) {
                $table->dropColumn('full_name');
            }

            // Adding new registration fields
            // Using text type for encrypted fields to handle string length overhead
            $table->text('first_name')->nullable()->after('user_id');
            $table->text('middle_name')->nullable()->after('first_name');
            $table->text('last_name')->nullable()->after('middle_name');
            $table->text('age')->nullable()->after('date_of_birth');
            $table->text('gender')->nullable()->after('age');
            $table->text('educational_level')->nullable()->after('phone_number');
            $table->text('country')->nullable()->after('educational_level');
            $table->text('religion')->nullable()->after('country');
            $table->text('tribe')->nullable()->after('religion');
            $table->text('marital_status')->nullable()->after('tribe');
            $table->text('occupation')->nullable()->after('marital_status');
            $table->text('veo')->nullable()->after('occupation');
            $table->text('region')->nullable()->after('veo');
            $table->text('lga')->nullable()->after('region');
        });
    }

    public function down(): void
    {
        Schema::table('patient_profiles', function (Blueprint $table) {
            $table->string('full_name')->nullable()->after('user_id');
            
            $table->dropColumn([
                'first_name', 'middle_name', 'last_name', 'age', 'gender',
                'educational_level', 'country', 'religion', 'tribe',
                'marital_status', 'occupation', 'veo', 'region', 'lga'
            ]);
        });
    }
};