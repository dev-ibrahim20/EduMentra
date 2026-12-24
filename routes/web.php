<?php

use App\Http\Controllers\FrontendController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\TrackClickController;
use App\Http\Middleware\TrackVisit;
use Illuminate\Support\Facades\Route;

Route::middleware(TrackVisit::class)->group(function (): void {
    Route::get('/', [FrontendController::class, 'index'])->name('home');

    Route::get('/home', [FrontendController::class, 'index'])->name('frontend.index');
    Route::view('/about-us', 'frontend.about-us')->name('frontend.about');
    Route::get('/contact', [FrontendController::class, 'contact'])->name('frontend.contact');
    Route::post('/contact', [FrontendController::class, 'storeContact'])->name('frontend.contact.store');
    Route::get('/blogs', [FrontendController::class, 'blogs'])->name('frontend.blogs');
    Route::get('/blogs/details', [FrontendController::class, 'blogDetails'])->name('frontend.blog-details');
    Route::get('/blogs/{blog}', [FrontendController::class, 'blogPost'])
        ->whereNumber('blog')
        ->name('frontend.blogs.show');
    Route::get('/courses', [FrontendController::class, 'courses'])->name('frontend.courses');
    Route::get('/courses/{course}', [FrontendController::class, 'courseDetails'])->name('frontend.course.show');
    Route::post('/courses/{course}/apply', [FrontendController::class, 'storeCourseApplication'])->name('frontend.course.apply');
    Route::get('/programs/{program}', [FrontendController::class, 'programDetails'])->whereNumber('program')->name('frontend.program.show');
    Route::get('/programs/{program}/courses', [FrontendController::class, 'programCourses'])->whereNumber('program')->name('frontend.program.courses');
    Route::redirect('/course-details', '/courses')->name('frontend.course-details');
    Route::get('/events', [FrontendController::class, 'events'])->name('frontend.events');
    Route::redirect('/event-details', '/events');
    Route::get('/instructors', [FrontendController::class, 'instructors'])->name('frontend.instructors');
    Route::redirect('/instructor-details', '/instructors')->name('frontend.instructor-details');

    Route::get('/event/events', [FrontendController::class, 'events']);
    Route::redirect('/event/event-details', '/events');
    Route::get('/event/{event:slug}', [FrontendController::class, 'eventDetails'])
        ->name('frontend.event-details');
    Route::post('/event/{event:slug}/register', [FrontendController::class, 'storeEventRegistration'])
        ->name('frontend.event.register');
    Route::get('/instructor/instructors', [FrontendController::class, 'instructors']);
    Route::redirect('/instructor/instructor-details', '/instructors');
    Route::get('/instructor/{instructor:slug}', [FrontendController::class, 'instructorDetails'])
        ->name('frontend.instructor.show');
    Route::redirect('/programs/on-site', '/#programs')->name('frontend.on-site');
    Route::redirect('/programs/online', '/#programs')->name('frontend.online');
    Route::redirect('/programs/teachers', '/#programs')->name('frontend.teachers');
});

Route::post('/visit-events/click', TrackClickController::class)
    ->middleware('throttle:120,1')
    ->name('frontend.track.click');

Route::prefix('edu')->group(function (): void {
    Route::redirect('/', '/edu/admin/login');

    Route::post('/locale', [LocaleController::class, 'update'])
        ->name('locale.update');

    require __DIR__.'/admin.php';
});
