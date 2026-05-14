<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MedicalRecord extends Model
{
    protected $fillable = [
        'user_id',
        'type',
        'title',
        'content',
        'metadata',
        'attachment_path',
        'created_by',
    ];

    /**
     * AES-256 Encryption for sensitive medical fields.
     */
    protected $casts = [
        'content' => 'encrypted',
        'metadata' => 'encrypted:json',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}