<?php

namespace Tests\Feature\Admin;

use App\Models\Instructor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class InstructorControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_instructor_management(): void
    {
        $this->get(route('admin.instructors.index'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_create_an_instructor_with_multiple_languages_and_focus_areas(): void
    {
        Storage::fake('public');

        $this->actingAs(User::factory()->create())
            ->post(route('admin.instructors.store'), array_merge($this->instructorAttributes(), [
                'language' => ['العربية', 'الإنجليزية'],
                'teaching_focus' => ['تطوير الويب', 'قواعد البيانات'],
                'picture' => UploadedFile::fake()->image('instructor.jpg', 240, 240),
            ]))
            ->assertRedirect(route('admin.instructors.index'));

        $this->assertDatabaseCount('instructors', 1);
        $instructor = Instructor::query()->firstOrFail();
        $this->assertSame(['العربية', 'الإنجليزية'], $instructor->language);
        $this->assertSame(['تطوير الويب', 'قواعد البيانات'], $instructor->teaching_focus);
        $this->assertSame('online', $instructor->teacher_format);
        $this->assertSame(8, $instructor->experience);
        $this->assertDatabaseCount('instructor_certificates', 0);
        Storage::disk('public')->assertExists($instructor->picture);
    }

    public function test_admin_can_create_an_instructor_with_multiple_named_certificate_images(): void
    {
        Storage::fake('public');

        $this->actingAs(User::factory()->create())
            ->post(route('admin.instructors.store'), array_merge($this->instructorAttributes(), [
                'picture' => UploadedFile::fake()->image('instructor.jpg'),
                'certificates' => [
                    [
                        'name' => 'شهادة تطوير الويب',
                        'picture' => UploadedFile::fake()->image('web-development.jpg'),
                    ],
                    [
                        'name' => 'شهادة قواعد البيانات',
                        'picture' => UploadedFile::fake()->image('databases.png'),
                    ],
                ],
            ]))
            ->assertRedirect(route('admin.instructors.index'));

        $instructor = Instructor::query()->with('certificates')->firstOrFail();
        $this->assertDatabaseCount('instructor_certificates', 2);
        $this->assertSame(
            ['شهادة تطوير الويب', 'شهادة قواعد البيانات'],
            $instructor->certificates->pluck('name')->all(),
        );
        Storage::disk('public')->assertExists($instructor->certificates->pluck('picture')->all());
    }

    public function test_admin_cannot_create_an_instructor_with_missing_or_invalid_required_data(): void
    {
        Storage::fake('public');

        $this->actingAs(User::factory()->create())
            ->from(route('admin.instructors.create'))
            ->post(route('admin.instructors.store'), [
                'name' => '',
                'description' => '',
                'specialization' => '',
                'title_job' => '',
                'language' => [],
                'teacher_format' => 'remote',
                'teaching_focus' => [],
                'experience' => -1,
            ])
            ->assertRedirect(route('admin.instructors.create'))
            ->assertSessionHasErrors([
                'name' => 'حقل اسم المدرب مطلوب.',
                'description' => 'حقل الوصف مطلوب.',
                'specialization' => 'حقل التخصص مطلوب.',
                'picture' => 'حقل الصورة الشخصية مطلوب.',
                'title_job' => 'حقل المسمى الوظيفي مطلوب.',
                'language' => 'حقل اللغات مطلوب.',
                'teacher_format' => 'اختر نمط تدريس صحيحًا.',
                'teaching_focus' => 'حقل مجالات التركيز مطلوب.',
                'experience' => 'لا يمكن أن تكون سنوات الخبرة أقل من صفر.',
            ]);

        $this->assertDatabaseCount('instructors', 0);
        Storage::disk('public')->assertDirectoryEmpty('instructors');
    }

    public function test_admin_cannot_create_an_instructor_with_invalid_profile_or_certificate_image(): void
    {
        Storage::fake('public');

        $this->actingAs(User::factory()->create())
            ->from(route('admin.instructors.create'))
            ->post(route('admin.instructors.store'), array_merge($this->instructorAttributes(), [
                'picture' => UploadedFile::fake()->create('profile.exe', 100, 'application/x-msdownload'),
                'certificates' => [
                    [
                        'name' => 'شهادة غير صالحة',
                        'picture' => UploadedFile::fake()->create('certificate.exe', 100, 'application/x-msdownload'),
                    ],
                ],
            ]))
            ->assertRedirect(route('admin.instructors.create'))
            ->assertSessionHasErrors([
                'picture' => 'صيغة الصورة الشخصية يجب أن تكون JPG أو PNG أو WEBP.',
                'certificates.0.picture' => 'صيغة صورة الشهادة يجب أن تكون JPG أو PNG أو WEBP.',
            ]);

        $this->assertDatabaseCount('instructors', 0);
        $this->assertDatabaseCount('instructor_certificates', 0);
        Storage::disk('public')->assertDirectoryEmpty('instructors');
        Storage::disk('public')->assertDirectoryEmpty('instructor-certificates');
    }

    public function test_admin_must_provide_a_picture_for_each_named_certificate(): void
    {
        Storage::fake('public');

        $this->actingAs(User::factory()->create())
            ->from(route('admin.instructors.create'))
            ->post(route('admin.instructors.store'), array_merge($this->instructorAttributes(), [
                'picture' => UploadedFile::fake()->image('instructor.jpg'),
                'certificates' => [
                    ['name' => 'شهادة دون صورة'],
                ],
            ]))
            ->assertRedirect(route('admin.instructors.create'))
            ->assertSessionHasErrors([
                'certificates.0.picture' => 'ارفع صورة لكل شهادة مضافة.',
            ]);

        $this->assertDatabaseCount('instructors', 0);
        $this->assertDatabaseCount('instructor_certificates', 0);
        Storage::disk('public')->assertDirectoryEmpty('instructors');
    }

    public function test_admin_can_add_certificates_and_remove_existing_certificates_when_updating(): void
    {
        Storage::fake('public');
        $instructorPicture = 'instructors/instructor.jpg';
        $oldCertificatePicture = 'instructor-certificates/old.jpg';
        Storage::disk('public')->put($instructorPicture, 'profile image');
        Storage::disk('public')->put($oldCertificatePicture, 'old certificate');
        $instructor = $this->createInstructor(['picture' => $instructorPicture]);
        $oldCertificate = $instructor->certificates()->create([
            'name' => 'شهادة قديمة',
            'picture' => $oldCertificatePicture,
        ]);

        $this->actingAs(User::factory()->create())
            ->put(route('admin.instructors.update', $instructor), array_merge($this->instructorAttributes([
                'name' => 'محمد علي',
            ]), [
                'certificates' => [
                    [
                        'name' => 'شهادة جديدة',
                        'picture' => UploadedFile::fake()->image('new-certificate.jpg'),
                    ],
                ],
                'remove_certificates' => [$oldCertificate->id],
            ]))
            ->assertRedirect(route('admin.instructors.index'));

        $this->assertDatabaseHas('instructors', [
            'id' => $instructor->id,
            'name' => 'محمد علي',
            'picture' => $instructorPicture,
        ]);
        $this->assertDatabaseMissing('instructor_certificates', ['id' => $oldCertificate->id]);
        $this->assertDatabaseHas('instructor_certificates', [
            'instructor_id' => $instructor->id,
            'name' => 'شهادة جديدة',
        ]);
        Storage::disk('public')->assertExists($instructorPicture);
        Storage::disk('public')->assertMissing($oldCertificatePicture);
        Storage::disk('public')->assertCount('instructor-certificates', 1);
    }

    public function test_admin_cannot_remove_another_instructors_certificate(): void
    {
        Storage::fake('public');
        $instructor = $this->createInstructor();
        $otherInstructor = $this->createInstructor(['name' => 'مدرب آخر']);
        $otherCertificate = $otherInstructor->certificates()->create([
            'name' => 'شهادة مدرب آخر',
            'picture' => 'instructor-certificates/other.jpg',
        ]);

        $this->actingAs(User::factory()->create())
            ->from(route('admin.instructors.edit', $instructor))
            ->put(route('admin.instructors.update', $instructor), $this->instructorAttributes([
                'remove_certificates' => [$otherCertificate->id],
            ]))
            ->assertRedirect(route('admin.instructors.edit', $instructor))
            ->assertSessionHasErrors('remove_certificates.0');

        $this->assertDatabaseHas('instructor_certificates', ['id' => $otherCertificate->id]);
    }

    public function test_admin_can_search_instructors_by_name_specialization_and_job_title(): void
    {
        $this->withoutVite();
        $instructor = $this->createInstructor([
            'name' => 'أحمد محمد',
            'specialization' => 'علوم البيانات',
            'title_job' => 'مدرب تحليل البيانات',
        ]);
        $this->createInstructor([
            'name' => 'سارة علي',
            'specialization' => 'تصميم',
            'title_job' => 'مصممة',
        ]);

        $this->actingAs(User::factory()->create());

        foreach (['أحمد', 'علوم البيانات', 'تحليل البيانات'] as $searchTerm) {
            $this->get(route('admin.instructors.index', ['search' => $searchTerm]))
                ->assertOk()
                ->assertSee($instructor->name)
                ->assertDontSee('سارة علي');
        }
    }

    public function test_instructor_list_escapes_user_provided_content(): void
    {
        $this->withoutVite();
        $this->createInstructor([
            'name' => '<script>alert(1)</script>',
            'specialization' => '<b>تخصص</b>',
            'title_job' => '<img src=x onerror=alert(2)>',
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('admin.instructors.index'))
            ->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertSee('&lt;b&gt;تخصص&lt;/b&gt;', false)
            ->assertSee('&lt;img src=x onerror=alert(2)&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_admin_can_delete_an_instructor_and_all_related_certificate_images(): void
    {
        Storage::fake('public');
        $picture = 'instructors/instructor.jpg';
        $certificatePicture = 'instructor-certificates/certificate.jpg';
        Storage::disk('public')->put($picture, 'profile image');
        Storage::disk('public')->put($certificatePicture, 'certificate image');
        $instructor = $this->createInstructor(['picture' => $picture]);
        $instructor->certificates()->create([
            'name' => 'شهادة تدريب',
            'picture' => $certificatePicture,
        ]);

        $this->actingAs(User::factory()->create())
            ->delete(route('admin.instructors.destroy', $instructor))
            ->assertRedirect(route('admin.instructors.index'));

        $this->assertDatabaseMissing('instructors', ['id' => $instructor->id]);
        $this->assertDatabaseCount('instructor_certificates', 0);
        Storage::disk('public')->assertMissing([$picture, $certificatePicture]);
    }

    public function test_admin_can_translate_new_and_existing_certificates_of_the_same_instructor_only(): void
    {
        Storage::fake('public');
        $instructor = $this->createInstructor();
        $certificate = $instructor->certificates()->create([
            'name' => 'Existing certificate',
            'picture' => 'instructor-certificates/existing.jpg',
        ]);
        $otherCertificate = $this->createInstructor(['name' => 'مدرب آخر'])->certificates()->create([
            'name' => 'Other certificate',
            'picture' => 'instructor-certificates/other.jpg',
        ]);

        $this->actingAs(User::factory()->create())
            ->put(route('admin.instructors.update', $instructor), array_merge($this->instructorAttributes([
                'name_zh' => '艾哈迈德',
            ]), [
                'certificates' => [
                    [
                        'name' => 'New certificate',
                        'name_ar' => 'شهادة جديدة',
                        'name_zh' => '新证书',
                        'picture' => UploadedFile::fake()->image('new-certificate.jpg'),
                    ],
                ],
                'certificate_translations' => [
                    $certificate->id => ['name_ar' => 'شهادة حالية', 'name_zh' => '现有证书'],
                    $otherCertificate->id => ['name_ar' => 'لا يجب حفظها', 'name_zh' => ''],
                ],
            ]))
            ->assertRedirect(route('admin.instructors.index'));

        $this->assertDatabaseHas('instructors', ['id' => $instructor->id, 'name_zh' => '艾哈迈德']);
        $this->assertDatabaseHas('instructor_certificates', [
            'id' => $certificate->id,
            'name_ar' => 'شهادة حالية',
            'name_zh' => '现有证书',
        ]);
        $this->assertDatabaseHas('instructor_certificates', [
            'instructor_id' => $instructor->id,
            'name' => 'New certificate',
            'name_ar' => 'شهادة جديدة',
            'name_zh' => '新证书',
        ]);
        $this->assertDatabaseHas('instructor_certificates', [
            'id' => $otherCertificate->id,
            'name_ar' => null,
        ]);
    }

    public function test_instructor_edit_form_shows_translation_fields_for_existing_certificates(): void
    {
        $instructor = $this->createInstructor(['teaching_focus_ar' => ['', 'قواعد البيانات']]);
        $certificate = $instructor->certificates()->create([
            'name' => 'Certificate',
            'name_ar' => 'شهادة',
            'picture' => 'instructor-certificates/certificate.jpg',
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('admin.instructors.edit', $instructor))
            ->assertOk()
            ->assertSee('name="certificate_translations['.$certificate->id.'][name_ar]" value="شهادة"', false)
            ->assertSee('name="teaching_focus_ar[]" value="قواعد البيانات"', false);
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function createInstructor(array $overrides = []): Instructor
    {
        return Instructor::create(array_merge($this->instructorAttributes(), [
            'picture' => 'instructors/test.jpg',
        ], $overrides));
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function instructorAttributes(array $overrides = []): array
    {
        return array_merge([
            'name' => 'أحمد محمد',
            'description' => 'مدرب متخصص في تطوير البرمجيات.',
            'specialization' => 'تطوير البرمجيات',
            'title_job' => 'مدرب برمجة',
            'language' => ['العربية', 'الإنجليزية'],
            'teacher_format' => 'online',
            'teaching_focus' => ['تطوير الويب', 'قواعد البيانات'],
            'experience' => 8,
        ], $overrides);
    }
}
