<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

#[Fillable(['platform', 'url', 'is_active', 'sort_order'])]
class SocialMediaLink extends Model
{
    private const DEFAULT_ICON = 'fas fa-link';

    /**
     * Domains and platform names (lowercase, without spaces) recognised for each icon.
     *
     * @var array<string, array{domains: list<string>, names: list<string>}>
     */
    private const PLATFORM_ICONS = [
        'fab fa-facebook-f' => ['domains' => ['facebook.com', 'fb.com', 'fb.me'], 'names' => ['facebook', 'فيسبوك', 'فيس']],
        'fab fa-instagram' => ['domains' => ['instagram.com', 'instagr.am'], 'names' => ['instagram', 'انستجرام', 'انستغرام', 'انستقرام', 'انستا']],
        'fab fa-youtube' => ['domains' => ['youtube.com', 'youtu.be'], 'names' => ['youtube', 'يوتيوب']],
        'fab fa-tiktok' => ['domains' => ['tiktok.com'], 'names' => ['tiktok', 'تيكتوك']],
        'fab fa-whatsapp' => ['domains' => ['whatsapp.com', 'wa.me'], 'names' => ['whatsapp', 'واتساب', 'واتس']],
        'fab fa-x-twitter' => ['domains' => ['x.com', 'twitter.com'], 'names' => ['x', 'twitter', 'x(twitter)', 'تويتر', 'اكس']],
        'fab fa-linkedin-in' => ['domains' => ['linkedin.com', 'lnkd.in'], 'names' => ['linkedin', 'لينكدان', 'لينكدين', 'لنكدان']],
        'fab fa-telegram' => ['domains' => ['telegram.org', 'telegram.me', 't.me'], 'names' => ['telegram', 'تليجرام', 'تيليجرام', 'تلغرام', 'تيليغرام']],
        'fab fa-snapchat' => ['domains' => ['snapchat.com'], 'names' => ['snapchat', 'سنابشات', 'سناب']],
        'fab fa-threads' => ['domains' => ['threads.net', 'threads.com'], 'names' => ['threads', 'ثريدز']],
        'fab fa-pinterest' => ['domains' => ['pinterest.com', 'pin.it'], 'names' => ['pinterest', 'بنترست', 'بينترست']],
        'fab fa-weixin' => ['domains' => ['wechat.com', 'weixin.qq.com'], 'names' => ['wechat', 'weixin', '微信', 'ويتشات']],
        'fab fa-weibo' => ['domains' => ['weibo.com', 'weibo.cn'], 'names' => ['weibo', '微博', 'ويبو']],
    ];

    /**
     * The icon classes of the platform, read from the link first and then from the platform name.
     */
    public function iconClass(): string
    {
        $host = Str::lower((string) parse_url((string) $this->url, PHP_URL_HOST));

        foreach (self::PLATFORM_ICONS as $icon => $platform) {
            foreach ($platform['domains'] as $domain) {
                if ($host === $domain || Str::endsWith($host, ".{$domain}")) {
                    return $icon;
                }
            }
        }

        $name = str_replace(['أ', 'إ', 'آ'], 'ا', Str::lower((string) preg_replace('/\s+/u', '', (string) $this->platform)));

        foreach (self::PLATFORM_ICONS as $icon => $platform) {
            if (in_array($name, $platform['names'], true)) {
                return $icon;
            }
        }

        return self::DEFAULT_ICON;
    }

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
