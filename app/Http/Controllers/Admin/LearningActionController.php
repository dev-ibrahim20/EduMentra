<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLearningActionRequest;
use App\Http\Requests\UpdateLearningActionRequest;
use App\Models\LearningAction;
use App\Models\Program;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LearningActionController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:150'],
        ]);
        $search = trim($filters['search'] ?? '');

        $learningActions = LearningAction::query()
            ->with('program:id,name')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $term = '%'.$search.'%';
                $query->where(function (Builder $query) use ($term): void {
                    $query->where('items', 'like', $term)
                        ->orWhereHas('program', function (Builder $query) use ($term): void {
                            $query->where('name', 'like', $term)
                                ->orWhere('name_ar', 'like', $term)
                                ->orWhere('name_zh', 'like', $term);
                        });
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
            'programs' => $this->programOptions(),
        ]);
    }

    public function store(StoreLearningActionRequest $request): RedirectResponse
    {
        LearningAction::create($this->learningActionAttributes($request));

        return redirect()
            ->route('admin.learning-actions.index')
            ->with('status', 'تمت إضافة الإجراء التعليمي بنجاح.');
    }

    public function edit(LearningAction $learningAction): View
    {
        return view('admin.learning-actions.form', [
            'learningAction' => $learningAction,
            'programs' => $this->programOptions(),
        ]);
    }

    public function update(
        UpdateLearningActionRequest $request,
        LearningAction $learningAction,
    ): RedirectResponse {
        $learningAction->update($this->learningActionAttributes($request));

        return redirect()
            ->route('admin.learning-actions.index')
            ->with('status', 'تم تحديث الإجراء التعليمي بنجاح.');
    }

    public function destroy(LearningAction $learningAction): RedirectResponse
    {
        $learningAction->delete();

        return redirect()
            ->route('admin.learning-actions.index')
            ->with('status', 'تم حذف الإجراء التعليمي بنجاح.');
    }

    /**
     * The validated attributes, with the items renumbered after rows were removed in the form.
     *
     * @return array{items: list<array<string, string|null>>, program_id: int}
     */
    private function learningActionAttributes(StoreLearningActionRequest $request): array
    {
        $validated = $request->validated();

        return [
            'items' => array_values(array_map(
                fn (array $item): array => collect(LearningAction::ITEM_FIELDS)
                    ->mapWithKeys(fn (string $field): array => [$field => filled($item[$field] ?? null) ? $item[$field] : null])
                    ->all(),
                $validated['items'],
            )),
            'program_id' => (int) $validated['program_id'],
        ];
    }

    /**
     * @return Collection<int, Program>
     */
    private function programOptions(): Collection
    {
        return Program::query()->orderBy('name')->get(['id', 'name', 'tag']);
    }
}
