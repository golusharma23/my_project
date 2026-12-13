<?php

use App\Http\Controllers\LoginController;
use App\Http\Controllers\TeacherClassController;
use App\Http\Controllers\TeacherManagementController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (!Auth::check()) {
        return redirect()->route('login');
    }

    return match (Auth::user()->role) {
        'admin'   => redirect()->route('dashboard'),
        'teacher' => redirect()->route('teacher.classes.index'),
        default   => redirect()->route('student.profile'),
    };
});

Route::get('/login', [LoginController::class, 'login'])->name('login');
Route::post('/login', [LoginController::class, 'Auth'])->middleware('throttle:10,1')->name('login.submit');

Route::get('/signup', [LoginController::class, 'signup'])->name('signup');
Route::post('/register', [LoginController::class, 'register'])->middleware('throttle:10,1')->name('register');

Route::get('/forgot-password', [LoginController::class, 'showForgotPassword'])->name('password.forgot');
Route::post('/forgot-password', [LoginController::class, 'resetForgotPassword'])->middleware('throttle:5,1')->name('password.reset.submit');

Route::middleware('auth')->group(function () {
    // Attendance Module (Teacher Mark/Edit, Class Summary, Holidays & Student View)
    Route::get('/attendance', [\App\Http\Controllers\AttendanceController::class, 'index'])->name('attendance.index');
    Route::get('/attendance/mark', [\App\Http\Controllers\AttendanceController::class, 'markForm'])->name('attendance.mark');
    Route::post('/attendance/mark', [\App\Http\Controllers\AttendanceController::class, 'saveMark'])->name('attendance.save');
    Route::post('/attendance/schedule', [\App\Http\Controllers\AttendanceController::class, 'saveSchedule'])->name('attendance.schedule.save');
    Route::post('/attendance/holidays', [\App\Http\Controllers\AttendanceController::class, 'storeHoliday'])->name('attendance.holiday');
    Route::delete('/attendance/schedule/{id}', [\App\Http\Controllers\AttendanceController::class, 'deleteSchedule'])->name('attendance.schedule.delete');
    Route::delete('/attendance/holidays/{id}', [\App\Http\Controllers\AttendanceController::class, 'deleteHoliday'])->name('attendance.holiday.delete');
    Route::get('/attendance/student', [\App\Http\Controllers\AttendanceController::class, 'studentView'])->name('attendance.student');

    Route::post('/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Logged out successfully.');
    })->name('logout');

    // Self profile
    Route::get('/my-profile', function () {
        return Auth::user()?->role === 'teacher'
            ? redirect()->route('teacher.profile')
            : app(LoginController::class)->myProfile();
    })->name('student.profile');

    Route::get('/my-profile/edit', [LoginController::class, 'editMyProfile'])->name('student.profile.edit');
    Route::put('/my-profile', [LoginController::class, 'updateMyProfile'])->name('student.profile.update');

    // Teacher routes
    Route::get('/teacher/classes', [TeacherClassController::class, 'myClasses'])->name('teacher.classes.index');
    Route::post('/teacher/classes/{id}/status', [TeacherClassController::class, 'updateStatus'])->name('teacher.classes.status');
    Route::get('/teacher/my-profile', [TeacherManagementController::class, 'myProfile'])->name('teacher.profile');
    Route::put('/teacher/my-profile', [TeacherManagementController::class, 'updateMyProfile'])->name('teacher.profile.update');

    // Admin routes (School 1st - 12th)
    Route::middleware('admin')->group(function () {
        Route::get('/dashboard', [LoginController::class, 'dashboard'])->name('dashboard');
        Route::post('/admin/users/{id}/reset-password', [LoginController::class, 'adminResetUserPassword'])->name('admin.users.reset-password');
        Route::get('/admin/profile-updates', [LoginController::class, 'profileUpdatesPage'])->name('admin.profile.updates');

        // School students
        Route::get('/school/students', [LoginController::class, 'schoolStudentsIndex'])->name('school.students.index');
        Route::get('/school/students/create', [LoginController::class, 'createSchoolStudent'])->name('school.students.create');
        Route::post('/school/students', [LoginController::class, 'storeSchoolStudent'])->name('school.students.store');
        Route::get('/school/students/{id}/edit', [LoginController::class, 'editSchoolStudent'])->name('school.students.edit');
        Route::put('/school/students/{id}', [LoginController::class, 'updateSchoolStudent'])->name('school.students.update');
        Route::get('/school/students/export-csv', [LoginController::class, 'exportSchoolCsv'])->name('school.students.export.csv');
        Route::post('/school/students/promote', [LoginController::class, 'promoteSchoolClass'])->name('school.students.promote');
        Route::delete('/students/{id}', [LoginController::class, 'deleteStudent'])->name('students.destroy');

        // School teachers
        Route::get('/admin/school/teachers', [TeacherManagementController::class, 'schoolIndex'])->name('admin.school.teachers.index');
        Route::post('/admin/school/teachers', [TeacherManagementController::class, 'storeSchool'])->name('admin.school.teachers.store');
        Route::put('/admin/school/teachers/{id}', [TeacherManagementController::class, 'updateSchool'])->name('admin.teachers.update');
        Route::delete('/admin/teachers/{id}', [TeacherManagementController::class, 'destroy'])->name('admin.teachers.destroy');

        // Class assignments
        Route::get('/admin/school/teacher-assignments', [TeacherClassController::class, 'schoolIndex'])->name('admin.school.teacher.assignments.index');
        Route::post('/admin/school/teacher-assignments', [TeacherClassController::class, 'store'])->name('admin.school.teacher.assignments.store');
        Route::delete('/admin/teacher-assignments/{id}', [TeacherClassController::class, 'destroy'])->name('admin.teacher.assignments.destroy');
    });

    Route::get('/students/{id}', [LoginController::class, 'showStudent'])->name('students.show');
});