
<?php


use Illuminate\Http\Request;


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Controller;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\admincontroller;
use App\Http\Controllers\AttendanceController;

Route::get('/', function () {
    return view('login');
});


Route::get('/login', function () {
    return view('login');
});

Route::post('/login', [LoginController::class, 'login']  );


Route::middleware(['user.type:admin'])->group(function () {
    Route::get('/add-student', [admincontroller::class, 'addStudent']);
    Route::post('/add-student', [admincontroller::class, 'storeStudent']);
    Route::get('/student-list', [admincontroller::class, 'studentsList']);
    Route::delete('/student-list/{id}', [admincontroller::class, 'destroy']);

    Route::get('/student/{id}/edit', [admincontroller::class, 'editStudent']);
    Route::put('/student/{id}', [admincontroller::class, 'updateStudent']);

    Route::get('/dashboard', [admincontroller::class, 'adminDashboard']); 
    Route::get('/admin-attendance', [AttendanceController::class, 'studentAttendance']);
    Route::post('/admin-attendance', [AttendanceController::class, 'storeattendance']);
    Route::get('/classes', [admincontroller::class, 'adminClasses']);
    Route::get('/add-exams', [admincontroller::class,'exams']);
    Route::post('/add-exams', [admincontroller::class,'storeExams']);
    Route::post('/exam/{id}/publish', [admincontroller::class, 'publishExam']);
    Route::delete('/exam/{id}', [admincontroller::class, 'destroyExam']);
    
    Route::get('/exam/{id}/edit', [admincontroller::class, 'editExam']);
    Route::put('/exam/{id}', [admincontroller::class, 'updateExam']);
});


Route::middleware(['user.type:student'])->group(function () {
    Route::get('/student-dashboard', [StudentController::class, 'studentDashboard']);
    Route::get('/student-profile', [StudentController::class, 'studentProfile']);
    Route::post('/student-profile', [StudentController::class, 'updateProfile']);
    Route::get('/student-attendance',[StudentController::class, 'studentAttendance']);
    Route::get('/student-schedule', [StudentController::class, 'studentSchedule']);
    Route::get('/student-grades', [StudentController::class, 'studentGrades']);
    Route::get('/student-homework',[StudentController::class,'studenthomework']);
    Route::get('/student-exams',[StudentController::class,'studentexams']);
    Route::get('/student-fees',[StudentController::class,'studentfees']);
});



// تسجيل الخروج
Route::post('/logout', [LoginController::class, 'logout']);

