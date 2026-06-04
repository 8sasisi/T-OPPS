<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('patient_profiles', function (Blueprint $table) {
            if (! Schema::hasColumn('patient_profiles', 'first_name')) {
                $table->string('first_name')->nullable()->after('user_id');
            }

            if (! Schema::hasColumn('patient_profiles', 'middle_name')) {
                $table->string('middle_name')->nullable()->after('first_name');
            }

            if (! Schema::hasColumn('patient_profiles', 'last_name')) {
                $table->string('last_name')->nullable()->after('middle_name');
            }

            if (! Schema::hasColumn('patient_profiles', 'date_of_birth')) {
                $table->string('date_of_birth')->nullable()->after('last_name');
            }

            if (! Schema::hasColumn('patient_profiles', 'age')) {
                $table->string('age', 50)->nullable()->after('date_of_birth');
            }

            $columns = [
                'gender' => 'age',
                'educational_level' => 'phone_number',
                'country' => 'educational_level',
                'religion' => 'country',
                'tribe' => 'religion',
                'marital_status' => 'tribe',
                'occupation' => 'marital_status',
                'veo' => 'occupation',
                'region' => 'veo',
                'lga' => 'region',
                'residence' => 'lga',
                'next_of_kin_name' => 'residence',
                'next_of_kin_phone' => 'next_of_kin_name',
                'next_of_kin_relationship' => 'next_of_kin_phone',
            ];

            foreach ($columns as $column => $after) {
                if (! Schema::hasColumn('patient_profiles', $column)) {
                    $table->string($column)->nullable()->after($after);
                }
            }
        });
    }

    public function down(): void
    {
        Schema::table('patient_profiles', function (Blueprint $table) {
            $columns = [
                'first_name',
                'middle_name',
                'last_name',
                'date_of_birth',
                'age',
                'gender',
                'educational_level',
                'country',
                'religion',
                'tribe',
                'marital_status',
                'occupation',
                'veo',
                'region',
                'lga',
                'residence',
                'next_of_kin_name',
                'next_of_kin_phone',
                'next_of_kin_relationship',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('patient_profiles', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
