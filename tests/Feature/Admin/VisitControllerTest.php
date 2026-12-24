<?php

namespace Tests\Feature\Admin;

use App\Models\PageView;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VisitControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_guest_is_redirected_from_visitor_journeys(): void
    {
        $this->get(route('admin.visits.index'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_journey_list_shows_first_and_last_page_and_submission(): void
    {
        $visit = $this->createJourney();

        $this->actingAs($this->createAdmin())
            ->get(route('admin.visits.index'))
            ->assertOk()
            ->assertSeeInOrder(['Instagram', 'الصفحة الرئيسية', '3', '2', 'تفاصيل كورس', '3 د 0 ث', 'قدّم طلب كورس'])
            ->assertSee(route('admin.visits.show', $visit), false);
    }

    public function test_journey_list_can_show_only_visitors_who_submitted_a_form(): void
    {
        $this->createJourney();
        $browsingOnly = Visit::factory()->fromSource(Visit::SourceGoogle)->create();
        PageView::factory()->for($browsingOnly)->forPage('/events', 'frontend.events')->create();

        $this->actingAs($this->createAdmin())
            ->get(route('admin.visits.index', ['submitted' => 1]))
            ->assertOk()
            ->assertSee('Instagram')
            ->assertDontSee(route('admin.visits.show', $browsingOnly), false);
    }

    public function test_journey_page_shows_steps_in_order_with_time_on_each_page(): void
    {
        $visit = $this->createJourney();

        $this->actingAs($this->createAdmin())
            ->get(route('admin.visits.show', $visit))
            ->assertOk()
            ->assertSeeInOrder([
                'الصفحة الرئيسية', 'قعد 1 د 0 ث',
                'لينك', 'ضغط على «<bdi>Explore Our Courses</bdi>»',
                'الكورسات', 'قعد 30 ث',
                'تفاصيل كورس', 'قعد 1 د 30 ث',
                'واتساب', 'ضغط على «<bdi>WhatsApp</bdi>»',
                'قدّم طلب كورس', 'أرسل النموذج بنجاح', 'خرج من الموقع هنا',
            ], false);
    }

    public function test_traffic_page_shows_top_pages_exit_pages_and_funnel(): void
    {
        $this->createJourney();
        $browsingOnly = Visit::factory()->create();
        PageView::factory()->for($browsingOnly)->forPage('/', 'home')->create();

        $this->actingAs($this->createAdmin())
            ->get(route('admin.traffic'))
            ->assertOk()
            ->assertViewHas('topPages', fn (array $pages): bool => $pages[0]['label'] === 'الصفحة الرئيسية' && $pages[0]['count'] === 2)
            ->assertViewHas('exitPages', fn (array $pages): bool => array_column($pages, 'percentage', 'label') === ['الصفحة الرئيسية' => 50, 'تفاصيل كورس' => 50])
            ->assertViewHas('funnel', fn (array $steps): bool => array_column($steps, 'count') === [2, 1, 1, 1]
                && array_column($steps, 'percentage') === [100, 50, 50, 50]);
    }

    private function createJourney(): Visit
    {
        $start = now()->subMinutes(10);
        $visit = Visit::factory()->fromSource(Visit::SourceInstagram)->create();

        foreach ([
            [0, PageView::TypeView, '/', 'home'],
            [60, PageView::TypeView, '/courses', 'frontend.courses'],
            [40, PageView::TypeClick, '/', null, 'Explore Our Courses', '/courses'],
            [90, PageView::TypeView, '/courses/1', 'frontend.course.show'],
            [120, PageView::TypeClick, '/courses/1', null, 'WhatsApp', 'https://wa.me/201130947464'],
            [180, PageView::TypeSubmission, '/courses/1/apply', 'frontend.course.apply'],
        ] as $step) {
            [$seconds, $type, $path, $routeName] = $step;
            PageView::factory()->for($visit)->create([
                'type' => $type,
                'path' => $path,
                'route_name' => $routeName,
                'label' => $step[4] ?? null,
                'target' => $step[5] ?? null,
                'created_at' => $start->copy()->addSeconds($seconds),
            ]);
        }

        return $visit;
    }

    private function createAdmin(): User
    {
        return User::create([
            'name' => 'Journey Admin',
            'email' => 'journey-admin@example.com',
            'password' => 'password',
        ]);
    }
}
