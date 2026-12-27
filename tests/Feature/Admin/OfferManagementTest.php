<?php

namespace Tests\Feature\Admin;

use App\Models\Offer;
use App\Models\Program;
use App\Models\ProgramDetail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OfferManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_guest_is_redirected_from_the_offers_dashboard(): void
    {
        $this->get(route('admin.offers.index'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_open_offer_form_with_hours_courses_only(): void
    {
        $this->createCourse('Hours course', 10, 'hours');
        $this->createCourse('Days course', 2, 'days');

        $this->actingAs($this->createAdmin())
            ->get(route('admin.offers.create'))
            ->assertOk()
            ->assertSee('name="name"', false)
            ->assertSee('name="count_student"', false)
            ->assertSee('name="price"', false)
            ->assertSee('name="price_after_discount"', false)
            ->assertSee('name="courses[]"', false)
            ->assertSee('Hours course')
            ->assertDontSee('Days course');
    }

    public function test_admin_can_create_offer_for_multiple_courses_and_calculates_values_per_course(): void
    {
        $tenHourCourse = $this->createCourse('Ten hour course', 10);
        $thirtyHourCourse = $this->createCourse('Thirty hour course', 30);

        $this->actingAs($this->createAdmin())
            ->post(route('admin.offers.store'), $this->formData([
                $tenHourCourse->id,
                $thirtyHourCourse->id,
            ]))
            ->assertRedirect(route('admin.offers.index'))
            ->assertSessionHas('status', 'تمت إضافة العرض بنجاح.');

        $offer = Offer::query()->with('courses')->sole();

        $this->assertDatabaseHas('offers', [
            'id' => $offer->id,
            'name' => 'Summer course offer',
            'count_student' => 25,
            'price' => 1200,
            'price_after_discount' => 900,
        ]);
        $this->assertDatabaseHas('offer_program_detail', [
            'offer_id' => $offer->id,
            'program_detail_id' => $tenHourCourse->id,
        ]);
        $this->assertDatabaseHas('offer_program_detail', [
            'offer_id' => $offer->id,
            'program_detail_id' => $thirtyHourCourse->id,
        ]);
        $this->assertSame(25.0, $offer->discountPercentage());
        $this->assertSame(90.0, $offer->hourlyPriceFor($tenHourCourse));
        $this->assertSame(30.0, $offer->hourlyPriceFor($thirtyHourCourse));
        $this->assertSame(120.0, $offer->originalHourlyPriceFor($tenHourCourse));
        $this->assertSame(40.0, $offer->originalHourlyPriceFor($thirtyHourCourse));

        $this->get(route('admin.offers.index'))
            ->assertOk()
            ->assertSee('25.00%')
            ->assertSee('90.00')
            ->assertSee('30.00');
    }

    public function test_admin_can_create_an_hourly_offer_and_calculates_course_totals(): void
    {
        $course = $this->createCourse('Ten hour course', 10);

        $this->actingAs($this->createAdmin())
            ->post(route('admin.offers.store'), $this->formData([$course->id], [
                'price_type' => 'hourly',
                'price' => 20,
                'price_after_discount' => 15,
            ]))
            ->assertSessionHasNoErrors();

        $offer = Offer::query()->sole();

        $this->assertTrue($offer->isHourly());
        $this->assertSame(20.0, $offer->originalHourlyPriceFor($course));
        $this->assertSame(15.0, $offer->hourlyPriceFor($course));
        $this->assertSame(200.0, $offer->originalTotalPriceFor($course));
        $this->assertSame(150.0, $offer->totalPriceFor($course));
        $this->assertSame(50.0, $offer->savingsFor($course));

        $this->get(route('admin.offers.edit', $offer))
            ->assertOk()
            ->assertSee('<option value="hourly" selected', false);
    }

    public function test_offer_rejects_an_unknown_price_type(): void
    {
        $course = $this->createCourse('Hours course', 10);

        $this->actingAs($this->createAdmin())
            ->post(route('admin.offers.store'), $this->formData([$course->id], ['price_type' => 'daily']))
            ->assertSessionHasErrors('price_type');

        $this->assertDatabaseCount('offers', 0);
    }

    public function test_admin_can_save_and_edit_the_offer_name_in_every_language(): void
    {
        $admin = $this->createAdmin();
        $course = $this->createCourse('Arabic Basics', 10);

        $this->actingAs($admin)
            ->post(route('admin.offers.store'), $this->formData([$course->id], [
                'name_ar' => 'عرض الصيف',
                'name_zh' => '夏季优惠',
            ]))
            ->assertSessionHasNoErrors();

        $offer = Offer::query()->firstOrFail();
        $this->assertSame(['en' => 'Summer course offer', 'ar' => 'عرض الصيف', 'zh' => '夏季优惠'], $offer->translations('name'));

        $this->actingAs($admin)
            ->get(route('admin.offers.edit', $offer))
            ->assertOk()
            ->assertSee('name="name_ar" type="text" value="عرض الصيف"', false)
            ->assertSee('name="name_zh" type="text" value="夏季优惠"', false);

        $this->actingAs($admin)
            ->put(route('admin.offers.update', $offer), $this->formData([$course->id], ['name_ar' => 'عرض الشتاء', 'name_zh' => '']))
            ->assertSessionHasNoErrors();

        $this->assertSame(
            ['en' => 'Summer course offer', 'ar' => 'عرض الشتاء', 'zh' => 'Summer course offer'],
            $offer->fresh()->translations('name'),
        );
    }

    public function test_offer_name_translation_cannot_exceed_its_maximum_length(): void
    {
        $course = $this->createCourse('Arabic Basics', 10);

        $this->actingAs($this->createAdmin())
            ->post(route('admin.offers.store'), $this->formData([$course->id], ['name_ar' => str_repeat('ع', 151)]))
            ->assertSessionHasErrors('name_ar');

        $this->assertDatabaseCount('offers', 0);
    }

    public function test_offer_rejects_courses_that_are_not_measured_in_hours(): void
    {
        $daysCourse = $this->createCourse('Days course', 2, 'days');

        $this->actingAs($this->createAdmin())
            ->post(route('admin.offers.store'), $this->formData([$daysCourse->id]))
            ->assertSessionHasErrors([
                'courses.0' => 'يمكن ربط العرض بالكورسات المسجلة بوحدة الساعات فقط.',
            ]);

        $this->assertDatabaseCount('offers', 0);
    }

    public function test_course_linked_to_an_offer_cannot_change_to_days_or_months(): void
    {
        $course = $this->createCourse('Hours course', 10);
        $offer = Offer::create([
            'name' => 'Course offer',
            'count_student' => 10,
            'price' => 1000,
            'price_after_discount' => 800,
        ]);
        $offer->courses()->attach($course);

        $this->actingAs($this->createAdmin())
            ->put(route('admin.courses.update', $course), [
                'program_id' => $course->program_id,
                'programming_duration' => 2,
                'duration_unit' => 'days',
                'number_of_levels' => 1,
                'course_instructor' => 'Course instructor',
                'course_price' => 1200,
                'second_description' => 'Course description.',
                'features' => ['Feature one'],
            ])
            ->assertSessionHasErrors([
                'duration_unit' => 'لا يمكن تغيير وحدة المدة إلى أيام أو شهور ما دام الكورس مرتبطًا بعرض.',
            ]);

        $this->assertSame('hours', $course->refresh()->duration_unit);
    }

    public function test_offer_rejects_discounted_price_greater_than_original_price(): void
    {
        $course = $this->createCourse('Hours course', 10);

        $this->actingAs($this->createAdmin())
            ->post(route('admin.offers.store'), $this->formData([$course->id], [
                'price_after_discount' => 1200.01,
            ]))
            ->assertSessionHasErrors([
                'price_after_discount' => 'السعر بعد الخصم يجب ألا يتجاوز السعر قبل الخصم.',
            ]);

        $this->assertDatabaseCount('offers', 0);
    }

    public function test_admin_can_update_offer_and_replace_its_courses(): void
    {
        $originalCourse = $this->createCourse('Original course', 10);
        $replacementCourse = $this->createCourse('Replacement course', 20);
        $offer = Offer::create([
            'name' => 'Old offer',
            'count_student' => 10,
            'price' => 1000,
            'price_after_discount' => 800,
        ]);
        $offer->courses()->attach($originalCourse);

        $this->actingAs($this->createAdmin())
            ->put(route('admin.offers.update', $offer), $this->formData([$replacementCourse->id], [
                'name' => 'Updated offer',
                'price' => 1500,
                'price_after_discount' => 1000,
            ]))
            ->assertRedirect(route('admin.offers.index'))
            ->assertSessionHas('status', 'تم تحديث العرض بنجاح.');

        $offer->refresh();
        $this->assertSame('Updated offer', $offer->name);
        $this->assertDatabaseMissing('offer_program_detail', [
            'offer_id' => $offer->id,
            'program_detail_id' => $originalCourse->id,
        ]);
        $this->assertDatabaseHas('offer_program_detail', [
            'offer_id' => $offer->id,
            'program_detail_id' => $replacementCourse->id,
        ]);
    }

    public function test_admin_can_delete_offer_and_its_course_links(): void
    {
        $course = $this->createCourse('Hours course', 10);
        $offer = Offer::create([
            'name' => 'Offer to delete',
            'count_student' => 10,
            'price' => 1000,
            'price_after_discount' => 800,
        ]);
        $offer->courses()->attach($course);

        $this->actingAs($this->createAdmin())
            ->delete(route('admin.offers.destroy', $offer))
            ->assertRedirect(route('admin.offers.index'))
            ->assertSessionHas('status', 'تم حذف العرض بنجاح.');

        $this->assertModelMissing($offer);
        $this->assertDatabaseMissing('offer_program_detail', [
            'offer_id' => $offer->id,
            'program_detail_id' => $course->id,
        ]);
    }

    public function test_admin_cannot_delete_a_course_linked_to_an_offer(): void
    {
        $course = $this->createCourse('Hours course', 10);
        $offer = Offer::create([
            'name' => 'Course offer',
            'count_student' => 10,
            'price' => 1000,
            'price_after_discount' => 800,
        ]);
        $offer->courses()->attach($course);

        $this->actingAs($this->createAdmin())
            ->delete(route('admin.courses.destroy', $course))
            ->assertRedirect(route('admin.courses.index', ['program_id' => $course->program_id]))
            ->assertSessionHas('error', 'لا يمكن حذف الكورس لوجود عروض مرتبطة به. أزله من العروض أولًا.');

        $this->assertModelExists($course);
        $this->assertDatabaseHas('offer_program_detail', [
            'offer_id' => $offer->id,
            'program_detail_id' => $course->id,
        ]);
    }

    public function test_admin_cannot_delete_a_program_with_courses_linked_to_offers(): void
    {
        $course = $this->createCourse('Hours course', 10);
        $program = $course->program;
        $offer = Offer::create([
            'name' => 'Course offer',
            'count_student' => 10,
            'price' => 1000,
            'price_after_discount' => 800,
        ]);
        $offer->courses()->attach($course);

        $this->actingAs($this->createAdmin())
            ->delete(route('admin.programs.destroy', $program))
            ->assertRedirect(route('admin.programs.index'))
            ->assertSessionHas('error', 'لا يمكن حذف البرنامج لوجود عروض مرتبطة بأحد كورساته. أزل الكورسات من العروض أولًا.');

        $this->assertModelExists($course);
        $this->assertDatabaseHas('offer_program_detail', [
            'offer_id' => $offer->id,
            'program_detail_id' => $course->id,
        ]);
    }

    private function createCourse(string $programName, float $duration, string $unit = 'hours'): ProgramDetail
    {
        $program = Program::create([
            'name' => $programName,
            'description' => 'Arabic course program.',
            'tag' => 'Arabic',
            'picture' => ['programs/test.webp'],
        ]);

        return ProgramDetail::create([
            'program_id' => $program->id,
            'programming_duration' => $duration,
            'duration_unit' => $unit,
            'number_of_levels' => 1,
            'course_instructor' => 'Course instructor',
            'course_price' => 1200,
            'second_description' => 'Course description.',
            'features' => ['Feature one'],
        ]);
    }

    private function createAdmin(): User
    {
        return User::create([
            'name' => 'Offers Admin',
            'email' => 'offers-admin@example.com',
            'password' => 'password',
        ]);
    }

    /**
     * @param  list<int>  $courseIds
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function formData(array $courseIds, array $overrides = []): array
    {
        return [
            'name' => 'Summer course offer',
            'count_student' => 25,
            'price_type' => 'total',
            'price' => 1200,
            'price_after_discount' => 900,
            'courses' => $courseIds,
            ...$overrides,
        ];
    }
}
