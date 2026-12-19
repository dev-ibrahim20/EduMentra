<?php

use App\Http\Controllers\FrontendController;
use App\Http\Controllers\LocaleController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FrontendController::class, 'index'])->name('home');

Route::get('/home', [FrontendController::class, 'index'])->name('frontend.index');
Route::view('/about-us', 'frontend.about-us')->name('frontend.about');
Route::view('/contact', 'frontend.contact')->name('frontend.contact');
Route::get('/courses', [FrontendController::class, 'courses'])->name('frontend.courses');
Route::view('/course-details', 'frontend.courses.course-details')->name('frontend.course-details');
Route::get('/events', [FrontendController::class, 'events'])->name('frontend.events');
Route::redirect('/event-details', '/events');
Route::get('/instructors', [FrontendController::class, 'instructors'])->name('frontend.instructors');
Route::redirect('/instructor-details', '/instructors')->name('frontend.instructor-details');
Route::view('/on-site', 'frontend.programs.on-site')->name('frontend.on-site');
Route::view('/onsite', 'frontend.programs.on-site');
Route::view('/online', 'frontend.programs.online')->name('frontend.online');
Route::view('/teachers', 'frontend.programs.teachers')->name('frontend.teachers');

Route::view('/courses/course-details', 'frontend.courses.course-details');
Route::get('/event/events', [FrontendController::class, 'events']);
Route::redirect('/event/event-details', '/events');
Route::get('/event/{event:slug}', [FrontendController::class, 'eventDetails'])
    ->name('frontend.event-details');
Route::get('/instructor/instructors', [FrontendController::class, 'instructors']);
Route::redirect('/instructor/instructor-details', '/instructors');
Route::get('/instructor/{instructor:slug}', [FrontendController::class, 'instructorDetails'])
    ->name('frontend.instructor.show');
Route::view('/programs/on-site', 'frontend.programs.on-site');
Route::view('/programs/online', 'frontend.programs.online');
Route::view('/programs/teachers', 'frontend.programs.teachers');

Route::prefix('edu')->group(function (): void {
    Route::redirect('/', '/edu/admin/login');

    Route::post('/locale', [LocaleController::class, 'update'])
        ->name('locale.update');

    require __DIR__.'/admin.php';
});
