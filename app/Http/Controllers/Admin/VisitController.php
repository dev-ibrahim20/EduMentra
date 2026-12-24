<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageView;
use App\Models\Visit;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class VisitController extends Controller
{
    /**
     * @var array<string, string>
     */
    private const SourceFilters = [
        Visit::SourceFacebook => 'Facebook',
        Visit::SourceInstagram => 'Instagram',
        Visit::SourceGoogle => 'Google',
        Visit::SourceDirect => 'مباشر',
        Visit::SourceOther => 'مصادر أخرى',
    ];

    public function index(Request $request): View
    {
        $source = (string) $request->query('source', '');
        $source = array_key_exists($source, self::SourceFilters) ? $source : '';
        $submittedOnly = $request->boolean('submitted');

        $visits = Visit::query()
            ->whereHas('pageViews')
            ->when($source !== '', fn (Builder $query) => $query->where('source', $source))
            ->when($submittedOnly, fn (Builder $query) => $query->whereHas(
                'pageViews',
                fn (Builder $pageViews) => $pageViews->where('type', PageView::TypeSubmission),
            ))
            ->with(['pageViews' => fn ($query) => $query->inJourneyOrder()])
            ->latest()
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.visits.index', [
            'visits' => $visits,
            'source' => $source,
            'submittedOnly' => $submittedOnly,
            'sourceFilters' => self::SourceFilters,
        ]);
    }

    public function show(Visit $visit): View
    {
        $visit->load(['pageViews' => fn ($query) => $query->inJourneyOrder()]);

        $pageViews = $visit->pageViews->values();
        $steps = $pageViews->map(function (PageView $pageView, int $index) use ($pageViews): array {
            $nextPage = $pageViews->slice($index + 1)->first(fn (PageView $step): bool => ! $step->isClick());

            return [
                'pageView' => $pageView,
                'secondsOnPage' => $nextPage !== null && $pageView->type === PageView::TypeView
                    ? (int) $pageView->created_at->diffInSeconds($nextPage->created_at, true)
                    : null,
            ];
        });

        return view('admin.visits.show', [
            'visit' => $visit,
            'steps' => $steps,
        ]);
    }
}
