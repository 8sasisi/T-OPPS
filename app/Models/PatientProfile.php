<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PatientProfile extends Model
{
    protected $fillable = [
        'user_id',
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

    protected $casts = [
        'first_name' => 'encrypted',
        'middle_name' => 'encrypted',
        'last_name' => 'encrypted',
        'date_of_birth' => 'encrypted',
        'age' => 'encrypted',
        'gender' => 'encrypted',
        'phone_number' => 'encrypted',
        'educational_level' => 'encrypted',
        'country' => 'encrypted',
        'religion' => 'encrypted',
        'tribe' => 'encrypted',
        'marital_status' => 'encrypted',
        'occupation' => 'encrypted',
        'veo' => 'encrypted',
        'region' => 'encrypted',
        'lga' => 'encrypted',
        'residence' => 'encrypted',
        'next_of_kin_name' => 'encrypted',
        'next_of_kin_phone' => 'encrypted',
        'next_of_kin_relationship' => 'encrypted',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
