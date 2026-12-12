<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Exam;
use App\Models\ExamType;
use App\Models\Section;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Http\Requests\StoreExamRequest;
use App\Http\Requests\UpdateExamRequest;

class ExamController extends Controller
{
    // READ: Build the exam listing, apply optional search filters, and serve an Ajax partial.
    public function index(Request $request)
    {
        $query = Exam::with(['examType', 'course', 'section'])->withCount('grades');

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('room', 'like', "%{$search}%")
                    ->orWhereHas('course', function ($c) use ($search) {
                        $c->where('course_name', 'like', "%{$search}%")
                            ->orWhere('course_code', 'like', "%{$search}%");
                    });
            });
        }
        if ($request->filled('exam_type_id')) {
            $query->where('exam_type_id', $request->exam_type_id);
        }
        if ($request->filled('section_id')) {
            $query->where('section_id', $request->section_id);
        }
        if ($request->filled('course_id')) {
            $query->where('course_id', $request->course_id);
        }
        if ($request->filled('exam_date')) {
            $query->whereDate('exam_date', $request->exam_date);
        }

        $exams = $query->orderByDesc('exam_date')->orderBy('exam_time')->get();
        
        if ($request->ajax()) {
            return view('exams.partials.table', compact('exams'));
        }

        $examTypes = ExamType::orderBy('id')->get();
        $sections = Section::with('course')->orderBy('section_name')->get();
        $courses = Course::orderBy('course_name')->get();
        $title = 'إدارة الامتحانات';
        return view('exams.index', compact('exams', 'examTypes', 'sections', 'courses', 'title'));
    }

    public function create()
    {
        $examTypes = ExamType::orderBy('id')->get();
        $sections = Section::with('course')->get();
        $title = 'إضافة امتحان';
        return view('exams.create', compact('examTypes', 'sections', 'title'));
    }

    // CREATE: Using StoreExamRequest
    public function store(StoreExamRequest $request)
    {
        $validated = $request->validated();
        
        // Course is derived server-side, never trusted from a posted hidden field.
        $validated['course_id'] = Section::findOrFail($validated['section_id'])->course_id;
        
        Exam::create($validated);
        return redirect()->route('exams.index')->with('success', 'تم إنشاء الامتحان بنجاح.');
    }

    public function show(Exam $exam)
    {
        $exam->load(['examType', 'course', 'section.students', 'grades.student']);
        $gradesByStudent = $exam->grades->keyBy('student_id');
        $title = 'تفاصيل الامتحان';
        return view('exams.show', compact('exam', 'gradesByStudent', 'title'));
    }

    public function edit(Exam $exam)
    {
        $examTypes = ExamType::orderBy('id')->get();
        $sections = Section::with('course')->get();
        $title = 'تعديل الامتحان';
        return view('exams.edit', compact('exam', 'examTypes', 'sections', 'title'));
    }

    // UPDATE: Using UpdateExamRequest
    public function update(UpdateExamRequest $request, Exam $exam)
    {
        $validated = $request->validated();
        
        $validated['course_id'] = Section::findOrFail($validated['section_id'])->course_id;

        // Never move already recorded grades to a different class.
        if ($exam->grades()->exists() && (int) $exam->section_id !== (int) $validated['section_id']) {
            throw ValidationException::withMessages([
                'section_id' => 'لا يمكن تغيير الشعبة بعد رصد درجات لهذا الامتحان.',
            ]);
        }
        
        // A lower new maximum must never invalidate existing scores.
        if ($exam->grades()->where('grade', '>', $validated['max_grade'])->exists()) {
            throw ValidationException::withMessages([
                'max_grade' => 'الدرجة العظمى الجديدة أقل من درجة طالب مسجلة بالفعل.',
            ]);
        }

        $exam->update($validated);
        return redirect()->route('exams.show', $exam)->with('success', 'تم تعديل الامتحان بنجاح.');
    }

    public function destroy(Exam $exam)
    {
        $deleted = DB::transaction(function () use ($exam) {
            $exam = Exam::whereKey($exam->id)->lockForUpdate()->firstOrFail();
            if ($exam->grades()->exists()) {
                return false;
            }
            $exam->delete();
            return true;
        });

        if (!$deleted) {
            return back()->with('error', 'لا يمكن حذف امتحان مرتبط بدرجات مسجلة.');
        }
        return redirect()->route('exams.index')->with('success', 'تم حذف الامتحان.');
    }

    /** One per-section report showing all exams and totals (manager only). */
    public function finalReport(Request $request)
    {
        $sections = Section::with('course')->get();
        $selectedSection = null;
        $reportData = [];

        if ($request->filled('section_id')) {
            $request->validate(['section_id' => 'required|exists:sections,id']);
            $selectedSection = Section::with('course')->findOrFail($request->section_id);
            
            $exams = Exam::with('examType')->where('section_id', $selectedSection->id)
                ->orderBy('exam_date')->orderBy('id')->get();
            $students = $selectedSection->students()->orderBy('full_name')->get();
            $grades = \App\Models\Grade::whereIn('exam_id', $exams->pluck('id'))->get()
                ->groupBy('student_id');

            foreach ($students as $student) {
                $studentGrades = $grades->get($student->id, collect())->keyBy('exam_id');
                $totalGrade = 0;
                $totalMaxGrade = 0;

                foreach ($exams as $exam) {
                    $score = $studentGrades->get($exam->id)?->grade;
                    if ($score !== null) {
                        $totalGrade += (float) $score;
                    }
                    $totalMaxGrade += (float) $exam->max_grade;
                }

                $percentage = $totalMaxGrade > 0 ? round(($totalGrade / $totalMaxGrade) * 100, 2) : 0;

                $reportData[] = [
                    'student' => $student,
                    'total' => $totalGrade,
                    'max_total' => $totalMaxGrade,
                    'percentage' => $percentage,
                ];
            }
        }

        $title = 'كشف درجات الشعبة';
        return view('exams.report', compact('sections', 'selectedSection', 'reportData', 'title'));
    }

    public function exportFinalReport(Request $request)
    {
        $request->validate(['section_id' => 'required|exists:sections,id']);
        $section = Section::with('course')->findOrFail($request->section_id);
        $exams = Exam::with('examType')->where('section_id', $section->id)
            ->orderBy('exam_date')->orderBy('id')->get();
        $students = $section->students()->orderBy('full_name')->get();
        $grades = \App\Models\Grade::whereIn('exam_id', $exams->pluck('id'))->get()
            ->groupBy('student_id');

        return response()->streamDownload(function () use ($section, $exams, $students, $grades) {
            $output = fopen('php://output', 'w');
            fwrite($output, "\xEF\xBB\xBF"); // UTF-8 BOM for Arabic Excel/Windows.
            fputcsv($output, array_merge(['الرقم الجامعي', 'اسم الطالب', 'المادة', 'الشعبة'],
                $exams->map(fn ($e) => $e->examType->type_name . ' (' . $e->max_grade . ')')->all(),
                ['المجموع', 'المجموع الأعظمي', 'الحالة']));

            foreach ($students as $student) {
                $studentGrades = $grades->get($student->id, collect())->keyBy('exam_id');
                $total = 0;
                $complete = $exams->isNotEmpty();
                $passed = true;
                $scores = [];
                foreach ($exams as $exam) {
                    $score = $studentGrades->get($exam->id)?->grade;
                    $scores[] = $score ?? '';
                    if ($score === null) {
                        $complete = false;
                    } else {
                        $total += (float) $score;
                        $passed = $passed && (float) $score >= (float) $exam->min_grade;
                    }
                }
                $safe = static fn ($s) => preg_match('/^[=+\-@\t\r]/u', (string) $s) ? "'" . $s : $s;
                fputcsv($output, array_merge([
                    $safe($student->university_id), $safe($student->full_name),
                    $safe($section->course->course_name), $safe($section->section_name),
                ], $scores, [$complete ? $total : '', $exams->sum('max_grade'),
                    $complete ? ($passed ? 'ناجح' : 'راسب') : 'غير مكتمل']));
            }
            fclose($output);
        }, 'final-grades-section-' . $section->id . '.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}