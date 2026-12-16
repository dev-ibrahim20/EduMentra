<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_homepage_redirects_to_the_admin_login(): void
    {
        $this->get('/')
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_route_shows_login_to_guests(): void
    {
        $this->withoutVite();

        $response = $this->get('/edu/admin/login');

        $response->assertOk()
            ->assertSee('تسجيل الدخول')
            ->assertSee('name="email"', false);
    }

    public function test_guests_are_redirected_from_the_dashboard_to_admin_login(): void
    {
        $this->get('/edu/admin/dashboard')->assertRedirect('/edu/admin/login');
    }

    public function test_valid_credentials_open_the_admin_dashboard(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'correct-password',
        ]);

        $this->post('/edu/admin/login', [
            'email' => 'admin@example.com',
            'password' => 'correct-password',
        ])->assertRedirect('/edu/admin/dashboard');

        $this->assertAuthenticatedAs($user);

        $this->withoutVite()
            ->get('/edu/admin/dashboard')
            ->assertOk()
            ->assertSee('مرحبًا بك في EduMentra');
    }

    public function test_invalid_credentials_do_not_authenticate(): void
    {
        User::factory()->create(['email' => 'admin@example.com']);

        $this->from('/edu/admin/login')->post('/edu/admin/login', [
            'email' => 'admin@example.com',
            'password' => 'incorrect-password',
        ])->assertRedirect('/edu/admin/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_admin_can_log_out(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/edu/admin/logout')
            ->assertRedirect('/edu/admin/login');

        $this->assertGuest();
    }
}
