<?php

namespace Tests\Feature\Admin;

use App\Models\CourseApplication;
use App\Models\Program;
use App\Models\ProgramDetail;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_dashboard(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_dashboard_uses_real_application_and_course_counts(): void
    {
        $this->withoutVite();
        $course = $this->createCourse('برنامج البرمجة');
        $this->createCourseApplication($course, 'أحمد علي');
        $this->createCourseApplication($course, 'سارة محمد');

        $this->actingAs(User::factory()->create())
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewHas('metrics', function (array $metrics): bool {
                return $metrics[0]['value'] === '2'
                    && $metrics[1]['value'] === '1';
            })
            ->assertSee('أحمد علي')
            ->assertSee('برنامج البرمجة')
            ->assertSee('طلبات الكورسات');
    }

    public function test_dashboard_topbar_uses_the_authenticated_admin_and_links_to_notifications(): void
    {
        $this->withoutVite();
        $admin = User::factory()->create([
            'name' => 'إبراهيم محمد',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('إبراهيم محمد')
            ->assertSee($admin->email)
            ->assertSee('topbar-notifications', false)
            ->assertSee('topbar-account-menu', false)
            ->assertSee('تسجيل الخروج')
            ->assertSee('إعدادات الموقع');
    }

    public function test_dashboard_shows_website_traffic_summary_for_last_30_days(): void
    {
        $this->withoutVite();
        Visit::factory()->count(3)->fromSource(Visit::SourceFacebook)->create();
        Visit::factory()->fromSource(Visit::SourceGoogle)->create();
        Visit::factory()->create(['created_at' => now()->subDays(45)]);

        $admin = User::create([
            'name' => 'Dashboard Admin',
            'email' => 'dashboard-admin@example.com',
            'password' => 'password',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewHas('traffic', function (array $traffic): bool {
                return $traffic['visitors'] === 4
                    && $traffic['visitorsChange'] === 300.0
                    && array_column($traffic['sources'], 'percentage', 'key') === ['facebook' => 75, 'instagram' => 0, 'google' => 25, 'direct' => 0];
            })
            ->assertSee('أداء الموقع')
            ->assertSee(route('admin.traffic'), false);
    }

    private function createCourse(string $programName): ProgramDetail
    {
        $program = Program::create([
            'name' => $programName,
            'description' => 'وصف',
            'tag' => 'برمجة',
            'picture' => ['program.jpg'],
        ]);

        return ProgramDetail::create([
            'program_id' => $program->id,
            'programming_duration' => 12,
            'duration_unit' => 'hours',
            'number_of_levels' => 3,
            'course_instructor' => 'مدرب الاختبار',
            'course_price' => 1500,
            'second_description' => 'تفاصيل الكورس',
            'features' => ['مباشر'],
        ]);
    }

    private function createCourseApplication(ProgramDetail $course, string $name): CourseApplication
    {
        return CourseApplication::create([
            'required_course_id' => $course->id,
            'name' => $name,
            'gender' => 'male',
            'whatsapp_number' => '+201234567890',
            'nationality' => 'مصري',
            'city' => 'القاهرة',
            'age' => 24,
            'learning_mode' => 'online',
            'message_note' => null,
            'current_level' => 'beginner',
            'language_communication' => 'ar',
        ]);
    }
}
