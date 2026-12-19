<?php

namespace App\Providers;

use App\Models\Contact;
use App\Models\CourseApplication;
use App\Models\EventRegistration;
use App\Models\Program;
use App\Models\SiteSetting;
use App\Models\SocialMediaLink;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('frontend.contact', function ($view): void {
            $view->with([
                'siteSetting' => SiteSetting::query()->where('setting_key', 'general')->first(),
            ]);
        });

        View::composer('frontend.partials.Navbar', function ($view): void {
            $view->with([
                'programs' => Program::query()->orderBy('name')->get(),
            ]);
        });

        View::composer('frontend.partials.Footer', function ($view): void {
            $view->with([
                'footerPrograms' => Program::query()->orderBy('name')->limit(5)->get(),
                'siteSetting' => SiteSetting::query()->where('setting_key', 'general')->first(),
                'socialMediaLinks' => SocialMediaLink::query()
                    ->where('is_active', true)
                    ->orderBy('sort_order')
                    ->get(),
            ]);
        });

        View::composer('admin.partials.topbar', function ($view): void {
            $newApplicationsCount = CourseApplication::where('created_at', '>=', now()->subDays(7))->count();
            $newRegistrationsCount = EventRegistration::where('created_at', '>=', now()->subDays(7))->count();
            $newContactsCount = Contact::where('created_at', '>=', now()->subDays(7))->count();

            $view->with([
                'topbarNotificationCount' => $newApplicationsCount + $newRegistrationsCount + $newContactsCount,
                'topbarRecentApplicationsCount' => $newApplicationsCount,
                'topbarRecentRegistrationsCount' => $newRegistrationsCount,
                'topbarRecentContactsCount' => $newContactsCount,
            ]);
        });
    }
}
