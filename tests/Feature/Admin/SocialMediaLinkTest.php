<?php

namespace Tests\Feature\Admin;

use App\Models\SocialMediaLink;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SocialMediaLinkTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_social_media_links(): void
    {
        $this->get(route('admin.social-media-links.index'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_create_a_social_media_link(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('admin.social-media-links.store'), [
            'platform' => 'Instagram',
            'url' => 'https://instagram.com/edumentra',
            'is_active' => '1',
            'sort_order' => '4',
        ]);

        $response->assertRedirect(route('admin.social-media-links.index'));
        $this->assertDatabaseHas('social_media_links', [
            'platform' => 'Instagram',
            'url' => 'https://instagram.com/edumentra',
            'is_active' => true,
            'sort_order' => 4,
        ]);
    }

    public function test_admin_cannot_create_a_social_media_link_with_an_unsafe_protocol(): void
    {
        $this->actingAs(User::factory()->create())
            ->from(route('admin.social-media-links.create'))
            ->post(route('admin.social-media-links.store'), [
                'platform' => 'Unsafe',
                'url' => 'javascript:alert(1)',
                'sort_order' => 0,
            ])
            ->assertRedirect(route('admin.social-media-links.create'))
            ->assertSessionHasErrors([
                'url' => 'أدخل رابطًا صحيحًا يبدأ بـ http أو https.',
            ]);

        $this->assertDatabaseCount('social_media_links', 0);
    }

    public function test_admin_cannot_create_a_social_media_link_with_an_unsupported_protocol(): void
    {
        $this->actingAs(User::factory()->create())
            ->from(route('admin.social-media-links.create'))
            ->post(route('admin.social-media-links.store'), [
                'platform' => 'FTP',
                'url' => 'ftp://example.com/account',
                'sort_order' => 0,
            ])
            ->assertRedirect(route('admin.social-media-links.create'))
            ->assertSessionHasErrors('url');

        $this->assertDatabaseCount('social_media_links', 0);
    }

    public function test_admin_can_update_a_social_media_link_and_disable_it(): void
    {
        $link = SocialMediaLink::create([
            'platform' => 'Instagram',
            'url' => 'https://instagram.com/old-account',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $this->actingAs(User::factory()->create())
            ->put(route('admin.social-media-links.update', $link), [
                'platform' => 'Instagram الرسمي',
                'url' => 'https://instagram.com/new-account',
                'sort_order' => 3,
            ])
            ->assertRedirect(route('admin.social-media-links.index'));

        $this->assertDatabaseHas('social_media_links', [
            'id' => $link->id,
            'platform' => 'Instagram الرسمي',
            'url' => 'https://instagram.com/new-account',
            'is_active' => false,
            'sort_order' => 3,
        ]);
    }

    public function test_admin_can_delete_a_social_media_link(): void
    {
        $link = SocialMediaLink::create([
            'platform' => 'YouTube',
            'url' => 'https://youtube.com/@edumentra',
            'is_active' => true,
            'sort_order' => 0,
        ]);

        $this->actingAs(User::factory()->create())
            ->delete(route('admin.social-media-links.destroy', $link))
            ->assertRedirect(route('admin.social-media-links.index'));

        $this->assertDatabaseMissing('social_media_links', ['id' => $link->id]);
    }

    public function test_admin_can_filter_active_links_and_view_them_in_display_order(): void
    {
        $this->withoutVite();
        $laterLink = SocialMediaLink::create([
            'platform' => 'Facebook',
            'url' => 'https://facebook.com/edumentra',
            'is_active' => true,
            'sort_order' => 5,
        ]);
        $firstLink = SocialMediaLink::create([
            'platform' => 'Instagram',
            'url' => 'https://instagram.com/edumentra',
            'is_active' => true,
            'sort_order' => 1,
        ]);
        SocialMediaLink::create([
            'platform' => 'Hidden',
            'url' => 'https://example.com/hidden',
            'is_active' => false,
            'sort_order' => 0,
        ]);

        $response = $this->actingAs(User::factory()->create())
            ->get(route('admin.social-media-links.index', ['status' => 'active']));

        $response->assertOk()
            ->assertSee('Instagram')
            ->assertSee('Facebook')
            ->assertSee('data-admin-confirm-dialog', false)
            ->assertSee('data-admin-confirm-form', false)
            ->assertDontSee('Hidden');
        $this->assertLessThan(
            strpos($response->getContent(), $laterLink->platform),
            strpos($response->getContent(), $firstLink->platform),
        );
    }

    public function test_admin_list_escapes_the_custom_platform_name(): void
    {
        $this->withoutVite();
        SocialMediaLink::create([
            'platform' => '<script>alert(1)</script>',
            'url' => 'https://example.com/account',
            'is_active' => true,
            'sort_order' => 0,
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('admin.social-media-links.index'))
            ->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_admin_cannot_create_a_social_media_link_without_required_fields(): void
    {
        $this->actingAs(User::factory()->create())
            ->from(route('admin.social-media-links.create'))
            ->post(route('admin.social-media-links.store'), [])
            ->assertRedirect(route('admin.social-media-links.create'))
            ->assertSessionHasErrors([
                'platform' => 'اسم المنصة مطلوب.',
                'url' => 'رابط الحساب مطلوب.',
                'sort_order' => 'ترتيب العرض مطلوب.',
            ]);

        $this->assertDatabaseCount('social_media_links', 0);
    }
}
