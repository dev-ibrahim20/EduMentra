<?php

namespace Tests\Feature;

use App\Models\CourseApplication;
use App\Models\Program;
use App\Models\ProgramDetail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProgramCourseFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_program_page_shows_program_details_and_links_to_its_courses_page(): void
    {
        $program = $this->createProgram();

        $this->get(route('frontend.program.show', ['program' => $program->id]))
            ->assertOk()
            ->assertSee('Web Development Basics')
            ->assertSee('Learn to build websites.')
            ->assertSee(route('frontend.program.courses', ['program' => $program->id]), false);
    }

    public function test_program_courses_page_lists_only_that_programs_courses(): void
    {
        $program = $this->createProgram();
        $course = $this->createCourse($program, ['course_instructor' => 'Ahmed Ali']);
        $otherCourse = $this->createCourse($this->createProgram(['name' => 'Other Program']), [
            'course_instructor' => 'Not In This Program',
        ]);

        $this->get(route('frontend.program.courses', ['program' => $program->id]))
            ->assertOk()
            ->assertSee('Web Development Basics')
            ->assertSee('Ahmed Ali')
            ->assertSee('$250', false)
            ->assertSee(route('frontend.course.show', ['course' => $course->id]), false)
            ->assertDontSee('Not In This Program')
            ->assertDontSee(route('frontend.course.show', ['course' => $otherCourse->id]), false);
    }

    public function test_program_courses_page_shows_empty_message_when_program_has_no_courses(): void
    {
        $program = $this->createProgram();

        $this->get(route('frontend.program.courses', ['program' => $program->id]))
            ->assertOk()
            ->assertSee('No courses are available in this program yet.');
    }

    public function test_courses_page_links_each_course_to_its_details(): void
    {
        $course = $this->createCourse($this->createProgram());

        $this->get(route('frontend.courses'))
            ->assertOk()
            ->assertSee(route('frontend.course.show', ['course' => $course->id]), false);
    }

    public function test_course_details_page_shows_course_information_and_application_form(): void
    {
        $course = $this->createCourse($this->createProgram(), [
            'second_description' => 'A hands-on course for beginners.',
            'features' => ['HTML fundamentals', 'CSS layouts'],
        ]);

        $this->get(route('frontend.course.show', ['course' => $course->id]))
            ->assertOk()
            ->assertSee('Web Development Basics')
            ->assertSee('A hands-on course for beginners.')
            ->assertSee('HTML fundamentals')
            ->assertSee('CSS layouts')
            ->assertSee('5 ساعات')
            ->assertSee(route('frontend.course.apply', ['course' => $course->id]), false);
    }

    public function test_unknown_course_returns_not_found(): void
    {
        $this->get('/courses/999')->assertNotFound();
        $this->post('/courses/999/apply', $this->validApplication())->assertNotFound();
    }

    public function test_valid_application_is_saved_for_the_course(): void
    {
        $course = $this->createCourse($this->createProgram());

        $this->postJson(route('frontend.course.apply', ['course' => $course->id]), $this->validApplication())
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('course_applications', [
            'required_course_id' => $course->id,
            'name' => 'Sara Hassan',
            'gender' => 'female',
            'whatsapp_number' => '+201234567890',
            'nationality' => 'Egyptian',
            'city' => 'Cairo',
            'age' => 25,
            'learning_mode' => 'online',
            'message_note' => 'I want to build my own website.',
            'current_level' => 'beginner',
            'language_communication' => 'ar',
        ]);
    }

    public function test_application_without_required_fields_is_rejected(): void
    {
        $course = $this->createCourse($this->createProgram());

        $this->postJson(route('frontend.course.apply', ['course' => $course->id]), [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'fullName' => 'حقل الاسم مطلوب.',
                'gender',
                'phone',
                'nationality',
                'city',
                'age',
                'learning_mode',
                'current_level',
                'language_communication',
            ]);

        $this->assertSame(0, CourseApplication::query()->count());
    }

    public function test_application_with_phone_missing_country_code_is_rejected(): void
    {
        $course = $this->createCourse($this->createProgram());

        $this->postJson(
            route('frontend.course.apply', ['course' => $course->id]),
            [...$this->validApplication(), 'phone' => '01234567890'],
        )
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'phone' => 'أدخل رقم واتساب صحيحًا مع مفتاح الدولة، مثل +201234567890.',
            ]);

        $this->assertSame(0, CourseApplication::query()->count());
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function createProgram(array $attributes = []): Program
    {
        return Program::create([
            'name' => 'Web Development Basics',
            'description' => 'Learn to build websites.',
            'tag' => 'Programming',
            'picture' => 'programs/web.jpg',
            ...$attributes,
        ]);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function createCourse(Program $program, array $attributes = []): ProgramDetail
    {
        return ProgramDetail::create([
            'program_id' => $program->id,
            'programming_duration' => 5,
            'duration_unit' => 'hours',
            'number_of_levels' => 3,
            'course_instructor' => 'Instructor Name',
            'course_price' => 250,
            'second_description' => 'Course description.',
            'features' => [],
            ...$attributes,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validApplication(): array
    {
        return [
            'fullName' => 'Sara Hassan',
            'gender' => 'female',
            'phone' => '+201234567890',
            'nationality' => 'Egyptian',
            'city' => 'Cairo',
            'age' => 25,
            'learning_mode' => 'online',
            'message_note' => 'I want to build my own website.',
            'current_level' => 'beginner',
            'language_communication' => 'ar',
        ];
    }
}
