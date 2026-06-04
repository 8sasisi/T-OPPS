<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $encryptedColumns = [
        'service_type',
        'preferred_date',
        'preferred_time',
        'reason',
    ];

    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            if (Schema::hasColumn('appointments', 'preferred_date')) {
                $table->dropIndex('appointments_preferred_date_index');
            }
        });

        Schema::table('appointments', function (Blueprint $table) {
            foreach ($this->encryptedColumns as $column) {
                if (Schema::hasColumn('appointments', $column)) {
                    $table->text($column)->nullable()->change();
                }
            }
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            if (Schema::hasColumn('appointments', 'service_type')) {
                $table->string('service_type')->change();
            }

            if (Schema::hasColumn('appointments', 'preferred_date')) {
                $table->date('preferred_date')->change();
                $table->index('preferred_date');
            }

            if (Schema::hasColumn('appointments', 'preferred_time')) {
                $table->string('preferred_time')->nullable()->change();
            }

            if (Schema::hasColumn('appointments', 'reason')) {
                $table->text('reason')->nullable()->change();
            }
        });
    }
};
