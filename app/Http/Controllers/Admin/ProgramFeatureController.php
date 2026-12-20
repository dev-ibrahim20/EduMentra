<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProgramFeatureRequest;
use App\Http\Requests\UpdateProgramFeatureRequest;
use App\Models\Program;
use App\Models\ProgramFeature;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class ProgramFeatureController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:150'],
            'program_id' => ['nullable', 'integer', 'exists:programs,id'],
        ]);
        $search = trim($filters['search'] ?? '');
        $programId = $filters['program_id'] ?? null;

        $features = ProgramFeature::query()
            ->with('program')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $term = '%'.$search.'%';
                $query->where(function (Builder $query) use ($term): void {
                    $query->where('name', 'like', $term)
                        ->orWhere('name_ar', 'like', $term)
                        ->orWhere('description', 'like', $term);
                });
            })
            ->when($programId !== null, fn (Builder $query) => $query->where('program_id', $programId))
            ->orderByDesc('program_id')
            ->orderBy('number')
            ->paginate(10)
            ->withQueryString();

        return view('admin.program-features.index', [
            'features' => $features,
            'programs' => Program::query()->orderBy('name')->get(['id', 'name']),
            'search' => $search,
            'programId' => $programId,
            'totalCount' => ProgramFeature::query()->count(),
        ]);
    }

    public function create(Request $request): View
    {
        $filters = $request->validate([
            'program_id' => ['nullable', 'integer', 'exists:programs,id'],
        ]);

        return view('admin.program-features.form', [
            'programs' => $this->programOptions(),
            'programFeature' => new ProgramFeature,
            'selectedProgramId' => $filters['program_id'] ?? null,
        ]);
    }

    public function store(StoreProgramFeatureRequest $request): RedirectResponse
    {
        $attributes = $request->safe()->only([...ProgramFeature::translationColumns(), 'program_id', 'number', 'name', 'description']);
        $attributes['picture'] = $this->storePicture($request->file('picture'));
        $programFeature = ProgramFeature::create($attributes);

        return redirect()
            ->route('admin.program-features.index', ['program_id' => $programFeature->program_id])
            ->with('status', 'تمت إضافة الميزة بنجاح.');
    }

    public function edit(ProgramFeature $programFeature): View
    {
        return view('admin.program-features.form', [
            'programs' => $this->programOptions(),
            'programFeature' => $programFeature,
            'selectedProgramId' => $programFeature->program_id,
        ]);
    }

    public function update(UpdateProgramFeatureRequest $request, ProgramFeature $programFeature): RedirectResponse
    {
        $attributes = $request->safe()->only([...ProgramFeature::translationColumns(), 'program_id', 'number', 'name', 'description']);
        $previousPicture = $programFeature->picture;
        $picture = $request->file('picture');

        if ($picture instanceof UploadedFile) {
            $attributes['picture'] = $this->storePicture($picture);
        }

        $programFeature->update($attributes);

        if (isset($attributes['picture'])) {
            $this->deletePicture($previousPicture);
        }

        return redirect()
            ->route('admin.program-features.index', ['program_id' => $programFeature->program_id])
            ->with('status', 'تم تحديث الميزة بنجاح.');
    }

    public function destroy(ProgramFeature $programFeature): RedirectResponse
    {
        $programFeature->delete();
        $this->deletePicture($programFeature->picture);

        return redirect()
            ->route('admin.program-features.index', ['program_id' => $programFeature->program_id])
            ->with('status', 'تم حذف الميزة بنجاح.');
    }

    /**
     * Programs for the form, each with the highest feature number it already uses.
     *
     * @return Collection<int, Program>
     */
    private function programOptions(): Collection
    {
        return Program::query()
            ->select(['id', 'name', 'tag'])
            ->withMax('features', 'number')
            ->orderBy('name')
            ->get();
    }

    private function storePicture(UploadedFile $picture): string
    {
        $path = $picture->storePublicly('program-features', 'public');

        if ($path === false) {
            throw new RuntimeException('تعذر حفظ صورة الميزة.');
        }

        return $path;
    }

    private function deletePicture(string $path): void
    {
        $disk = Storage::disk('public');

        if ($disk->exists($path) && ! $disk->delete($path)) {
            Log::warning('تعذر حذف صورة الميزة من التخزين.', ['path' => $path]);
        }
    }
}
