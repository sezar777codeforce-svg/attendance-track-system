<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Department;
use App\Models\Section;
use App\Models\User; 
use Illuminate\Support\Facades\Hash; 
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
/**
 * Class StudentController
 * 
 * Manages student profiles, user account creation, and section enrollments.
 */
class StudentController extends Controller
{
    /**
     * Display a listing of students with search and filtering.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $query = Student::with('department');

        // Search by name or university ID
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('university_id', 'like', "%{$search}%");
            });
        }

        // Filter by department
        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        // Filter by academic year
        if ($request->filled('academic_year')) {
            $query->where('academic_year', $request->academic_year);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $students = $query->get();
        $departments = Department::all();
        
        $title = 'قائمة الطلاب';
        return view('students.index', compact('students', 'departments', 'title'));
    }

    /**
     * Show the form for creating a new student.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        $departments = Department::all();
        $title = 'إضافة طالب جديد';
        return view('students.create', compact('departments', 'title'));
    }

    /**
     * Store a newly created student and generate their user account.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
   public function store(StoreStudentRequest $request)
    {
        $validated = $request->validated();

        // Create associated user account for login access
        User::create([
            'name' => $validated['full_name'],
            'email' => $validated['university_id'], 
            'password' => Hash::make($request->password),
            'phone' => $validated['phone'],
            'role' => 'طالب',
            'status' => 'نشط',
        ]);

        // Handle profile photo upload if provided
        if ($request->hasFile('photo')) {
            $imagePath = $request->file('photo')->store('students', 'public');
            $validated['photo'] = $imagePath;
        }

        $validated['status'] = 'active';

        // Create the student profile record
        Student::create($validated);
        
        return redirect()->route('students.index')->with('success', 'تم إضافة الطالب وإنشاء حساب دخول له بنجاح');
    }

    /**
     * Display the specified student details and available sections for enrollment.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
        public function show($id)
    {
        $student = Student::with(['department', 'sections.course', 'sections.instructor'])->findOrFail($id);
        
        $enrolledCourseIds = $student->sections->pluck('course_id')->toArray();
        
        // حساب الساعات الحالية
        $currentTotalHours = $student->sections->sum(function($s) {
            return $s->course->credit_hours;
        });

        // جلب الشعب المتاحة للتسجيل
        $availableSections = Section::with(['course', 'instructor'])
                                ->withCount('students') 
                                ->whereNotIn('course_id', $enrolledCourseIds) 
                                ->get();

        // جلب درجات الطالب (مع بيانات الامتحان والمادة)
        $studentGrades = \App\Models\Grade::with(['exam.examType', 'exam.course'])
                            ->where('student_id', $student->id)
                            ->orderByDesc('recorded_date')
                            ->get();

        // جلب سجلات حضور الطالب (مع بيانات المحاضرة والمادة)
        $studentAttendances = \App\Models\Attendance::with(['lecture.course'])
                            ->where('student_id', $student->id)
                            ->orderByDesc('recorded_at')
                            ->get();

        $title = 'تفاصيل الطالب: ' . $student->full_name;
        
        return view('students.show', compact(
            'student', 'availableSections', 'currentTotalHours', 
            'studentGrades', 'studentAttendances', 'title'
        ));
    }

    /**
     * Show the form for editing the specified student.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function edit($id)
    {
        $student = Student::findOrFail($id);
        $departments = Department::all();
        $title = 'تعديل بيانات الطالب: ' . $student->full_name;
        return view('students.edit', compact('student', 'departments', 'title'));
    }

    /**
     * Enroll the student in a specific section.
     * Enforces business logic: active status, no duplicate course, capacity limits, and max 18 hours.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
         public function enroll(Request $request, $id)
    {
        $student = Student::with('sections.course')->findOrFail($id);

        if ($student->status !== 'active') {
            return redirect()->back()->with('error', 'لا يمكن تسجيل الطالب. حالته الحالية هي (' . $student->status . ')، ويجب أن يكون مستمراً (Active) للتسجيل في الشعب.');
        }

        $request->validate([
            'section_id' => 'required|exists:sections,id'
        ], [
            'section_id.required' => 'يرجى اختيار الشعبة.',
            'section_id.exists' => 'الشعبة غير موجودة.'
        ]);

        $section = Section::with(['course'])->withCount('students')->findOrFail($request->section_id);

        // التحقق 1: هل الطالب مسجل بالفعل في نفس المادة؟
        if ($student->sections()->where('course_id', $section->course_id)->exists()) {
            return redirect()->back()->with('error', 'الطالب مسجل بالفعل في هذه المادة (لا يمكنه التسجيل في شعبة أخرى لنفس المادة).');
        }

        // التحقق 2: منع التسجيل إذا لم ينجح في المتطلب السابق
        if ($section->course->prerequisite_id) {
            $prerequisite = $section->course->prerequisite;
            
            $hasPassed = \App\Models\Grade::where('student_id', $student->id)
                ->whereHas('exam', function($q) use ($prerequisite) {
                    $q->where('course_id', $prerequisite->id);
                })
                ->where('grade', '>=', 50) // درجة النجاح
                ->exists();

            if (!$hasPassed) {
                // هذه الرسالة الحمراء التي ستظهر للمستخدم
                return redirect()->back()->with('error', 'لا يمكن التسجيل في هذه المادة. يجب إنهاء المتطلب السابق والنجاح فيه أولاً: (' . $prerequisite->course_name . ').');
            }
        }

        // التحقق 3: هل الشعبة ممتلئة؟
        if ($section->students_count >= $section->capacity) {
            return redirect()->back()->with('error', 'عذراً، الشعبة التي اخترتها ممتلئة بالكامل (السعة القصوى: ' . $section->capacity . ' طلاب).');
        }

        // التحقق 4: هل سيتجاوز الطالب 18 ساعة؟
        $currentTotalHours = $student->sections->sum(function ($s) {
            return $s->course->credit_hours;
        });
        
        $newCourseHours = $section->course->credit_hours;

        if ($currentTotalHours + $newCourseHours > 18) {
            return redirect()->back()->with('error', "عذراً، لا يمكن التسجيل. مجموع الساعات سيتجاوز الحد الأقصى (18 ساعة). الساعات الحالية: {$currentTotalHours}، الساعات المطلوبة: {$newCourseHours}.");
        }

        // إذا اجتاز كل الشروط، يتم التسجيل
        $student->sections()->attach($request->section_id, [
            'registration_date' => Carbon::now(),
            'created_at' => Carbon::now()
        ]);

        return redirect()->back()->with('success', 'تم تسجيل الطالب في الشعبة بنجاح.');
    }

    /**
     * Drop a student from a specific section.
     *
     * @param  int  $student_id
     * @param  int  $section_id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function dropSection($student_id, $section_id)
    {
        $student = Student::findOrFail($student_id);
        $student->sections()->detach($section_id);

        return redirect()->back()->with('success', 'تم إلغاء تسجيل الطالب من الشعبة بنجاح. يمكنك الآن تسجيله في شعبة أخرى.');
    }

    /**
     * Update the specified student and their associated user account.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(UpdateStudentRequest $request, $id)
    {
        $student = Student::findOrFail($id);

        $validated = $request->validated();

        // Sync updates with the associated user account
        $user = User::where('email', $student->university_id)->first();
        if ($user) {
            $user->update([
                'name' => $validated['full_name'],
                'email' => $validated['university_id'],
                'phone' => $validated['phone'],
            ]);
        }

        // Replace profile photo if a new one is uploaded
        if ($request->hasFile('photo')) {
            if ($student->photo && Storage::disk('public')->exists($student->photo)) {
                Storage::disk('public')->delete($student->photo);
            }
            $imagePath = $request->file('photo')->store('students', 'public');
            $validated['photo'] = $imagePath;
        }

        $student->update($validated);
        return redirect()->route('students.index')->with('success', 'تم تحديث بيانات الطالب بنجاح');
    }

    /**
     * Remove the specified student and their user account (Admin only).
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        
        // Prevent deletion if student is enrolled in any sections
        if ($student->sections()->count() > 0) {
            return redirect()->back()->with('error', 'لا يمكن حذف الطالب لانه مسجل في شعب.');
        }

        // Delete associated user account
        User::where('email', $student->university_id)->delete();

        // Delete profile photo from storage
        if ($student->photo && Storage::disk('public')->exists($student->photo)) {
            Storage::disk('public')->delete($student->photo);
        }
        
        $student->delete();
        return redirect()->route('students.index')->with('success', 'تم حذف الطالب بنجاح');
    }

    /**
     * Toggle the status of the specified student (Admin only).
     * Cycles through: active -> suspended -> graduated.
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function toggleStatus($id)
    {
        /*
        |--------------------------------------------------------------------------
        | [DEVELOPMENT PROGRESS] - Phase 1 vs Phase 2: Graduation Business Logic
        |--------------------------------------------------------------------------
        | Phase 1 (Basic): Toggled the status string (active -> suspended -> graduated).
        | Phase 2 (Advanced): Added a specific business rule. If a student's status 
        | is changed to 'graduated', the system automatically forces their 
        | 'academic_year' to '4' to maintain data integrity.
        */
        
        // --- Current Implementation (Phase 2) ---
        $student = Student::findOrFail($id);
        
        if ($student->status == 'active') {
            $student->status = 'suspended';
        } elseif ($student->status == 'suspended') {
            $student->status = 'graduated';
            $student->academic_year = '4'; // Force 4th year upon graduation
        } else {
            $student->status = 'active';
        }
        
        $student->save();
        return redirect()->back()->with('success', 'تم تغيير حالة الطالب بنجاح');
    }
}