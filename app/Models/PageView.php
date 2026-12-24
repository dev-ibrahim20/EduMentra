<?php

namespace App\Models;

use Database\Factories\PageViewFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

#[Fillable(['visit_id', 'type', 'path', 'route_name', 'label', 'target'])]
class PageView extends Model
{
    /** @use HasFactory<PageViewFactory> */
    use HasFactory;

    public const TypeView = 'view';

    public const TypeSubmission = 'submission';

    public const TypeClick = 'click';

    /**
     * Arabic labels for public routes, so admins see page names instead of raw URLs.
     *
     * @var array<string, string>
     */
    private const RouteLabels = [
        'home' => 'الصفحة الرئيسية',
        'frontend.index' => 'الصفحة الرئيسية',
        'frontend.about' => 'من نحن',
        'frontend.contact' => 'تواصل معنا',
        'frontend.contact.store' => 'أرسل رسالة تواصل',
        'frontend.blogs' => 'المدونة',
        'frontend.blog-details' => 'تفاصيل مقال',
        'frontend.blogs.show' => 'مقال',
        'frontend.courses' => 'الكورسات',
        'frontend.course.show' => 'تفاصيل كورس',
        'frontend.course.apply' => 'قدّم طلب كورس',
        'frontend.program.show' => 'تفاصيل برنامج',
        'frontend.program.courses' => 'كورسات برنامج',
        'frontend.events' => 'الفعاليات',
        'frontend.event-details' => 'تفاصيل فعالية',
        'frontend.event.register' => 'سجّل في فعالية',
        'frontend.instructors' => 'المدربون',
        'frontend.instructor.show' => 'صفحة مدرب',
    ];

    /**
     * Order steps by time; a click sent at the same second as the next page belongs before it.
     *
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function inJourneyOrder(Builder $query): void
    {
        $query->orderBy('created_at')
            ->orderByRaw("case when type = 'click' then 0 else 1 end")
            ->orderBy('id');
    }

    public function visit(): BelongsTo
    {
        return $this->belongsTo(Visit::class);
    }

    public function label(): string
    {
        return self::RouteLabels[$this->route_name] ?? $this->path;
    }

    public static function labelForRoute(?string $routeName, string $path): string
    {
        return self::RouteLabels[$routeName] ?? $path;
    }

    public function isSubmission(): bool
    {
        return $this->type === self::TypeSubmission;
    }

    public function isClick(): bool
    {
        return $this->type === self::TypeClick;
    }

    /**
     * What kind of element was clicked, judged from where it leads.
     */
    public function clickKind(): string
    {
        $target = (string) $this->target;

        return match (true) {
            str_contains($target, 'wa.me') || str_contains($target, 'whatsapp') => 'واتساب',
            str_starts_with($target, 'tel:') => 'اتصال',
            str_starts_with($target, 'mailto:') => 'إيميل',
            str_starts_with($target, 'http') => 'لينك خارجي',
            $target !== '' => 'لينك',
            default => 'زرار',
        };
    }

    /**
     * Most opened pages since the given time.
     *
     * @return array<int, array{label: string, path: string, count: int, percentage: int}>
     */
    public static function topPages(Carbon $start, int $limit = 6): array
    {
        $rows = self::query()
            ->where('type', self::TypeView)
            ->where('created_at', '>=', $start)
            ->selectRaw('path, route_name, count(*) as aggregate')
            ->groupBy('path', 'route_name')
            ->orderByDesc('aggregate')
            ->limit($limit)
            ->get();

        return self::pageRows($rows, (int) $rows->max('aggregate'));
    }

    /**
     * Pages where visitors ended their visit (their last opened page) since the given time.
     *
     * @return array<int, array{label: string, path: string, count: int, percentage: int}>
     */
    public static function exitPages(Carbon $start, int $limit = 6): array
    {
        $lastViewIds = self::query()
            ->selectRaw('max(id)')
            ->where('type', self::TypeView)
            ->where('created_at', '>=', $start)
            ->groupBy('visit_id');

        $rows = self::query()
            ->whereIn('id', $lastViewIds)
            ->selectRaw('path, route_name, count(*) as aggregate')
            ->groupBy('path', 'route_name')
            ->orderByDesc('aggregate')
            ->limit($limit)
            ->get();

        $journeys = (int) DB::query()->fromSub($lastViewIds, 'last_views')->count();

        return self::pageRows($rows, $journeys);
    }

    /**
     * How many visitors reached each step on the way to a course application.
     *
     * @return array<int, array{label: string, count: int, percentage: int}>
     */
    public static function applicationFunnel(Carbon $start): array
    {
        $visitorsReaching = fn (string $type, array $routes): int => self::query()
            ->where('created_at', '>=', $start)
            ->where('type', $type)
            ->when($routes !== [], fn ($query) => $query->whereIn('route_name', $routes))
            ->distinct()
            ->count('visit_id');

        $steps = [
            ['label' => 'دخل الموقع', 'count' => $visitorsReaching(self::TypeView, [])],
            ['label' => 'شاف الكورسات', 'count' => $visitorsReaching(self::TypeView, ['frontend.courses', 'frontend.program.show', 'frontend.program.courses', 'frontend.course.show'])],
            ['label' => 'فتح تفاصيل كورس', 'count' => $visitorsReaching(self::TypeView, ['frontend.course.show'])],
            ['label' => 'قدّم طلب كورس', 'count' => $visitorsReaching(self::TypeSubmission, ['frontend.course.apply'])],
        ];

        $entered = max(1, $steps[0]['count']);

        return array_map(fn (array $step): array => [
            ...$step,
            'percentage' => $steps[0]['count'] > 0 ? (int) round(($step['count'] / $entered) * 100) : 0,
        ], $steps);
    }

    /**
     * @param  Collection<int, self>  $rows
     * @return array<int, array{label: string, path: string, count: int, percentage: int}>
     */
    private static function pageRows($rows, int $total): array
    {
        return $rows->map(fn (self $row): array => [
            'label' => self::labelForRoute($row->route_name, $row->path),
            'path' => $row->path,
            'count' => (int) $row->aggregate,
            'percentage' => $total > 0 ? (int) round(((int) $row->aggregate / $total) * 100) : 0,
        ])->all();
    }
}
