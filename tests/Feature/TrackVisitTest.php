<?php

namespace Tests\Feature;

use App\Models\PageView;
use App\Models\Program;
use App\Models\ProgramDetail;
use App\Models\Visit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Date;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class TrackVisitTest extends TestCase
{
    use RefreshDatabase;

    private const BrowserUserAgent = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0 Safari/537.36';

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    /**
     * @return array<string, array{0: string, 1: array<string, string>, 2: string}>
     */
    public static function sourceProvider(): array
    {
        return [
            'facebook referrer' => ['/about-us', ['Referer' => 'https://l.facebook.com/l.php?u=edumentra'], Visit::SourceFacebook],
            'mobile facebook referrer' => ['/about-us', ['Referer' => 'https://m.facebook.com/'], Visit::SourceFacebook],
            'instagram referrer' => ['/about-us', ['Referer' => 'https://l.instagram.com/'], Visit::SourceInstagram],
            'google referrer' => ['/about-us', ['Referer' => 'https://www.google.com.eg/'], Visit::SourceGoogle],
            'utm source wins over referrer' => ['/about-us?utm_source=instagram&utm_medium=social', ['Referer' => 'https://www.google.com/'], Visit::SourceInstagram],
            'fb utm alias' => ['/about-us?utm_source=fb', [], Visit::SourceFacebook],
            'unknown referrer' => ['/about-us', ['Referer' => 'https://example.org/post'], Visit::SourceOther],
            'internal referrer' => ['/about-us', ['Referer' => 'http://localhost/courses'], Visit::SourceDirect],
            'no referrer' => ['/about-us', [], Visit::SourceDirect],
        ];
    }

    /**
     * @param  array<string, string>  $headers
     */
    #[DataProvider('sourceProvider')]
    public function test_public_page_visit_is_recorded_with_detected_source(string $uri, array $headers, string $expectedSource): void
    {
        $this->withHeaders(['User-Agent' => self::BrowserUserAgent, ...$headers])
            ->get($uri)
            ->assertOk();

        $this->assertDatabaseCount('visits', 1);
        $this->assertDatabaseHas('visits', [
            'path' => '/about-us',
            'source' => $expectedSource,
            'visited_on' => now()->toDateString(),
        ]);
    }

    public function test_utm_tags_are_stored(): void
    {
        $this->withHeaders(['User-Agent' => self::BrowserUserAgent])
            ->get('/about-us?utm_source=facebook&utm_medium=paid&utm_campaign=winter')
            ->assertOk();

        $this->assertDatabaseHas('visits', [
            'source' => Visit::SourceFacebook,
            'utm_source' => 'facebook',
            'utm_medium' => 'paid',
            'utm_campaign' => 'winter',
        ]);
    }

    public function test_visitor_is_recorded_once_per_day(): void
    {
        $this->withHeaders(['User-Agent' => self::BrowserUserAgent]);

        $this->get('/about-us')->assertOk();
        $this->get('/about-us')->assertOk();
        $this->get('/about-us?utm_source=google')->assertOk();

        $this->assertDatabaseCount('visits', 1);
    }

    public function test_admin_routes_are_not_tracked(): void
    {
        $this->withHeaders(['User-Agent' => self::BrowserUserAgent])
            ->get(route('admin.login'))
            ->assertOk();

        $this->assertDatabaseCount('visits', 0);
    }

    public function test_bots_are_not_tracked(): void
    {
        $this->withHeaders(['User-Agent' => 'Mozilla/5.0 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)'])
            ->get('/about-us')
            ->assertOk();

        $this->assertDatabaseCount('visits', 0);
    }

    public function test_every_page_the_visitor_opens_is_recorded_in_order(): void
    {
        $this->withHeaders(['User-Agent' => self::BrowserUserAgent]);

        $this->get('/about-us')->assertOk();
        $this->get('/contact')->assertOk();

        $visit = Visit::sole();
        $this->assertSame(
            [['/about-us', 'frontend.about'], ['/contact', 'frontend.contact']],
            $visit->pageViews()->orderBy('id')->get()->map(fn (PageView $pageView): array => [$pageView->path, $pageView->route_name])->all(),
        );
    }

    public function test_reloading_the_same_page_quickly_is_recorded_once(): void
    {
        $this->withHeaders(['User-Agent' => self::BrowserUserAgent]);

        $this->get('/about-us')->assertOk();
        $this->get('/about-us')->assertOk();
        $this->assertDatabaseCount('page_views', 1);

        Date::setTestNow(now()->addMinute());
        $this->get('/about-us')->assertOk();
        $this->assertDatabaseCount('page_views', 2);
    }

    public function test_successful_form_submission_is_added_to_the_journey(): void
    {
        $this->withHeaders(['User-Agent' => self::BrowserUserAgent]);
        $this->get('/contact')->assertOk();

        $this->post(route('frontend.contact.store'), [
            'name' => 'Sara Ali',
            'email' => 'sara@example.com',
            'phone' => '+201234567890',
            'course_id' => $this->createCourse()->id,
            'learning_mode' => 'online',
            'nationality' => 'Egyptian',
            'message' => 'I would like to join this course.',
        ])->assertRedirect();

        $this->assertDatabaseHas('page_views', [
            'visit_id' => Visit::sole()->id,
            'type' => PageView::TypeSubmission,
            'route_name' => 'frontend.contact.store',
        ]);
    }

    public function test_failed_form_submission_is_not_recorded(): void
    {
        $this->withHeaders(['User-Agent' => self::BrowserUserAgent]);
        $this->get('/contact')->assertOk();

        $this->post(route('frontend.contact.store'), ['email' => 'not-an-email'])
            ->assertSessionHasErrors('email');

        $this->assertDatabaseMissing('page_views', ['type' => PageView::TypeSubmission]);
    }

    public function test_button_click_is_added_to_the_visitors_journey(): void
    {
        $this->withHeaders(['User-Agent' => self::BrowserUserAgent]);
        $this->get('/about-us')->assertOk();

        $this->post(route('frontend.track.click'), [
            'label' => "  Chat with us \n on WhatsApp ",
            'path' => '/about-us',
            'target' => 'https://wa.me/201130947464',
        ])->assertNoContent();

        $this->assertDatabaseHas('page_views', [
            'visit_id' => Visit::sole()->id,
            'type' => PageView::TypeClick,
            'path' => '/about-us',
            'label' => 'Chat with us on WhatsApp',
            'target' => 'https://wa.me/201130947464',
        ]);

        $this->post(route('frontend.track.click'), [
            'label' => 'Explore Our Courses',
            'path' => '/about-us',
            'target' => 'http://localhost/courses?level=1',
        ])->assertNoContent();

        $this->assertDatabaseHas('page_views', ['label' => 'Explore Our Courses', 'target' => '/courses?level=1']);
    }

    public function test_click_without_a_tracked_visit_is_ignored(): void
    {
        $this->post(route('frontend.track.click'), ['label' => 'Apply now', 'path' => '/courses'])
            ->assertNoContent();

        $this->assertDatabaseCount('page_views', 0);
    }

    private function createCourse(): ProgramDetail
    {
        $program = Program::create([
            'name' => 'Arabic Language',
            'description' => 'Learn Arabic',
            'tag' => 'arabic',
            'picture' => ['programs/arabic.jpg'],
        ]);

        return ProgramDetail::create([
            'program_id' => $program->id,
            'programming_duration' => 12,
            'duration_unit' => 'months',
            'number_of_levels' => 6,
            'course_instructor' => 'Ahmed',
            'course_price' => 1500,
            'second_description' => 'Course details',
            'features' => ['Full content'],
        ]);
    }
}
