<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Admin;
use App\Models\Attendance;

class AttendanceController extends Controller
{
    public function studentAttendance()
    {
        $admin = Admin::find(session('user_id'));
        $students = Student::with('todayAttendance')->get();
        return view('admin.attendance', compact('students', 'admin'));
    }


    public function storeattendance(Request $request)
    {

        $validated = $request->validate([
            'date' => 'required|date|before_or_equal:today',
            'attendance' => 'required|array|min:1',
            'attendance.*' => 'required|in:present,absent',
        ]);
        $studentIds = array_keys($validated['attendance']);
        // التحقق من وجود الطلاب في قاعدة البيانات 
        // التحقق من عدم وجود تكرار في ارقام الطلاب 
        // وتحويل ارقام الطلاب الى نصوص لمطابقة نوع البيانات مع قاعدة البيانات
        $existingStudents = Student::whereIn('id', $studentIds)
            ->pluck('id')
            ->map(fn($id) => (string) $id)
            ->all();
        // اذا كان عدد الطلاب الموجودين في قاعدة البيانات لا يساوي عدد الطلاب المرسلين 
        // او اذا كان هناك تكرار في ارقام الطلاب المرسلين يتم ارجاع خطأ 
        if (
            count($existingStudents) !== count($studentIds) ||
            count(array_unique($studentIds)) !== count($studentIds)
        ) {
            abort(422, 'بيانات الطلاب غير صحيحة');
        }
        // حفظ الحضور والغياب في قاعدة البيانات باستخدام updateOrCreate
        // وتحديث حالة الحضور والغياب للطلاب في نفس اليوم اذا كانت موجودة مسبقا
        // واذا لم تكن موجودة يتم انشاء سجل جديد
        // وارجاع رسالة نجاح بعد الحفظ
        foreach ($validated['attendance'] as $studentId => $status) {
            Attendance::updateOrCreate(
                [
                    'student_id' => $studentId,
                    'date' => $validated['date'],
                ],
                ['status' => $status,]
            );
        }
        return redirect('/admin-attendance')->with('success', 'تم حفظ الحضور والغياب بنجاح');
    }
}
