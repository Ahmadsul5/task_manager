<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Student;
use App\Models\Admin;

class LoginController extends Controller
{
        public function login(Request $request)
{
    $validated = $request->validate([
        'email' => 'required|email',
        'password' => 'required|min:8',
    ]);

    // البحث عن المدير أولاً
    $admin = Admin::where('email', $validated['email'])->first();

    if ($admin && Hash::check($validated['password'], $admin->password)) {
        session([
            'user_id' => $admin->id,
            'user_type' => 'admin',
            'user_name' => $admin->name,
        ]);
        return redirect('/dashboard'); 
    }

    // إذا لم يكن مديراً، نبحث عن الطالب
    $student = Student::where('email', $validated['email'])->first();

    if ($student && Hash::check($validated['password'], $student->password)) {
        session([
            'user_id' => $student->id,
            'user_type' => 'student',
            'user_name' => $student->name,
        ]);
        return redirect('/student-dashboard');
    }
    return redirect('/')->with('error', 'البريد الإلكتروني أو كلمة المرور غير صحيحة');
}

public function logout(Request $request)
{
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/login');
}
}