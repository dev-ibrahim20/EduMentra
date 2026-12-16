<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLearningActionRequest;
use App\Http\Requests\UpdateLearningActionRequest;
use App\Models\LearningAction;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class LearningActionController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:150'],
        ]);
        $search = trim($filters['search'] ?? '');

        $learningActions = LearningAction::query()
            ->when($search !== '', function (Builder $query) use ($search): void {
                $term = '%'.$search.'%';
                $query->where(function (Builder $query) use ($term): void {
                    $query->where('title', 'like', $term)
                        ->orWhere('description', 'like', $term)
                        ->orWhere('topic', 'like', $term);
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.learning-actions.index', [
            'learningActions' => $learningActions,
            'search' => $search,
            'totalCount' => LearningAction::query()->count(),
        ]);
    }

    public function create(): View
    {
        return view('admin.learning-actions.form', [
            'learningAction' => new LearningAction,
        ]);
    }

    public function store(StoreLearningActionRequest $request): RedirectResponse
    {
        $attributes = $request->safe()->only(['title', 'description', 'topic']);
        $attributes['picture'] = $this->storePictures($request->file('picture'));
        LearningAction::create($attributes);

        return redirect()
            ->route('admin.learning-actions.index')
            ->with('status', 'تمت إضافة الإجراء التعليمي بنجاح.');
    }

    public function edit(LearningAction $learningAction): View
    {
        return view('admin.learning-actions.form', compact('learningAction'));
    }

    public function update(
        UpdateLearningActionRequest $request,
        LearningAction $learningAction,
    ): RedirectResponse {
        $attributes = $request->safe()->only(['title', 'description', 'topic']);
        $previousPictures = $learningAction->picture;
        $pictures = $request->file('picture');

        if (is_array($pictures)) {
            $attributes['picture'] = $this->storePictures($pictures);
        }

        $learningAction->update($attributes);

        if (isset($attributes['picture'])) {
            $this->deletePictures($previousPictures);
        }

        return redirect()
            ->route('admin.learning-actions.index')
            ->with('status', 'تم تحديث الإجراء التعليمي بنجاح.');
    }

    public function destroy(LearningAction $learningAction): RedirectResponse
    {
        $pictures = $learningAction->picture;
        $learningAction->delete();
        $this->deletePictures($pictures);

        return redirect()
            ->route('admin.learning-actions.index')
            ->with('status', 'تم حذف الإجراء التعليمي بنجاح.');
    }

    /**
     * @param  array<int, UploadedFile>  $pictures
     * @return array<int, string>
     */
    private function storePictures(array $pictures): array
    {
        $paths = [];

        foreach ($pictures as $picture) {
            $path = $picture->storePublicly('learning-actions', 'public');

            if ($path === false) {
                $this->deletePictures($paths);
                throw new RuntimeException('تعذر حفظ صور الإجراء التعليمي.');
            }

            $paths[] = $path;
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
                Log::warning('تعذر حذف صورة الإجراء التعليمي من التخزين.', ['path' => $path]);
            }
        }
    }
}
