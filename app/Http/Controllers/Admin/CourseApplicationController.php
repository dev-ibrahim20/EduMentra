<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCourseApplicationRequest;
use App\Http\Requests\UpdateCourseApplicationRequest;
use App\Models\CourseApplication;
use App\Models\ProgramDetail;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CourseApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:150'],
            'required_course_id' => ['nullable', 'integer', 'exists:programs_details,id'],
        ]);
        $search = trim($filters['search'] ?? '');
        $requiredCourseId = $filters['required_course_id'] ?? null;

        $applications = CourseApplication::query()
            ->with('requiredCourse:id,program_id,course_name,course_instructor', 'requiredCourse.program:id,name')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $term = '%'.$search.'%';
                $query->where(function (Builder $query) use ($term): void {
                    $query->where('name', 'like', $term)
                        ->orWhere('whatsapp_number', 'like', $term)
                        ->orWhere('nationality', 'like', $term)
                        ->orWhere('city', 'like', $term)
                        ->orWhere('message_note', 'like', $term)
                        ->orWhereHas('requiredCourse', function (Builder $query) use ($term): void {
                            $query->where('course_instructor', 'like', $term)
                                ->orWhere('second_description', 'like', $term)
                                ->orWhereHas('program', fn (Builder $query) => $query->where('name', 'like', $term));
                        });
                });
            })
            ->when(
                $requiredCourseId !== null,
                fn (Builder $query) => $query->where('required_course_id', $requiredCourseId),
            )
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.course-applications.index', [
            'applications' => $applications,
            'courses' => $this->availableCourses(),
            'search' => $search,
            'requiredCourseId' => $requiredCourseId,
            'totalCount' => CourseApplication::query()->count(),
        ]);
    }

    public function show(CourseApplication $courseApplication): View
    {
        return view('admin.course-applications.show', [
            'courseApplication' => $courseApplication->load('requiredCourse.program'),
        ]);
    }

    public function create(): View
    {
        return view('admin.course-applications.form', [
            'courses' => $this->availableCourses(),
            'courseApplication' => new CourseApplication,
        ]);
    }

    public function store(StoreCourseApplicationRequest $request): RedirectResponse
    {
        CourseApplication::create($request->safe()->only([
            'required_course_id',
            'name',
            'gender',
            'whatsapp_number',
            'nationality',
            'city',
            'age',
            'learning_mode',
            'message_note',
            'current_level',
            'language_communication',
        ]));

        return redirect()
            ->route('admin.course-applications.index')
            ->with('status', 'تمت إضافة طلب التقديم بنجاح.');
    }

    public function edit(CourseApplication $courseApplication): View
    {
        return view('admin.course-applications.form', [
            'courses' => $this->availableCourses(),
            'courseApplication' => $courseApplication->load('requiredCourse.program'),
        ]);
    }

    public function update(
        UpdateCourseApplicationRequest $request,
        CourseApplication $courseApplication,
    ): RedirectResponse {
        $courseApplication->update($request->safe()->only([
            'required_course_id',
            'name',
            'gender',
            'whatsapp_number',
            'nationality',
            'city',
            'age',
            'learning_mode',
            'message_note',
            'current_level',
            'language_communication',
        ]));

        return redirect()
            ->route('admin.course-applications.index')
            ->with('status', 'تم تحديث بيانات طلب التقديم بنجاح.');
    }

    public function destroy(CourseApplication $courseApplication): RedirectResponse
    {
        $courseApplication->delete();

        return redirect()
            ->route('admin.course-applications.index')
            ->with('status', 'تم حذف طلب التقديم بنجاح.');
    }

    /**
     * @return Collection<int, ProgramDetail>
     */
    private function availableCourses(): Collection
    {
        return ProgramDetail::query()
            ->with('program:id,name')
            ->orderBy('id')
            ->get(['id', 'program_id', 'course_name', 'course_instructor']);
    }
}
