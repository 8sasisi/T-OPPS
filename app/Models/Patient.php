<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    protected $fillable = [
        'user_id', 'date_of_birth', 'gender', 'region', 'district',
        'next_of_kin_name', 'next_of_kin_phone', 'medical_conditions', 'allergies'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}