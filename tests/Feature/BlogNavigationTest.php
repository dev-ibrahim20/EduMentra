<?php

namespace Tests\Feature;

use App\Models\Blog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogNavigationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_blogs_page_loads_from_the_public_navigation(): void
    {
        $this->get(route('frontend.blogs'))
            ->assertOk()
            ->assertSee('href="'.route('frontend.blogs').'"', false)
            ->assertSee('class="nav-link active"', false)
            ->assertSee('Our Blog')
            ->assertSee('لا توجد مدونات حاليًا');
    }

    public function test_blogs_page_shows_articles_saved_in_the_database(): void
    {
        $blog = Blog::create([
            'name' => 'Arabic study guide',
            'name_en' => 'Arabic study guide',
            'name_ar' => 'دليل تعلم العربية',
            'name_zh' => '阿拉伯语学习指南',
            'short_description' => 'Practical advice for learning Arabic.',
            'short_description_en' => 'Practical advice for learning Arabic.',
            'short_description_ar' => 'نصائح عملية لتعلم العربية.',
            'short_description_zh' => '学习阿拉伯语的实用建议。',
            'reading_time' => 6,
            'detailed_description' => 'A longer article about learning Arabic.',
            'detailed_description_en' => 'A longer article about learning Arabic.',
            'detailed_description_ar' => 'مقال تفصيلي أطول عن تعلم العربية.',
            'detailed_description_zh' => '一篇关于学习阿拉伯语的详细文章。',
            'tag_one_en' => 'Learning',
            'tag_one_ar' => 'التعلم',
            'tag_one_zh' => '学习',
            'tag_two_en' => 'Study',
            'tag_two_ar' => 'الدراسة',
            'tag_two_zh' => '学习方法',
            'title' => [
                [
                    'question_en' => 'Where do I start?',
                    'question_ar' => 'من أين أبدأ؟',
                    'question_zh' => '我应该从哪里开始？',
                    'answer_en' => 'Start with the alphabet.',
                    'answer_ar' => 'ابدأ بالحروف الأبجدية.',
                    'answer_zh' => '从字母表开始。',
                ],
            ],
        ]);

        $this->get(route('frontend.blogs'))
            ->assertOk()
            ->assertSee('Arabic study guide')
            ->assertSee('data-en="Arabic study guide"', false)
            ->assertSee('data-ar="دليل تعلم العربية"', false)
            ->assertSee('data-zh="阿拉伯语学习指南"', false)
            ->assertSee('Practical advice for learning Arabic.')
            ->assertSee('نصائح عملية لتعلم العربية.')
            ->assertSee('学习阿拉伯语的实用建议。')
            ->assertSee('data-ar="التعلم • الدراسة"', false)
            ->assertSee('data-zh="学习 • 学习方法"', false)
            ->assertSee('6 min read')
            ->assertSee('href="'.route('frontend.blogs.show', $blog).'"', false)
            ->assertDontSee('There are no blogs available right now.');
    }

    public function test_blogs_page_uses_legacy_name_when_translations_are_missing(): void
    {
        Blog::create([
            'name' => 'Legacy blog title',
            'short_description' => 'An older blog entry.',
            'detailed_description' => 'Legacy article content.',
            'title' => [
                ['question' => 'What is this?', 'answer' => 'An older blog.'],
            ],
        ]);
        Blog::create([
            'name' => 'Arabic legacy title',
            'name_ar' => 'عنوان المقال العربي',
            'short_description' => 'Another older blog entry.',
            'detailed_description' => 'Another legacy article.',
            'title' => [
                ['question' => 'What is this?', 'answer' => 'Another older blog.'],
            ],
        ]);

        $this->get(route('frontend.blogs'))
            ->assertOk()
            ->assertSee('data-en="Legacy blog title"', false)
            ->assertSee('data-ar="Legacy blog title"', false)
            ->assertSee('data-zh="Legacy blog title"', false)
            ->assertSee('data-zh="عنوان المقال العربي"', false);
    }

    public function test_blog_details_page_uses_database_picture_and_article_name_as_image_alt(): void
    {
        $blog = Blog::create([
            'name' => 'Arabic reading tips',
            'name_en' => 'Arabic reading tips',
            'name_ar' => 'نصائح لقراءة العربية',
            'name_zh' => '阿拉伯语阅读技巧',
            'picture' => 'blogs/arabic-reading-tips.jpg',
            'short_description' => 'Ways to improve your Arabic reading.',
            'detailed_description' => 'Detailed reading guidance.',
            'title' => [],
        ]);

        $this->get(route('frontend.blogs.show', $blog))
            ->assertOk()
            ->assertSee('storage/blogs/arabic-reading-tips.jpg')
            ->assertSee('alt="Arabic reading tips"', false)
            ->assertSee('data-alt-ar="نصائح لقراءة العربية"', false)
            ->assertSee('data-alt-zh="阿拉伯语阅读技巧"', false);
    }

    public function test_blog_details_page_displays_detailed_description_in_all_languages(): void
    {
        $blog = Blog::create([
            'name' => 'Arabic reading tips',
            'name_en' => 'Arabic reading tips',
            'name_ar' => 'نصائح لقراءة العربية',
            'name_zh' => '阿拉伯语阅读技巧',
            'short_description' => 'Ways to improve your Arabic reading.',
            'detailed_description' => 'Detailed reading guidance.',
            'detailed_description_en' => 'Detailed reading guidance.',
            'detailed_description_ar' => 'إرشادات تفصيلية للقراءة.',
            'detailed_description_zh' => '详细的阅读指导。',
            'title' => [],
        ]);

        $this->get(route('frontend.blogs.show', $blog))
            ->assertOk()
            ->assertSee('Detailed reading guidance.')
            ->assertSee('إرشادات تفصيلية للقراءة.')
            ->assertSee('详细的阅读指导。');
    }

    public function test_blog_details_page_displays_the_selected_blog_name(): void
    {
        $blog = Blog::create([
            'name' => 'Arabic reading tips',
            'name_en' => 'Arabic reading tips',
            'name_ar' => 'نصائح لقراءة العربية',
            'name_zh' => '阿拉伯语阅读技巧',
            'short_description' => 'Ways to improve your Arabic reading.',
            'short_description_en' => 'Ways to improve your Arabic reading.',
            'short_description_ar' => 'طرق لتحسين قراءتك باللغة العربية.',
            'short_description_zh' => '提高阿拉伯语阅读能力的方法。',
            'reading_time' => 4,
            'detailed_description' => 'Detailed reading guidance.',
            'detailed_description_en' => 'Detailed reading guidance.',
            'detailed_description_ar' => 'إرشادات تفصيلية للقراءة.',
            'detailed_description_zh' => '详细的阅读指导。',
            'tag_one_en' => 'Reading',
            'tag_one_ar' => 'القراءة',
            'tag_one_zh' => '阅读',
            'title' => [
                [
                    'question_en' => 'How can I practice?',
                    'question_ar' => 'كيف أستطيع التدرّب؟',
                    'question_zh' => '我该如何练习？',
                    'answer_en' => 'Read a little every day.',
                    'answer_ar' => 'اقرأ قليلًا كل يوم.',
                    'answer_zh' => '每天阅读一点。',
                ],
            ],
        ]);

        $this->get(route('frontend.blogs.show', $blog))
            ->assertOk()
            ->assertSee($blog->name)
            ->assertSee('data-en="Arabic reading tips"', false)
            ->assertSee('data-ar="نصائح لقراءة العربية"', false)
            ->assertSee('data-zh="阿拉伯语阅读技巧"', false)
            ->assertSee('data-en="How can I practice?"', false)
            ->assertSee('data-ar="كيف أستطيع التدرّب؟"', false)
            ->assertSee('data-zh="我该如何练习？"', false)
            ->assertSee('href="#what-is-msa"', false)
            ->assertSee('>How can I practice?</span>', false)
            ->assertSee('每天阅读一点。')
            ->assertSee('href="'.route('frontend.contact').'"', false)
            ->assertSee('class="nav-link active"', false);
    }

    public function test_read_article_page_opens_and_links_back_to_blogs(): void
    {
        $this->get(route('frontend.blog-details'))
            ->assertOk()
            ->assertSee('href="'.route('frontend.blogs').'"', false)
            ->assertSee('class="nav-link active"', false);
    }
}
