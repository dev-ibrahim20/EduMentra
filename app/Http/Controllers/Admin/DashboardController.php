<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard.index', [
            'metrics' => [
                [
                    'label' => 'إجمالي الطلاب',
                    'value' => '1,284',
                    'change' => '8.2%',
                    'icon' => 'students',
                    'iconClass' => 'students-icon',
                ],
                [
                    'label' => 'الدورات النشطة',
                    'value' => '36',
                    'change' => '4.6%',
                    'icon' => 'courses',
                    'iconClass' => 'courses-icon',
                ],
                [
                    'label' => 'معدل الحضور',
                    'value' => '94.6',
                    'suffix' => '%',
                    'change' => '2.1%',
                    'icon' => 'attendance',
                    'iconClass' => 'attendance-icon',
                ],
                [
                    'label' => 'إيرادات هذا الشهر',
                    'value' => '48,250',
                    'suffix' => 'ج.م',
                    'change' => '12.0%',
                    'icon' => 'revenue',
                    'iconClass' => 'revenue-icon',
                ],
            ],
            'weeklyActivity' => [
                ['day' => 'السبت', 'previous' => 42, 'current' => 55],
                ['day' => 'الأحد', 'previous' => 56, 'current' => 68],
                ['day' => 'الاثنين', 'previous' => 48, 'current' => 61],
                ['day' => 'الثلاثاء', 'previous' => 65, 'current' => 78],
                ['day' => 'الأربعاء', 'previous' => 59, 'current' => 72],
                ['day' => 'الخميس', 'previous' => 72, 'current' => 87],
                ['day' => 'الجمعة', 'previous' => 52, 'current' => 64],
            ],
            'attendance' => [
                'rate' => '94.6',
                'present' => '1,215',
                'absent' => '54',
                'late' => '15',
            ],
            'students' => [
                [
                    'name' => 'عمر محمود',
                    'initial' => 'ع',
                    'id' => 'ST-2048',
                    'course' => 'الرياضيات المتقدمة',
                    'joinedAt' => '12 ديسمبر 2026',
                    'status' => 'نشط',
                    'statusClass' => 'status-active',
                    'avatarClass' => 'avatar-sage',
                ],
                [
                    'name' => 'ليلى حسن',
                    'initial' => 'ل',
                    'id' => 'ST-2047',
                    'course' => 'اللغة الإنجليزية',
                    'joinedAt' => '11 ديسمبر 2026',
                    'status' => 'نشط',
                    'statusClass' => 'status-active',
                    'avatarClass' => 'avatar-peach',
                ],
                [
                    'name' => 'يوسف إبراهيم',
                    'initial' => 'ي',
                    'id' => 'ST-2046',
                    'course' => 'العلوم والتجارب',
                    'joinedAt' => '10 ديسمبر 2026',
                    'status' => 'جديد',
                    'statusClass' => 'status-new',
                    'avatarClass' => 'avatar-blue',
                ],
            ],
            'courses' => [
                [
                    'name' => 'الرياضيات المتقدمة',
                    'students' => 128,
                    'progress' => 82,
                    'initial' => 'ر',
                    'markClass' => 'course-mark-green',
                ],
                [
                    'name' => 'اللغة الإنجليزية',
                    'students' => 96,
                    'progress' => 68,
                    'initial' => 'E',
                    'markClass' => 'course-mark-yellow',
                ],
                [
                    'name' => 'العلوم والتجارب',
                    'students' => 74,
                    'progress' => 54,
                    'initial' => 'ع',
                    'markClass' => 'course-mark-blue',
                ],
            ],
        ]);
    }
}
