<?php

namespace Tests\Feature\Admin;

use App\Models\Program;
use App\Models\ProgramFeature;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProgramFeatureControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Storage::fake('public');
    }

    public function test_guest_is_redirected_from_program_features(): void
    {
        $this->get(route('admin.program-features.index'))->assertRedirect(route('admin.login'));
        $this->post(route('admin.program-features.store'))->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_create_a_feature_linked_to_a_program(): void
    {
        $program = $this->createProgram();

        $this->actingAs(User::factory()->create())
            ->post(route('admin.program-features.store'), $this->formData($program, [
                'name_ar' => 'تواصل حقيقي',
                'picture' => UploadedFile::fake()->image('feature.webp', 180, 120),
            ]))
            ->assertRedirect(route('admin.program-features.index', ['program_id' => $program->id]));

        $feature = $program->features()->sole();
        $this->assertSame(1, $feature->number);
        $this->assertSame('Real communication', $feature->name);
        $this->assertSame('تواصل حقيقي', $feature->name_ar);
        Storage::disk('public')->assertExists($feature->picture);
    }

    public function test_feature_requires_a_program_a_name_a_description_a_number_and_a_picture(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('admin.program-features.store'), [])
            ->assertSessionHasErrors(['program_id', 'number', 'name', 'description', 'picture']);

        $this->assertDatabaseCount('program_features', 0);
    }

    public function test_feature_number_is_unique_only_within_its_program(): void
    {
        $program = $this->createProgram();
        $otherProgram = $this->createProgram();
        $this->createFeature($program, ['number' => 1]);
        $this->actingAs(User::factory()->create());

        $this->post(route('admin.program-features.store'), $this->formData($program, [
            'picture' => UploadedFile::fake()->image('a.webp', 180, 120),
        ]))->assertSessionHasErrors(['number' => 'هذا الرقم مستخدم لميزة أخرى في نفس البرنامج.']);

        $this->post(route('admin.program-features.store'), $this->formData($otherProgram, [
            'picture' => UploadedFile::fake()->image('b.webp', 180, 120),
        ]))->assertSessionHasNoErrors();

        $this->assertSame(1, $program->features()->count());
        $this->assertSame(1, $otherProgram->features()->count());
    }

    public function test_admin_can_update_a_feature_with_or_without_a_new_picture(): void
    {
        $program = $this->createProgram();
        $feature = $this->createFeature($program);
        Storage::disk('public')->put($feature->picture, 'old');
        $this->actingAs(User::factory()->create());

        $this->put(route('admin.program-features.update', $feature), $this->formData($program, ['name' => 'Updated']))
            ->assertSessionHasNoErrors();
        $this->assertSame('Updated', $feature->refresh()->name);
        Storage::disk('public')->assertExists('program-features/test.webp');

        $this->put(route('admin.program-features.update', $feature), $this->formData($program, [
            'picture' => UploadedFile::fake()->image('new.webp', 180, 120),
        ]))->assertSessionHasNoErrors();
        Storage::disk('public')->assertExists($feature->refresh()->picture);
        Storage::disk('public')->assertMissing('program-features/test.webp');
    }

    public function test_admin_can_delete_a_feature_and_its_picture(): void
    {
        $feature = $this->createFeature($this->createProgram());
        Storage::disk('public')->put($feature->picture, 'picture');

        $this->actingAs(User::factory()->create())
            ->delete(route('admin.program-features.destroy', $feature))
            ->assertRedirect(route('admin.program-features.index', ['program_id' => $feature->program_id]));

        $this->assertModelMissing($feature);
        Storage::disk('public')->assertMissing($feature->picture);
    }

    public function test_deleting_a_program_removes_its_features_and_their_pictures(): void
    {
        $program = $this->createProgram();
        $feature = $this->createFeature($program);
        Storage::disk('public')->put($feature->picture, 'picture');

        $this->actingAs(User::factory()->create())
            ->delete(route('admin.programs.destroy', $program))
            ->assertRedirect(route('admin.programs.index'));

        $this->assertModelMissing($feature);
        Storage::disk('public')->assertMissing($feature->picture);
    }

    public function test_index_lists_the_selected_programs_features_by_number_and_escapes_them(): void
    {
        $program = $this->createProgram();
        $this->createFeature($program, ['number' => 2, 'name' => 'Second feature']);
        $this->createFeature($program, ['number' => 1, 'name' => '<script>alert(1)</script>']);
        $this->createFeature($this->createProgram(), ['name' => 'Other program feature']);

        $this->actingAs(User::factory()->create())
            ->get(route('admin.program-features.index', ['program_id' => $program->id]))
            ->assertOk()
            ->assertSeeInOrder(['01', '&lt;script&gt;alert(1)&lt;/script&gt;', '02', 'Second feature'], false)
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertDontSee('Other program feature');
    }

    public function test_forms_show_the_next_number_and_the_saved_data(): void
    {
        $program = $this->createProgram();
        $feature = $this->createFeature($program, ['number' => 4, 'name_zh' => '真实交流']);
        $this->actingAs(User::factory()->create());

        $this->get(route('admin.program-features.create', ['program_id' => $program->id]))
            ->assertOk()
            ->assertSee('value="'.$program->id.'" data-next-number="5" selected', false);

        $this->get(route('admin.program-features.edit', $feature))
            ->assertOk()
            ->assertSee('value="真实交流"', false)
            ->assertSee($feature->pictureUrl(), false);
    }

    private function createProgram(): Program
    {
        return Program::create([
            'name' => 'Arabic Program',
            'description' => 'Program description.',
            'tag' => 'Arabic',
            'picture' => ['programs/test.webp'],
        ]);
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function createFeature(Program $program, array $overrides = []): ProgramFeature
    {
        return $program->features()->create([
            'number' => 1,
            'name' => 'Real communication',
            'description' => 'Practise Arabic.',
            'picture' => 'program-features/test.webp',
            ...$overrides,
        ]);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function formData(Program $program, array $overrides = []): array
    {
        return [
            'program_id' => $program->id,
            'number' => 1,
            'name' => 'Real communication',
            'description' => 'Practise Arabic.',
            ...$overrides,
        ];
    }
}
