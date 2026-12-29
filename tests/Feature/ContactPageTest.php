<?php

namespace Tests\Feature;

use App\Mail\ContactEnquiryReceived;
use App\Models\Contact;
use App\Models\Program;
use App\Models\ProgramDetail;
use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Mail;
use InvalidArgumentException;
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

    public function test_interest_list_shows_only_on_site_courses(): void
    {
        $this->withoutVite();

        $onSiteCourse = $this->createCourse('On-Site Program', 'Arabic in Cairo');
        $onlineCourse = $this->createCourse('Online Program', 'Arabic from Home');

        $this->get(route('frontend.contact'))
            ->assertOk()
            ->assertSee('<option value="'.$onSiteCourse->id.'"', false)
            ->assertSee('Arabic in Cairo')
            ->assertDontSee('<option value="'.$onlineCourse->id.'"', false)
            ->assertDontSee('Arabic from Home');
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

    public function test_enquiry_is_emailed_to_the_team(): void
    {
        Mail::fake();
        config(['mail.contact_recipient' => 'team@example.com']);

        $this->postJson(route('frontend.contact.store'), $this->enquiry())->assertOk();

        Mail::assertSent(ContactEnquiryReceived::class, fn (ContactEnquiryReceived $mail): bool => $mail->hasTo('team@example.com')
            && $mail->hasReplyTo('sara@example.com')
            && $mail->contact->is(Contact::query()->sole()));
    }

    public function test_enquiry_email_contains_every_form_detail_as_plain_text(): void
    {
        $contact = Contact::create($this->enquiry(['message' => "First line\n<b>Second</b> line"]));

        (new ContactEnquiryReceived($contact))
            ->assertHasSubject('استفسار جديد من صفحة التواصل - Sara Ali')
            ->assertSeeInOrderInHtml([
                'Sara Ali',
                'sara@example.com',
                '+201234567890',
                'Egyptian',
                'Arabic in Cairo',
                'التعلم الحضوري في القاهرة',
                'First line',
                '<b>Second</b> line',
            ])
            ->assertDontSeeInHtml('<b>Second</b>', false);
    }

    public function test_enquiry_is_saved_when_the_email_fails(): void
    {
        Exceptions::fake();
        config(['mail.default' => 'unavailable']);

        $this->postJson(route('frontend.contact.store'), $this->enquiry())
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('contacts', ['email' => 'sara@example.com']);
        Exceptions::assertReported(InvalidArgumentException::class);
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
        Mail::fake();

        $this->postJson(route('frontend.contact.store'), ['email' => 'not-an-email', 'message' => 'short'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'email', 'phone', 'course_id', 'learning_mode', 'nationality', 'message']);

        $this->assertDatabaseCount('contacts', 0);
        Mail::assertNothingSent();
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function enquiry(array $overrides = []): array
    {
        return [
            'name' => 'Sara Ali',
            'email' => 'sara@example.com',
            'phone' => '+201234567890',
            'course_id' => $this->createCourse('On-Site Program', 'Arabic in Cairo')->id,
            'learning_mode' => 'offline',
            'nationality' => 'Egyptian',
            'message' => 'I would like to know more.',
            ...$overrides,
        ];
    }

    private function createCourse(string $programName, string $courseName): ProgramDetail
    {
        $program = Program::create([
            'name' => $programName,
            'description' => 'Learn Arabic',
            'tag' => 'arabic',
            'picture' => ['programs/arabic.jpg'],
        ]);

        return ProgramDetail::create([
            'program_id' => $program->id,
            'course_name' => $courseName,
            'programming_duration' => 12,
            'duration_unit' => 'months',
            'number_of_levels' => 6,
            'course_instructor' => 'Ahmed',
            'course_price' => 1500,
            'second_description' => 'Course details',
            'features' => ['Full content'],
        ]);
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
