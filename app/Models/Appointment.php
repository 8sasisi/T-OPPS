<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Appointment extends Model
{
    protected $fillable = [
        'user_id',
        'service_type',
        'preferred_date',
        'preferred_time',
        'reason',
        'facility_name',
        'facility_region',
        'status',
        'queue_number'
    ];

    /**
     * The attributes that should be cast to native types.
     * 
     * Sensitive medical/appointment data is encrypted at rest using AES-256
     * as per system security requirements Phase 8.
     */
    protected $casts = [
        'service_type' => 'encrypted',
        'preferred_date' => 'encrypted',
        'preferred_time' => 'encrypted',
        'reason' => 'encrypted',
    ];

    protected static function booted(): void
    {
        static::creating(function (Appointment $appointment) {
            if (! $appointment->queue_number) {
                $appointment->queue_number = static::generateQueueNumber();
            }
        });
    }

    public static function generateQueueNumber(): string
    {
        do {
            $number = 'TOPPS-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6));
        } while (static::where('queue_number', $number)->exists());

        return $number;
    }

    /**
     * Get the user that owns the appointment.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
