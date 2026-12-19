<?php

namespace Tests\Feature;

use App\Models\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventDetailsTest extends TestCase
{
    use RefreshDatabase;

    public function test_event_card_links_to_its_slug_and_displays_its_details(): void
    {
        $this->withoutVite();

        $event = Event::create([
            'name' => 'Arabic Meetup',
            'title' => 'Arabic Language Cafe',
            'description' => 'Practice Arabic together.',
            'second_description' => 'Meet learners and practise conversation.',
            'date' => '2027-01-15',
            'event_time' => '18:30',
            'time' => 2,
            'duration_unit' => 'hours',
            'location' => 'Cairo',
            'event_price' => 150,
        ]);

        $this->get(route('frontend.events'))
            ->assertOk()
            ->assertSee(route('frontend.event-details', ['event' => 'arabic-language-cafe']), false);

        $this->get(route('frontend.event-details', ['event' => $event->slug]))
            ->assertOk()
            ->assertSee('Arabic Language Cafe')
            ->assertSee('Meet learners and practise conversation.')
            ->assertSee('15/01/2027')
            ->assertSee('Cairo');
    }

    public function test_unknown_event_slug_returns_not_found(): void
    {
        $this->get('/event/nonexistent-event')->assertNotFound();
    }

    public function test_event_details_show_missing_information_messages(): void
    {
        $this->withoutVite();
        $event = $this->createEvent([
            'picture' => null,
            'second_description' => '',
        ]);

        $this->get(route('frontend.event-details', ['event' => $event->slug]))
            ->assertOk()
            ->assertSee('لا توجد صورة متاحة لهذه الفعالية')
            ->assertSee('لا توجد تفاصيل إضافية متاحة حاليًا لهذه الفعالية');
    }

    public function test_events_with_the_same_title_receive_unique_slugs(): void
    {
        $firstEvent = $this->createEvent();
        $secondEvent = $this->createEvent();

        $this->assertSame('arabic-language-cafe', $firstEvent->slug);
        $this->assertSame('arabic-language-cafe-2', $secondEvent->slug);
    }

    public function test_event_details_escape_admin_provided_content(): void
    {
        $this->withoutVite();
        $event = $this->createEvent([
            'title' => '<script>alert(1)</script>',
            'description' => '<img src=x onerror=alert(2)>',
            'second_description' => '<svg onload=alert(3)>',
        ]);

        $this->get(route('frontend.event-details', ['event' => $event->slug]))
            ->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertSee('&lt;img src=x onerror=alert(2)&gt;', false)
            ->assertSee('&lt;svg onload=alert(3)&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function createEvent(array $overrides = []): Event
    {
        return Event::create(array_merge([
            'name' => 'Arabic Meetup',
            'title' => 'Arabic Language Cafe',
            'description' => 'Practice Arabic together.',
            'second_description' => 'Meet learners and practise conversation.',
            'date' => '2027-01-15',
            'event_time' => '18:30',
            'time' => 2,
            'duration_unit' => 'hours',
            'location' => 'Cairo',
            'event_price' => 150,
        ], $overrides));
    }
}
