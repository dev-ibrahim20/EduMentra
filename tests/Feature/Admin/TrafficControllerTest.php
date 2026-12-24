<?php

namespace Tests\Feature\Admin;

use App\Models\Contact;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TrafficControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_guest_is_redirected_from_traffic_page(): void
    {
        $this->get(route('admin.traffic'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_traffic_page_shows_visitor_totals_sources_and_trends(): void
    {
        Visit::factory()->count(6)->fromSource(Visit::SourceFacebook)->create();
        Visit::factory()->count(2)->fromSource(Visit::SourceInstagram)->create();
        Visit::factory()->fromSource(Visit::SourceGoogle)->create();
        Visit::factory()->fromSource(Visit::SourceOther)->create();
        Visit::factory()->count(2)->create(['created_at' => now()->subDays(40)]);
        $this->createContact();

        $this->actingAs($this->createAdmin())
            ->get(route('admin.traffic'))
            ->assertOk()
            ->assertViewHas('days', 30)
            ->assertViewHas('visitors', 10)
            ->assertViewHas('visitorsChange', 400.0)
            ->assertViewHas('submissions', 1)
            ->assertViewHas('conversionRate', 10.0)
            ->assertViewHas('sources', function (array $sources): bool {
                return array_column($sources, 'count', 'key') === ['facebook' => 6, 'instagram' => 2, 'google' => 1, 'direct' => 1]
                    && array_column($sources, 'percentage', 'key') === ['facebook' => 60, 'instagram' => 20, 'google' => 10, 'direct' => 10];
            })
            ->assertSee('أداء الموقع')
            ->assertSee('مصادر الزيارات')
            ->assertSee('معدل تحويل <bdi>10.00%</bdi>', false)
            ->assertSee('400.0%');
    }

    public function test_period_filter_limits_visits_to_selected_days(): void
    {
        Visit::factory()->create(['created_at' => now()->subDays(2)]);
        Visit::factory()->create(['created_at' => now()->subDays(10)]);

        $this->actingAs($this->createAdmin())
            ->get(route('admin.traffic', ['days' => 7]))
            ->assertOk()
            ->assertViewHas('days', 7)
            ->assertViewHas('visitors', 1)
            ->assertViewHas('visitorsChange', 0.0);
    }

    private function createAdmin(): User
    {
        return User::create([
            'name' => 'Traffic Admin',
            'email' => 'traffic-admin@example.com',
            'password' => 'password',
        ]);
    }

    private function createContact(): Contact
    {
        return Contact::create([
            'name' => 'Sara Ali',
            'email' => 'sara@example.com',
            'phone' => '+201234567890',
            'message' => 'I want to join a course.',
        ]);
    }
}
