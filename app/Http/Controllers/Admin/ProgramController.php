<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProgramRequest;
use App\Http\Requests\UpdateProgramRequest;
use App\Models\Program;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class ProgramController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();

        $programs = Program::query()
            ->withCount('programDetails')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $term = '%'.$search.'%';
                $query->where(function (Builder $query) use ($term): void {
                    $query->where('name', 'like', $term)
                        ->orWhere('description', 'like', $term)
                        ->orWhere('tag', 'like', $term);
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.programs.index', [
            'programs' => $programs,
            'search' => $search,
            'totalCount' => Program::query()->count(),
        ]);
    }

    public function create(): View
    {
        return view('admin.programs.form', ['program' => new Program]);
    }

    public function store(StoreProgramRequest $request): RedirectResponse
    {
        $attributes = $request->safe()->only([...Program::translationColumns(), 'name', 'description', 'tag']);
        $picture = $request->file('picture');
        $picturePath = $picture instanceof UploadedFile
            ? $picture->storePublicly('programs', 'public')
            : false;

        if ($picturePath === false) {
            throw new RuntimeException('تعذر حفظ صورة البرنامج.');
        }

        $attributes['picture'] = $picturePath;
        Program::create($attributes);

        return redirect()
            ->route('admin.programs.index')
            ->with('status', 'تمت إضافة البرنامج بنجاح.');
    }

    public function edit(Program $program): View
    {
        return view('admin.programs.form', compact('program'));
    }

    public function update(UpdateProgramRequest $request, Program $program): RedirectResponse
    {
        $attributes = $request->safe()->only([...Program::translationColumns(), 'name', 'description', 'tag']);
        $previousPicturePath = $program->picture;
        $picture = $request->file('picture');

        if ($picture instanceof UploadedFile) {
            $picturePath = $picture->storePublicly('programs', 'public');

            if ($picturePath === false) {
                throw new RuntimeException('تعذر حفظ صورة البرنامج.');
            }

            $attributes['picture'] = $picturePath;
        }

        $program->update($attributes);

        if (isset($attributes['picture'])) {
            $this->deletePicture($previousPicturePath);
        }

        return redirect()
            ->route('admin.programs.index')
            ->with('status', 'تم تحديث البرنامج بنجاح.');
    }

    public function destroy(Program $program): RedirectResponse
    {
        if ($program->programDetails()->whereHas('courseApplications')->exists()) {
            return redirect()
                ->route('admin.programs.index')
                ->with('error', 'لا يمكن حذف البرنامج لوجود طلبات تقديم مرتبطة بأحد كورساته.');
        }

        $picturePath = $program->picture;
        $program->delete();
        $this->deletePicture($picturePath);

        return redirect()
            ->route('admin.programs.index')
            ->with('status', 'تم حذف البرنامج وجميع كورساته بنجاح.');
    }

    private function deletePicture(string $path): void
    {
        $disk = Storage::disk('public');

        if ($disk->exists($path) && ! $disk->delete($path)) {
            Log::warning('تعذر حذف صورة البرنامج من التخزين.', ['path' => $path]);
        }
    }
}
