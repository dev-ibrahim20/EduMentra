<?php

namespace App\Http\Controllers;

use App\Models\CustomerReview;
use App\Models\Event;
use App\Models\Instructor;
use App\Models\Program;
use App\Models\ProgramDetail;
use App\Models\SiteSetting;
use Illuminate\Contracts\View\View;

class FrontendController extends Controller
{
    public function index(): View
    {
        return view('frontend.index', [
            'programs' => Program::query()->latest()->limit(3)->get(),
            'courses' => ProgramDetail::query()->with('program')->latest()->get(),
            'customerReviews' => CustomerReview::query()->latest()->limit(6)->get(),
            'siteSetting' => SiteSetting::query()->where('setting_key', 'general')->first(),
        ]);
    }

    public function courses(): View
    {
        return view('frontend.courses.courses', [
            'courses' => ProgramDetail::query()->with('program')->latest()->get(),
        ]);
    }

    public function events(): View
    {
        return view('frontend.event.events', [
            'events' => Event::query()->orderBy('date')->get(),
        ]);
    }

    public function eventDetails(Event $event): View
    {
        return view('frontend.event.event-details', compact('event'));
    }

    public function instructors(): View
    {
        return view('frontend.instructor.instructors', [
            'instructors' => Instructor::query()->latest()->get(),
        ]);
    }

    public function instructorDetails(Instructor $instructor): View
    {
        return view('frontend.instructor.instructor-details', [
            'instructor' => $instructor->load('certificates'),
        ]);
    }
}
