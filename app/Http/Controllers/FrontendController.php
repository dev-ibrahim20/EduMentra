<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFrontendContactRequest;
use App\Http\Requests\StoreFrontendEventRegistrationRequest;
use App\Models\Contact;
use App\Models\CustomerReview;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\Instructor;
use App\Models\Program;
use App\Models\ProgramDetail;
use App\Models\SiteSetting;
use App\Models\CourseApplication;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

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

    public function contact(): View
    {
        return view('frontend.contact', [
            'courses' => ProgramDetail::query()->with('program')->latest()->get(),
        ]);
    }

    public function storeContact(StoreFrontendContactRequest $request): JsonResponse|RedirectResponse
    {
        Contact::create($request->validated());

        if ($request->expectsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('status', 'تم إرسال رسالتك بنجاح.');
    }

    public function events(): View
    {
        return view('frontend.event.events', [
            'events' => Event::query()->orderBy('date')->get(),
        ]);
    }

    public function eventDetails(Event $event): View
    {
        $siteSetting = SiteSetting::query()->where('setting_key', 'general')->first();

        return view('frontend.event.event-details', compact('event', 'siteSetting'));
    }

    public function programDetails(Program $program): View
    {
        $program->load('programDetails');

        return view('frontend.programs.program-details', compact('program'));
    }

    public function courseDetails(ProgramDetail $course): View
    {
        $course->load('program');

        return view('frontend.courses.course-details', compact('course'));
    }

    public function storeEventRegistration(StoreFrontendEventRegistrationRequest $request, Event $event): JsonResponse|RedirectResponse
    {
        $attributes = $request->safe()->only([
            'fullName',
            'phone',
            'participants',
            'nationality',
            'notes',
        ]);

        DB::transaction(function () use ($attributes, $event): void {
            $event->lockForUpdate();
            $unitPrice = (string) $event->event_price;

            EventRegistration::create([
                'event_id' => $event->id,
                'name' => $attributes['fullName'],
                'whatsapp_number' => $attributes['phone'],
                'count' => (int) $attributes['participants'],
                'nationality' => $attributes['nationality'] ?? null,
                'notes' => $attributes['notes'] ?? null,
                'event_price_snapshot' => $unitPrice,
                'cost' => EventRegistration::calculateCost($unitPrice, (int) $attributes['participants']),
            ]);
        });

        if ($request->expectsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('status', 'تم تسجيل طلبك بنجاح. سيتواصل معك فريقنا قريبًا.');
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
