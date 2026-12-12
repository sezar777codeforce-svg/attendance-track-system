<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lecture;
use App\Models\Section;
use Carbon\Carbon;
use App\Http\Requests\StoreLectureRequest;
use App\Http\Requests\UpdateLectureRequest;
class LectureController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | [DEVELOPMENT PROGRESS] - Phase 1: Mock Data (Previous Implementation)
    |--------------------------------------------------------------------------
    | Before creating the database migrations, this array simulated the lectures 
    | table to help build and test the frontend views quickly.
    |
    | private $mockLectures = [
    |     ['id' => 1, 'title' => 'Introduction to Web', 'lecture_date' => '2026-10-01', 'section_id' => 1],
    |     ['id' => 2, 'title' => 'HTML & CSS', 'lecture_date' => '2026-10-08', 'section_id' => 1],
    |     ['id' => 3, 'title' => 'JavaScript', 'lecture_date' => '2026-10-15', 'section_id' => 1],
    |     ['id' => 4, 'title' => 'PHP Intro', 'lecture_date' => '2026-10-22', 'section_id' => 1],
    |     ['id' => 5, 'title' => 'Database Design', 'lecture_date' => '2026-10-29', 'section_id' => 1],
    | ];
    */

    // 1. عرض قائمة المحاضرات
    public function index(Request $request)
    {
        $query = Lecture::with(['section.course', 'instructor']);

        // فلترة حسب الشعبة
        if ($request->filled('section_id')) {
            $query->where('section_id', $request->section_id);
        }

        // فلترة حسب التاريخ
        if ($request->filled('lecture_date')) {
            $query->whereDate('lecture_date', $request->lecture_date);
        }

        // البحث بالعنوان
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $lectures = $query->orderByDesc('lecture_date')->orderByDesc('lecture_time')->get();
        $sections = Section::with('course')->get();
        
        $title = 'إدارة المحاضرات';
        return view('lectures.index', compact('lectures', 'sections', 'title'));
    }

    // 2. عرض نموذج الإضافة
    public function create()
    {
        $sections = Section::with(['course', 'instructor'])->get();
        $title = 'إضافة محاضرة جديدة';
        return view('lectures.create', compact('sections', 'title'));
    }

    // 3. حفظ المحاضرة
    // 3. حفظ المحاضرة
    public function store(StoreLectureRequest $request)
    {
        $validated = $request->validated();

        $section = Section::findOrFail($request->section_id);
        $validated['course_id'] = $section->course_id;
        $validated['instructor_id'] = $section->instructor_id;

        Lecture::create($validated);
        return redirect()->route('lectures.index')->with('success', 'تم إنشاء المحاضرة بنجاح.');
    }


    // 4. عرض تفاصيل المحاضرة (تمهيداً لتسجيل الحضور)
    public function show($id)
    {
        $lecture = Lecture::with(['section.course', 'instructor', 'attendances.student'])->findOrFail($id);
        $title = 'تفاصيل المحاضرة: ' . $lecture->title;
        return view('lectures.show', compact('lecture', 'title'));
    }

    // 5. عرض نموذج التعديل
    public function edit($id)
    {
        $lecture = Lecture::findOrFail($id);
        $sections = Section::with(['course', 'instructor'])->get();
        $title = 'تعديل المحاضرة';
        return view('lectures.edit', compact('lecture', 'sections', 'title'));
    }

    // 6. تحديث المحاضرة
    public function update(UpdateLectureRequest $request, $id)
    {
        $lecture = Lecture::findOrFail($id);

        $validated = $request->validated();

        $section = Section::findOrFail($request->section_id);
        $validated['course_id'] = $section->course_id;
        $validated['instructor_id'] = $section->instructor_id;

        $lecture->update($validated);
        return redirect()->route('lectures.index')->with('success', 'تم تحديث المحاضرة بنجاح.');
    }


    // 7. حذف المحاضرة (للمدير فقط)
    public function destroy($id)
    {
        $lecture = Lecture::findOrFail($id);

        // التحقق من عدم وجود سجلات حضور مرتبطة بالمحاضرة
        if ($lecture->attendances()->exists()) {
            return redirect()->back()->with('error', 'لا يمكن حذف المحاضرة لوجود سجلات حضور مرتبطة بها.');
        }

        $lecture->delete();
        return redirect()->route('lectures.index')->with('success', 'تم حذف المحاضرة بنجاح.');
    }
}