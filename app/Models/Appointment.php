<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    protected $fillable = [
        'user_id',
        'service_type',
        'facility_id',
        'preferred_date',
        'preferred_time',
        'status',
        'reason',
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

    /**
     * Get the user that owns the appointment.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}