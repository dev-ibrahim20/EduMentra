<?php

namespace Tests\Feature;

use App\Models\Instructor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class InstructorDetailsTest extends TestCase
{
    use RefreshDatabase;

    public function test_instructor_card_links_to_its_slug_and_displays_its_details(): void
    {
        $this->withoutVite();
        $instructor = $this->createInstructor();

        $this->get(route('frontend.instructors'))
            ->assertOk()
            ->assertSee(route('frontend.instructor.show', ['instructor' => $instructor->slug]), false);

        $this->get(route('frontend.instructor.show', ['instructor' => $instructor->slug]))
            ->assertOk()
            ->assertSee('Amina Hassan')
            ->assertSee('Arabic language teaching')
            ->assertSee('Arabic, English')
            ->assertSee('Interactive lessons')
            ->assertSee('Arabic Instructor')
            ->assertSee('Amina Hassan')
            ->assertSee('5 years of teaching experience');
    }

    public function test_discover_more_button_is_shown_in_every_website_language(): void
    {
        $this->withoutVite();
        $this->createInstructor();

        $content = $this->get(route('frontend.instructors'))->assertOk()->getContent();

        $this->assertMatchesRegularExpression(
            '/<span data-en="Discover More"\s+data-ar="اكتشف المزيد"\s+data-zh="了解更多">Discover More<\/span>/u',
            $content,
        );
    }

    #[DataProvider('teacherFormats')]
    public function test_teaching_format_is_shown_in_every_website_language(string $format, string $english, string $arabic, string $chinese): void
    {
        $this->withoutVite();
        $instructor = $this->createInstructor(['teacher_format' => $format]);

        $this->get(route('frontend.instructor.show', ['instructor' => $instructor->slug]))
            ->assertOk()
            ->assertSee("<strong data-en=\"{$english}\" data-ar=\"{$arabic}\" data-zh=\"{$chinese}\">{$english}</strong>", false);
    }

    /**
     * @return array<string, array{string, string, string, string}>
     */
    public static function teacherFormats(): array
    {
        return [
            'online' => ['online', 'Online', 'أونلاين', '线上'],
            'in person' => ['in_person', 'In person', 'حضوري', '线下'],
            'hybrid' => ['hybrid', 'Hybrid', 'هجين', '线上线下结合'],
        ];
    }

    #[DataProvider('experienceYears')]
    public function test_experience_is_shown_in_every_website_language(int $years, string $english, string $arabic, string $chinese): void
    {
        $this->withoutVite();
        $instructor = $this->createInstructor(['experience' => $years]);

        $this->get(route('frontend.instructor.show', ['instructor' => $instructor->slug]))
            ->assertOk()
            ->assertSee("<span data-en=\"{$english}\" data-ar=\"{$arabic}\" data-zh=\"{$chinese}\">{$english}</span>", false);
    }

    /**
     * @return array<string, array{int, string, string, string}>
     */
    public static function experienceYears(): array
    {
        return [
            'one year' => [1, '1 year of teaching experience', 'خبرة سنة واحدة في التدريس', '1 年教学经验'],
            'two years' => [2, '2 years of teaching experience', 'خبرة سنتين في التدريس', '2 年教学经验'],
            'several years' => [5, '5 years of teaching experience', 'خبرة 5 سنوات في التدريس', '5 年教学经验'],
            'many years' => [15, '15 years of teaching experience', 'خبرة 15 سنة في التدريس', '15 年教学经验'],
        ];
    }

    public function test_unknown_instructor_slug_returns_not_found(): void
    {
        $this->get('/instructor/unknown-instructor')->assertNotFound();
    }

    public function test_instructors_page_shows_empty_state_when_database_has_no_instructors(): void
    {
        $this->withoutVite();

        $this->get(route('frontend.instructors'))
            ->assertOk()
            ->assertSee('لا يوجد معلمين حاليا')
            ->assertDontSee('Instructor Name');
    }

    public function test_instructors_with_the_same_name_receive_unique_slugs(): void
    {
        $firstInstructor = $this->createInstructor();
        $secondInstructor = $this->createInstructor();

        $this->assertSame('amina-hassan', $firstInstructor->slug);
        $this->assertSame('amina-hassan-2', $secondInstructor->slug);
    }

    public function test_instructor_details_escape_admin_provided_content(): void
    {
        $this->withoutVite();
        $instructor = $this->createInstructor([
            'name' => '<script>alert(1)</script>',
            'description' => '<img src=x onerror=alert(2)>',
        ]);

        $this->get(route('frontend.instructor.show', ['instructor' => $instructor->slug]))
            ->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertSee('&lt;img src=x onerror=alert(2)&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_teaching_focus_shows_the_first_item_and_background_lists_every_item(): void
    {
        $instructor = $this->createInstructor([
            'teaching_focus' => ['Conversation', 'Grammar', 'Exam preparation'],
            'teaching_focus_ar' => ['المحادثة'],
        ]);

        $content = $this->get(route('frontend.instructor.show', ['instructor' => $instructor->slug]))
            ->assertOk()
            ->assertDontSee('Conversation, Grammar')
            ->getContent();

        $this->assertSame(2, substr_count($content, 'data-en="Conversation" data-ar="المحادثة" data-zh="Conversation"'));
        $this->assertSame(1, substr_count($content, '>Grammar</span>'));
        $this->assertSame(1, substr_count($content, '>Exam preparation</span>'));
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function createInstructor(array $overrides = []): Instructor
    {
        return Instructor::create(array_merge([
            'name' => 'Amina Hassan',
            'description' => 'Arabic language teaching',
            'specialization' => 'Arabic Language',
            'picture' => 'instructors/amina.jpg',
            'title_job' => 'Arabic Instructor',
            'language' => ['Arabic', 'English'],
            'teacher_format' => 'Online',
            'teaching_focus' => ['Interactive lessons'],
            'experience' => 5,
        ], $overrides));
    }
}
