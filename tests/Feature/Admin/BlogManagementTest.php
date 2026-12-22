<?php

namespace Tests\Feature\Admin;

use App\Models\Blog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BlogManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_guest_is_redirected_from_the_blog_dashboard(): void
    {
        $this->get(route('admin.blogs.index'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_authenticated_admin_can_open_the_blog_form(): void
    {
        $this->actingAs($this->createAdmin())
            ->get(route('admin.blogs.create'))
            ->assertOk()
            ->assertSee('إضافة مدونة جديدة')
            ->assertSee('name="name_en"', false)
            ->assertSee('name="name_ar"', false)
            ->assertSee('name="name_zh"', false)
            ->assertSee('name="short_description_en"', false)
            ->assertSee('name="short_description_ar"', false)
            ->assertSee('name="short_description_zh"', false)
            ->assertSee('name="detailed_description_en"', false)
            ->assertSee('name="detailed_description_ar"', false)
            ->assertSee('name="detailed_description_zh"', false)
            ->assertSee('name="reading_time"', false)
            ->assertSee('name="tag_one_en"', false)
            ->assertSee('name="tag_one_ar"', false)
            ->assertSee('name="tag_one_zh"', false)
            ->assertSee('name="title[0][question_en]"', false)
            ->assertSee('name="title[0][question_ar]"', false)
            ->assertSee('name="title[0][question_zh]"', false)
            ->assertSee('name="title[0][answer_en]"', false)
            ->assertSee('name="title[0][answer_ar]"', false)
            ->assertSee('name="title[0][answer_zh]"', false);
    }

    public function test_authenticated_admin_can_view_saved_blogs(): void
    {
        $blog = Blog::create($this->validBlogData());

        $this->actingAs($this->createAdmin())
            ->get(route('admin.blogs.index'))
            ->assertOk()
            ->assertSee($blog->name)
            ->assertSee($blog->short_description)
            ->assertSee('8 دقيقة')
            ->assertSee(route('admin.blogs.edit', $blog), false);
    }

    public function test_authenticated_admin_can_store_blog_questions_and_picture(): void
    {
        Storage::fake('public');
        $user = $this->createAdmin();
        $picture = UploadedFile::fake()->image('study-tips.jpg');

        $this->actingAs($user)
            ->post(route('admin.blogs.store'), [
                ...$this->validBlogData(),
                'picture' => $picture,
            ])
            ->assertRedirect(route('admin.blogs.index'))
            ->assertSessionHas('status', 'تمت إضافة المدونة بنجاح.');

        $blog = Blog::query()->firstOrFail();

        $this->assertModelExists($blog);
        $this->assertSame('How can I plan a study session?', $blog->title[0]['question_en']);
        $this->assertSame('How can I plan a study session?', $blog->title[0]['question']);
        $this->assertSame('كيف أخطط لجلسة دراسة؟', $blog->title[0]['question_ar']);
        $this->assertSame('如何规划学习时间？', $blog->title[0]['question_zh']);
        $this->assertSame('اختر هدفًا واحدًا وقسّمه إلى مهام صغيرة.', $blog->title[0]['answer_ar']);
        $this->assertSame($this->validBlogData()['name_en'], $blog->name_en);
        $this->assertSame($this->validBlogData()['name_ar'], $blog->name_ar);
        $this->assertSame($this->validBlogData()['name_zh'], $blog->name_zh);
        $this->assertSame($this->validBlogData()['short_description_zh'], $blog->short_description_zh);
        $this->assertSame($this->validBlogData()['detailed_description_zh'], $blog->detailed_description_zh);
        $this->assertSame($this->validBlogData()['tag_one_zh'], $blog->tag_one_zh);
        $this->assertSame(8, $blog->reading_time);
        Storage::disk('public')->assertExists($blog->picture);
    }

    public function test_blog_requires_both_localized_names(): void
    {
        $blogData = $this->validBlogData();
        unset($blogData['name_en'], $blogData['name_ar'], $blogData['name_zh']);

        $this->actingAs($this->createAdmin())
            ->from(route('admin.blogs.create'))
            ->post(route('admin.blogs.store'), $blogData)
            ->assertSessionHasErrors([
                'name_en' => 'حقل اسم المدونة بالإنجليزية مطلوب.',
                'name_ar' => 'حقل اسم المدونة بالعربية مطلوب.',
                'name_zh' => 'حقل اسم المدونة بالصينية مطلوب.',
            ]);

        $this->assertDatabaseCount('blogs', 0);
    }

    public function test_blog_requires_translated_descriptions_and_answers(): void
    {
        $blogData = $this->validBlogData();
        unset($blogData['short_description_ar'], $blogData['detailed_description_zh'], $blogData['title'][0]['answer_zh']);

        $this->actingAs($this->createAdmin())
            ->from(route('admin.blogs.create'))
            ->post(route('admin.blogs.store'), $blogData)
            ->assertSessionHasErrors([
                'short_description_ar' => 'حقل الوصف المختصر بالعربية مطلوب.',
                'detailed_description_zh' => 'حقل الوصف التفصيلي بالصينية مطلوب.',
                'title.0.answer_zh' => 'حقل الإجابة بالصينية مطلوب.',
            ]);

        $this->assertDatabaseCount('blogs', 0);
    }

    public function test_blog_requires_all_tag_languages_when_a_tag_is_entered(): void
    {
        $blogData = $this->validBlogData();
        unset($blogData['tag_one_ar'], $blogData['tag_one_zh']);

        $this->actingAs($this->createAdmin())
            ->from(route('admin.blogs.create'))
            ->post(route('admin.blogs.store'), $blogData)
            ->assertSessionHasErrors([
                'tag_one_ar' => 'حقل التصنيف الأول بالعربية مطلوب عند إدخال التصنيف بلغة أخرى.',
                'tag_one_zh' => 'حقل التصنيف الأول بالصينية مطلوب عند إدخال التصنيف بلغة أخرى.',
            ]);

        $this->assertDatabaseCount('blogs', 0);
    }

    public function test_blog_requires_a_reading_time(): void
    {
        $blogData = $this->validBlogData();
        unset($blogData['reading_time']);

        $this->actingAs($this->createAdmin())
            ->from(route('admin.blogs.create'))
            ->post(route('admin.blogs.store'), $blogData)
            ->assertSessionHasErrors([
                'reading_time' => 'حقل مدة القراءة بالدقائق مطلوب.',
            ]);

        $this->assertDatabaseCount('blogs', 0);
    }

    public function test_blog_rejects_a_reading_time_shorter_than_one_minute(): void
    {
        $blogData = $this->validBlogData();
        $blogData['reading_time'] = 0;

        $this->actingAs($this->createAdmin())
            ->from(route('admin.blogs.create'))
            ->post(route('admin.blogs.store'), $blogData)
            ->assertSessionHasErrors([
                'reading_time' => 'مدة القراءة يجب أن تكون دقيقة واحدة على الأقل.',
            ]);

        $this->assertDatabaseCount('blogs', 0);
    }

    public function test_blog_is_not_stored_when_a_question_is_missing(): void
    {
        $blogData = $this->validBlogData();
        $blogData['title'][0]['question_en'] = '';

        $this->actingAs($this->createAdmin())
            ->post(route('admin.blogs.store'), $blogData)
            ->assertSessionHasErrors([
                'title.0.question_en' => 'حقل السؤال بالإنجليزية مطلوب.',
            ]);

        $this->assertDatabaseCount('blogs', 0);
    }

    public function test_authenticated_admin_can_update_blog_without_replacing_its_picture(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('blogs/existing.jpg', 'existing image');
        $blog = Blog::create([
            ...$this->validBlogData(),
            'picture' => 'blogs/existing.jpg',
        ]);
        $updatedData = [
            ...$this->validBlogData(),
            'name_en' => 'Updated study guide',
            'name_ar' => 'دليل دراسي محدث',
            'name_zh' => '更新后的学习指南',
            'short_description_en' => 'Updated short description.',
            'short_description_ar' => 'وصف مختصر محدث.',
            'short_description_zh' => '更新后的简短描述。',
            'detailed_description_en' => 'Updated detailed description.',
            'detailed_description_ar' => 'وصف تفصيلي محدث.',
            'detailed_description_zh' => '更新后的详细描述。',
            'tag_one_en' => 'Updated learning',
            'tag_one_ar' => 'تعلم محدث',
            'tag_one_zh' => '更新学习',
            'reading_time' => 12,
            'title' => [
                [
                    'question_en' => 'What changed?',
                    'question_ar' => 'ما الذي تغير؟',
                    'question_zh' => '有哪些变化？',
                    'answer_en' => 'The article was updated.',
                    'answer_ar' => 'تم تحديث المقال.',
                    'answer_zh' => '文章已更新。',
                ],
            ],
        ];

        $this->actingAs($this->createAdmin())
            ->put(route('admin.blogs.update', $blog), $updatedData)
            ->assertRedirect(route('admin.blogs.index'))
            ->assertSessionHas('status', 'تم تحديث المدونة بنجاح.');

        $blog->refresh();

        $this->assertSame('Updated study guide', $blog->name);
        $this->assertSame('Updated study guide', $blog->name_en);
        $this->assertSame('دليل دراسي محدث', $blog->name_ar);
        $this->assertSame('更新后的学习指南', $blog->name_zh);
        $this->assertSame('وصف مختصر محدث.', $blog->short_description_ar);
        $this->assertSame('وصف تفصيلي محدث.', $blog->detailed_description_ar);
        $this->assertSame('تعلم محدث', $blog->tag_one_ar);
        $this->assertSame(12, $blog->reading_time);
        $this->assertSame('What changed?', $blog->title[0]['question_en']);
        $this->assertSame('ما الذي تغير؟', $blog->title[0]['question_ar']);
        $this->assertSame('What changed?', $blog->title[0]['question']);
        $this->assertSame('The article was updated.', $blog->title[0]['answer']);
        $this->assertSame('blogs/existing.jpg', $blog->picture);
        Storage::disk('public')->assertExists('blogs/existing.jpg');
    }

    public function test_deleting_blog_also_deletes_its_picture(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('blogs/to-delete.jpg', 'existing image');
        $blog = Blog::create([
            ...$this->validBlogData(),
            'picture' => 'blogs/to-delete.jpg',
        ]);

        $this->actingAs($this->createAdmin())
            ->delete(route('admin.blogs.destroy', $blog))
            ->assertRedirect(route('admin.blogs.index'))
            ->assertSessionHas('status', 'تم حذف المدونة بنجاح.');

        $this->assertDatabaseMissing('blogs', ['id' => $blog->id]);
        Storage::disk('public')->assertMissing('blogs/to-delete.jpg');
    }

    /**
     * @return array<string, mixed>
     */
    private function createAdmin(): User
    {
        return User::create([
            'name' => 'Blog Admin',
            'email' => 'blog-admin@example.com',
            'password' => 'password',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validBlogData(): array
    {
        return [
            'name' => 'Study guide',
            'name_en' => 'Study guide',
            'name_ar' => 'دليل الدراسة',
            'name_zh' => '学习指南',
            'short_description' => 'A short guide to better study habits.',
            'short_description_en' => 'A short guide to better study habits.',
            'short_description_ar' => 'دليل مختصر لتحسين عادات الدراسة.',
            'short_description_zh' => '改善学习习惯的简短指南。',
            'reading_time' => 8,
            'detailed_description' => 'A detailed guide with practical study advice.',
            'detailed_description_en' => 'A detailed guide with practical study advice.',
            'detailed_description_ar' => 'دليل تفصيلي يتضمن نصائح عملية للدراسة.',
            'detailed_description_zh' => '包含实用学习建议的详细指南。',
            'tag_one' => 'Learning',
            'tag_one_en' => 'Learning',
            'tag_one_ar' => 'التعلم',
            'tag_one_zh' => '学习',
            'tag_two' => 'Study',
            'tag_two_en' => 'Study',
            'tag_two_ar' => 'الدراسة',
            'tag_two_zh' => '学习方法',
            'title' => [
                [
                    'question_en' => 'How can I plan a study session?',
                    'question_ar' => 'كيف أخطط لجلسة دراسة؟',
                    'question_zh' => '如何规划学习时间？',
                    'answer_en' => 'Choose one goal and divide it into small tasks.',
                    'answer_ar' => 'اختر هدفًا واحدًا وقسّمه إلى مهام صغيرة.',
                    'answer_zh' => '确定一个目标，并将其分解为多个小任务。',
                ],
                [
                    'question_en' => 'How often should I take a break?',
                    'question_ar' => 'كم مرة يجب أن آخذ استراحة؟',
                    'question_zh' => '应该多久休息一次？',
                    'answer_en' => 'Take short breaks between focused study periods.',
                    'answer_ar' => 'خذ استراحات قصيرة بين فترات الدراسة المركزة.',
                    'answer_zh' => '在专注学习期间安排短暂休息。',
                ],
            ],
        ];
    }
}
