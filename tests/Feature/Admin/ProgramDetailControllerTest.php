<?php

namespace Tests\Feature\Admin;

use App\Models\Program;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProgramDetailControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_the_course_page(): void
    {
        $this->get(route('admin.courses.index'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_view_all_courses_and_filter_by_program(): void
    {
        $this->withoutVite();
        $matchingProgram = $this->createProgram(['name' => 'برنامج التصميم']);
        $matchingCourse = $matchingProgram->programDetails()->create($this->courseAttributes([
            'second_description' => 'كورس تجربة المستخدم.',
        ]));
        $otherProgram = $this->createProgram(['name' => 'برنامج البرمجة']);
        $otherProgram->programDetails()->create($this->courseAttributes([
            'second_description' => 'كورس تطوير الويب.',
        ]));

        $this->actingAs(User::factory()->create())
            ->get(route('admin.courses.index', ['program_id' => $matchingProgram->id]))
            ->assertOk()
            ->assertSee($matchingCourse->second_description)
            ->assertSee('برنامج التصميم')
            ->assertDontSee('كورس تطوير الويب.')
            ->assertSee('href="'.route('admin.programs.index').'"', false)
            ->assertSee('href="'.route('admin.courses.index').'"', false);
    }

    public function test_admin_can_select_a_program_when_creating_a_course(): void
    {
        $program = $this->createProgram(['name' => 'برنامج التصميم']);

        $this->actingAs(User::factory()->create())
            ->get(route('admin.courses.create', ['program_id' => $program->id]))
            ->assertOk()
            ->assertSee('name="program_id"', false)
            ->assertSee('value="'.$program->id.'" selected', false);
    }

    public function test_admin_can_create_a_course_for_the_selected_program(): void
    {
        $program = $this->createProgram();

        $response = $this->actingAs(User::factory()->create())
            ->post(route('admin.courses.store'), $this->courseAttributes([
                'program_id' => $program->id,
                'features' => ['تدريب عملي', 'مشروع تطبيقي'],
            ]));

        $response->assertRedirect(route('admin.courses.index', ['program_id' => $program->id]));
        $this->assertDatabaseHas('programs_details', [
            'program_id' => $program->id,
            'course_instructor' => 'مدرب تجريبي',
            'duration_unit' => 'months',
        ]);
        $this->assertSame(
            ['تدريب عملي', 'مشروع تطبيقي'],
            $program->programDetails()->firstOrFail()->features,
        );
    }

    public function test_admin_cannot_create_a_course_for_a_nonexistent_program(): void
    {
        $this->actingAs(User::factory()->create())
            ->from(route('admin.courses.create'))
            ->post(route('admin.courses.store'), $this->courseAttributes([
                'program_id' => 999,
            ]))
            ->assertRedirect(route('admin.courses.create'))
            ->assertSessionHasErrors([
                'program_id' => 'البرنامج المحدد غير موجود.',
            ]);

        $this->assertDatabaseCount('programs_details', 0);
    }

    public function test_admin_cannot_create_a_course_with_duplicate_features(): void
    {
        $program = $this->createProgram();

        $this->actingAs(User::factory()->create())
            ->from(route('admin.courses.create'))
            ->post(route('admin.courses.store'), $this->courseAttributes([
                'program_id' => $program->id,
                'features' => ['تدريب عملي', 'تدريب عملي'],
            ]))
            ->assertRedirect(route('admin.courses.create'))
            ->assertSessionHasErrors([
                'features.1' => 'لا يمكن تكرار الميزة نفسها.',
            ]);

        $this->assertDatabaseCount('programs_details', 0);
    }

    public function test_admin_can_change_the_program_assigned_to_a_course(): void
    {
        $currentProgram = $this->createProgram(['name' => 'البرنامج الحالي']);
        $newProgram = $this->createProgram(['name' => 'البرنامج الجديد']);
        $course = $currentProgram->programDetails()->create($this->courseAttributes());

        $this->actingAs(User::factory()->create())
            ->put(route('admin.courses.update', $course), $this->courseAttributes([
                'program_id' => $newProgram->id,
                'course_instructor' => 'مدرب محدث',
            ]))
            ->assertRedirect(route('admin.courses.index', ['program_id' => $newProgram->id]));

        $this->assertDatabaseHas('programs_details', [
            'id' => $course->id,
            'program_id' => $newProgram->id,
            'course_instructor' => 'مدرب محدث',
        ]);
    }

    public function test_admin_can_delete_a_course_without_deleting_its_program(): void
    {
        $program = $this->createProgram();
        $course = $program->programDetails()->create($this->courseAttributes());

        $this->actingAs(User::factory()->create())
            ->delete(route('admin.courses.destroy', $course))
            ->assertRedirect(route('admin.courses.index', ['program_id' => $program->id]));

        $this->assertDatabaseMissing('programs_details', ['id' => $course->id]);
        $this->assertModelExists($program);
    }

    public function test_course_page_escapes_user_provided_content(): void
    {
        $this->withoutVite();
        $program = $this->createProgram([
            'name' => '<script>alert(1)</script>',
            'tag' => '<b>غير آمن</b>',
        ]);
        $program->programDetails()->create($this->courseAttributes([
            'course_instructor' => '<script>alert(2)</script>',
            'second_description' => '<img src=x onerror=alert(3)>',
        ]));

        $this->actingAs(User::factory()->create())
            ->get(route('admin.courses.index'))
            ->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertSee('&lt;img src=x onerror=alert(3)&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_admin_can_save_translated_features_aligned_with_english_features(): void
    {
        $program = $this->createProgram();

        $this->actingAs(User::factory()->create())
            ->post(route('admin.courses.store'), $this->courseAttributes([
                'program_id' => $program->id,
                'features' => ['Practical training', 'Final project'],
                'features_ar' => ['تدريب عملي', 'مشروع نهائي', ''],
                'features_zh' => ['', '最终项目'],
                'course_instructor_ar' => 'مدرب',
            ]))
            ->assertRedirect(route('admin.courses.index', ['program_id' => $program->id]));

        $course = $program->programDetails()->firstOrFail();

        $this->assertSame(['تدريب عملي', 'مشروع نهائي'], $course->features_ar);
        $this->assertSame([null, '最终项目'], $course->features_zh);
        $this->assertSame('مدرب', $course->course_instructor_ar);
        $this->assertSame([
            ['en' => 'Practical training', 'ar' => 'تدريب عملي', 'zh' => 'Practical training'],
            ['en' => 'Final project', 'ar' => 'مشروع نهائي', 'zh' => '最终项目'],
        ], $course->translatedListItems('features'));
    }

    public function test_admin_cannot_save_more_translated_features_than_english_features(): void
    {
        $program = $this->createProgram();

        $this->actingAs(User::factory()->create())
            ->post(route('admin.courses.store'), $this->courseAttributes([
                'program_id' => $program->id,
                'features' => ['Practical training'],
                'features_ar' => ['تدريب عملي', 'مشروع نهائي'],
            ]))
            ->assertSessionHasErrors('features_ar')
            ->assertSessionDoesntHaveErrors('features_zh');

        $this->assertDatabaseCount('programs_details', 0);
    }

    public function test_course_edit_form_shows_one_translation_row_per_english_feature(): void
    {
        $course = $this->createProgram()->programDetails()->create($this->courseAttributes([
            'features' => ['Practical training', 'Final project'],
            'features_ar' => [null, 'مشروع نهائي'],
        ]));

        $content = $this->actingAs(User::factory()->create())
            ->get(route('admin.courses.edit', $course))
            ->assertOk()
            ->assertSee('name="features_ar[]" value="مشروع نهائي"', false)
            ->getContent();

        $this->assertSame(2, substr_count($content, 'name="features_ar[]"'));
        $this->assertSame(2, substr_count($content, 'name="features_zh[]"'));
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function createProgram(array $overrides = []): Program
    {
        return Program::create(array_merge([
            'name' => 'برنامج تجريبي',
            'description' => 'وصف البرنامج.',
            'tag' => 'اختبار',
            'picture' => ['programs/test.webp'],
        ], $overrides));
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function courseAttributes(array $overrides = []): array
    {
        return array_merge([
            'programming_duration' => 6,
            'duration_unit' => 'months',
            'number_of_levels' => 3,
            'course_instructor' => 'مدرب تجريبي',
            'course_price' => 1250,
            'second_description' => 'تفاصيل الكورس.',
            'features' => ['مشاريع عملية'],
        ], $overrides);
    }
}
