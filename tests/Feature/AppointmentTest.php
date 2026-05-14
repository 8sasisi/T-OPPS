<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AppointmentTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function patient_can_access_appointment_booking_page()
    {
        $user = User::factory()->patient()->create();

        $this->actingAs($user)
            ->get(route('patient.appointments.create'))
            ->assertOk()
            ->assertViewIs('patient.appointments.create');
    }

    /** @test */
    public function patient_can_book_an_appointment()
    {
        $user = User::factory()->patient()->create();

        $this->actingAs($user)
            ->post(route('patient.appointments.store'), [
                'service_type' => 'Consultation Services',
                'preferred_date' => '2026-12-31',
                'preferred_time' => '14:00',
                'reason' => 'General checkup',
            ])
            ->assertRedirect(route('patient.dashboard'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('appointments', [
            'user_id' => $user->id,
            'service_type' => 'Consultation Services',
            'preferred_date' => '2026-12-31',
            'preferred_time' => '14:00',
            'reason' => 'General checkup',
            'status' => 'pending',
        ]);
    }

    /** @test */
    public function patient_cannot_book_basic_screening_appointment()
    {
        $user = User::factory()->patient()->create();

        $this->actingAs($user)
            ->post(route('patient.appointments.store'), [
                'service_type' => 'Basic Screening',
                'preferred_date' => '2026-12-31',
                'preferred_time' => '14:00',
                'reason' => 'Routine checkup',
            ])
            ->assertRedirect()
            ->assertSessionHasErrors('service_type');
    }

    /** @test */
    public function patient_can_view_their_appointments()
    {
        $user = User::factory()->patient()->create();
        $appointment = Appointment::factory()->create([
            'user_id' => $user->id,
            'service_type' => 'Consultation Services',
            'preferred_date' => '2026-12-31',
            'preferred_time' => '14:00',
            'status' => 'pending',
        ]);

        $this->actingAs($user)
            ->get(route('patient.appointments.index'))
            ->assertOk()
            ->assertViewIs('patient.appointments.index')
            ->assertSee($appointment->service_type);
    }

    /** @test */
    public function patient_can_cancel_appointment()
    {
        $user = User::factory()->patient()->create();
        $appointment = Appointment::factory()->create([
            'user_id' => $user->id,
            'service_type' => 'Consultation Services',
            'preferred_date' => '2026-12-31',
            'preferred_time' => '14:00',
            'status' => 'pending',
        ]);

        $this->actingAs($user)
            ->delete(route('patient.appointments.destroy', $appointment->id))
            ->assertRedirect(route('patient.appointments.index'))
            ->assertSessionHas('success');

        $this->assertSoftDeleted('appointments', ['id' => $appointment->id]);
    }
}