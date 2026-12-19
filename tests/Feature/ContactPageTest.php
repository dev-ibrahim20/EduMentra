<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_details_use_site_settings_values(): void
    {
        $this->withoutVite();

        SiteSetting::create([
            'video' => 'site-settings/intro.mp4',
            'address' => 'Alexandria, Egypt',
            'phone' => '+201066601234',
            'gmail' => 'info@example.com',
            'whatsapp_number' => '+201055501234',
        ]);

        $this->get(route('frontend.contact'))
            ->assertOk()
            ->assertSee('https://wa.me/201055501234', false)
            ->assertSee('+201055501234')
            ->assertSee('tel:+201066601234', false)
            ->assertSee('+201066601234')
            ->assertSee('Alexandria, Egypt');
    }
}
