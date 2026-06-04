<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $encryptedColumns = [
        'first_name',
        'middle_name',
        'last_name',
        'date_of_birth',
        'age',
        'gender',
        'phone_number',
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

    public function up(): void
    {
        Schema::table('patient_profiles', function (Blueprint $table) {
            foreach ($this->encryptedColumns as $column) {
                if (Schema::hasColumn('patient_profiles', $column)) {
                    $table->text($column)->nullable()->change();
                }
            }
        });
    }

    public function down(): void
    {
        Schema::table('patient_profiles', function (Blueprint $table) {
            foreach ($this->encryptedColumns as $column) {
                if (Schema::hasColumn('patient_profiles', $column)) {
                    $table->string($column)->nullable()->change();
                }
            }
        });
    }
};
