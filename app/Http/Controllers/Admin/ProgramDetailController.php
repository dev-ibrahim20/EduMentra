<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProgramDetailRequest;
use App\Http\Requests\UpdateProgramDetailRequest;
use App\Models\Program;
use App\Models\ProgramDetail;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProgramDetailController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:150'],
            'program_id' => ['nullable', 'integer', 'exists:programs,id'],
        ]);
        $search = trim($filters['search'] ?? '');
        $programId = $filters['program_id'] ?? null;

        $courses = ProgramDetail::query()
            ->with('program')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $term = '%'.$search.'%';
                $query->where(function (Builder $query) use ($term): void {
                    $query->where('course_name', 'like', $term)
                        ->orWhere('course_instructor', 'like', $term)
                        ->orWhere('second_description', 'like', $term)
                        ->orWhereHas('program', function (Builder $query) use ($term): void {
                            $query->where('name', 'like', $term)
                                ->orWhere('tag', 'like', $term);
                        });
                });
            })
            ->when($programId !== null, fn (Builder $query) => $query->where('program_id', $programId))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.courses.index', [
            'courses' => $courses,
            'programs' => Program::query()->orderBy('name')->get(['id', 'name']),
            'search' => $search,
            'programId' => $programId,
            'totalCount' => ProgramDetail::query()->count(),
        ]);
    }

    public function create(Request $request): View
    {
        $filters = $request->validate([
            'program_id' => ['nullable', 'integer', 'exists:programs,id'],
        ]);

        return view('admin.courses.form', [
            'programs' => Program::query()->orderBy('name')->get(['id', 'name', 'tag', 'description', 'picture']),
            'programDetail' => new ProgramDetail,
            'selectedProgramId' => $filters['program_id'] ?? null,
        ]);
    }

    public function store(StoreProgramDetailRequest $request): RedirectResponse
    {
        $attributes = $request->safe()->only([...ProgramDetail::translationColumns(),
            'program_id',
            'course_name',
            'programming_duration',
            'duration_unit',
            'number_of_levels',
            'course_instructor',
            'course_price',
            'second_description',
            'features',
        ]);

        if ($request->hasFile('picture')) {
            $attributes['picture'] = $request->file('picture')->store('courses', 'public');
        }

        $course = ProgramDetail::create($attributes);

        return redirect()
            ->route('admin.courses.index', ['program_id' => $course->program_id])
            ->with('status', 'تمت إضافة الكورس بنجاح.');
    }

    public function edit(ProgramDetail $programDetail): View
    {
        return view('admin.courses.form', [
            'programs' => Program::query()->orderBy('name')->get(['id', 'name', 'tag', 'description', 'picture']),
            'programDetail' => $programDetail->load('program'),
            'selectedProgramId' => $programDetail->program_id,
        ]);
    }

    public function update(UpdateProgramDetailRequest $request, ProgramDetail $programDetail): RedirectResponse
    {
        $attributes = $request->safe()->only([...ProgramDetail::translationColumns(),
            'program_id',
            'course_name',
            'programming_duration',
            'duration_unit',
            'number_of_levels',
            'course_instructor',
            'course_price',
            'second_description',
            'features',
        ]);

        if ($attributes['duration_unit'] !== 'hours' && $programDetail->offers()->exists()) {
            return back()
                ->withErrors(['duration_unit' => 'لا يمكن تغيير وحدة المدة إلى أيام أو شهور ما دام الكورس مرتبطًا بعرض.'])
                ->withInput();
        }

        $previousPicture = $programDetail->picture;

        if ($request->hasFile('picture')) {
            $attributes['picture'] = $request->file('picture')->store('courses', 'public');
        }

        $programDetail->update($attributes);

        if ($previousPicture !== null && $programDetail->picture !== $previousPicture) {
            Storage::disk('public')->delete($previousPicture);
        }

        return redirect()
            ->route('admin.courses.index', ['program_id' => $programDetail->program_id])
            ->with('status', 'تم تحديث بيانات الكورس بنجاح.');
    }

    public function destroy(ProgramDetail $programDetail): RedirectResponse
    {
        $programId = $programDetail->program_id;

        if ($programDetail->courseApplications()->exists()) {
            return redirect()
                ->route('admin.courses.index', ['program_id' => $programId])
                ->with('error', 'لا يمكن حذف الكورس لوجود طلبات تقديم مرتبطة به.');
        }

        if ($programDetail->offers()->exists()) {
            return redirect()
                ->route('admin.courses.index', ['program_id' => $programId])
                ->with('error', 'لا يمكن حذف الكورس لوجود عروض مرتبطة به. أزله من العروض أولًا.');
        }

        $programDetail->delete();

        if ($programDetail->picture !== null) {
            Storage::disk('public')->delete($programDetail->picture);
        }

        return redirect()
            ->route('admin.courses.index', ['program_id' => $programId])
            ->with('status', 'تم حذف الكورس بنجاح.');
    }
}
