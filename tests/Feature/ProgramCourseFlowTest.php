<?php

namespace Tests\Feature;

use App\Models\CourseApplication;
use App\Models\LearningAction;
use App\Models\Offer;
use App\Models\Program;
use App\Models\ProgramDetail;
use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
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

    public function test_program_page_course_links_open_only_that_programs_courses(): void
    {
        $program = $this->createProgram();
        $this->createCourse($program);

        $content = $this->get(route('frontend.program.show', ['program' => $program->id]))->assertOk()->getContent();

        $this->assertSame(2, substr_count($content, 'href="'.route('frontend.program.courses', ['program' => $program->id]).'"'));
        $this->assertStringNotContainsString('href="'.route('frontend.courses').'"', $content);
    }

    public function test_program_page_outputs_each_language_and_falls_back_to_english(): void
    {
        $program = $this->createProgram([
            'name_ar' => 'أساسيات تطوير الويب',
            'name_zh' => '网页开发基础',
            'description_ar' => 'تعلم بناء المواقع.',
        ]);

        $this->get(route('frontend.program.show', ['program' => $program->id]))
            ->assertOk()
            ->assertSee('data-en="Web Development Basics" data-ar="أساسيات تطوير الويب" data-zh="网页开发基础"', false)
            ->assertSee('data-en="Learn to build websites." data-ar="تعلم بناء المواقع." data-zh="Learn to build websites."', false);
    }

    public function test_program_page_shows_the_features_of_all_its_courses_once(): void
    {
        $program = $this->createProgram();
        $this->createCourse($program, [
            'features' => ['HTML fundamentals', 'CSS layouts', 'Forms'],
            'features_ar' => ['أساسيات HTML'],
        ]);
        $this->createCourse($program, ['features' => ['Forms', 'Final project']]);
        $this->createCourse($this->createProgram(['name' => 'Other Program']), [
            'features' => ['Other program feature'],
        ]);

        $content = $this->get(route('frontend.program.show', ['program' => $program->id]))
            ->assertOk()
            ->assertSee('data-en="HTML fundamentals" data-ar="أساسيات HTML"', false)
            ->assertSeeInOrder(['HTML fundamentals', 'CSS layouts', 'Forms', 'Final project'])
            ->assertDontSee('Other program feature')
            ->assertDontSee('Build Your Arabic Foundations')
            ->getContent();

        $this->assertSame(4, substr_count($content, '<article class="onsite-lesson-step"'));
    }

    public function test_program_page_shows_each_learning_action_title_with_its_description_instead_of_course_features(): void
    {
        $program = $this->createProgram();
        $this->createCourse($program, ['features' => ['HTML fundamentals']]);
        LearningAction::create([
            'program_id' => $program->id,
            'items' => [
                [
                    'title' => 'Learn with Guidance',
                    'title_ar' => 'تعلّم بإرشاد',
                    'title_zh' => '在指导下学习',
                    'description' => 'Structured lessons with your educator.',
                    'description_zh' => '与老师一起的系统课程。',
                ],
                ['title' => 'Practise with Confidence', 'description' => 'Conversations and <b>exercises</b>.'],
            ],
        ]);
        LearningAction::create([
            'program_id' => $program->id,
            'items' => [['title' => 'Develop Your Skills', 'description' => 'Continued practice and feedback.']],
        ]);
        LearningAction::create([
            'program_id' => $this->createProgram(['name' => 'Other Program'])->id,
            'items' => [['title' => 'Other program action', 'description' => 'Not shown.']],
        ]);

        $content = $this->get(route('frontend.program.show', ['program' => $program->id]))
            ->assertOk()
            ->assertSeeInOrder([
                'Learn with Guidance', 'Structured lessons with your educator.',
                'Practise with Confidence', 'Conversations and &lt;b&gt;exercises&lt;/b&gt;.',
                'Develop Your Skills', 'Continued practice and feedback.',
            ], false)
            ->assertSee('data-en="Learn with Guidance" data-ar="تعلّم بإرشاد" data-zh="在指导下学习"', false)
            ->assertSee('data-en="Structured lessons with your educator." data-ar="Structured lessons with your educator." data-zh="与老师一起的系统课程。"', false)
            ->assertDontSee('Other program action')
            ->assertDontSee('HTML fundamentals')
            ->getContent();

        $this->assertSame(3, substr_count($content, '<article class="onsite-lesson-step"'));
    }

    public function test_program_page_shows_both_program_pictures(): void
    {
        $program = $this->createProgram(['picture' => ['programs/main.jpg', 'programs/second.jpg']]);

        $this->get(route('frontend.program.show', ['program' => $program->id]))
            ->assertOk()
            ->assertSee('<img src="'.asset('storage/programs/main.jpg').'"', false)
            ->assertSee('<img src="'.asset('storage/programs/second.jpg').'"', false);
    }

    public function test_program_page_shows_only_its_own_feature_cards_ordered_by_number(): void
    {
        $program = $this->createProgram();
        $otherProgram = $this->createProgram(['name' => 'Other Program']);
        $feature = ['description' => 'Feature description.', 'picture' => 'program-features/card.jpg'];
        $program->features()->create([...$feature, 'number' => 2, 'name' => 'Second card']);
        $program->features()->create([...$feature, 'number' => 1, 'name' => 'First card', 'name_ar' => 'الكارت الأول']);
        $otherProgram->features()->create([...$feature, 'number' => 1, 'name' => 'Other program card']);

        $this->get(route('frontend.program.show', ['program' => $program->id]))
            ->assertOk()
            ->assertSeeInOrder(['First card', 'Second card'])
            ->assertSee('data-en="First card" data-ar="الكارت الأول"', false)
            ->assertSee(asset('storage/program-features/card.jpg'), false)
            ->assertDontSee('Other program card');
    }

    public function test_program_page_hides_the_feature_cards_section_when_program_has_no_features(): void
    {
        $this->get(route('frontend.program.show', ['program' => $this->createProgram()->id]))
            ->assertOk()
            ->assertDontSee('onsiteFeatures', false);
    }

    public function test_program_page_hides_the_features_list_when_program_has_no_courses(): void
    {
        $this->get(route('frontend.program.show', ['program' => $this->createProgram()->id]))
            ->assertOk()
            ->assertDontSee('onsite-lesson-steps', false);
    }

    public function test_translated_content_is_escaped_so_the_language_switcher_shows_it_as_text(): void
    {
        $program = $this->createProgram(['name_ar' => '<script>alert(1)</script>']);

        $this->get(route('frontend.program.show', ['program' => $program->id]))
            ->assertOk()
            ->assertSee('data-ar="&amp;lt;script&amp;gt;alert(1)&amp;lt;/script&amp;gt;"', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_course_details_page_outputs_translated_features_matched_by_position(): void
    {
        $course = $this->createCourse($this->createProgram(), [
            'features' => ['HTML fundamentals', 'CSS layouts'],
            'features_ar' => ['أساسيات HTML'],
            'features_zh' => [null, 'CSS 布局'],
        ]);

        $this->get(route('frontend.course.show', ['course' => $course->id]))
            ->assertOk()
            ->assertSee('data-en="HTML fundamentals" data-ar="أساسيات HTML" data-zh="HTML fundamentals"', false)
            ->assertSee('data-en="CSS layouts" data-ar="CSS layouts" data-zh="CSS 布局"', false);
    }

    public function test_course_pages_show_the_translated_course_name(): void
    {
        $program = $this->createProgram();
        $course = $this->createCourse($program, [
            'course_name' => 'React Essentials',
            'course_name_ar' => 'أساسيات React',
        ]);
        $translatedName = 'data-en="React Essentials" data-ar="أساسيات React" data-zh="React Essentials"';

        $this->get(route('frontend.course.show', ['course' => $course->id]))
            ->assertOk()
            ->assertSee('<title>React Essentials |', false)
            ->assertSee('<h1 '.$translatedName.'>React Essentials</h1>', false);

        $this->get(route('frontend.program.courses', ['program' => $program->id]))
            ->assertOk()
            ->assertSee('<h3 '.$translatedName.'>React Essentials</h3>', false);
    }

    public function test_course_pages_fall_back_to_the_program_name_without_a_course_name(): void
    {
        $course = $this->createCourse($this->createProgram(['name_ar' => 'أساسيات تطوير الويب']));

        $this->get(route('frontend.course.show', ['course' => $course->id]))
            ->assertOk()
            ->assertSee('<h1 data-en="Web Development Basics" data-ar="أساسيات تطوير الويب" data-zh="Web Development Basics">Web Development Basics</h1>', false);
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
            ->assertSee('data-ar="لا يوجد كورسات حاليًا."', false)
            ->assertSee('New courses for this program are being prepared.')
            ->assertSee(route('frontend.program.show', ['program' => $program->id]), false)
            ->assertDontSee('Modern Standard Arabic learning');
    }

    public function test_events_page_shows_empty_message_without_events(): void
    {
        $this->get(route('frontend.events'))
            ->assertOk()
            ->assertSee('data-ar="لا يوجد فعاليات حاليًا."', false)
            ->assertDontSee('event-card', false);
    }

    public function test_home_page_learning_paths_show_database_courses_linked_to_their_details(): void
    {
        $course = $this->createCourse($this->createProgram(['name' => 'On-site Learning']), ['course_instructor' => 'Ahmed Ali']);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('On-site Learning')
            ->assertSee('Ahmed Ali')
            ->assertSee(route('frontend.course.show', ['course' => $course->id]), false)
            ->assertDontSee('No courses are available at the moment.')
            ->assertDontSee('Modern Standard Arabic language learning');
    }

    public function test_home_page_learning_paths_show_only_on_site_program_courses(): void
    {
        $onSiteCourse = $this->createCourse($this->createProgram(['name' => 'On-site Learning']));
        $arabicNamedCourse = $this->createCourse($this->createProgram(['name' => 'Cairo Classes', 'name_ar' => 'التعلم الحضوري']));
        $onlineCourse = $this->createCourse($this->createProgram(['name' => 'Online Learning', 'name_ar' => 'التعلم عبر الإنترنت']));

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('href="'.route('frontend.course.show', ['course' => $onSiteCourse->id]).'"', false)
            ->assertSee('href="'.route('frontend.course.show', ['course' => $arabicNamedCourse->id]).'"', false)
            ->assertDontSee('href="'.route('frontend.course.show', ['course' => $onlineCourse->id]).'"', false);
    }

    public function test_home_page_program_cards_and_footer_link_to_each_program_page(): void
    {
        $program = $this->createProgram();
        $programUrl = route('frontend.program.show', ['program' => $program->id]);

        $response = $this->get(route('home'))->assertOk();

        $this->assertGreaterThanOrEqual(3, substr_count($response->getContent(), 'href="'.$programUrl.'"'));
        $response
            ->assertDontSee('href="contact.html"', false)
            ->assertDontSee('YOUR-DOMAIN.com')
            ->assertDontSee(route('frontend.online'), false);
    }

    public function test_public_pages_have_no_placeholder_or_static_html_links(): void
    {
        $course = $this->createCourse($this->createProgram());

        $pages = [
            route('home'),
            route('frontend.about'),
            route('frontend.contact'),
            route('frontend.course.show', ['course' => $course->id]),
            route('frontend.program.show', ['program' => $course->program_id]),
            route('frontend.program.courses', ['program' => $course->program_id]),
            route('frontend.events'),
            route('frontend.instructors'),
        ];

        foreach ($pages as $page) {
            $content = $this->get($page)->assertOk()->getContent();

            $this->assertDoesNotMatchRegularExpression('/href="[\w-]+\.html/', $content, "Static .html link on {$page}");
            $this->assertStringNotContainsString('YOUR-DOMAIN', $content, "Placeholder domain on {$page}");
        }
    }

    public function test_old_program_type_urls_redirect_to_the_home_programs_section(): void
    {
        $this->get('/programs/online')->assertRedirect('/#programs');
        $this->get('/programs/on-site')->assertRedirect('/#programs');
        $this->get('/programs/teachers')->assertRedirect('/#programs');
    }

    public function test_courses_url_without_a_program_redirects_to_the_home_programs_section(): void
    {
        $this->get('/courses')->assertRedirect('/#programs');
        $this->get('/course-details')->assertRedirect('/#programs');
    }

    public function test_home_page_whatsapp_and_phone_links_use_site_settings(): void
    {
        SiteSetting::create([
            'setting_key' => 'general',
            'video' => 'site-settings/video.mp4',
            'address' => 'Cairo',
            'phone' => '+20 100 000 0000',
            'gmail' => 'team@example.com',
            'whatsapp_number' => '+20 111 222 3333',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('href="https://wa.me/201112223333"', false)
            ->assertSee('href="tel:+201000000000"', false)
            ->assertDontSee('wa.me/201130947464', false);
    }

    public function test_home_page_learning_paths_show_empty_message_without_courses(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('data-ar="لا يوجد كورسات حاليًا."', false)
            ->assertDontSee('Modern Standard Arabic language learning');
    }

    public function test_courses_page_links_each_course_to_its_details(): void
    {
        $course = $this->createCourse($this->createProgram());

        $this->get(route('frontend.program.courses', ['program' => $course->program_id]))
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

    #[DataProvider('courseDurations')]
    public function test_course_duration_is_shown_in_every_website_language(float $duration, string $unit, string $english, string $arabic, string $chinese): void
    {
        $course = $this->createCourse($this->createProgram(['name' => 'On-site Learning']), [
            'programming_duration' => $duration,
            'duration_unit' => $unit,
        ]);
        $attributes = "data-en=\"{$english}\" data-ar=\"{$arabic}\" data-zh=\"{$chinese}\">{$english}</";

        foreach ([
            route('home'),
            route('frontend.program.courses', ['program' => $course->program_id]),
            route('frontend.course.show', ['course' => $course->id]),
        ] as $url) {
            $this->get($url)->assertOk()->assertSee($attributes, false);
        }
    }

    /**
     * @return array<string, array{float, string, string, string, string}>
     */
    public static function courseDurations(): array
    {
        return [
            'one hour' => [1, 'hours', '1 hour', 'ساعة واحدة', '1 小时'],
            'many hours' => [40, 'hours', '40 hours', '40 ساعة', '40 小时'],
            'several days' => [5, 'days', '5 days', '5 أيام', '5 天'],
            'two months' => [2, 'months', '2 months', 'شهران', '2 个月'],
        ];
    }

    public function test_course_pages_show_the_course_picture_or_fall_back_to_the_program_picture(): void
    {
        $program = $this->createProgram(['name' => 'On-site Learning', 'picture' => ['programs/main.jpg']]);
        $course = $this->createCourse($program, ['picture' => 'courses/own.jpg']);
        $courseWithoutPicture = $this->createCourse($program);

        foreach ([route('home'), route('frontend.program.courses', ['program' => $program->id])] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee('src="'.asset('storage/courses/own.jpg').'"', false)
                ->assertSee('src="'.asset('storage/programs/main.jpg').'"', false);
        }

        $this->get(route('frontend.course.show', ['course' => $course->id]))
            ->assertOk()
            ->assertSee('src="'.asset('storage/courses/own.jpg').'"', false);
        $this->get(route('frontend.course.show', ['course' => $courseWithoutPicture->id]))
            ->assertOk()
            ->assertSee('src="'.asset('storage/programs/main.jpg').'"', false);
    }

    public function test_course_details_shows_all_and_only_its_linked_offers(): void
    {
        $course = $this->createCourse($this->createProgram(), ['programming_duration' => 5]);
        $otherCourse = $this->createCourse($this->createProgram(['name' => 'Other program']), [
            'programming_duration' => 10,
        ]);
        $sharedOffer = Offer::create([
            'name' => 'Summer offer',
            'count_student' => 4,
            'price' => 1000,
            'price_after_discount' => 800,
        ]);
        $escapedOffer = Offer::create([
            'name' => '<script>alert(1)</script>',
            'count_student' => 2,
            'price' => 300,
            'price_after_discount' => 250,
        ]);
        $unrelatedOffer = Offer::create([
            'name' => 'Other course offer',
            'count_student' => 3,
            'price' => 400,
            'price_after_discount' => 300,
        ]);
        $course->offers()->attach([$sharedOffer->id, $escapedOffer->id]);
        $otherCourse->offers()->attach([$sharedOffer->id, $unrelatedOffer->id]);

        $this->get(route('frontend.course.show', ['course' => $course->id]))
            ->assertOk()
            ->assertSee('Summer offer')
            ->assertSee('$1,000.00')
            ->assertSee('$800.00')
            ->assertSee('20.00% OFF')
            ->assertSee('data-en="Students" data-ar="عدد الطلاب" data-zh="学生人数">Students</span>:', false)
            ->assertSee('<strong>4</strong>', false)
            ->assertSee('5 hours')
            ->assertSee('data-zh="5 小时"', false)
            ->assertSeeInOrder(['<strong>$800.00</strong>', '<del>$1,000.00</del>', '<strong>$160.00</strong>', '<del>$200.00</del>'], false)
            ->assertSee('name="offer_id"', false)
            ->assertSee('Summer offer — 4 students — $800.00')
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertDontSee('Other course offer');
    }

    public function test_course_details_shows_only_hourly_prices_savings_and_hours_for_an_hourly_offer(): void
    {
        $course = $this->createCourse($this->createProgram(), ['programming_duration' => 10]);
        $course->offers()->attach($this->createHourlyOffer());

        $this->get(route('frontend.course.show', ['course' => $course->id]))
            ->assertOk()
            ->assertSeeInOrder([
                '<strong>$15.00</strong>',
                'data-ar="/ ساعة"',
                '<del>$20.00</del>',
                'data-ar="عدد الساعات"',
                '10 hours',
                'You save $5.00 per hour ($50.00 in total)',
            ], false)
            ->assertSee('Hour offer — 10 hours — $15.00 per hour (was $20.00, save $5.00 per hour)')
            ->assertDontSee('$150.00')
            ->assertDontSee('$200.00')
            ->assertDontSee('% OFF')
            ->assertDontSee('data-ar="عدد الطلاب"', false)
            ->assertDontSee('data-ar="سعر الساعة"', false);
    }

    public function test_course_details_shows_the_offer_name_in_every_website_language(): void
    {
        $course = $this->createCourse($this->createProgram());
        $course->offers()->attach(Offer::create([
            'name' => 'Summer offer',
            'name_ar' => 'عرض الصيف',
            'name_zh' => '夏季优惠',
            'count_student' => 4,
            'price' => 1000,
            'price_after_discount' => 800,
        ]));

        $this->get(route('frontend.course.show', ['course' => $course->id]))
            ->assertOk()
            ->assertSee('<h3 data-en="Summer offer" data-ar="عرض الصيف" data-zh="夏季优惠">Summer offer</h3>', false)
            ->assertSee('data-ar="عرض الصيف — 4 طلاب — بعد الخصم $800.00 بدلًا من $1,000.00، خصم 20.00%"', false)
            ->assertSee('data-zh="夏季优惠 — 4 名学生 — 折后 $800.00，原价 $1,000.00，优惠 20.00%"', false);
    }

    public function test_course_details_shows_an_empty_message_when_no_offers_are_linked(): void
    {
        $course = $this->createCourse($this->createProgram());

        $this->get(route('frontend.course.show', ['course' => $course->id]))
            ->assertOk()
            ->assertSee('No offers are currently available for this course.')
            ->assertSee('لا توجد عروض متاحة لهذا الكورس حاليًا.');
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

    public function test_course_application_saves_a_snapshot_of_the_selected_offer(): void
    {
        $course = $this->createCourse($this->createProgram(), ['programming_duration' => 5]);
        $offer = Offer::create([
            'name' => 'Summer offer',
            'count_student' => 4,
            'price' => 1000,
            'price_after_discount' => 800,
        ]);
        $course->offers()->attach($offer);

        $this->postJson(
            route('frontend.course.apply', ['course' => $course->id]),
            [...$this->validApplication(), 'offer_id' => $offer->id],
        )
            ->assertOk()
            ->assertJson(['success' => true]);

        $application = CourseApplication::query()->sole();

        $this->assertSame([
            'offer_id' => $offer->id,
            'name' => 'Summer offer',
            'count_student' => 4,
            'price' => '1000.00',
            'price_after_discount' => '800.00',
            'discount_percentage' => '20.00',
            'savings' => '200.00',
            'course_hours' => '5.00',
            'duration_unit' => 'hours',
            'hourly_price' => '160.00',
        ], $application->offer_snapshot);
    }

    public function test_course_application_snapshot_of_an_hourly_offer_stores_the_course_totals(): void
    {
        $course = $this->createCourse($this->createProgram(), ['programming_duration' => 10]);
        $offer = $this->createHourlyOffer();
        $course->offers()->attach($offer);

        $this->postJson(
            route('frontend.course.apply', ['course' => $course->id]),
            [...$this->validApplication(), 'offer_id' => $offer->id],
        )->assertOk();

        $snapshot = CourseApplication::query()->sole()->offer_snapshot;

        $this->assertSame('200.00', $snapshot['price']);
        $this->assertSame('150.00', $snapshot['price_after_discount']);
        $this->assertSame('50.00', $snapshot['savings']);
        $this->assertSame('25.00', $snapshot['discount_percentage']);
        $this->assertSame('15.00', $snapshot['hourly_price']);
    }

    public function test_course_application_requires_an_offer_when_the_course_has_offers(): void
    {
        $course = $this->createCourse($this->createProgram());
        $offer = Offer::create([
            'name' => 'Course offer',
            'count_student' => 4,
            'price' => 1000,
            'price_after_discount' => 800,
        ]);
        $course->offers()->attach($offer);

        $this->postJson(
            route('frontend.course.apply', ['course' => $course->id]),
            $this->validApplication(),
        )
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'offer_id' => 'حقل العرض مطلوب.',
            ]);

        $this->assertSame(0, CourseApplication::query()->count());
    }

    public function test_course_application_rejects_an_offer_linked_to_another_course(): void
    {
        $course = $this->createCourse($this->createProgram());
        $otherCourse = $this->createCourse($this->createProgram(['name' => 'Other program']));
        $offer = Offer::create([
            'name' => 'Other course offer',
            'count_student' => 4,
            'price' => 1000,
            'price_after_discount' => 800,
        ]);
        $otherCourse->offers()->attach($offer);

        $this->postJson(
            route('frontend.course.apply', ['course' => $course->id]),
            [...$this->validApplication(), 'offer_id' => $offer->id],
        )
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'offer_id' => 'العرض المحدد غير مرتبط بهذا الكورس.',
            ]);

        $this->assertSame(0, CourseApplication::query()->count());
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

    private function createHourlyOffer(): Offer
    {
        return Offer::create([
            'name' => 'Hour offer',
            'count_student' => 7,
            'price_type' => 'hourly',
            'price' => 20,
            'price_after_discount' => 15,
        ]);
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
            'picture' => ['programs/web.jpg'],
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
