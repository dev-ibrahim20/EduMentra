<?php

use App\Http\Controllers\Admin\AuthenticatedSessionController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\CourseApplicationController;
use App\Http\Controllers\Admin\CustomerReviewController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\EventRegistrationController;
use App\Http\Controllers\Admin\InstructorController;
use App\Http\Controllers\Admin\LearningActionController;
use App\Http\Controllers\Admin\OfferController;
use App\Http\Controllers\Admin\ProgramController;
use App\Http\Controllers\Admin\ProgramDetailController;
use App\Http\Controllers\Admin\ProgramFeatureController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\Admin\SocialMediaLinkController;
use App\Http\Controllers\Admin\TrafficController;
use App\Http\Controllers\Admin\VisitController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::redirect('/', '/edu/admin/login');

    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');

    Route::middleware('auth')->group(function (): void {
        Route::get('/dashboard', DashboardController::class)->name('dashboard');
        Route::get('/traffic', TrafficController::class)->name('traffic');
        Route::get('/visits', [VisitController::class, 'index'])->name('visits.index');
        Route::get('/visits/{visit}', [VisitController::class, 'show'])->name('visits.show');
        Route::resource('customer-reviews', CustomerReviewController::class)->except('show');
        Route::resource('blogs', BlogController::class)->except('show');
        Route::resource('offers', OfferController::class)->except('show');
        Route::resource('social-media-links', SocialMediaLinkController::class)->except('show');
        Route::resource('programs', ProgramController::class)->except('show');
        Route::resource('program-features', ProgramFeatureController::class)
            ->parameters(['program-features' => 'programFeature'])
            ->except('show');
        Route::resource('events', EventController::class)->except('show');
        Route::resource('event-registrations', EventRegistrationController::class)
            ->parameters(['event-registrations' => 'eventRegistration'])
            ->except('show');
        Route::resource('courses', ProgramDetailController::class)
            ->parameters(['courses' => 'programDetail'])
            ->except('show');
        Route::resource('course-applications', CourseApplicationController::class)
            ->parameters(['course-applications' => 'courseApplication']);
        Route::resource('learning-actions', LearningActionController::class)->except('show');
        Route::resource('instructors', InstructorController::class)->except('show');
        Route::resource('contacts', ContactController::class)->except('show');
        Route::get('/site-settings', [SiteSettingController::class, 'edit'])->name('site-settings.edit');
        Route::put('/site-settings', [SiteSettingController::class, 'update'])->name('site-settings.update');
        Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    });
});
