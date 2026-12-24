<?php

namespace Tests\Feature;

use App\Models\Visit;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
}
