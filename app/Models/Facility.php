<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'name', 'type', 'region', 'district', 'address', 'phone', 'email', 'is_active',
])]
class Facility extends Model
{
    protected $table = 'healthcare_facilities';

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
