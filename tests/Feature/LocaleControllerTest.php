<?php

namespace Tests\Feature;

use Tests\TestCase;

class LocaleControllerTest extends TestCase
{
    public function test_the_default_locale_is_arabic(): void
    {
        $this->withoutVite()
            ->get('/edu/admin/login')
            ->assertOk()
            ->assertSee('<html lang="ar" dir="rtl">', false);
    }

    public function test_language_switch_updates_the_prefix_and_persists_the_selection(): void
    {
        $response = $this->from('/edu/ar/courses?sort=recent')
            ->post('/edu/locale', ['locale' => 'en']);

        $response->assertRedirect('/edu/en/courses?sort=recent')
            ->assertSessionHas('locale', 'en');
    }

    public function test_saved_locale_sets_the_correct_html_language_and_direction(): void
    {
        $this->withoutVite();

        foreach ([
            ['ar', 'ar', 'rtl'],
            ['en', 'en', 'ltr'],
            ['zh-CN', 'zh-CN', 'ltr'],
        ] as [$locale, $htmlLanguage, $direction]) {
            $this->withSession(['locale' => $locale])
                ->get('/edu/admin/login')
                ->assertOk()
                ->assertSee('<html lang="'.$htmlLanguage.'" dir="'.$direction.'">', false);
        }
    }

    public function test_unsupported_locale_is_rejected_without_changing_the_saved_locale(): void
    {
        $response = $this->from('/edu/admin/login')
            ->withSession(['locale' => 'en'])
            ->post('/edu/locale', ['locale' => 'fr']);

        $response->assertRedirect('/edu/admin/login')
            ->assertSessionHasErrors('locale')
            ->assertSessionHas('locale', 'en');
    }
}
