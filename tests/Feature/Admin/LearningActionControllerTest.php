<?php

namespace Tests\Feature\Admin;

use App\Models\LearningAction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LearningActionControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_learning_action_management(): void
    {
        $this->get(route('admin.learning-actions.index'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_create_learning_action_with_exactly_two_pictures(): void
    {
        Storage::fake('public');

        $this->actingAs(User::factory()->create())
            ->post(route('admin.learning-actions.store'), array_merge($this->learningActionAttributes(), [
                'picture' => [
                    UploadedFile::fake()->image('first.jpg', 240, 160),
                    UploadedFile::fake()->image('second.png', 240, 160),
                ],
            ]))
            ->assertRedirect(route('admin.learning-actions.index'));

        $this->assertDatabaseHas('learning_action', [
            'title' => 'تنظيم وقت التعلم',
            'description' => 'خطة عملية لتنظيم وقت الدراسة.',
            'topic' => 'إدارة الوقت',
        ]);

        $learningAction = LearningAction::query()->firstOrFail();
        $this->assertCount(2, $learningAction->picture);
        Storage::disk('public')->assertExists($learningAction->picture);
    }

    public function test_admin_cannot_create_learning_action_without_exactly_two_pictures(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        foreach ([[], [UploadedFile::fake()->image('one.jpg')], [
            UploadedFile::fake()->image('one.jpg'),
            UploadedFile::fake()->image('two.jpg'),
            UploadedFile::fake()->image('three.jpg'),
        ]] as $pictures) {
            $this->actingAs($user)
                ->from(route('admin.learning-actions.create'))
                ->post(route('admin.learning-actions.store'), array_merge($this->learningActionAttributes(), [
                    'picture' => $pictures,
                ]))
                ->assertRedirect(route('admin.learning-actions.create'))
                ->assertSessionHasErrors('picture');
        }

        $this->assertDatabaseCount('learning_action', 0);
        Storage::disk('public')->assertDirectoryEmpty('learning-actions');
    }

    public function test_admin_cannot_upload_a_non_image_as_a_learning_action_picture(): void
    {
        Storage::fake('public');

        $this->actingAs(User::factory()->create())
            ->from(route('admin.learning-actions.create'))
            ->post(route('admin.learning-actions.store'), array_merge($this->learningActionAttributes(), [
                'picture' => [
                    UploadedFile::fake()->image('first.jpg'),
                    UploadedFile::fake()->create('malware.exe', 100, 'application/x-msdownload'),
                ],
            ]))
            ->assertRedirect(route('admin.learning-actions.create'))
            ->assertSessionHasErrors('picture.1');

        $this->assertDatabaseCount('learning_action', 0);
        Storage::disk('public')->assertDirectoryEmpty('learning-actions');
    }

    public function test_admin_can_update_learning_action_without_replacing_its_pictures(): void
    {
        Storage::fake('public');
        $pictures = ['learning-actions/first.jpg', 'learning-actions/second.jpg'];
        Storage::disk('public')->put($pictures[0], 'image one');
        Storage::disk('public')->put($pictures[1], 'image two');
        $learningAction = $this->createLearningAction(['picture' => $pictures]);

        $this->actingAs(User::factory()->create())
            ->put(route('admin.learning-actions.update', $learningAction), [
                'title' => 'تنظيم وقت الدراسة',
                'description' => 'وصف محدث.',
                'topic' => 'التخطيط',
            ])
            ->assertRedirect(route('admin.learning-actions.index'));

        $this->assertDatabaseHas('learning_action', [
            'id' => $learningAction->id,
            'title' => 'تنظيم وقت الدراسة',
        ]);
        $this->assertSame($pictures, $learningAction->fresh()->picture);
        Storage::disk('public')->assertExists($pictures);
    }

    public function test_admin_cannot_replace_learning_action_pictures_with_only_one_image(): void
    {
        Storage::fake('public');
        $pictures = ['learning-actions/first.jpg', 'learning-actions/second.jpg'];
        Storage::disk('public')->put($pictures[0], 'image one');
        Storage::disk('public')->put($pictures[1], 'image two');
        $learningAction = $this->createLearningAction(['picture' => $pictures]);

        $this->actingAs(User::factory()->create())
            ->from(route('admin.learning-actions.edit', $learningAction))
            ->put(route('admin.learning-actions.update', $learningAction), array_merge($this->learningActionAttributes(), [
                'picture' => [UploadedFile::fake()->image('replacement.jpg')],
            ]))
            ->assertRedirect(route('admin.learning-actions.edit', $learningAction))
            ->assertSessionHasErrors('picture');

        $this->assertSame($pictures, $learningAction->fresh()->picture);
        Storage::disk('public')->assertExists($pictures);
        Storage::disk('public')->assertCount('learning-actions', 2);
    }

    public function test_admin_can_replace_both_learning_action_pictures_and_old_files_are_removed(): void
    {
        Storage::fake('public');
        $previousPictures = ['learning-actions/first.jpg', 'learning-actions/second.jpg'];
        Storage::disk('public')->put($previousPictures[0], 'old image one');
        Storage::disk('public')->put($previousPictures[1], 'old image two');
        $learningAction = $this->createLearningAction(['picture' => $previousPictures]);

        $this->actingAs(User::factory()->create())
            ->put(route('admin.learning-actions.update', $learningAction), array_merge($this->learningActionAttributes(), [
                'picture' => [
                    UploadedFile::fake()->image('replacement-one.jpg'),
                    UploadedFile::fake()->image('replacement-two.jpg'),
                ],
            ]))
            ->assertRedirect(route('admin.learning-actions.index'));

        $newPictures = $learningAction->fresh()->picture;
        $this->assertCount(2, $newPictures);
        Storage::disk('public')->assertMissing($previousPictures);
        Storage::disk('public')->assertExists($newPictures);
    }

    public function test_admin_can_delete_learning_action_and_its_pictures(): void
    {
        Storage::fake('public');
        $pictures = ['learning-actions/first.jpg', 'learning-actions/second.jpg'];
        Storage::disk('public')->put($pictures[0], 'image one');
        Storage::disk('public')->put($pictures[1], 'image two');
        $learningAction = $this->createLearningAction(['picture' => $pictures]);

        $this->actingAs(User::factory()->create())
            ->delete(route('admin.learning-actions.destroy', $learningAction))
            ->assertRedirect(route('admin.learning-actions.index'));

        $this->assertDatabaseMissing('learning_action', ['id' => $learningAction->id]);
        Storage::disk('public')->assertMissing($pictures);
    }

    public function test_admin_can_search_learning_actions_by_title_description_and_topic(): void
    {
        $this->withoutVite();
        $learningAction = $this->createLearningAction([
            'description' => 'خطة عملية لمراجعة الدروس.',
            'topic' => 'المراجعة',
        ]);
        $this->createLearningAction([
            'title' => 'مشروع آخر',
            'description' => 'محتوى مختلف.',
            'topic' => 'التطبيق',
        ]);

        $this->actingAs(User::factory()->create());

        foreach (['تنظيم وقت التعلم', 'مراجعة الدروس', 'المراجعة'] as $searchTerm) {
            $this->get(route('admin.learning-actions.index', ['search' => $searchTerm]))
                ->assertOk()
                ->assertSee($learningAction->title)
                ->assertDontSee('مشروع آخر');
        }
    }

    public function test_learning_action_page_escapes_user_provided_content(): void
    {
        $this->withoutVite();
        $this->createLearningAction([
            'title' => '<script>alert(1)</script>',
            'description' => '<img src=x onerror=alert(2)>',
            'topic' => '<b>موضوع</b>',
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('admin.learning-actions.index'))
            ->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertSee('&lt;img src=x onerror=alert(2)&gt;', false)
            ->assertSee('&lt;b&gt;موضوع&lt;/b&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function createLearningAction(array $overrides = []): LearningAction
    {
        return LearningAction::create(array_merge($this->learningActionAttributes(), [
            'picture' => ['learning-actions/first.jpg', 'learning-actions/second.jpg'],
        ], $overrides));
    }

    /**
     * @return array<string, mixed>
     */
    private function learningActionAttributes(): array
    {
        return [
            'title' => 'تنظيم وقت التعلم',
            'description' => 'خطة عملية لتنظيم وقت الدراسة.',
            'topic' => 'إدارة الوقت',
        ];
    }
}
