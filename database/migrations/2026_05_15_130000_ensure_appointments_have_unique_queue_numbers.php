<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('appointments')
            ->select('id', 'queue_number', 'created_at')
            ->orderBy('id')
            ->get()
            ->each(function ($appointment) {
                $duplicateExists = $appointment->queue_number
                    ? DB::table('appointments')
                        ->where('queue_number', $appointment->queue_number)
                        ->where('id', '<>', $appointment->id)
                        ->exists()
                    : false;

                if (! $appointment->queue_number || $duplicateExists) {
                    DB::table('appointments')
                        ->where('id', $appointment->id)
                        ->update([
                            'queue_number' => $this->generateQueueNumber($appointment->created_at),
                        ]);
                }
            });

        Schema::table('appointments', function (Blueprint $table) {
            $table->unique('queue_number');
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropUnique(['queue_number']);
        });
    }

    private function generateQueueNumber(?string $createdAt): string
    {
        $date = $createdAt ? date('Ymd', strtotime($createdAt)) : now()->format('Ymd');

        do {
            $number = 'TOPPS-' . $date . '-' . Str::upper(Str::random(6));
        } while (DB::table('appointments')->where('queue_number', $number)->exists());

        return $number;
    }
};
