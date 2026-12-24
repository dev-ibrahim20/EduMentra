<?php

namespace App\Models;

use Database\Factories\VisitFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

#[Fillable([
    'visitor_hash',
    'ip_hash',
    'visited_on',
    'path',
    'referrer',
    'referrer_host',
    'utm_source',
    'utm_medium',
    'utm_campaign',
    'source',
    'user_agent',
])]
class Visit extends Model
{
    /** @use HasFactory<VisitFactory> */
    use HasFactory;

    public const SourceFacebook = 'facebook';

    public const SourceInstagram = 'instagram';

    public const SourceGoogle = 'google';

    public const SourceDirect = 'direct';

    public const SourceOther = 'other';

    public function pageViews(): HasMany
    {
        return $this->hasMany(PageView::class);
    }

    public function sourceLabel(): string
    {
        return match ($this->source) {
            self::SourceFacebook => 'Facebook',
            self::SourceInstagram => 'Instagram',
            self::SourceGoogle => 'Google',
            self::SourceDirect => 'مباشر',
            default => $this->referrer_host ?? $this->utm_source ?? 'مصدر آخر',
        };
    }

    public function deviceLabel(): string
    {
        return preg_match('/Mobile|Android|iPhone|iPad/i', (string) $this->user_agent) === 1 ? 'موبايل' : 'كمبيوتر';
    }

    /**
     * Seconds between the first and last recorded step, using the loaded page views.
     */
    public function journeyDurationSeconds(): int
    {
        $first = $this->pageViews->first()?->created_at;
        $last = $this->pageViews->last()?->created_at;

        return $first !== null && $last !== null ? (int) $first->diffInSeconds($last, true) : 0;
    }

    public static function formatDuration(int $seconds): string
    {
        if ($seconds < 60) {
            return $seconds.' ث';
        }

        $minutes = intdiv($seconds, 60);

        return $minutes < 60
            ? $minutes.' د '.($seconds % 60).' ث'
            : intdiv($minutes, 60).' س '.($minutes % 60).' د';
    }

    /**
     * Website performance for the last given days, compared with the same-length period before it.
     *
     * @return array{visitors: int, visitorsChange: float, submissions: int, submissionsChange: float, conversionRate: float, sources: array<int, array{key: string, name: string, category: string, count: int, percentage: int}>}
     */
    public static function performanceSummary(int $days): array
    {
        $now = now();
        $currentStart = $now->copy()->subDays($days);
        $previousStart = $now->copy()->subDays($days * 2);

        $visitors = self::query()->withinPeriod($currentStart)->count();
        $previousVisitors = self::query()->withinPeriod($previousStart, $currentStart)->count();
        $submissions = self::submissionsWithinPeriod($currentStart);
        $previousSubmissions = self::submissionsWithinPeriod($previousStart, $currentStart);

        return [
            'visitors' => $visitors,
            'visitorsChange' => self::percentageChange($previousVisitors, $visitors),
            'submissions' => $submissions,
            'submissionsChange' => self::percentageChange($previousSubmissions, $submissions),
            'conversionRate' => $visitors > 0 ? round(($submissions / $visitors) * 100, 2) : 0.0,
            'sources' => self::sourceBreakdown($currentStart, $visitors),
        ];
    }

    /**
     * Limit to records created from the start up to (but excluding) the end, or up to now when no end is given.
     *
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function withinPeriod(Builder $query, Carbon $start, ?Carbon $end = null): void
    {
        $query->where('created_at', '>=', $start)
            ->when($end !== null, fn (Builder $query): Builder => $query->where('created_at', '<', $end));
    }

    private static function submissionsWithinPeriod(Carbon $start, ?Carbon $end = null): int
    {
        return collect([Contact::class, CourseApplication::class, EventRegistration::class])
            ->sum(fn (string $model): int => $model::query()
                ->where('created_at', '>=', $start)
                ->when($end !== null, fn (Builder $query): Builder => $query->where('created_at', '<', $end))
                ->count());
    }

    /**
     * @return array<int, array{key: string, name: string, category: string, count: int, percentage: int}>
     */
    private static function sourceBreakdown(Carbon $start, int $visitors): array
    {
        $counts = self::query()
            ->withinPeriod($start)
            ->selectRaw('source, count(*) as aggregate')
            ->groupBy('source')
            ->pluck('aggregate', 'source');

        $sources = [
            ['key' => 'facebook', 'name' => 'Facebook', 'category' => 'وسائل التواصل الاجتماعي', 'count' => (int) $counts->get(self::SourceFacebook, 0)],
            ['key' => 'instagram', 'name' => 'Instagram', 'category' => 'وسائل التواصل الاجتماعي', 'count' => (int) $counts->get(self::SourceInstagram, 0)],
            ['key' => 'google', 'name' => 'Google', 'category' => 'محركات البحث', 'count' => (int) $counts->get(self::SourceGoogle, 0)],
            ['key' => 'direct', 'name' => 'مباشر / مصادر أخرى', 'category' => 'زيارات مباشرة', 'count' => (int) $counts->get(self::SourceDirect, 0) + (int) $counts->get(self::SourceOther, 0)],
        ];

        return array_map(fn (array $source): array => [
            ...$source,
            'percentage' => $visitors > 0 ? (int) round(($source['count'] / $visitors) * 100) : 0,
        ], $sources);
    }

    private static function percentageChange(int $previous, int $current): float
    {
        if ($previous === 0) {
            return $current > 0 ? 100.0 : 0.0;
        }

        return round((($current - $previous) / $previous) * 100, 1);
    }
}
