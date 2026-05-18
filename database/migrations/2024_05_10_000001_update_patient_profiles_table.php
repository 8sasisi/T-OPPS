<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Correct the patient_profiles table.
     *
     * The original create migration (batch 2) created the table with:
     *   full_name | phone_number | timestamps
     *
     * The failed sibling update tried to:
     *   ① dropColumn('full_name')      ← FAILS because MySQL errors on DROP COLUMN of non-existent column in same ALTER TABLE
     *   ① add 16 new columns            ← never reached
     *
     * Result: the database ended up with only:
     *   first_name | middle_name | last_name | phone_number | timestamps
     *
     * This repaired migration:
     *   • Drops the missing `full_name` column ONLY if it somehow exists.
     *   • Converts the orphaned `text` columns (`first_name`, `middle_name`,
     *     `last_name`) to proper `string(255)` to match the PatientProfile model.
     *   • Adds every registration field the registration form and
     *     PatientProfileController expect, behind hasColumn guards so
     *     re-running is always idempotent.
     */
    public function up(): void
    {
        Schema::table('patient_profiles', function (Blueprint $table) {
            // ── Remove any leftover `full_name` from the original create ────
            if (Schema::hasColumn('patient_profiles', 'full_name')) {
                $table->dropColumn('full_name');
            }

            // ── Normalise name columns from orphaned text → proper string ────
            if (Schema::hasColumn('patient_profiles', 'first_name')) {
                $table->string('first_name', 255)->nullable()->change();
            }
            if (Schema::hasColumn('patient_profiles', 'middle_name')) {
                $table->string('middle_name', 255)->nullable()->change();
            }
            if (Schema::hasColumn('patient_profiles', 'last_name')) {
                $table->string('last_name', 255)->nullable()->change();
            }
            if (Schema::hasColumn('patient_profiles', 'age')) {
                $table->string('age', 50)->nullable()->change();
            }

            // ── Registration fields expected by PatientProfileController ─────
            $columns = [
                'date_of_birth'               => 'date',
                'gender'                      => 'string',
                'educational_level'           => 'string',
                'country'                     => 'string',
                'religion'                    => 'string',
                'tribe'                       => 'string',
                'marital_status'              => 'string',
                'occupation'                  => 'string',
                'veo'                         => 'string',
                'region'                      => 'string',
                'lga'                         => 'string',
                'residence'                   => 'string',
                'next_of_kin_name'            => 'string',
                'next_of_kin_phone'           => 'string',
                'next_of_kin_relationship'    => 'string',
            ];

            foreach ($columns as $name => $type) {
                if (! Schema::hasColumn('patient_profiles', $name)) {
                    $table->{$type}($name)->nullable();
                }
            }
        });
    }

    public function down(): void
    {
        Schema::table('patient_profiles', function (Blueprint $table) {
            $table->dropIfExists('patient_profiles');
        });
    }
};
