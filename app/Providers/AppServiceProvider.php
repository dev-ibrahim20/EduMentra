<?php

namespace App\Providers;

use App\Models\Contact;
use App\Models\CourseApplication;
use App\Models\EventRegistration;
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
