<?php

namespace Database\Factories;

use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Patient>
 */
class PatientFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Patient::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => \App\Models\User::factory(),
            'date_of_birth' => fake()->dateTimeBetween('-40 years', '-18 years')->format('Y-m-d'),
            'gender' => fake()->randomElement(['male', 'female']),
            'region' => fake()->city(),
            'district' => fake()->city(),
            'next_of_kin_name' => fake()->name(),
            'next_of_kin_phone' => fake()->phoneNumber(),
            'medical_conditions' => fake()->randomElement(['None', 'Hypertension', 'Diabetes', 'Asthma']),
            'allergies' => fake()->randomElement(['None', 'Penicillin', 'Peanuts', 'Latex']),
        ];
    }
}