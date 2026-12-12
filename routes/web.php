<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CourseController; 
use App\Http\Controllers\StudentController;     
use App\Http\Controllers\LectureController;
use App\Http\Controllers\AttendanceController;
use App\Models\User; 
use App\Models\Student;
use App\Models\Grade;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\ExamTypeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| CRITICAL: Specific routes (/create) MUST come before wildcard routes (/{id})
| SECURITY: Public registration is disabled. Accounts are created via User Management.
*/

// --- 1. Authentication Routes (Shared) ---
Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// =========================================================================
// Protected Routes (require login + prevent back button caching)
// =========================================================================
Route::middleware(['auth.custom', 'prevent-back'])->group(function () {

    // --- 2. Dashboard ---
    Route::get('/dashboard', function () {
        $totalUsers = User::count();
        $activeUsers = User::where('status', 'نشط')->count();
        $inactiveUsers = User::where('status', 'معطل')->count();
        $rolesCount = User::distinct('role')->count('role');

        $studentData = null;
        $studentTotalHours = 0;
        $studentGrades = collect();
        
        if (session('role') === 'طالب') {
            $studentData = Student::with(['department', 'sections.course', 'sections.instructor'])
                            ->where('university_id', session('user_email'))
                            ->first();
            
            if ($studentData) {
                $studentGrades = Grade::with(['exam.examType', 'exam.course', 'exam.section'])
                    ->where('student_id', $studentData->id)
                    ->orderByDesc('recorded_date')->get();
                $studentTotalHours = $studentData->sections->sum(function($s) {
                    return $s->course->credit_hours;
                });
            }
        }

        return view('welcome', compact('totalUsers', 'activeUsers', 'inactiveUsers', 'rolesCount', 'studentData', 'studentTotalHours', 'studentGrades'));
    })->name('dashboard');


    // =====================================================================
    // BLOCK 1: User Management
    // =====================================================================
    Route::middleware(['role:مدير النظام,مدير المستخدمين,موظف المستخدمين'])->group(function () {
        Route::resource('users', UserController::class)->except(['destroy']);
    });

    Route::middleware(['role:مدير النظام,مدير المستخدمين'])->group(function () {
        Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');
        Route::patch('/users/{id}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggleStatus');
    });


       // =====================================================================
    // BLOCK 2: Course Management
    // =====================================================================
    Route::middleware(['role:مدير النظام,مدير المواد,موظف المواد'])->group(function () {
        Route::resource('courses', CourseController::class)->except(['destroy']);
        
        Route::post('/courses/{course}/sections', [CourseController::class, 'storeSection'])->name('courses.storeSection');
    });

    Route::middleware(['role:مدير النظام,مدير المواد'])->group(function () {
        Route::delete('/courses/{id}', [CourseController::class, 'destroy'])->name('courses.destroy');
        Route::patch('/courses/{id}/toggle-status', [CourseController::class, 'toggleStatus'])->name('courses.toggleStatus');
    });


    // =====================================================================
    // BLOCK 3: Student Management
    // =====================================================================
    Route::middleware(['role:مدير النظام,مدير الطلاب,موظف الطلاب,شؤون الطلاب'])->group(function () {
        Route::resource('students', StudentController::class)->except(['destroy']);
        Route::post('/students/{id}/enroll', [StudentController::class, 'enroll'])->name('students.enroll');
        Route::delete('/students/{student_id}/sections/{section_id}', [StudentController::class, 'dropSection'])->name('students.dropSection');
    });

    Route::middleware(['role:مدير النظام,مدير الطلاب,شؤون الطلاب'])->group(function () {
        Route::delete('/students/{id}', [StudentController::class, 'destroy'])->name('students.destroy');
        Route::patch('/students/{id}/toggle-status', [StudentController::class, 'toggleStatus'])->name('students.toggleStatus');
    });


    // =====================================================================
    // BLOCK 4: Lectures & Attendance
    // =====================================================================
    
    Route::middleware(['role:مدير النظام,مدير المحاضرات,موظف المحاضرات,شؤون الطلاب,مدرس'])->group(function () {
        Route::get('/lectures', [LectureController::class, 'index'])->name('lectures.index');
    });

    Route::middleware(['role:مدير النظام,مدير المحاضرات,موظف المحاضرات,شؤون الطلاب'])->group(function () {
        Route::get('/lectures/create', [LectureController::class, 'create'])->name('lectures.create');
        Route::post('/lectures', [LectureController::class, 'store'])->name('lectures.store');
    });

    Route::middleware(['role:مدير النظام,مدير المحاضرات,موظف المحاضرات,شؤون الطلاب'])->group(function () {
        Route::get('/lectures/{lecture}/edit', [LectureController::class, 'edit'])->name('lectures.edit');
        Route::put('/lectures/{lecture}', [LectureController::class, 'update'])->name('lectures.update');
        Route::get('/lectures/{lecture}/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
        Route::post('/lectures/{lecture}/attendance', [AttendanceController::class, 'store'])->name('attendance.store');
    });

    Route::middleware(['role:مدير النظام,مدير المحاضرات,موظف المحاضرات,شؤون الطلاب,مدرس'])->group(function () {
        Route::get('/lectures/{lecture}', [LectureController::class, 'show'])->name('lectures.show');
    });

    Route::middleware(['role:مدير النظام,مدير المحاضرات,شؤون الطلاب'])->group(function () {
        Route::delete('/lectures/{lecture}', [LectureController::class, 'destroy'])->name('lectures.destroy');
        Route::get('/attendance-report', [AttendanceController::class, 'report'])->name('attendance.report');
    });


    // =====================================================================
    // BLOCK 5: Exams & Grades
    // =====================================================================
    
    Route::middleware(['role:مدير النظام,مدير الامتحانات,موظف الامتحانات,شؤون الامتحانات,مدرس'])->group(function () {
        Route::get('/exams', [ExamController::class, 'index'])->name('exams.index');
    });

    Route::middleware(['exam.staff'])->group(function () {
        Route::get('/exams/create', [ExamController::class, 'create'])->name('exams.create');
        Route::post('/exams', [ExamController::class, 'store'])->name('exams.store');
    });

    Route::middleware(['role:مدير النظام,مدير الامتحانات,موظف الامتحانات,شؤون الامتحانات,مدرس'])->group(function () {
        Route::get('/exams/{exam}/grades', [GradeController::class, 'index'])->name('grades.index');
    });

      // Allow Teachers to submit grades, while still restricting Exam Creation/Editing
    Route::middleware(['role:مدير النظام,مدير الامتحانات,موظف الامتحانات,شؤون الامتحانات,مدرس'])->group(function () {
        Route::post('/exams/{exam}/grades', [GradeController::class, 'store'])->name('grades.store');
        Route::put('/grades/{grade}', [GradeController::class, 'update'])->name('grades.update');
    });

    Route::middleware(['exam.staff'])->group(function () {
        Route::get('/exams/{exam}/edit', [ExamController::class, 'edit'])->name('exams.edit');
        Route::put('/exams/{exam}', [ExamController::class, 'update'])->name('exams.update');
    });

    Route::middleware(['role:مدير النظام,مدير الامتحانات,موظف الامتحانات,شؤون الامتحانات,مدرس'])->group(function () {
        Route::get('/exams/{exam}', [ExamController::class, 'show'])->name('exams.show');
    });

    Route::middleware(['exam.staff', 'role:مدير النظام,مدير الامتحانات'])->group(function () {
        Route::delete('/exams/{exam}', [ExamController::class, 'destroy'])->name('exams.destroy');
        Route::delete('/grades/{grade}', [GradeController::class, 'destroy'])->name('grades.destroy');
        Route::resource('exam-types', ExamTypeController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::get('/exam-reports/final', [ExamController::class, 'finalReport'])->name('exam-reports.final');
        Route::get('/exam-reports/export', [ExamController::class, 'exportFinalReport'])->name('exam-reports.export');
    });

}); // end auth.custom