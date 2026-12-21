<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use App\Models\Student;
use Illuminate\Support\Facades\View;
use Illuminate\View\View as ViewInstance;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
public function boot(): void
{
    View::composer([
        'student.student-dashboard',
        'student.student-attendance'
    ], function (ViewInstance $view) {

        // التأكد أن المستخدم طالب
        if (session('user_type') !== 'student') {
            return;
        }

        $student = Student::find(session('user_id'));

        if (!$student) {
            return;
        }

        // جلب سجلات الحضور
        $attendances = $student->attendances()
            ->orderByDesc('date')
            ->get();

        // حساب الإحصائيات
        $presentCount = $attendances->where('status', 'present')->count();

        $absentCount = $attendances->where('status', 'absent')->count();

        $totalDays = $attendances->count();

        $attendanceRate = $totalDays > 0
            ? round(($presentCount / $totalDays) * 100)
            : 0;

        // إرسال البيانات إلى الصفحات
        $view->with([
            'attendances' => $attendances,
            'presentCount' => $presentCount,
            'absentCount' => $absentCount,
            'attendanceRate' => $attendanceRate,
        ]);

    });
}
}
