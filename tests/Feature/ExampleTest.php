<?php

namespace Tests\Feature;

use App\Models\CustomerReview;
use App\Models\Event;
use App\Models\Instructor;
use App\Models\Program;
use App\Models\ProgramDetail;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_homepage_displays_programs_reviews_and_site_settings(): void
    {
        $this->withoutVite();

        Program::create([
            'name' => 'Arabic Program',
            'description' => 'Learn Arabic with expert teachers.',
            'tag' => 'Online',
            'picture' => ['programs/arabic.jpg'],
        ]);
        CustomerReview::create([
            'name' => 'Amina',
            'comment' => 'A wonderful learning experience.',
            'system_type' => 'Online',
        ]);
        SiteSetting::create([
            'video' => 'site-settings/promo.mp4',
            'address' => '42 Test Street, Cairo',
            'phone' => '+201234567890',
            'gmail' => 'hello@example.com',
            'whatsapp_number' => '+201234567890',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Arabic Program')
            ->assertSee('A wonderful learning experience.')
            ->assertSee('Amina')
            ->assertSee('42 Test Street, Cairo')
            ->assertSee('<source src="'.asset('storage/site-settings/promo.mp4').'">', false);
    }

    public function test_public_homepage_displays_all_courses(): void
    {
        $this->withoutVite();

        foreach (range(1, 5) as $courseNumber) {
            $program = Program::create([
                'name' => "Arabic Course {$courseNumber}",
                'description' => 'Learn Arabic with expert teachers.',
                'tag' => 'Online',
                'picture' => ['programs/arabic.jpg'],
            ]);

            $program->programDetails()->create([
                'programming_duration' => 2,
                'duration_unit' => 'hours',
                'number_of_levels' => 3,
                'course_instructor' => 'Teacher One',
                'course_price' => 100,
                'second_description' => 'Course details.',
                'features' => ['Conversation practice'],
            ]);
        }

        $response = $this->get('/');

        $response->assertOk();

        foreach (range(1, 5) as $courseNumber) {
            $response->assertSee("Arabic Course {$courseNumber}");
        }
    }

    public function test_public_catalog_pages_display_database_records(): void
    {
        $this->withoutVite();

        $program = Program::create([
            'name' => 'Modern Arabic',
            'description' => 'Build your Arabic skills.',
            'tag' => 'Arabic',
            'picture' => ['programs/arabic.jpg'],
        ]);
        ProgramDetail::create([
            'program_id' => $program->getKey(),
            'programming_duration' => 2,
            'duration_unit' => 'hours',
            'number_of_levels' => 3,
            'course_instructor' => 'Teacher One',
            'course_price' => 100,
            'second_description' => 'Course details.',
            'features' => ['Conversation practice'],
        ]);
        SiteSetting::create([
            'video' => 'site-settings/promo.mp4',
            'address' => '42 Test Street, Cairo',
            'phone' => '+201234567890',
            'gmail' => 'hello@example.com',
            'whatsapp_number' => '+201234567890',
        ]);
        Event::create([
            'name' => 'Arabic Meetup',
            'title' => 'Arabic Conversation Event',
            'description' => 'Practice Arabic together.',
            'second_description' => 'More event details.',
            'date' => '2026-12-19',
            'event_time' => '10:00:00',
            'time' => 2,
            'duration_unit' => 'hours',
            'location' => 'Cairo',
            'event_price' => 150,
        ]);
        Instructor::create([
            'name' => 'Teacher One',
            'description' => 'Arabic language educator.',
            'specialization' => 'Arabic language',
            'picture' => 'instructors/teacher.jpg',
            'title_job' => 'Instructor',
            'language' => ['Arabic'],
            'teacher_format' => 'online',
            'teaching_focus' => ['Conversation'],
            'experience' => 5,
        ]);

        $this->get(route('frontend.program.courses', ['program' => $program->getKey()]))
            ->assertOk()
            ->assertSee('Modern Arabic')
            ->assertSee('42 Test Street, Cairo');

        $this->get(route('frontend.events'))
            ->assertOk()
            ->assertSee('Arabic Conversation Event');

        $this->get(route('frontend.instructors'))
            ->assertOk()
            ->assertSee('Teacher One');
    }

    public function test_admin_route_shows_login_to_guests(): void
    {
        $this->withoutVite();

        $response = $this->get('/edu/admin/login');

        $response->assertOk()
            ->assertSee('تسجيل الدخول')
            ->assertSee('name="email"', false);
    }

    public function test_guests_are_redirected_from_the_dashboard_to_admin_login(): void
    {
        $this->get('/edu/admin/dashboard')->assertRedirect('/edu/admin/login');
    }

    public function test_valid_credentials_open_the_admin_dashboard(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'correct-password',
        ]);

        $this->post('/edu/admin/login', [
            'email' => 'admin@example.com',
            'password' => 'correct-password',
        ])->assertRedirect('/edu/admin/dashboard');

        $this->assertAuthenticatedAs($user);

        $this->withoutVite()
            ->get('/edu/admin/dashboard')
            ->assertOk()
            ->assertSee('مرحبًا بك في EduMentra');
    }

    public function test_invalid_credentials_do_not_authenticate(): void
    {
        User::factory()->create(['email' => 'admin@example.com']);

        $this->from('/edu/admin/login')->post('/edu/admin/login', [
            'email' => 'admin@example.com',
            'password' => 'incorrect-password',
        ])->assertRedirect('/edu/admin/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_admin_can_log_out(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/edu/admin/logout')
            ->assertRedirect('/edu/admin/login');

        $this->assertGuest();
    }
}
