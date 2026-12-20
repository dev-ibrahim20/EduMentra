<?php

namespace Tests\Feature\Admin;

use App\Models\CourseApplication;
use App\Models\Program;
use App\Models\ProgramDetail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseApplicationControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_course_applications(): void
    {
        $this->get(route('admin.course-applications.index'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_create_a_course_application(): void
    {
        $course = $this->createCourse();

        $this->actingAs(User::factory()->create())
            ->post(route('admin.course-applications.store'), $this->applicationAttributes($course, [
                'id' => 999,
                'is_admin' => true,
            ]))
            ->assertRedirect(route('admin.course-applications.index'));

        $this->assertDatabaseHas('course_applications', [
            'required_course_id' => $course->id,
            'name' => 'محمد أحمد',
            'gender' => 'male',
            'whatsapp_number' => '+201234567890',
            'nationality' => 'مصري',
            'city' => 'القاهرة',
            'age' => 24,
            'learning_mode' => 'online',
            'current_level' => 'beginner',
            'language_communication' => 'ar',
        ]);
        $this->assertDatabaseMissing('course_applications', ['id' => 999]);
    }

    public function test_admin_can_select_a_course_when_creating_an_application(): void
    {
        $this->withoutVite();
        $course = $this->createCourse();

        $this->actingAs(User::factory()->create())
            ->get(route('admin.course-applications.create'))
            ->assertOk()
            ->assertSee('name="required_course_id"', false)
            ->assertSee('value="'.$course->id.'"', false)
            ->assertSee($course->program->name)
            ->assertSee($course->course_instructor);
    }

    public function test_admin_can_search_and_filter_course_applications(): void
    {
        $this->withoutVite();
        $matchingCourse = $this->createCourse([
            'program_name' => 'برنامج تحليل البيانات',
        ]);
        $otherCourse = $this->createCourse([
            'program_name' => 'برنامج تصميم الواجهات',
            'course_instructor' => 'مدرب آخر',
        ]);
        $matchingApplication = $this->createApplicantRecord($matchingCourse);
        $this->createApplicantRecord($otherCourse, [
            'name' => 'سارة علي',
            'whatsapp_number' => '+201111111111',
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('admin.course-applications.index', [
                'required_course_id' => $matchingCourse->id,
                'search' => 'محمد',
            ]))
            ->assertOk()
            ->assertSee($matchingApplication->name)
            ->assertSee($matchingCourse->program->name)
            ->assertDontSee('سارة علي');
    }

    public function test_admin_cannot_create_an_application_with_invalid_course_or_choices(): void
    {
        $course = $this->createCourse();

        $this->actingAs(User::factory()->create())
            ->from(route('admin.course-applications.create'))
            ->post(route('admin.course-applications.store'), $this->applicationAttributes($course, [
                'required_course_id' => 999,
                'gender' => 'unknown',
                'whatsapp_number' => 'not-a-number',
                'age' => 121,
                'learning_mode' => 'remote',
                'current_level' => 'expert',
                'language_communication' => 'xx',
            ]))
            ->assertRedirect(route('admin.course-applications.create'))
            ->assertSessionHasErrors([
                'required_course_id' => 'الكورس المحدد غير موجود.',
                'gender' => 'يرجى اختيار قيمة صحيحة لحقل النوع.',
                'whatsapp_number' => 'أدخل رقم واتساب صحيحًا مع مفتاح الدولة، مثل +201234567890.',
                'age' => 'تجاوز العمر الحد المسموح به.',
                'learning_mode' => 'يرجى اختيار قيمة صحيحة لحقل نمط التعلم.',
                'current_level' => 'يرجى اختيار قيمة صحيحة لحقل المستوى الحالي.',
                'language_communication' => 'يرجى اختيار قيمة صحيحة لحقل لغة التواصل.',
            ]);

        $this->assertDatabaseCount('course_applications', 0);
    }

    public function test_admin_can_update_course_application_details_and_course(): void
    {
        $course = $this->createCourse();
        $newCourse = $this->createCourse([
            'program_name' => 'برنامج جديد',
            'course_instructor' => 'مدرب جديد',
        ]);
        $application = $this->createApplicantRecord($course);

        $this->actingAs(User::factory()->create())
            ->put(route('admin.course-applications.update', $application), $this->applicationAttributes($newCourse, [
                'name' => 'اسم محدث',
                'gender' => 'female',
                'age' => 30,
                'learning_mode' => 'hybrid',
                'current_level' => 'advanced',
                'language_communication' => 'both',
            ]))
            ->assertRedirect(route('admin.course-applications.index'));

        $this->assertDatabaseHas('course_applications', [
            'id' => $application->id,
            'required_course_id' => $newCourse->id,
            'name' => 'اسم محدث',
            'gender' => 'female',
            'age' => 30,
            'learning_mode' => 'hybrid',
            'current_level' => 'advanced',
            'language_communication' => 'both',
        ]);
    }

    public function test_admin_can_delete_a_course_application(): void
    {
        $course = $this->createCourse();
        $application = $this->createApplicantRecord($course);

        $this->actingAs(User::factory()->create())
            ->delete(route('admin.course-applications.destroy', $application))
            ->assertRedirect(route('admin.course-applications.index'));

        $this->assertDatabaseMissing('course_applications', ['id' => $application->id]);
    }

    public function test_course_and_program_cannot_be_deleted_while_applications_exist(): void
    {
        $course = $this->createCourse();
        $application = $this->createApplicantRecord($course);
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->delete(route('admin.courses.destroy', $course))
            ->assertRedirect(route('admin.courses.index', ['program_id' => $course->program_id]))
            ->assertSessionHas('error', 'لا يمكن حذف الكورس لوجود طلبات تقديم مرتبطة به.');

        $this->actingAs($admin)
            ->delete(route('admin.programs.destroy', $course->program))
            ->assertRedirect(route('admin.programs.index'))
            ->assertSessionHas('error', 'لا يمكن حذف البرنامج لوجود طلبات تقديم مرتبطة بأحد كورساته.');

        $this->assertModelExists($course);
        $this->assertModelExists($application);
        $this->assertModelExists($course->program);
    }

    public function test_course_application_list_escapes_all_rendered_free_text(): void
    {
        $this->withoutVite();
        $course = $this->createCourse([
            'program_name' => '<b>برنامج</b>',
            'course_instructor' => '<svg onload=alert(1)>',
        ]);
        $this->createApplicantRecord($course, [
            'name' => '<script>alert(2)</script>',
            'nationality' => '<img src=x onerror=alert(3)>',
            'city' => '<iframe src=x></iframe>',
            'message_note' => '<svg onload=alert(4)>',
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('admin.course-applications.index'))
            ->assertOk()
            ->assertSee('&lt;b&gt;برنامج&lt;/b&gt;', false)
            ->assertSee('&lt;svg onload=alert(1)&gt;', false)
            ->assertSee('&lt;script&gt;alert(2)&lt;/script&gt;', false)
            ->assertSee('&lt;img src=x onerror=alert(3)&gt;', false)
            ->assertSee('&lt;iframe src=x&gt;&lt;/iframe&gt;', false)
            ->assertSee('&lt;svg onload=alert(4)&gt;', false)
            ->assertDontSee('<script>alert(2)</script>', false);
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function createCourse(array $overrides = []): ProgramDetail
    {
        $program = Program::create([
            'name' => $overrides['program_name'] ?? 'برنامج تجريبي',
            'description' => 'وصف البرنامج.',
            'tag' => 'تجريبي',
            'picture' => ['programs/test.webp'],
        ]);

        return $program->programDetails()->create([
            'programming_duration' => 3,
            'duration_unit' => 'months',
            'number_of_levels' => 2,
            'course_instructor' => $overrides['course_instructor'] ?? 'مدرب تجريبي',
            'course_price' => 500,
            'second_description' => 'وصف الكورس.',
            'features' => ['تدريب عملي'],
        ]);
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function createApplicantRecord(ProgramDetail $course, array $overrides = []): CourseApplication
    {
        return CourseApplication::create($this->applicationAttributes($course, $overrides));
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function applicationAttributes(ProgramDetail $course, array $overrides = []): array
    {
        return array_merge([
            'required_course_id' => $course->id,
            'name' => 'محمد أحمد',
            'gender' => 'male',
            'whatsapp_number' => '+201234567890',
            'nationality' => 'مصري',
            'city' => 'القاهرة',
            'age' => 24,
            'learning_mode' => 'online',
            'message_note' => 'أرغب في معرفة مواعيد الكورس.',
            'current_level' => 'beginner',
            'language_communication' => 'ar',
        ], $overrides);
    }
}
