<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_redirects_to_admin_login(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/admin');
    }

    public function test_admin_route_shows_login_to_guests(): void
    {
        $this->withoutVite();

        $response = $this->get('/admin');

        $response->assertOk()
            ->assertSee('تسجيل الدخول')
            ->assertSee('name="email"', false);
    }

    public function test_guests_are_redirected_from_the_dashboard_to_admin_login(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/admin');
    }

    public function test_valid_credentials_open_the_admin_dashboard(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'correct-password',
        ]);

        $this->post('/admin/login', [
            'email' => 'admin@example.com',
            'password' => 'correct-password',
        ])->assertRedirect('/admin/dashboard');

        $this->assertAuthenticatedAs($user);

        $this->withoutVite()
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('مرحبًا بك في EduMentra');
    }

    public function test_invalid_credentials_do_not_authenticate(): void
    {
        User::factory()->create(['email' => 'admin@example.com']);

        $this->from('/admin')->post('/admin/login', [
            'email' => 'admin@example.com',
            'password' => 'incorrect-password',
        ])->assertRedirect('/admin')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_admin_can_log_out(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/admin/logout')
            ->assertRedirect('/admin');

        $this->assertGuest();
    }
}
