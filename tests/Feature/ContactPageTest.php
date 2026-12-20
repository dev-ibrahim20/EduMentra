<?php

namespace Tests\Feature;

use App\Models\Program;
use App\Models\ProgramDetail;
use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ContactPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_details_use_site_settings_values(): void
    {
        $this->withoutVite();

        SiteSetting::create([
            'video' => 'site-settings/intro.mp4',
            'address' => 'Alexandria, Egypt',
            'phone' => '+201066601234',
            'gmail' => 'info@example.com',
            'whatsapp_number' => '+201055501234',
        ]);

        $this->get(route('frontend.contact'))
            ->assertOk()
            ->assertSee('https://wa.me/201055501234', false)
            ->assertSee('+201055501234')
            ->assertSee('tel:+201066601234', false)
            ->assertSee('+201066601234')
            ->assertSee('Alexandria, Egypt');
    }

    public function test_contact_page_saves_learning_fields(): void
    {
        $this->withoutVite();

        $program = Program::create([
            'name' => 'اللغة العربية',
            'description' => 'تعلم اللغة العربية',
            'tag' => 'arabic',
            'picture' => ['programs/arabic.jpg'],
        ]);
        $course = ProgramDetail::create([
            'program_id' => $program->id,
            'programming_duration' => 12,
            'duration_unit' => 'months',
            'number_of_levels' => 6,
            'course_instructor' => 'أستاذ أحمد',
            'course_price' => 1500,
            'second_description' => 'تفاصيل الكورس',
            'features' => ['محتوى شامل'],
        ]);

        $this->postJson(route('frontend.contact.store'), [
            'name' => 'أحمد محمد',
            'email' => 'ahmed@example.com',
            'phone' => '+201234567890',
            'course_id' => $course->id,
            'learning_mode' => 'hybrid',
            'nationality' => 'مصري',
            'message' => 'أرغب في معرفة تفاصيل الكورس.',
        ])
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('contacts', [
            'email' => 'ahmed@example.com',
            'course_id' => $course->id,
            'learning_mode' => 'hybrid',
            'nationality' => 'مصري',
        ]);
    }

    public function test_contact_form_is_connected_to_saving_and_whatsapp(): void
    {
        $this->withoutVite();
        $this->createSiteSetting('01055501234');

        $this->get(route('frontend.contact'))
            ->assertOk()
            ->assertSee('id="contactEnquiryForm"', false)
            ->assertSee('action="'.route('frontend.contact.store').'"', false)
            ->assertSee('const whatsappNumber = "201055501234";', false);
    }

    #[DataProvider('whatsappNumbers')]
    public function test_whatsapp_link_number_always_has_a_country_code(string $savedNumber, string $expected): void
    {
        $this->assertSame($expected, $this->createSiteSetting($savedNumber)->whatsappLinkNumber());
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function whatsappNumbers(): array
    {
        return [
            'local Egyptian number' => ['01055501234', '201055501234'],
            'international with plus' => ['+201055501234', '201055501234'],
            'international with zeros' => ['00201055501234', '201055501234'],
            'another country' => ['+8613800138000', '8613800138000'],
        ];
    }

    public function test_contact_form_rejects_incomplete_enquiries(): void
    {
        $this->postJson(route('frontend.contact.store'), ['email' => 'not-an-email', 'message' => 'short'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'email', 'phone', 'course_id', 'learning_mode', 'nationality', 'message']);

        $this->assertDatabaseCount('contacts', 0);
    }

    private function createSiteSetting(string $whatsappNumber): SiteSetting
    {
        return SiteSetting::create([
            'video' => 'site-settings/intro.mp4',
            'address' => 'Alexandria, Egypt',
            'phone' => '+201066601234',
            'gmail' => 'info@example.com',
            'whatsapp_number' => $whatsappNumber,
        ]);
    }
}
