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
            ->assertDontSee('type="file"', false);
    }

    public function test_admin_can_create_learning_action_for_a_program(): void
    {
        $program = $this->createProgram('Arabic Program');

        $this->actingAs($this->createAdmin())
            ->post(route('admin.learning-actions.store'), $this->learningActionAttributes($program))
            ->assertRedirect(route('admin.learning-actions.index'));

        $this->assertDatabaseHas('learning_action', [
            'title' => 'تنظيم وقت التعلم',
            'description' => 'خطة عملية لتنظيم وقت الدراسة.',
            'program_id' => $program->id,
        ]);
    }

    public function test_admin_cannot_create_learning_action_without_an_existing_program(): void
    {
        $user = $this->createAdmin();

        foreach (['', 999] as $programId) {
            $this->actingAs($user)
                ->from(route('admin.learning-actions.create'))
                ->post(route('admin.learning-actions.store'), [
                    'title' => 'تنظيم وقت التعلم',
                    'description' => 'خطة عملية لتنظيم وقت الدراسة.',
                    'program_id' => $programId,
                ])
                ->assertRedirect(route('admin.learning-actions.create'))
                ->assertSessionHasErrors('program_id');
        }

        $this->assertDatabaseCount('learning_action', 0);
    }

    public function test_admin_can_update_learning_action_program(): void
    {
        $learningAction = $this->createLearningAction($this->createProgram('Arabic Program'));
        $newProgram = $this->createProgram('Chinese Program');

        $this->actingAs($this->createAdmin())
            ->put(route('admin.learning-actions.update', $learningAction), [
                'title' => 'تنظيم وقت الدراسة',
                'description' => 'وصف محدث.',
                'program_id' => $newProgram->id,
            ])
            ->assertRedirect(route('admin.learning-actions.index'));

        $this->assertDatabaseHas('learning_action', [
            'id' => $learningAction->id,
            'title' => 'تنظيم وقت الدراسة',
            'program_id' => $newProgram->id,
        ]);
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
            ->assertSee($learningAction->title)
            ->assertSee('لم يُحدد برنامج');
    }

    public function test_admin_can_search_learning_actions_by_title_description_and_program_name(): void
    {
        $this->withoutVite();
        $learningAction = $this->createLearningAction($this->createProgram('Arabic Program', 'برنامج العربية'), [
            'description' => 'خطة عملية لمراجعة الدروس.',
        ]);
        $this->createLearningAction($this->createProgram('Chinese Program'), [
            'title' => 'مشروع آخر',
            'description' => 'محتوى مختلف.',
        ]);

        $this->actingAs($this->createAdmin());

        foreach (['تنظيم وقت التعلم', 'مراجعة الدروس', 'Arabic Program', 'برنامج العربية'] as $searchTerm) {
            $this->get(route('admin.learning-actions.index', ['search' => $searchTerm]))
                ->assertOk()
                ->assertSee($learningAction->title)
                ->assertSee('Arabic Program')
                ->assertDontSee('مشروع آخر');
        }
    }

    public function test_learning_action_page_escapes_user_provided_content(): void
    {
        $this->withoutVite();
        $this->createLearningAction($this->createProgram('<b>Program</b>'), [
            'title' => '<script>alert(1)</script>',
            'description' => '<img src=x onerror=alert(2)>',
        ]);

        $this->actingAs($this->createAdmin())
            ->get(route('admin.learning-actions.index'))
            ->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertSee('&lt;img src=x onerror=alert(2)&gt;', false)
            ->assertSee('&lt;b&gt;Program&lt;/b&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);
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
     * @return array{title: string, description: string, program_id: int}
     */
    private function learningActionAttributes(Program $program): array
    {
        return [
            'title' => 'تنظيم وقت التعلم',
            'description' => 'خطة عملية لتنظيم وقت الدراسة.',
            'program_id' => $program->id,
        ];
    }
}
