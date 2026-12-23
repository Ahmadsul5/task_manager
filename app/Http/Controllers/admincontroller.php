<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use App\Models\Student;
use App\Models\Admin; 
use App\Models\Attendance;
use App\models\Exam;


class admincontroller extends Controller
{




public function adminDashboard()
{
    $students = Student::latest()->get();
    $admin = Admin::find(session('user_id'));
    $todayStudents = Student::whereDate('created_at', today())->count();
    $examescount = Exam::count();
    $examsUnPublishedCount = Exam::where('is_published', false)->count();

$attendancePercentage = Student::count() > 0
    ? round(
        (Attendance::whereDate('date', today())
            ->where('status', 'present')
            ->count() / Student::count()) * 100,
        1
    )
    : 0;

    return view('admin.dashboard', compact('students', 'admin', 'todayStudents','attendancePercentage', 'examescount', 'examsUnPublishedCount'));
}






    public function addStudent()
    {
            $admin = Admin::find(session('user_id'));

        return view('admin.add-student', compact('admin'));
    }



    public function storeStudent(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|min:3|max:20',
            'email' => 'required|email',
            'password' => 'required|min:8',
            'student_number' => 'required|unique:students,student_number',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'gender' => 'nullable|in:male,female',
            'date_of_birth' => 'nullable|date',
            'class' => 'nullable|string|max:100',
            'section' => 'required|string|max:100',
        ]);

        $path = $request->file('profile_picture')
                ?->store('students', 'public');

        Student::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'student_number' => $validated['student_number'],
            'profile_picture' => $path,
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'gender' => $validated['gender'] ?? null,
            'date_of_birth' => $validated['date_of_birth'] ?? null,
            'class' => $validated['class'] ?? null,
            'section' => $validated['section'] ?? null,
        ]);

        return redirect('/add-student')->with('success', 'تم إضافة الطالب بنجاح');
    } 






public function studentsList()
{
    $students = Student::latest()->get();
    $admin = Admin::find(session('user_id'));

    return view('admin.students-list', compact('students', 'admin'));
}



public function destroy($id)
{
    Student::findOrFail($id)->delete();

    return redirect()->back()->with('success', 'تم حذف الطالب بنجاح');
}



public function editStudent($id)
{
    $student = Student::findOrFail($id);
    $admin = Admin::find(session('user_id'));

    return view('admin.edit-student', compact('student', 'admin'));


}

//  مراجعة 
public function updateStudent(Request $request, $id)
{
    $new_student = Student::findOrFail($id);

    $validated = $request->validate([
        'name' => 'required|min:3|max:20',
        'email' => 'required|email|unique:students,email,' . $id,
        'password' => 'nullable|min:8',
        'student_number' => 'required|unique:students,student_number,' . $id,
        'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'phone' => 'nullable|string|max:20',
        'address' => 'nullable|string|max:255',
        'gender' => 'nullable|in:male,female',
        'date_of_birth' => 'nullable|date',
        'class' => 'required|string|max:100',
        'section' => 'required|string|max:100',
    ]);

    // تحديث كلمة المرور إذا أدخل المدير كلمة مرور جديدة
    if (!empty($validated['password'])) {
        $validated['password'] = Hash::make($validated['password']);
    } else {
        unset($validated['password']);
    }

    // تحديث الصورة إذا تم رفع صورة جديدة
    if ($request->hasFile('profile_picture')) {

        if ($new_student->profile_picture) {
            Storage::disk('public')->delete($new_student->profile_picture);
        }

        $validated['profile_picture'] = $request->file('profile_picture')
            ->store('students', 'public');
    }

    // تحديث بيانات الطالب
    $new_student->update($validated);

    return redirect('/student-list')->with('success', 'تم تحديث بيانات الطالب بنجاح');
}



public function adminClasses (){
    $students = Student::latest()->get();
    $admin = Admin::find(session('user_id'));
    $groups = $students->groupBy(function ($student) {
        return $student->class . '-' . $student->section;
    });

return view ('admin.classes' ,compact('admin', "students", "groups"));
}

public function exams (){
    $admin = Admin::find(session('user_id'));
    $exams = Exam::latest()->get();

    return view('admin/exams' ,compact ('admin','exams'));
}

public function storeExams(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'class' => 'required|string|max:255',
        'section' => 'required|string|max:255',
        'subject' => 'required|string|max:255',
        'date' => 'required|date',
        'max_grade' => 'required|integer|min:1|max:1000',
    ]);

    Exam::create([
            'name' => $validated['name'],
            'class' => $validated['class'],
            'section' => $validated['section'],
            'subject' => $validated['subject'],
            'date' => $validated['date'],
            'max_grade' => $validated['max_grade'],
        ]);

    return redirect()->back()->with('success', 'تم إضافة الامتحان بنجاح');
}


    public function publishExam($id)
    {
        $exam = Exam::findOrFail($id);
        $exam->is_published = !$exam->is_published; // Toggle the published status

        
        $exam->save();  
        
        return redirect()->back()->with('success-1', 'تم نشر الامتحان بنجاح');
        
}

    public function destroyExam($id)
    {
        $exam = Exam::findOrFail($id);
        $exam->delete();

        return redirect()->back()->with('success-1', 'تم حذف الامتحان بنجاح');
    }

    public function editExam($id)
    {
        $exam = Exam::findOrFail($id);
        $admin = Admin::find(session('user_id'));

        return view('admin.edit-exam', compact('exam', 'admin'));
    }

    public function updateExam(Request $request, $id)
    {
        $exam = Exam::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'class' => 'required|string|max:255',
            'section' => 'required|string|max:255',
            'subject' => 'required|string|max:255',
            'date' => 'required|date',
            'max_grade' => 'required|integer|min:1|max:1000',
        ]);

        $exam->update($validated);

        return redirect()->back()->with('success-1', 'تم تحديث بيانات الامتحان بنجاح');
    }

}