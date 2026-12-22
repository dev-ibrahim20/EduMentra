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
        $attributes['picture'] = $this->storePictures($request->file('picture'));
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
        $previousPictures = $program->picture;
        $newPictures = $this->storePictures($request->file('picture') ?? []);

        if ($newPictures !== []) {
            $attributes['picture'] = array_replace($previousPictures, $newPictures);
        }

        $program->update($attributes);

        $this->deletePictures(array_intersect_key($previousPictures, $newPictures));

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

        if ($program->programDetails()->whereHas('offers')->exists()) {
            return redirect()
                ->route('admin.programs.index')
                ->with('error', 'لا يمكن حذف البرنامج لوجود عروض مرتبطة بأحد كورساته. أزل الكورسات من العروض أولًا.');
        }

        $pictures = [...$program->picture, ...$program->features()->pluck('picture')];
        $program->delete();
        $this->deletePictures($pictures);

        return redirect()
            ->route('admin.programs.index')
            ->with('status', 'تم حذف البرنامج وجميع كورساته بنجاح.');
    }

    /**
     * @param  array<int, UploadedFile>  $pictures  Keyed by position: 0 for the main picture, 1 for the second.
     * @return array<int, string>
     */
    private function storePictures(array $pictures): array
    {
        $paths = [];
        ksort($pictures);

        foreach ($pictures as $index => $picture) {
            $path = $picture->storePublicly('programs', 'public');

            if ($path === false) {
                $this->deletePictures($paths);
                throw new RuntimeException('تعذر حفظ صور البرنامج.');
            }

            $paths[$index] = $path;
        }

        return $paths;
    }

    /**
     * @param  array<int, string>  $paths
     */
    private function deletePictures(array $paths): void
    {
        $disk = Storage::disk('public');

        foreach ($paths as $path) {
            if ($disk->exists($path) && ! $disk->delete($path)) {
                Log::warning('تعذر حذف صورة البرنامج من التخزين.', ['path' => $path]);
            }
        }
    }
}
