<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_patients_are_redirected_to_their_dashboard_after_login(): void
    {
        /** @var User $user */
        $user = User::factory()->create([
            'role' => 'patient',
        ]);

        $response = $this->post('/login', [
            'login' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('patient.dashboard', absolute: false));
    }

    public function test_receptionists_are_redirected_to_their_dashboard_after_login(): void
    {
        /** @var User $user */
        $user = User::factory()->create([
            'role' => 'receptionist',
        ]);

        $response = $this->post('/login', [
            'login' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('receptionist.dashboard', absolute: false));
    }

    public function test_users_can_authenticate_with_phone_number(): void
    {
        /** @var User $user */
        $user = User::factory()->create([
            'role' => 'receptionist',
            'phone' => '255700000002',
        ]);

        $response = $this->post('/login', [
            'login' => $user->phone,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('receptionist.dashboard', absolute: false));
    }

    public function test_users_can_authenticate_with_plus_prefixed_phone_number(): void
    {
        /** @var User $user */
        $user = User::factory()->create([
            'role' => 'receptionist',
            'phone' => '255700000002',
        ]);

        $response = $this->post('/login', [
            'login' => '+'.$user->phone,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('receptionist.dashboard', absolute: false));
    }

    public function test_admins_are_redirected_to_their_dashboard_after_login(): void
    {
        /** @var User $user */
        $user = User::factory()->create([
            'role' => 'admin',
        ]);

        $response = $this->post('/login', [
            'login' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('admin.dashboard', absolute: false));
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        /** @var User $user */
        $user = User::factory()->create();

        $this->post('/login', [
            'login' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    public function test_users_can_logout(): void
    {
        /** @var User $user */
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }
}
