<?php

namespace Tests\Feature\Admin;

use App\Models\Program;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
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

    public function test_admin_can_create_a_course_with_a_course_name_and_translations(): void
    {
        $program = $this->createProgram();

        $this->actingAs(User::factory()->create())
            ->post(route('admin.courses.store'), $this->courseAttributes([
                'program_id' => $program->id,
                'course_name' => 'UI Design Basics',
                'course_name_ar' => 'أساسيات تصميم الواجهات',
            ]))
            ->assertRedirect(route('admin.courses.index', ['program_id' => $program->id]));

        $this->assertDatabaseHas('programs_details', [
            'program_id' => $program->id,
            'course_name' => 'UI Design Basics',
            'course_name_ar' => 'أساسيات تصميم الواجهات',
            'course_name_zh' => null,
        ]);
    }

    public function test_admin_can_update_the_course_name(): void
    {
        $course = $this->createProgram()->programDetails()->create($this->courseAttributes([
            'course_name' => 'الاسم القديم',
        ]));

        $this->actingAs(User::factory()->create())
            ->put(route('admin.courses.update', $course), $this->courseAttributes([
                'program_id' => $course->program_id,
                'course_name' => 'الاسم الجديد',
            ]))
            ->assertRedirect(route('admin.courses.index', ['program_id' => $course->program_id]));

        $this->assertSame('الاسم الجديد', $course->fresh()->course_name);
    }

    public function test_course_name_cannot_exceed_its_maximum_length(): void
    {
        $program = $this->createProgram();

        $this->actingAs(User::factory()->create())
            ->post(route('admin.courses.store'), $this->courseAttributes([
                'program_id' => $program->id,
                'course_name' => str_repeat('a', 151),
            ]))
            ->assertSessionHasErrors('course_name');

        $this->assertDatabaseCount('programs_details', 0);
    }

    public function test_course_list_shows_the_course_name_or_falls_back_to_the_program_name(): void
    {
        $this->withoutVite();
        $program = $this->createProgram(['name' => 'برنامج التصميم']);
        $program->programDetails()->create($this->courseAttributes(['course_name' => 'كورس الفوتوشوب']));
        $unnamedCourse = $program->programDetails()->create($this->courseAttributes());

        $this->actingAs(User::factory()->create())
            ->get(route('admin.courses.index', ['search' => 'الفوتوشوب']))
            ->assertOk()
            ->assertSee('كورس الفوتوشوب');

        $this->assertSame('برنامج التصميم', $unnamedCourse->displayName());
    }

    public function test_admin_can_create_a_course_with_a_picture(): void
    {
        Storage::fake('public');
        $program = $this->createProgram();

        $this->actingAs(User::factory()->create())
            ->post(route('admin.courses.store'), $this->courseAttributes([
                'program_id' => $program->id,
                'picture' => UploadedFile::fake()->image('course.jpg', 600, 400),
            ]))
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.courses.index', ['program_id' => $program->id]));

        $picture = $program->programDetails()->firstOrFail()->picture;

        $this->assertStringStartsWith('courses/', $picture);
        Storage::disk('public')->assertExists($picture);
    }

    public function test_new_course_picture_replaces_the_old_file(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('courses/old.jpg', 'old');
        $course = $this->createProgram()->programDetails()->create($this->courseAttributes(['picture' => 'courses/old.jpg']));

        $this->actingAs(User::factory()->create())
            ->put(route('admin.courses.update', $course), $this->courseAttributes([
                'program_id' => $course->program_id,
                'picture' => UploadedFile::fake()->image('new.png', 600, 400),
            ]))
            ->assertSessionHasNoErrors();

        $newPicture = $course->fresh()->picture;

        $this->assertNotSame('courses/old.jpg', $newPicture);
        Storage::disk('public')->assertExists($newPicture);
        Storage::disk('public')->assertMissing('courses/old.jpg');
    }

    public function test_course_keeps_its_picture_when_updated_without_a_new_one(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('courses/current.jpg', 'current');
        $course = $this->createProgram()->programDetails()->create($this->courseAttributes(['picture' => 'courses/current.jpg']));

        $this->actingAs(User::factory()->create())
            ->put(route('admin.courses.update', $course), $this->courseAttributes(['program_id' => $course->program_id]))
            ->assertSessionHasNoErrors();

        $this->assertSame('courses/current.jpg', $course->fresh()->picture);
        Storage::disk('public')->assertExists('courses/current.jpg');
    }

    public function test_course_picture_must_be_an_image(): void
    {
        Storage::fake('public');
        $program = $this->createProgram();

        $this->actingAs(User::factory()->create())
            ->post(route('admin.courses.store'), $this->courseAttributes([
                'program_id' => $program->id,
                'picture' => UploadedFile::fake()->create('course.pdf', 20, 'application/pdf'),
            ]))
            ->assertSessionHasErrors('picture');

        $this->assertDatabaseCount('programs_details', 0);
    }

    public function test_deleting_a_course_deletes_its_picture(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('courses/old.jpg', 'old');
        $course = $this->createProgram()->programDetails()->create($this->courseAttributes(['picture' => 'courses/old.jpg']));

        $this->actingAs(User::factory()->create())
            ->delete(route('admin.courses.destroy', $course));

        $this->assertModelMissing($course);
        Storage::disk('public')->assertMissing('courses/old.jpg');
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
