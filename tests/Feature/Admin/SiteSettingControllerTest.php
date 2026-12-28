<?php

namespace Tests\Feature\Admin;

use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class SiteSettingControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_site_settings(): void
    {
        $this->get(route('admin.site-settings.edit'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_save_site_settings_and_upload_a_video(): void
    {
        Storage::fake('public');

        $this->actingAs(User::factory()->create())
            ->put(route('admin.site-settings.update'), array_merge($this->siteSettingAttributes(), [
                'video' => UploadedFile::fake()->create('intro.mp4', 100, 'video/mp4'),
            ]))
            ->assertRedirect(route('admin.site-settings.edit'));

        $this->assertDatabaseCount('site_settings', 1);
        $this->assertDatabaseHas('site_settings', [
            'setting_key' => 'general',
            'address' => 'القاهرة، مصر',
            'phone' => '+201234567890',
            'gmail' => 'info@example.com',
            'whatsapp_number' => '+201111111111',
        ]);

        $siteSetting = SiteSetting::query()->firstOrFail();
        $this->assertStringStartsWith('site-settings/', $siteSetting->video);
        Storage::disk('public')->assertExists($siteSetting->video);
    }

    public function test_admin_can_update_site_settings_without_replacing_the_video(): void
    {
        Storage::fake('public');
        $videoPath = 'site-settings/current.mp4';
        Storage::disk('public')->put($videoPath, 'existing video');
        $this->createSiteSetting(['video' => $videoPath]);

        $this->actingAs(User::factory()->create())
            ->put(route('admin.site-settings.update'), $this->siteSettingAttributes([
                'address' => 'الإسكندرية، مصر',
            ]))
            ->assertRedirect(route('admin.site-settings.edit'));

        $this->assertDatabaseCount('site_settings', 1);
        $this->assertDatabaseHas('site_settings', [
            'setting_key' => 'general',
            'address' => 'الإسكندرية، مصر',
            'video' => $videoPath,
        ]);
        Storage::disk('public')->assertExists($videoPath);
    }

    public function test_admin_can_replace_the_site_video_and_old_file_is_removed(): void
    {
        Storage::fake('public');
        $previousVideoPath = 'site-settings/previous.mp4';
        Storage::disk('public')->put($previousVideoPath, 'previous video');
        $this->createSiteSetting(['video' => $previousVideoPath]);

        $this->actingAs(User::factory()->create())
            ->put(route('admin.site-settings.update'), array_merge($this->siteSettingAttributes(), [
                'video' => UploadedFile::fake()->create('replacement.webm', 100, 'video/webm'),
            ]))
            ->assertRedirect(route('admin.site-settings.edit'));

        $siteSetting = SiteSetting::query()->firstOrFail();
        $this->assertStringStartsWith('site-settings/', $siteSetting->video);
        $this->assertStringEndsWith('.webm', $siteSetting->video);
        Storage::disk('public')->assertMissing($previousVideoPath);
        Storage::disk('public')->assertExists($siteSetting->video);
        $this->assertDatabaseCount('site_settings', 1);
    }

    public function test_admin_cannot_save_site_settings_with_missing_data_or_invalid_video(): void
    {
        Storage::fake('public');

        $this->actingAs(User::factory()->create())
            ->from(route('admin.site-settings.edit'))
            ->put(route('admin.site-settings.update'), [
                'address' => '',
                'phone' => 'invalid',
                'gmail' => 'not-an-email',
                'whatsapp_number' => '',
            ])
            ->assertRedirect(route('admin.site-settings.edit'))
            ->assertSessionHasErrors([
                'address' => 'حقل العنوان مطلوب.',
                'phone' => 'أدخل رقم هاتف صحيحًا مع مفتاح الدولة، مثل +201234567890.',
                'gmail' => 'أدخل بريدًا إلكترونيًا صحيحًا.',
                'whatsapp_number' => 'حقل رقم واتساب مطلوب.',
                'video' => 'حقل الفيديو مطلوب.',
            ]);

        $this->assertDatabaseCount('site_settings', 0);
        Storage::disk('public')->assertDirectoryEmpty('site-settings');
    }

    #[TestWith(['video/quicktime'])]
    #[TestWith(['video/x-m4v'])]
    #[TestWith(['audio/mp4'])]
    public function test_admin_can_upload_an_mp4_detected_as_another_mp4_family_type(string $detectedMimeType): void
    {
        Storage::fake('public');

        $this->actingAs(User::factory()->create())
            ->put(route('admin.site-settings.update'), array_merge($this->siteSettingAttributes(), [
                'video' => UploadedFile::fake()->create('intro.MP4', 100, $detectedMimeType),
            ]))
            ->assertSessionHasNoErrors();

        $siteSetting = SiteSetting::query()->firstOrFail();
        $this->assertStringEndsWith('.mp4', $siteSetting->video);
        Storage::disk('public')->assertExists($siteSetting->video);
    }

    public function test_admin_sees_a_clear_message_when_the_server_rejects_the_upload(): void
    {
        Storage::fake('public');
        $temporaryFile = UploadedFile::fake()->create('intro.mp4', 100, 'video/mp4');

        $this->actingAs(User::factory()->create())
            ->from(route('admin.site-settings.edit'))
            ->put(route('admin.site-settings.update'), array_merge($this->siteSettingAttributes(), [
                'video' => new UploadedFile($temporaryFile->getPathname(), 'intro.mp4', 'video/mp4', UPLOAD_ERR_INI_SIZE, true),
            ]))
            ->assertRedirect(route('admin.site-settings.edit'))
            ->assertSessionHasErrors([
                'video' => 'تعذر رفع الفيديو إلى الخادم. الحد الذي يسمح به الخادم حاليًا هو '.ini_get('upload_max_filesize').'، فتأكد أن حجم الفيديو أقل منه ثم أعد المحاولة.',
            ]);

        $this->assertDatabaseCount('site_settings', 0);
    }

    public function test_admin_cannot_upload_a_non_video_file(): void
    {
        Storage::fake('public');

        $this->actingAs(User::factory()->create())
            ->from(route('admin.site-settings.edit'))
            ->put(route('admin.site-settings.update'), array_merge($this->siteSettingAttributes(), [
                'video' => UploadedFile::fake()->create('malware.exe', 100, 'application/x-msdownload'),
            ]))
            ->assertRedirect(route('admin.site-settings.edit'))
            ->assertSessionHasErrors('video');

        $this->assertDatabaseCount('site_settings', 0);
        Storage::disk('public')->assertDirectoryEmpty('site-settings');
    }

    public function test_settings_form_escapes_stored_address_and_shows_existing_video(): void
    {
        $this->withoutVite();
        $siteSetting = $this->createSiteSetting([
            'address' => '<script>alert(1)</script>',
            'video' => 'site-settings/intro.mp4',
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('admin.site-settings.edit'))
            ->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('storage/'.$siteSetting->video, false);

        $this->assertDatabaseCount('site_settings', 1);
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function createSiteSetting(array $overrides = []): SiteSetting
    {
        $siteSetting = new SiteSetting;
        $siteSetting->fill(array_merge($this->siteSettingAttributes(), [
            'video' => 'site-settings/current.mp4',
        ], $overrides));
        $siteSetting->save();

        return $siteSetting;
    }

    /**
     * @return array<string, string>
     */
    private function siteSettingAttributes(array $overrides = []): array
    {
        return array_merge([
            'address' => 'القاهرة، مصر',
            'phone' => '+201234567890',
            'gmail' => 'info@example.com',
            'whatsapp_number' => '+201111111111',
        ], $overrides);
    }
}
