<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Exam;

class StudentController extends Controller
{




    public function studentDashboard()
    {
        $student_info = Student::find(session('user_id'));
        return view('student.student-dashboard', compact('student_info'));
    } 

    public function studentProfile()
    {
        $student_info = Student::find(session('user_id'));
        return view('student.student-profile', compact('student_info'));
    }

    public function studentAttendance()
    {
        $student_info = Student::find(session('user_id'));
        return view('student.student-attendance', compact('student_info'));
    }

    public function studentSchedule()
    {
        $student_info = Student::find(session('user_id'));
        return view('student.student-schedule', compact('student_info'));
    }

    public function studentGrades()
    {
        $student_info = Student::find(session('user_id'));
        return view('student.student-grades', compact('student_info'));
    }

    public function studenthomework()
    {
        $student_info = Student::find(session('user_id'));
        return view('student.student-homework', compact('student_info'));
    }


    public function studentexams()
    {
        $student_info = Student::find(session('user_id'));
        $exams = Exam::where('class', $student_info->class)
        ->where('section', $student_info->section)
        ->where('is_published',true)
        ->orderBy('date')
        ->get();
        
        return view('student.student-exams', compact('student_info', 'exams'));
    }

    public function studentfees()
    {
        $student_info = Student::find(session('user_id'));
        return view('student.student-fees', compact('student_info'));
    }




}
