<?php

namespace Tests\Feature\Admin;

use App\Models\Contact;
use App\Models\Program;
use App\Models\ProgramDetail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_contact_management(): void
    {
        $this->get(route('admin.contacts.index'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_create_contact_and_duplicate_email_and_phone_are_allowed(): void
    {
        $attributes = $this->contactAttributes();
        Contact::create($attributes);

        $this->actingAs(User::factory()->create())
            ->post(route('admin.contacts.store'), $attributes)
            ->assertRedirect(route('admin.contacts.index'));

        $this->assertDatabaseCount('contacts', 2);
        $this->assertDatabaseHas('contacts', [
            'name' => 'أحمد محمد',
            'email' => 'ahmed@example.com',
            'phone' => '+201234567890',
            'course_id' => $attributes['course_id'],
            'learning_mode' => 'online',
            'nationality' => 'مصري',
            'message' => 'أرغب في معرفة المزيد عن خدماتكم.',
        ]);
    }

    public function test_admin_cannot_save_missing_fields_or_invalid_email(): void
    {
        $this->actingAs(User::factory()->create())
            ->from(route('admin.contacts.create'))
            ->post(route('admin.contacts.store'), [
                'name' => '',
                'email' => 'not-an-email',
                'phone' => '',
                'course_id' => '',
                'learning_mode' => '',
                'nationality' => '',
                'message' => '',
            ])
            ->assertRedirect(route('admin.contacts.create'))
            ->assertSessionHasErrors([
                'name' => 'حقل الاسم مطلوب.',
                'email' => 'أدخل بريدًا إلكترونيًا صحيحًا.',
                'phone' => 'حقل رقم الهاتف مطلوب.',
                'course_id' => 'حقل الكورس مطلوب.',
                'learning_mode' => 'حقل طريقة التعلم مطلوب.',
                'nationality' => 'حقل الجنسية مطلوب.',
                'message' => 'حقل الرسالة مطلوب.',
            ]);

        $this->assertDatabaseCount('contacts', 0);
    }

    public function test_admin_can_search_contacts_by_name_email_phone_or_message(): void
    {
        $this->withoutVite();
        $contact = Contact::create($this->contactAttributes([
            'message' => 'أحتاج تفاصيل حول التسجيل في البرنامج.',
        ]));
        Contact::create($this->contactAttributes([
            'name' => 'سارة علي',
            'email' => 'sara@example.com',
            'phone' => '+201111111111',
            'message' => 'استفسار آخر',
        ]));

        $this->actingAs(User::factory()->create());

        foreach (['أحمد', 'ahmed@example.com', '+201234567890', 'تفاصيل حول التسجيل'] as $searchTerm) {
            $this->get(route('admin.contacts.index', ['search' => $searchTerm]))
                ->assertOk()
                ->assertSee($contact->name)
                ->assertDontSee('سارة علي');
        }
    }

    public function test_admin_can_update_and_delete_a_contact(): void
    {
        $contact = Contact::create($this->contactAttributes());
        $updatedAttributes = $this->contactAttributes([
            'name' => 'محمد علي',
            'email' => 'mohamed@example.com',
            'phone' => '+201234567891',
            'message' => 'تم تحديث الرسالة.',
        ]);

        $this->actingAs(User::factory()->create())
            ->put(route('admin.contacts.update', $contact), $updatedAttributes)
            ->assertRedirect(route('admin.contacts.index'));

        $this->assertDatabaseHas('contacts', [
            'id' => $contact->id,
            'name' => 'محمد علي',
            'email' => 'mohamed@example.com',
            'phone' => '+201234567891',
            'message' => 'تم تحديث الرسالة.',
        ]);

        $this->delete(route('admin.contacts.destroy', $contact))
            ->assertRedirect(route('admin.contacts.index'));

        $this->assertDatabaseMissing('contacts', ['id' => $contact->id]);
    }

    public function test_contact_page_escapes_user_provided_content(): void
    {
        $this->withoutVite();
        Contact::create($this->contactAttributes([
            'name' => '<script>alert(1)</script>',
            'email' => 'xss@example.com',
            'phone' => '+201234567890',
            'message' => '<img src=x onerror=alert(2)>',
        ]));

        $this->actingAs(User::factory()->create())
            ->get(route('admin.contacts.index'))
            ->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertSee('&lt;img src=x onerror=alert(2)&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    /**
     * @param  array<string, string>  $overrides
     * @return array<string, string>
     */
    private function contactAttributes(array $overrides = []): array
    {
        return array_merge([
            'name' => 'أحمد محمد',
            'email' => 'ahmed@example.com',
            'phone' => '+201234567890',
            'course_id' => $this->courseId(),
            'learning_mode' => 'online',
            'nationality' => 'مصري',
            'message' => 'أرغب في معرفة المزيد عن خدماتكم.',
        ], $overrides);
    }

    private function courseId(): int
    {
        $program = Program::create([
            'name' => 'اللغة العربية',
            'description' => 'تعلم اللغة العربية',
            'tag' => 'arabic',
            'picture' => ['programs/arabic.jpg'],
        ]);

        return ProgramDetail::create([
            'program_id' => $program->id,
            'programming_duration' => 12,
            'duration_unit' => 'months',
            'number_of_levels' => 6,
            'course_instructor' => 'أستاذ أحمد',
            'course_price' => 1500,
            'second_description' => 'تفاصيل الكورس',
            'features' => ['محتوى شامل'],
        ])->id;
    }
}
