<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageView;
use App\Models\Visit;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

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

        return view('admin.tracking.index', [
            'days' => $days,
            'periods' => self::Periods,
            ...Visit::performanceSummary($days),
            'topPages' => PageView::topPages(now()->subDays($days)),
            'exitPages' => PageView::exitPages(now()->subDays($days)),
            'funnel' => PageView::applicationFunnel(now()->subDays($days)),
        ]);
    }
}
