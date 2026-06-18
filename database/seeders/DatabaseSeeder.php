<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Patient;
use App\Models\Facility;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create Admin (only if not exists)
        User::firstOrCreate(
            ['email' => 'admin@topps.com'],
            [
                'name' => 'Admin User',
                'phone' => '255700000001',
                'password' => bcrypt('password'),
                'role' => 'admin',
            ]
        );

        // Create Receptionist (only if not exists)
        User::firstOrCreate(
            ['email' => 'receptionist@topps.com'],
            [
                'name' => 'Receptionist User',
                'phone' => '255700000002',
                'password' => bcrypt('password'),
                'role' => 'receptionist',
            ]
        );

        // Create Patient (only if not exists)
        $user = User::firstOrCreate(
            ['email' => 'patient@topps.com'],
            [
                'name' => 'Patient User',
                'phone' => '255700000003',
                'password' => bcrypt('sammsasisi'),
                'role' => 'patient',
            ]
        );
        
        // Create patient profile (only if not exists)
        Patient::firstOrCreate(
            ['user_id' => $user->id],
            []
        );

        // Seed healthcare facilities (regions + hospitals in Tanzania)
        $this->call(FacilitiesSeeder::class);

        // Seed health education content for patient/receptionist workflows
        $this->call(HealthEducationContentSeeder::class);
    }
}
