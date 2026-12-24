<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\CourseApplication;
use App\Models\EventRegistration;
use App\Models\Visit;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class TrafficController extends Controller
{
    /**
     * @var array<int, int>
     */
    private const Periods = [7, 30, 90];

    private const DefaultPeriod = 30;

    public function __invoke(Request $request): View
    {
        $days = (int) $request->query('days', (string) self::DefaultPeriod);

        if (! in_array($days, self::Periods, true)) {
            $days = self::DefaultPeriod;
        }

        $now = now();
        $currentStart = $now->copy()->subDays($days);
        $previousStart = $now->copy()->subDays($days * 2);

        $visitors = $this->visitorsBetween($currentStart);
        $previousVisitors = $this->visitorsBetween($previousStart, $currentStart);
        $submissions = $this->submissionsBetween($currentStart);
        $previousSubmissions = $this->submissionsBetween($previousStart, $currentStart);

        return view('admin.tracking.index', [
            'days' => $days,
            'periods' => self::Periods,
            'visitors' => $visitors,
            'visitorsChange' => $this->percentageChange($previousVisitors, $visitors),
            'submissions' => $submissions,
            'submissionsChange' => $this->percentageChange($previousSubmissions, $submissions),
            'conversionRate' => $visitors > 0 ? round(($submissions / $visitors) * 100, 2) : 0.0,
            'sources' => $this->sourceBreakdown($currentStart, $visitors),
        ]);
    }

    private function visitorsBetween(Carbon $start, ?Carbon $end = null): int
    {
        return $this->withinPeriod(Visit::query(), $start, $end)->count();
    }

    private function submissionsBetween(Carbon $start, ?Carbon $end = null): int
    {
        return collect([Contact::class, CourseApplication::class, EventRegistration::class])
            ->sum(fn (string $model): int => $this->withinPeriod($model::query(), $start, $end)->count());
    }

    /**
     * Limit a query to records created from the start up to (but excluding) the end, or up to now when no end is given.
     *
     * @template TModel of Model
     *
     * @param  Builder<TModel>  $query
     * @return Builder<TModel>
     */
    private function withinPeriod(Builder $query, Carbon $start, ?Carbon $end): Builder
    {
        return $query->where('created_at', '>=', $start)
            ->when($end !== null, fn (Builder $query): Builder => $query->where('created_at', '<', $end));
    }

    /**
     * @return array<int, array{key: string, name: string, category: string, count: int, percentage: int}>
     */
    private function sourceBreakdown(Carbon $start, int $visitors): array
    {
        $counts = $this->withinPeriod(Visit::query(), $start, null)
            ->selectRaw('source, count(*) as aggregate')
            ->groupBy('source')
            ->pluck('aggregate', 'source');

        $sources = [
            ['key' => 'facebook', 'name' => 'Facebook', 'category' => 'وسائل التواصل الاجتماعي', 'count' => (int) $counts->get(Visit::SourceFacebook, 0)],
            ['key' => 'instagram', 'name' => 'Instagram', 'category' => 'وسائل التواصل الاجتماعي', 'count' => (int) $counts->get(Visit::SourceInstagram, 0)],
            ['key' => 'google', 'name' => 'Google', 'category' => 'محركات البحث', 'count' => (int) $counts->get(Visit::SourceGoogle, 0)],
            ['key' => 'direct', 'name' => 'مباشر / مصادر أخرى', 'category' => 'زيارات مباشرة', 'count' => (int) $counts->get(Visit::SourceDirect, 0) + (int) $counts->get(Visit::SourceOther, 0)],
        ];

        return array_map(fn (array $source): array => [
            ...$source,
            'percentage' => $visitors > 0 ? (int) round(($source['count'] / $visitors) * 100) : 0,
        ], $sources);
    }

    private function percentageChange(int $previous, int $current): float
    {
        if ($previous === 0) {
            return $current > 0 ? 100.0 : 0.0;
        }

        return round((($current - $previous) / $previous) * 100, 1);
    }
}
