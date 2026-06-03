<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role',
        'is_active',
        'profile_photo',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
    ];

    /**
     * Relationship: User has one Patient
     */
    public function patient()
    {
        return $this->hasOne(Patient::class);
    }

    /**
     * Relationship: User has one PatientProfile
     */
    public function patientProfile()
    {
        return $this->hasOne(PatientProfile::class);
    }

    /**
     * Relationship: User has many Appointments
     */
    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    /**
     * Role Checks
     */
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isReceptionist()
    {
        return $this->role === 'receptionist';
    }

    public function isStaff()
    {
        return $this->isReceptionist();
    }

    public function isPatient()
    {
        return $this->role === 'patient';
    }

    public function setPhoneAttribute(string $value): void
    {
        $this->attributes['phone'] = $this->normalizePhone($value);
    }

    protected function normalizePhone(string $value): string
    {
        $clean = preg_replace('/\D+/', '', $value);

        if (str_starts_with($clean, '0')) {
            $clean = '255'.substr($clean, 1);
        } elseif (strlen($clean) === 9) {
            $clean = '255'.$clean;
        }

        return $clean;
    }
}
