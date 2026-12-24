<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFrontendContactRequest;
use App\Http\Requests\StoreFrontendCourseApplicationRequest;
use App\Http\Requests\StoreFrontendEventRegistrationRequest;
use App\Models\Blog;
use App\Models\Contact;
use App\Models\CourseApplication;
use App\Models\CustomerReview;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\Instructor;
use App\Models\Program;
use App\Models\ProgramDetail;
use App\Models\SiteSetting;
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
            'program' => null,
        ]);
    }

    public function blogs(): View
    {
        return view('frontend.blogs.blogs', [
            'blogs' => Blog::query()->latest()->get(),
            'programs' => Program::query()->latest()->limit(3)->get(),
        ]);
    }

    public function blogDetails(): View
    {
        return view('frontend.blogs.blog-details', [
            'programs' => Program::query()->latest()->limit(3)->get(),
        ]);
    }

    public function blogPost(Blog $blog): View
    {
        return view('frontend.blogs.blog-details', [
            'blog' => $blog,
            'programs' => Program::query()->latest()->limit(3)->get(),
        ]);
    }

    public function programCourses(Program $program): View
    {
        return view('frontend.courses.courses', [
            'courses' => $program->programDetails()->with('program')->latest()->get(),
            'program' => $program,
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
        $program->load(['programDetails', 'features', 'learningActions']);

        return view('frontend.programs.program-details', compact('program'));
    }

    public function courseDetails(ProgramDetail $course): View
    {
        $course->load(['program', 'offers']);

        return view('frontend.courses.course-details', [
            'course' => $course,
            'siteSetting' => SiteSetting::query()->where('setting_key', 'general')->first(),
        ]);
    }

    public function storeCourseApplication(StoreFrontendCourseApplicationRequest $request, ProgramDetail $course): JsonResponse|RedirectResponse
    {
        $attributes = $request->validated();
        $offerSnapshot = null;

        if (isset($attributes['offer_id'])) {
            $offer = $course->offers()->findOrFail($attributes['offer_id']);
            $hourlyPrice = $offer->hourlyPriceFor($course);

            $offerSnapshot = [
                'offer_id' => $offer->id,
                'name' => $offer->name,
                'count_student' => $offer->count_student,
                'price' => (string) $offer->price,
                'price_after_discount' => (string) $offer->price_after_discount,
                'discount_percentage' => number_format($offer->discountPercentage(), 2, '.', ''),
                'savings' => number_format((float) $offer->price - (float) $offer->price_after_discount, 2, '.', ''),
                'course_hours' => (string) $course->programming_duration,
                'duration_unit' => $course->duration_unit,
                'hourly_price' => $hourlyPrice === null
                    ? null
                    : number_format($hourlyPrice, 2, '.', ''),
            ];
        }

        CourseApplication::create([
            'required_course_id' => $course->id,
            'offer_snapshot' => $offerSnapshot,
            'name' => $attributes['fullName'],
            'gender' => $attributes['gender'],
            'whatsapp_number' => $attributes['phone'],
            'nationality' => $attributes['nationality'],
            'city' => $attributes['city'],
            'age' => $attributes['age'],
            'learning_mode' => $attributes['learning_mode'],
            'message_note' => $attributes['message_note'] ?? null,
            'current_level' => $attributes['current_level'],
            'language_communication' => $attributes['language_communication'],
        ]);

        if ($request->expectsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('status', 'تم إرسال طلب التسجيل بنجاح. سيتواصل معك فريقنا قريبًا.');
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
