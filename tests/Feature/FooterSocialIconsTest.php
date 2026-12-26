<?php

namespace Tests\Feature;

use App\Models\SocialMediaLink;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class FooterSocialIconsTest extends TestCase
{
    use RefreshDatabase;

    public function test_footer_shows_the_icon_of_each_active_platform(): void
    {
        $this->withoutVite();
        $this->createLink('Facebook', 'https://www.facebook.com/edumentra', 1);
        $this->createLink('Instagram', 'https://instagram.com/edumentra', 2);

        $this->get(route('home'))
            ->assertOk()
            ->assertSeeInOrder([
                'href="https://www.facebook.com/edumentra"',
                '<i class="fab fa-facebook-f" aria-hidden="true"></i>',
                'href="https://instagram.com/edumentra"',
                '<i class="fab fa-instagram" aria-hidden="true"></i>',
            ], false);
    }

    #[DataProvider('platformLinks')]
    public function test_icon_matches_the_platform(string $platform, string $url, string $expectedIcon): void
    {
        $link = new SocialMediaLink(['platform' => $platform, 'url' => $url]);

        $this->assertSame($expectedIcon, $link->iconClass());
    }

    /**
     * @return array<string, array{string, string, string}>
     */
    public static function platformLinks(): array
    {
        return [
            'facebook' => ['Page', 'https://m.facebook.com/edumentra', 'fab fa-facebook-f'],
            'instagram' => ['Page', 'https://www.instagram.com/edumentra', 'fab fa-instagram'],
            'youtube' => ['Page', 'https://youtu.be/abc', 'fab fa-youtube'],
            'tiktok' => ['Page', 'https://www.tiktok.com/@edumentra', 'fab fa-tiktok'],
            'whatsapp' => ['Page', 'https://wa.me/123', 'fab fa-whatsapp'],
            'x' => ['Page', 'https://x.com/edumentra', 'fab fa-x-twitter'],
            'linkedin' => ['Page', 'https://eg.linkedin.com/company/edumentra', 'fab fa-linkedin-in'],
            'telegram' => ['Page', 'https://t.me/edumentra', 'fab fa-telegram'],
            'snapchat' => ['Page', 'https://www.snapchat.com/add/edumentra', 'fab fa-snapchat'],
            'threads' => ['Page', 'https://www.threads.net/@edumentra', 'fab fa-threads'],
            'pinterest' => ['Page', 'https://pinterest.com/edumentra', 'fab fa-pinterest'],
            'wechat' => ['Page', 'https://weixin.qq.com/r/abc', 'fab fa-weixin'],
            'weibo' => ['Page', 'https://weibo.com/edumentra', 'fab fa-weibo'],
            'link wins over a wrong name' => ['Instagram', 'https://FACEBOOK.com/edumentra', 'fab fa-facebook-f'],
            'english name with an unknown link' => ['Tik Tok', 'https://linktr.ee/edumentra', 'fab fa-tiktok'],
            'arabic name with an unknown link' => ['إنستجرام', 'https://linktr.ee/edumentra', 'fab fa-instagram'],
            'domain that only ends like a known one' => ['Page', 'https://netflix.com/edumentra', 'fas fa-link'],
            'unknown platform' => ['Our blog', 'https://example.com', 'fas fa-link'],
        ];
    }

    private function createLink(string $platform, string $url, int $sortOrder): SocialMediaLink
    {
        return SocialMediaLink::create([
            'platform' => $platform,
            'url' => $url,
            'is_active' => true,
            'sort_order' => $sortOrder,
        ]);
    }
}
