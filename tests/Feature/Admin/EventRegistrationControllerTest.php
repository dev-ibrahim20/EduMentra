<?php

namespace Tests\Feature\Admin;

use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventRegistrationControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_event_registration_management(): void
    {
        $this->get(route('admin.event-registrations.index'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_create_a_registration_and_cost_is_calculated_from_event_price(): void
    {
        $event = $this->createEvent(['event_price' => '199.99']);

        $this->actingAs(User::factory()->create())
            ->post(route('admin.event-registrations.store'), $this->registrationAttributes($event, [
                'count' => 3,
                'cost' => '0.00',
                'event_price_snapshot' => '1.00',
            ]))
            ->assertRedirect(route('admin.event-registrations.index'));

        $this->assertDatabaseHas('event_registrations', [
            'event_id' => $event->id,
            'name' => 'أحمد محمد',
            'whatsapp_number' => '+201234567890',
            'count' => 3,
            'nationality' => 'مصري',
            'event_price_snapshot' => '199.99',
            'cost' => '599.97',
        ]);
    }

    public function test_admin_can_filter_registrations_by_event_and_search_registrant_data(): void
    {
        $this->withoutVite();
        $matchingEvent = $this->createEvent(['name' => 'مؤتمر التكنولوجيا']);
        $otherEvent = $this->createEvent(['name' => 'معرض التصميم']);
        $matchingRegistration = $this->createRegistration($matchingEvent);
        $this->createRegistration($otherEvent, [
            'name' => 'سارة علي',
            'whatsapp_number' => '+201111111111',
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('admin.event-registrations.index', [
                'event_id' => $matchingEvent->id,
                'search' => 'أحمد',
            ]))
            ->assertOk()
            ->assertSee($matchingRegistration->name)
            ->assertSee($matchingEvent->name)
            ->assertDontSee('سارة علي');
    }

    public function test_admin_can_select_an_event_when_creating_a_registration(): void
    {
        $this->withoutVite();
        $event = $this->createEvent();

        $this->actingAs(User::factory()->create())
            ->get(route('admin.event-registrations.create'))
            ->assertOk()
            ->assertSee('name="event_id"', false)
            ->assertSee('value="'.$event->id.'"', false)
            ->assertSee('تُحفظ التكلفة تلقائيًا');
    }

    public function test_admin_cannot_create_a_registration_with_invalid_attendee_data_or_event(): void
    {
        $event = $this->createEvent();

        $this->actingAs(User::factory()->create())
            ->from(route('admin.event-registrations.create'))
            ->post(route('admin.event-registrations.store'), $this->registrationAttributes($event, [
                'event_id' => 999,
                'whatsapp_number' => 'not-a-number',
                'count' => 0,
            ]))
            ->assertRedirect(route('admin.event-registrations.create'))
            ->assertSessionHasErrors([
                'event_id' => 'الفعالية المحددة غير موجودة.',
                'whatsapp_number' => 'أدخل رقم واتساب صحيحًا مع مفتاح الدولة، مثل +201234567890.',
                'count' => 'يجب أن يكون عدد الحضور شخصًا واحدًا على الأقل.',
            ]);

        $this->assertDatabaseCount('event_registrations', 0);
    }

    public function test_admin_can_update_attendee_count_using_the_saved_event_price_snapshot(): void
    {
        $event = $this->createEvent(['event_price' => '199.99']);
        $registration = $this->createRegistration($event);
        $event->update(['event_price' => '500.00']);

        $this->actingAs(User::factory()->create())
            ->put(route('admin.event-registrations.update', $registration), $this->registrationAttributes($event, [
                'count' => 4,
                'cost' => '0.00',
                'event_price_snapshot' => '1.00',
            ]))
            ->assertRedirect(route('admin.event-registrations.index'));

        $this->assertDatabaseHas('event_registrations', [
            'id' => $registration->id,
            'count' => 4,
            'event_price_snapshot' => '199.99',
            'cost' => '799.96',
        ]);
    }

    public function test_admin_can_move_registration_to_another_event_at_its_current_price(): void
    {
        $originalEvent = $this->createEvent(['event_price' => '199.99']);
        $newEvent = $this->createEvent([
            'name' => 'فعالية أخرى',
            'event_price' => '75.50',
        ]);
        $registration = $this->createRegistration($originalEvent);

        $this->actingAs(User::factory()->create())
            ->put(route('admin.event-registrations.update', $registration), $this->registrationAttributes($newEvent, [
                'count' => 2,
            ]))
            ->assertRedirect(route('admin.event-registrations.index'));

        $this->assertDatabaseHas('event_registrations', [
            'id' => $registration->id,
            'event_id' => $newEvent->id,
            'event_price_snapshot' => '75.50',
            'cost' => '151.00',
        ]);
    }

    public function test_admin_can_delete_a_registration_without_deleting_its_event(): void
    {
        $event = $this->createEvent();
        $registration = $this->createRegistration($event);

        $this->actingAs(User::factory()->create())
            ->delete(route('admin.event-registrations.destroy', $registration))
            ->assertRedirect(route('admin.event-registrations.index'));

        $this->assertDatabaseMissing('event_registrations', ['id' => $registration->id]);
        $this->assertModelExists($event);
    }

    public function test_registration_page_escapes_user_provided_content(): void
    {
        $this->withoutVite();
        $event = $this->createEvent(['name' => '<b>فعالية</b>']);
        $this->createRegistration($event, [
            'name' => '<script>alert(1)</script>',
            'nationality' => '<img src=x onerror=alert(2)>',
            'notes' => '<svg onload=alert(3)>',
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('admin.event-registrations.index'))
            ->assertOk()
            ->assertSee('&lt;b&gt;فعالية&lt;/b&gt;', false)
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
            'name' => 'ملتقى التقنية',
            'title' => 'مستقبل التقنية',
            'description' => 'وصف مختصر للفعالية.',
            'second_description' => 'تفاصيل الفعالية.',
            'date' => '2027-01-15',
            'event_time' => '18:30',
            'time' => 2,
            'duration_unit' => 'hours',
            'location' => 'القاهرة',
            'event_price' => '100.00',
        ], $overrides));
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function createRegistration(Event $event, array $overrides = []): EventRegistration
    {
        $attributes = array_merge($this->registrationAttributes($event), $overrides);
        $unitPrice = (string) $event->event_price;

        return EventRegistration::create(array_merge($attributes, [
            'event_price_snapshot' => $unitPrice,
            'cost' => EventRegistration::calculateCost($unitPrice, (int) $attributes['count']),
        ]));
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function registrationAttributes(Event $event, array $overrides = []): array
    {
        return array_merge([
            'event_id' => $event->id,
            'name' => 'أحمد محمد',
            'whatsapp_number' => '+201234567890',
            'count' => 2,
            'nationality' => 'مصري',
            'notes' => 'يرغب في حضور الجلسة الصباحية.',
        ], $overrides);
    }
}
