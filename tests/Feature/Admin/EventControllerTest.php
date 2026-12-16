<?php

namespace Tests\Feature\Admin;

use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_event_management(): void
    {
        $this->get(route('admin.events.index'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_create_an_event_with_its_schedule_duration_and_price(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('admin.events.store'), $this->eventAttributes())
            ->assertRedirect(route('admin.events.index'));

        $this->assertDatabaseHas('events', [
            'name' => 'ملتقى التقنية',
            'title' => 'مستقبل التقنية',
            'date' => '2027-01-15',
            'time' => 2.5,
            'duration_unit' => 'hours',
            'location' => 'القاهرة',
            'event_price' => 250,
        ]);

        $event = Event::query()->firstOrFail();
        $this->assertSame('18:30', substr((string) $event->event_time, 0, 5));
        $this->assertSame('2.50', $event->time);
        $this->assertSame('250.00', $event->event_price);
    }

    public function test_admin_can_search_events_by_name_title_description_or_location(): void
    {
        $this->withoutVite();
        $this->createEvent(['location' => 'مكتبة الإسكندرية']);
        $this->createEvent([
            'name' => 'ندوة تصميم',
            'title' => 'التصميم الإبداعي',
            'location' => 'القاهرة',
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('admin.events.index', ['search' => 'الإسكندرية']))
            ->assertOk()
            ->assertSee('ملتقى التقنية')
            ->assertDontSee('ندوة تصميم')
            ->assertSee('href="'.route('admin.events.index').'"', false);
    }

    public function test_admin_cannot_create_an_event_without_required_fields(): void
    {
        $this->actingAs(User::factory()->create())
            ->from(route('admin.events.create'))
            ->post(route('admin.events.store'), [])
            ->assertRedirect(route('admin.events.create'))
            ->assertSessionHasErrors([
                'name' => 'حقل اسم الفعالية مطلوب.',
                'title' => 'حقل عنوان الفعالية مطلوب.',
                'description' => 'حقل الوصف المختصر مطلوب.',
                'second_description' => 'حقل الوصف التفصيلي مطلوب.',
                'date' => 'حقل تاريخ الفعالية مطلوب.',
                'event_time' => 'حقل موعد بدء الفعالية مطلوب.',
                'time' => 'حقل مدة الفعالية مطلوب.',
                'duration_unit' => 'حقل وحدة مدة الفعالية مطلوب.',
                'location' => 'حقل مكان الفعالية مطلوب.',
                'event_price' => 'حقل سعر الفعالية مطلوب.',
            ]);

        $this->assertDatabaseCount('events', 0);
    }

    public function test_admin_cannot_save_an_invalid_duration_unit_time_or_price(): void
    {
        $this->actingAs(User::factory()->create())
            ->from(route('admin.events.create'))
            ->post(route('admin.events.store'), $this->eventAttributes([
                'date' => '15-01-2027',
                'event_time' => '25:61',
                'time' => 0,
                'duration_unit' => 'weeks',
                'event_price' => -1,
            ]))
            ->assertRedirect(route('admin.events.create'))
            ->assertSessionHasErrors([
                'date' => 'صيغة تاريخ الفعالية غير صحيحة.',
                'event_time' => 'صيغة موعد بدء الفعالية غير صحيحة.',
                'time' => 'قيمة مدة الفعالية أقل من الحد المسموح به.',
                'duration_unit' => 'يرجى اختيار قيمة صحيحة لحقل وحدة مدة الفعالية.',
                'event_price' => 'قيمة سعر الفعالية أقل من الحد المسموح به.',
            ]);

        $this->assertDatabaseCount('events', 0);
    }

    public function test_admin_can_update_an_event(): void
    {
        $event = $this->createEvent();

        $this->actingAs(User::factory()->create())
            ->put(route('admin.events.update', $event), $this->eventAttributes([
                'name' => 'ملتقى محدث',
                'date' => '2027-02-20',
                'event_price' => 0,
                'duration_unit' => 'days',
            ]))
            ->assertRedirect(route('admin.events.index'));

        $this->assertDatabaseHas('events', [
            'id' => $event->id,
            'name' => 'ملتقى محدث',
            'date' => '2027-02-20',
            'event_price' => 0,
            'duration_unit' => 'days',
        ]);
    }

    public function test_admin_can_delete_an_event(): void
    {
        $event = $this->createEvent();

        $this->actingAs(User::factory()->create())
            ->delete(route('admin.events.destroy', $event))
            ->assertRedirect(route('admin.events.index'));

        $this->assertDatabaseMissing('events', ['id' => $event->id]);
    }

    public function test_admin_cannot_delete_an_event_that_has_registrations(): void
    {
        $event = $this->createEvent();
        $event->registrations()->create([
            'name' => 'أحمد محمد',
            'whatsapp_number' => '+201234567890',
            'count' => 2,
            'nationality' => 'مصري',
            'event_price_snapshot' => '100.00',
            'cost' => EventRegistration::calculateCost('100.00', 2),
        ]);

        $this->actingAs(User::factory()->create())
            ->delete(route('admin.events.destroy', $event))
            ->assertRedirect(route('admin.events.index'))
            ->assertSessionHas('error', 'لا يمكن حذف فعالية لها تسجيلات حضور. احذف التسجيلات أولًا إذا كنت متأكدًا.');

        $this->assertModelExists($event);
        $this->assertDatabaseCount('event_registrations', 1);
    }

    public function test_event_form_escapes_user_provided_content(): void
    {
        $this->withoutVite();
        $event = $this->createEvent([
            'name' => '<script>alert(1)</script>',
            'title' => '<img src=x onerror=alert(2)>',
            'description' => '<svg onload=alert(3)>',
            'second_description' => '<iframe src=x></iframe>',
            'location' => '<b>مكان غير آمن</b>',
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('admin.events.edit', $event))
            ->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertSee('&lt;img src=x onerror=alert(2)&gt;', false)
            ->assertSee('&lt;svg onload=alert(3)&gt;', false)
            ->assertSee('&lt;iframe src=x&gt;&lt;/iframe&gt;', false)
            ->assertSee('&lt;b&gt;مكان غير آمن&lt;/b&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function createEvent(array $overrides = []): Event
    {
        return Event::create(array_merge($this->eventAttributes(), $overrides));
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function eventAttributes(array $overrides = []): array
    {
        return array_merge([
            'name' => 'ملتقى التقنية',
            'title' => 'مستقبل التقنية',
            'description' => 'لقاء لمناقشة مستقبل التقنية.',
            'second_description' => 'تفاصيل برنامج الفعالية ومحاورها.',
            'date' => '2027-01-15',
            'event_time' => '18:30',
            'time' => 2.5,
            'duration_unit' => 'hours',
            'location' => 'القاهرة',
            'event_price' => 250,
        ], $overrides);
    }
}
