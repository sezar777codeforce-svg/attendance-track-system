<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Grade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Http\Requests\StoreGradeRequest;

class GradeController extends Controller
{
    public function index(Exam $exam)
    {
        // SECURITY: Teacher can only view grades for their own sections
        if (session('role') === 'مدرس' && $exam->section->instructor_id != session('user_id')) {
            abort(403, 'غير مصرح لك بعرض درجات شعبة لا تدرسها.');
        }

        $exam->load(['examType', 'course', 'section.students', 'grades']);
        $gradesByStudent = $exam->grades->keyBy('student_id');
        $title = 'رصد درجات الامتحان';
        return view('grades.index', compact('exam', 'gradesByStudent', 'title'));
    }

    public function store(StoreGradeRequest $request, Exam $exam)
    {
        // SECURITY: Teacher can only save grades for their own sections
        if (session('role') === 'مدرس' && $exam->section->instructor_id != session('user_id')) {
            abort(403, 'غير مصرح لك برصد درجات شعبة لا تدرسها.');
        }

        $validated = $request->validated();

        $allowedIds = $exam->section->students()->pluck('students.id')->map(fn ($id) => (int) $id)->all();
        $updates = [];
        
        foreach ($validated['grades'] as $studentId => $score) {
            if (!ctype_digit((string) $studentId) || !in_array((int) $studentId, $allowedIds, true)) {
                throw ValidationException::withMessages([
                    'grades' => 'يمكن تسجيل درجات طلاب هذه الشعبة فقط.',
                ]);
            }
            if ($score === null || $score === '') {
                continue; 
            }
            if ((float) $score > (float) $exam->max_grade) {
                throw ValidationException::withMessages([
                    'grades.' . $studentId => 'درجة الطالب يجب أن تكون بين صفر والدرجة العظمى (' . $exam->max_grade . ').',
                ]);
            }
            $updates[(int) $studentId] = $score;
        }

        DB::transaction(function () use ($exam, $updates) {
            foreach ($updates as $studentId => $score) {
                Grade::updateOrCreate(
                    ['exam_id' => $exam->id, 'student_id' => $studentId],
                    ['grade' => $score, 'recorded_date' => now()->toDateString()]
                );
            }
        });

        return redirect()->route('grades.index', $exam)
            ->with('success', 'تم حفظ الدرجات بنجاح.');
    }

    public function update(Request $request, Grade $grade)
    {
        // SECURITY: Teacher can only edit grades for their own sections
        if (session('role') === 'مدرس' && $grade->exam->section->instructor_id != session('user_id')) {
            abort(403, 'غير مصرح لك بتعديل هذه الدرجة.');
        }

        $request->validate(['grade' => 'required|numeric|min:0|decimal:0,2']);
        $exam = $grade->exam;
        
        if ((float) $request->grade > (float) $exam->max_grade) {
            throw ValidationException::withMessages([
                'grade' => 'لا يمكن أن تتجاوز الدرجة العظمى للامتحان.',
            ]);
        }
        
        $grade->update(['grade' => $request->grade, 'recorded_date' => now()->toDateString()]);
        return redirect()->route('grades.index', $exam)->with('success', 'تم تعديل الدرجة.');
    }

    public function destroy(Grade $grade)
    {
        // Only admins reach here based on routes
        $exam = $grade->exam;
        $grade->delete();
        return redirect()->route('grades.index', $exam)->with('success', 'تم حذف درجة الطالب.');
    }
}