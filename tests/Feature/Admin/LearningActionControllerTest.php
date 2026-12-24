<?php

namespace Tests\Feature\Admin;

use App\Models\LearningAction;
use App\Models\Program;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LearningActionControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_learning_action_management(): void
    {
        $this->get(route('admin.learning-actions.index'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_create_form_lists_programs_and_has_no_picture_input(): void
    {
        $this->withoutVite();
        $program = $this->createProgram('Arabic Program');

        $this->actingAs($this->createAdmin())
            ->get(route('admin.learning-actions.create'))
            ->assertOk()
            ->assertSee('name="program_id"', false)
            ->assertSee('value="'.$program->id.'"', false)
            ->assertSee('Arabic Program')
            ->assertSee('name="items[0][title]"', false)
            ->assertSee('name="items[0][description]"', false)
            ->assertSee('name="items[0][title_zh]"', false)
            ->assertSee('name="items[0][description_zh]"', false)
            ->assertSee('name="items[0][title_ar]"', false)
            ->assertDontSee('type="file"', false);
    }

    public function test_admin_can_create_learning_action_with_several_titles_each_with_its_description_and_translations(): void
    {
        $program = $this->createProgram('Arabic Program');

        $this->actingAs($this->createAdmin())
            ->post(route('admin.learning-actions.store'), [
                'items' => [
                    0 => [
                        'title' => 'Organise your learning time',
                        'title_ar' => 'تنظيم وقت التعلم',
                        'title_zh' => '安排学习时间',
                        'description' => 'A practical study plan.',
                        'description_ar' => 'خطة عملية لتنظيم وقت الدراسة.',
                        'description_zh' => '实用的学习计划。',
                    ],
                    3 => ['title' => 'Study plan', 'title_zh' => '', 'description' => 'Study plan description.'],
                ],
                'program_id' => $program->id,
            ])
            ->assertRedirect(route('admin.learning-actions.index'));

        $learningAction = LearningAction::query()->sole();
        $this->assertSame([
            [
                'title' => 'Organise your learning time',
                'title_ar' => 'تنظيم وقت التعلم',
                'title_zh' => '安排学习时间',
                'description' => 'A practical study plan.',
                'description_ar' => 'خطة عملية لتنظيم وقت الدراسة.',
                'description_zh' => '实用的学习计划。',
            ],
            $this->item('Study plan', 'Study plan description.'),
        ], $learningAction->items);
        $this->assertSame($program->id, $learningAction->program_id);
    }

    public function test_admin_cannot_create_learning_action_with_a_title_missing_its_description_or_too_many_items(): void
    {
        $program = $this->createProgram('Arabic Program');
        $user = $this->createAdmin();

        foreach ([
            [],
            [['title' => 'عنوان', 'description' => '']],
            [['title' => 'عنوان']],
            [['title' => '', 'description' => 'وصف']],
            [['title' => 'عنوان', 'description' => 'وصف', 'extra' => 'x']],
            array_fill(0, 21, ['title' => 'عنوان', 'description' => 'وصف']),
        ] as $items) {
            $this->actingAs($user)
                ->from(route('admin.learning-actions.create'))
                ->post(route('admin.learning-actions.store'), [
                    'items' => $items,
                    'program_id' => $program->id,
                ])
                ->assertRedirect(route('admin.learning-actions.create'))
                ->assertSessionHasErrors();
        }

        $this->assertDatabaseCount('learning_action', 0);
    }

    public function test_admin_cannot_create_learning_action_without_an_existing_program(): void
    {
        $user = $this->createAdmin();

        foreach (['', 999] as $programId) {
            $this->actingAs($user)
                ->from(route('admin.learning-actions.create'))
                ->post(route('admin.learning-actions.store'), [
                    'items' => [['title' => 'تنظيم وقت التعلم', 'description' => 'خطة عملية لتنظيم وقت الدراسة.']],
                    'program_id' => $programId,
                ])
                ->assertRedirect(route('admin.learning-actions.create'))
                ->assertSessionHasErrors('program_id');
        }

        $this->assertDatabaseCount('learning_action', 0);
    }

    public function test_admin_can_update_learning_action_program_and_items(): void
    {
        $learningAction = $this->createLearningAction($this->createProgram('Arabic Program'));
        $newProgram = $this->createProgram('Chinese Program');

        $this->actingAs($this->createAdmin())
            ->put(route('admin.learning-actions.update', $learningAction), [
                'items' => [
                    ['title' => 'تنظيم وقت الدراسة', 'description' => 'وصف محدث.'],
                    ['title' => 'عنوان جديد', 'description' => 'وصف العنوان الجديد.'],
                ],
                'program_id' => $newProgram->id,
            ])
            ->assertRedirect(route('admin.learning-actions.index'));

        $learningAction->refresh();
        $this->assertSame([
            $this->item('تنظيم وقت الدراسة', 'وصف محدث.'),
            $this->item('عنوان جديد', 'وصف العنوان الجديد.'),
        ], $learningAction->items);
        $this->assertSame($newProgram->id, $learningAction->program_id);
    }

    public function test_admin_can_delete_learning_action(): void
    {
        $learningAction = $this->createLearningAction($this->createProgram('Arabic Program'));

        $this->actingAs($this->createAdmin())
            ->delete(route('admin.learning-actions.destroy', $learningAction))
            ->assertRedirect(route('admin.learning-actions.index'));

        $this->assertDatabaseMissing('learning_action', ['id' => $learningAction->id]);
    }

    public function test_deleting_a_program_keeps_its_learning_actions_without_a_program(): void
    {
        $this->withoutVite();
        $program = $this->createProgram('Arabic Program');
        $learningAction = $this->createLearningAction($program);

        $program->delete();

        $this->assertNull($learningAction->fresh()->program_id);
        $this->actingAs($this->createAdmin())
            ->get(route('admin.learning-actions.index'))
            ->assertOk()
            ->assertSee('تنظيم وقت التعلم')
            ->assertSee('لم يُحدد برنامج');
    }

    public function test_admin_can_search_learning_actions_by_any_title_description_or_program_name(): void
    {
        $this->withoutVite();
        $this->createLearningAction($this->createProgram('Arabic Program', 'برنامج العربية'), [
            'items' => [
                ['title' => 'تنظيم وقت التعلم', 'description' => 'وصف أول.'],
                ['title' => 'عنوان فرعي للمذاكرة', 'description' => 'خطة عملية لمراجعة الدروس.'],
            ],
        ]);
        $this->createLearningAction($this->createProgram('Chinese Program'), [
            'items' => [['title' => 'مشروع آخر', 'description' => 'محتوى مختلف.']],
        ]);

        $this->actingAs($this->createAdmin());

        foreach (['تنظيم وقت التعلم', 'عنوان فرعي', 'مراجعة الدروس', 'Arabic Program', 'برنامج العربية'] as $searchTerm) {
            $this->get(route('admin.learning-actions.index', ['search' => $searchTerm]))
                ->assertOk()
                ->assertSee('تنظيم وقت التعلم')
                ->assertSee('عنوان فرعي للمذاكرة')
                ->assertSee('Arabic Program')
                ->assertDontSee('مشروع آخر');
        }
    }

    public function test_learning_action_page_escapes_user_provided_content(): void
    {
        $this->withoutVite();
        $this->createLearningAction($this->createProgram('<b>Program</b>'), [
            'items' => [['title' => '<script>alert(1)</script>', 'description' => '<img src=x onerror=alert(2)>']],
        ]);

        $this->actingAs($this->createAdmin())
            ->get(route('admin.learning-actions.index'))
            ->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertSee('&lt;img src=x onerror=alert(2)&gt;', false)
            ->assertSee('&lt;b&gt;Program&lt;/b&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    /**
     * An item as it is saved when only the English title and description are filled in.
     *
     * @return array<string, string|null>
     */
    private function item(string $title, string $description): array
    {
        return [
            'title' => $title,
            'title_ar' => null,
            'title_zh' => null,
            'description' => $description,
            'description_ar' => null,
            'description_zh' => null,
        ];
    }

    private function createAdmin(): User
    {
        return User::create([
            'name' => 'Learning Admin',
            'email' => 'learning-admin@example.com',
            'password' => 'password',
        ]);
    }

    private function createProgram(string $name, ?string $arabicName = null): Program
    {
        return Program::create([
            'name' => $name,
            'name_ar' => $arabicName,
            'description' => 'Program description.',
            'tag' => 'Language',
            'picture' => ['programs/test.webp'],
        ]);
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function createLearningAction(Program $program, array $overrides = []): LearningAction
    {
        return LearningAction::create(array_merge($this->learningActionAttributes($program), $overrides));
    }

    /**
     * @return array{items: list<array{title: string, description: string}>, program_id: int}
     */
    private function learningActionAttributes(Program $program): array
    {
        return [
            'items' => [['title' => 'تنظيم وقت التعلم', 'description' => 'خطة عملية لتنظيم وقت الدراسة.']],
            'program_id' => $program->id,
        ];
    }
}
