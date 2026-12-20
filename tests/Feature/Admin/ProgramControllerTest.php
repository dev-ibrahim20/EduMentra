<?php

namespace Tests\Feature\Admin;

use App\Models\Program;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProgramControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_program_management(): void
    {
        $this->get(route('admin.programs.index'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_create_a_program_with_a_picture(): void
    {
        Storage::fake('public');

        $response = $this->actingAs(User::factory()->create())
            ->post(route('admin.programs.store'), [
                'name' => 'برمجة الويب',
                'description' => 'برنامج لتعلم بناء المواقع.',
                'tag' => 'برمجة',
                'picture' => [UploadedFile::fake()->image('program.webp', 180, 120)],
            ]);

        $response->assertRedirect(route('admin.programs.index'));
        $this->assertDatabaseHas('programs', [
            'name' => 'برمجة الويب',
            'description' => 'برنامج لتعلم بناء المواقع.',
            'tag' => 'برمجة',
        ]);

        $program = Program::query()->firstOrFail();
        Storage::disk('public')->assertExists($program->picture[0]);
    }

    public function test_admin_can_create_a_program_with_two_pictures(): void
    {
        Storage::fake('public');

        $this->actingAs(User::factory()->create())
            ->post(route('admin.programs.store'), [
                'name' => 'برمجة الويب',
                'description' => 'وصف.',
                'tag' => 'برمجة',
                'picture' => [
                    UploadedFile::fake()->image('main.webp', 180, 120),
                    UploadedFile::fake()->image('second.webp', 180, 120),
                ],
            ])
            ->assertRedirect(route('admin.programs.index'));

        $pictures = Program::query()->firstOrFail()->picture;
        $this->assertCount(2, $pictures);
        Storage::disk('public')->assertExists($pictures);
    }

    public function test_admin_cannot_add_more_than_two_pictures_or_only_the_second_one(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create());
        $attributes = ['name' => 'برنامج', 'description' => 'وصف.', 'tag' => 'اختبار'];
        $picture = UploadedFile::fake()->image('program.webp', 180, 120);

        $this->post(route('admin.programs.store'), [...$attributes, 'picture' => [$picture, $picture, $picture]])
            ->assertSessionHasErrors('picture');
        $this->post(route('admin.programs.store'), [...$attributes, 'picture' => [1 => $picture]])
            ->assertSessionHasErrors('picture.0');

        $this->assertDatabaseCount('programs', 0);
    }

    public function test_replacing_one_picture_keeps_the_other_one(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('programs/main.webp', 'main');
        Storage::disk('public')->put('programs/second.webp', 'second');
        $program = $this->createProgram(['picture' => ['programs/main.webp', 'programs/second.webp']]);

        $this->actingAs(User::factory()->create())
            ->put(route('admin.programs.update', $program), [
                'name' => 'برنامج محدث',
                'description' => 'وصف.',
                'tag' => 'اختبار',
                'picture' => [1 => UploadedFile::fake()->image('new.webp', 180, 120)],
            ])
            ->assertRedirect(route('admin.programs.index'));

        $pictures = $program->refresh()->picture;
        $this->assertSame('programs/main.webp', $pictures[0]);
        $this->assertNotSame('programs/second.webp', $pictures[1]);
        Storage::disk('public')->assertExists($pictures);
        Storage::disk('public')->assertMissing('programs/second.webp');
    }

    public function test_admin_cannot_create_a_program_with_an_invalid_picture(): void
    {
        Storage::fake('public');

        $this->actingAs(User::factory()->create())
            ->from(route('admin.programs.create'))
            ->post(route('admin.programs.store'), [
                'name' => 'برنامج غير صالح',
                'description' => 'وصف.',
                'tag' => 'اختبار',
                'picture' => [UploadedFile::fake()->create('program.exe', 100, 'application/x-msdownload')],
            ])
            ->assertRedirect(route('admin.programs.create'))
            ->assertSessionHasErrors('picture.0');

        $this->assertDatabaseCount('programs', 0);
    }

    public function test_admin_can_find_programs_and_see_their_course_count(): void
    {
        $this->withoutVite();
        $matchingProgram = $this->createProgram([
            'name' => 'تصميم الواجهات',
            'tag' => 'تصميم',
        ]);
        $matchingProgram->programDetails()->create($this->detailAttributes());
        $otherProgram = $this->createProgram([
            'name' => 'أساسيات البرمجة',
            'tag' => 'برمجة',
        ]);

        $response = $this->actingAs(User::factory()->create())
            ->get(route('admin.programs.index', ['search' => 'تصميم']));

        $response->assertOk()
            ->assertSee('تصميم الواجهات')
            ->assertSee('1')
            ->assertDontSee('أساسيات البرمجة');
    }

    public function test_admin_cannot_inject_html_through_program_content(): void
    {
        $this->withoutVite();
        $this->createProgram([
            'name' => '<script>alert(1)</script>',
            'description' => '<img src=x onerror=alert(1)>',
            'tag' => '<b>اختبار</b>',
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('admin.programs.index'))
            ->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertSee('&lt;img src=x onerror=alert(1)&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_deleting_a_program_removes_its_courses_and_picture(): void
    {
        Storage::fake('public');
        $picturePath = 'programs/program-picture.webp';
        Storage::disk('public')->put($picturePath, 'image contents');
        $program = $this->createProgram(['picture' => [$picturePath]]);
        $detail = $program->programDetails()->create($this->detailAttributes());

        $this->actingAs(User::factory()->create())
            ->delete(route('admin.programs.destroy', $program))
            ->assertRedirect(route('admin.programs.index'));

        $this->assertDatabaseMissing('programs', ['id' => $program->id]);
        $this->assertDatabaseMissing('programs_details', ['id' => $detail->id]);
        Storage::disk('public')->assertMissing($picturePath);
    }

    public function test_admin_can_save_arabic_and_chinese_translations_of_a_program(): void
    {
        Storage::fake('public');

        $this->actingAs(User::factory()->create())
            ->post(route('admin.programs.store'), [
                'name' => 'Web Development',
                'name_ar' => 'تطوير الويب',
                'name_zh' => '网页开发',
                'description' => 'Build websites.',
                'description_ar' => 'ابنِ المواقع.',
                'description_zh' => '建设网站。',
                'tag' => 'Programming',
                'tag_ar' => 'برمجة',
                'tag_zh' => '',
                'picture' => [UploadedFile::fake()->image('program.webp', 180, 120)],
            ])
            ->assertRedirect(route('admin.programs.index'));

        $this->assertDatabaseHas('programs', [
            'name' => 'Web Development',
            'name_ar' => 'تطوير الويب',
            'name_zh' => '网页开发',
            'description_ar' => 'ابنِ المواقع.',
            'description_zh' => '建设网站。',
            'tag_ar' => 'برمجة',
            'tag_zh' => null,
        ]);
    }

    public function test_admin_cannot_save_a_translation_longer_than_the_allowed_length(): void
    {
        Storage::fake('public');

        $this->actingAs(User::factory()->create())
            ->post(route('admin.programs.store'), [
                'name' => 'Web Development',
                'name_zh' => str_repeat('网', 151),
                'description' => 'Build websites.',
                'tag' => 'Programming',
                'picture' => [UploadedFile::fake()->image('program.webp', 180, 120)],
            ])
            ->assertSessionHasErrors('name_zh');

        $this->assertDatabaseCount('programs', 0);
    }

    public function test_program_edit_form_shows_saved_translations(): void
    {
        $program = Program::create([
            'name' => 'Web Development',
            'name_ar' => 'تطوير الويب',
            'name_zh' => '网页开发',
            'description' => 'Build websites.',
            'tag' => 'Programming',
            'picture' => ['programs/test.webp'],
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('admin.programs.edit', $program))
            ->assertOk()
            ->assertSee('name="name_ar"', false)
            ->assertSee('value="تطوير الويب"', false)
            ->assertSee('value="网页开发"', false);
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function createProgram(array $overrides = []): Program
    {
        return Program::create(array_merge([
            'name' => 'برنامج تجريبي',
            'description' => 'وصف البرنامج.',
            'tag' => 'اختبار',
            'picture' => ['programs/test.webp'],
        ], $overrides));
    }

    /**
     * @return array<string, mixed>
     */
    private function detailAttributes(): array
    {
        return [
            'programming_duration' => 6,
            'duration_unit' => 'months',
            'number_of_levels' => 3,
            'course_instructor' => 'مدرب تجريبي',
            'course_price' => 1250,
            'second_description' => 'تفاصيل الكورس.',
            'features' => ['مشاريع عملية'],
        ];
    }
}
