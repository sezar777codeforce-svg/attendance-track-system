<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Department;
use App\Models\Semester;
use App\Models\User; 
use App\Models\Section; // Added Section
use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $query = Course::with(['department', 'instructor', 'semester']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('course_name', 'like', "%{$search}%")
                  ->orWhere('course_code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        if ($request->filled('semester_id')) {
            $query->where('semester_id', $request->semester_id);
        }

        $courses = $query->get();
        $departments = Department::all();
        $semesters = Semester::all();
        
        $title = 'قائمة المواد الدراسية';
        return view('courses.index', compact('courses', 'departments', 'semesters', 'title'));
    }

    public function create()
    {
        $departments = Department::all();
        $semesters = Semester::all();
        $instructors = User::where('role', 'مدرس')->get();
        $prerequisites = Course::all(); 

        $title = 'إضافة مادة جديدة';
        return view('courses.create', compact('departments', 'semesters', 'instructors', 'prerequisites', 'title'));
    }

    public function store(StoreCourseRequest $request)
    {
        $validated = $request->validated();
        $validated['status'] = 'active';
        Course::create($validated);

        return redirect()->route('courses.index')->with('success', 'تم إضافة المادة بنجاح');
    }

    public function show($id)
    {
        $course = Course::with(['department', 'instructor', 'semester', 'prerequisite', 'sections'])->findOrFail($id);
        $semesters = Semester::all(); // Added for the section form
        $title = 'تفاصيل المادة: ' . $course->course_name;
        return view('courses.show', compact('course', 'semesters', 'title'));
    }

    // 👇 THIS IS THE NEW METHOD TO CREATE A SECTION 👇
    public function storeSection(Request $request, $course_id)
    {
        $request->validate([
            'section_name' => 'required|string|max:50',
            'capacity' => 'required|integer|min:1',
            'semester_id' => 'required|exists:semesters,id',
        ]);

        $course = Course::findOrFail($course_id);

        Section::create([
            'section_name' => $request->section_name,
            'course_id' => $course->id,
            'instructor_id' => $course->instructor_id, // Automatically assigns the course instructor
            'semester_id' => $request->semester_id,
            'capacity' => $request->capacity,
        ]);

        return redirect()->route('courses.show', $course->id)->with('success', 'تم إضافة الشعبة للمادة بنجاح.');
    }

    public function edit($id)
    {
        $course = Course::findOrFail($id);
        $departments = Department::all();
        $semesters = Semester::all();
        $instructors = User::where('role', 'مدرس')->get();
        $prerequisites = Course::where('id', '!=', $id)->get();

        $title = 'تعديل المادة: ' . $course->course_name;
        return view('courses.edit', compact('course', 'departments', 'semesters', 'instructors', 'prerequisites', 'title'));
    }

    public function update(UpdateCourseRequest $request, $id)
    {
        $course = Course::findOrFail($id);
        $validated = $request->validated();
        $course->update($validated);

        return redirect()->route('courses.index')->with('success', 'تم تحديث بيانات المادة بنجاح');
    }

    public function destroy($id)
    {
        $course = Course::findOrFail($id);

        if ($course->exams()->exists() || $course->sections()->exists()) {
            return redirect()->back()->with('error', 'لا يمكن حذف هذه المادة لارتباطها بامتحانات أو شعب مسجلة في النظام.');
        }

        $course->delete(); 
        return redirect()->route('courses.index')->with('success', 'تم حذف المادة بنجاح');
    }

    public function toggleStatus($id)
    {
        $course = Course::findOrFail($id);
        
        if ($course->status == 'active') {
            $hasStudents = $course->sections()->whereHas('students')->exists();
            if ($hasStudents) {
                return redirect()->back()->with('error', 'لا يمكن تعطيل هذه المادة لوجود طلاب مسجلين في شعبها.');
            }
        }

        $course->status = ($course->status == 'active') ? 'inactive' : 'active';
        $course->save();

        return redirect()->back()->with('success', 'تم تغيير حالة المادة بنجاح');
    }
}