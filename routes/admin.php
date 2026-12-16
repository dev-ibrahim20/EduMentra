<?php

use App\Http\Controllers\Admin\AuthenticatedSessionController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\CourseApplicationController;
use App\Http\Controllers\Admin\CustomerReviewController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\EventRegistrationController;
use App\Http\Controllers\Admin\LearningActionController;
use App\Http\Controllers\Admin\ProgramController;
use App\Http\Controllers\Admin\ProgramDetailController;
use App\Http\Controllers\Admin\SocialMediaLinkController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::redirect('/', '/edu/admin/login');

    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');

    Route::middleware('auth')->group(function (): void {
        Route::get('/dashboard', DashboardController::class)->name('dashboard');
        Route::resource('customer-reviews', CustomerReviewController::class)->except('show');
        Route::resource('social-media-links', SocialMediaLinkController::class)->except('show');
        Route::resource('programs', ProgramController::class)->except('show');
        Route::resource('events', EventController::class)->except('show');
        Route::resource('event-registrations', EventRegistrationController::class)
            ->parameters(['event-registrations' => 'eventRegistration'])
            ->except('show');
        Route::resource('courses', ProgramDetailController::class)
            ->parameters(['courses' => 'programDetail'])
            ->except('show');
        Route::resource('course-applications', CourseApplicationController::class)
            ->parameters(['course-applications' => 'courseApplication'])
            ->except('show');
        Route::resource('learning-actions', LearningActionController::class)->except('show');
        Route::resource('contacts', ContactController::class)->except('show');
        Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    });
});
