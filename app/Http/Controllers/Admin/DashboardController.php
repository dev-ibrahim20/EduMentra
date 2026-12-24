<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CourseApplication;
use App\Models\EventRegistration;
use App\Models\ProgramDetail;
use App\Models\Visit;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $now = now();
        $currentMonthStart = $now->copy()->startOfMonth();
        $previousMonthStart = $now->copy()->subMonth()->startOfMonth();
        $previousMonthEnd = $now->copy()->subMonth()->endOfMonth();

        $courseApplicationsCount = CourseApplication::count();
        $coursesCount = ProgramDetail::count();
        $eventRegistrationsCount = (int) EventRegistration::sum('count');
        $monthlyRevenue = (float) EventRegistration::whereBetween('created_at', [$currentMonthStart, $now])->sum('cost');

        $currentCourseApplications = CourseApplication::whereBetween('created_at', [$currentMonthStart, $now])->count();
        $previousCourseApplications = CourseApplication::whereBetween('created_at', [$previousMonthStart, $previousMonthEnd])->count();
        $currentRegistrations = (int) EventRegistration::whereBetween('created_at', [$currentMonthStart, $now])->sum('count');
        $previousRegistrations = (int) EventRegistration::whereBetween('created_at', [$previousMonthStart, $previousMonthEnd])->sum('count');
        $previousRevenue = (float) EventRegistration::whereBetween('created_at', [$previousMonthStart, $previousMonthEnd])->sum('cost');

        $weeklyActivity = $this->weeklyActivity($now);
        $chartMax = max(1, collect($weeklyActivity)->flatMap(fn (array $day): array => [
            $day['previous'],
            $day['current'],
        ])->max());

        $activityTotal = $courseApplicationsCount + $eventRegistrationsCount;
        $courseShare = $activityTotal > 0
            ? (int) round(($courseApplicationsCount / $activityTotal) * 100)
            : 0;

        $latestApplications = CourseApplication::with('requiredCourse.program')
            ->latest()
            ->limit(5)
            ->get()
            ->map(function (CourseApplication $application): array {
                $initial = mb_substr(trim($application->name), 0, 1, 'UTF-8');

                return [
                    'name' => $application->name,
                    'initial' => $initial !== '' ? $initial : 'م',
                    'id' => 'APP-'.$application->id,
                    'course' => $application->requiredCourse?->program?->name ?? 'غير محدد',
                    'joinedAt' => $application->created_at?->locale('ar')->isoFormat('D MMMM YYYY') ?? '-',
                    'status' => 'طلب جديد',
                    'statusClass' => 'status-new',
                    'avatarClass' => 'avatar-blue',
                ];
            })
            ->all();

        $activeCourses = ProgramDetail::with('program')
            ->withCount('courseApplications')
            ->orderByDesc('course_applications_count')
            ->limit(5)
            ->get();
        $maximumCourseApplications = (int) ($activeCourses->max('course_applications_count') ?? 0);

        $courses = $activeCourses->map(function (ProgramDetail $course, int $index) use ($maximumCourseApplications): array {
            $count = (int) $course->course_applications_count;
            $progress = $maximumCourseApplications > 0
                ? (int) round(($count / $maximumCourseApplications) * 100)
                : 0;

            return [
                'name' => $course->program?->name ?? 'كورس بدون برنامج',
                'students' => $count,
                'progress' => $progress,
                'initial' => mb_substr(trim($course->program?->name ?? 'ك'), 0, 1, 'UTF-8'),
                'markClass' => match ($index % 3) {
                    0 => 'course-mark-green',
                    1 => 'course-mark-yellow',
                    default => 'course-mark-blue',
                },
            ];
        })->all();

        return view('admin.dashboard.index', [
            'metrics' => [
                [
                    'label' => 'طلبات الكورسات',
                    'value' => number_format($courseApplicationsCount),
                    'change' => number_format($this->percentageChange($previousCourseApplications, $currentCourseApplications), 1),
                    'icon' => 'students',
                    'iconClass' => 'students-icon',
                ],
                [
                    'label' => 'الكورسات المتاحة',
                    'value' => number_format($coursesCount),
                    'change' => number_format($coursesCount > 0 ? 100 : 0, 1),
                    'icon' => 'courses',
                    'iconClass' => 'courses-icon',
                ],
                [
                    'label' => 'تسجيلات الفعاليات',
                    'value' => number_format($eventRegistrationsCount),
                    'change' => number_format($this->percentageChange($previousRegistrations, $currentRegistrations), 1),
                    'icon' => 'attendance',
                    'iconClass' => 'attendance-icon',
                ],
                [
                    'label' => 'إيرادات هذا الشهر',
                    'value' => number_format($monthlyRevenue, 2),
                    'suffix' => 'ج.م',
                    'change' => number_format($this->percentageChange($previousRevenue, $monthlyRevenue), 1),
                    'icon' => 'revenue',
                    'iconClass' => 'revenue-icon',
                ],
            ],
            'weeklyActivity' => $weeklyActivity,
            'chartMax' => $chartMax,
            'attendance' => [
                'rate' => (string) $courseShare,
                'present' => number_format($courseApplicationsCount),
                'absent' => number_format($eventRegistrationsCount),
                'late' => number_format($currentCourseApplications),
            ],
            'activityChange' => number_format($this->percentageChange(
                $previousCourseApplications + $previousRegistrations,
                $currentCourseApplications + $currentRegistrations,
            ), 1),
            'students' => $latestApplications,
            'courses' => $courses,
            'traffic' => Visit::performanceSummary(30),
        ]);
    }

    /**
     * @return array<int, array{day: string, previous: int, current: int}>
     */
    private function weeklyActivity(Carbon $now): array
    {
        $currentStart = $now->copy()->subDays(6)->startOfDay();
        $previousStart = $now->copy()->subDays(13)->startOfDay();
        $previousEnd = $now->copy()->subDays(7)->endOfDay();

        $applicationDates = CourseApplication::whereBetween('created_at', [$previousStart, $now])
            ->pluck('created_at');
        $registrationDates = EventRegistration::whereBetween('created_at', [$previousStart, $now])
            ->pluck('created_at');

        $days = [];
        for ($index = 6; $index >= 0; $index--) {
            $date = $now->copy()->subDays($index);
            $previousDate = $date->copy()->subDays(7);
            $dateKey = $date->format('Y-m-d');
            $previousKey = $previousDate->format('Y-m-d');

            $currentCount = $applicationDates->filter(
                fn ($createdAt): bool => $createdAt->format('Y-m-d') === $dateKey,
            )->count() + $registrationDates->filter(
                fn ($createdAt): bool => $createdAt->format('Y-m-d') === $dateKey,
            )->count();
            $previousCount = $applicationDates->filter(
                fn ($createdAt): bool => $createdAt->format('Y-m-d') === $previousKey,
            )->count() + $registrationDates->filter(
                fn ($createdAt): bool => $createdAt->format('Y-m-d') === $previousKey,
            )->count();

            $days[] = [
                'day' => $date->locale('ar')->translatedFormat('l'),
                'previous' => $previousCount,
                'current' => $currentCount,
            ];
        }

        return $days;
    }

    private function percentageChange(float|int $previous, float|int $current): float
    {
        if ($previous == 0) {
            return $current > 0 ? 100.0 : 0.0;
        }

        return (($current - $previous) / $previous) * 100;
    }
}
