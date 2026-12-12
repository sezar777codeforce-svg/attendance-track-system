<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lecture;
use App\Models\Attendance;
use App\Http\Requests\StoreAttendanceRequest;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    // عرض شاشة تسجيل الحضور (قائمة طلاب الشعبة)
    public function index($lecture_id)
    {
        $lecture = Lecture::with(['section.students', 'attendances'])->findOrFail($lecture_id);
        
        // جلب سجلات الحضور الحالية لهذه المحاضرة (إن وجدت)
        $attendances = $lecture->attendances->keyBy('student_id');
        
        $title = 'تسجيل الحضور: ' . $lecture->title;
        return view('attendance.index', compact('lecture', 'attendances', 'title'));
    }

    // حفظ أو تحديث الحضور
    public function store(StoreAttendanceRequest $request, $lecture_id)
    {
        $lecture = Lecture::findOrFail($lecture_id);

        $validated = $request->validated();

        $allowedStudentIds = $lecture->section->students->pluck('id')->toArray();

        foreach ($validated['statuses'] as $studentId => $status) {
            // التحقق من أن الطالب ينتمي لهذه الشعبة
            if (!in_array($studentId, $allowedStudentIds)) {
                continue; // تجاهل أي طالب غير مسجل في الشعبة
            }

            // التحقق من وجود سجل سابق
            $existingAttendance = Attendance::where('lecture_id', $lecture->id)
                                            ->where('student_id', $studentId)
                                            ->first();

            // جلب الملاحظات إن وجدت
            $notes = $request->input('notes.' . $studentId) ?? null;

            if ($existingAttendance) {
                // التحقق من قاعدة الـ 24 ساعة
                if (Carbon::parse($existingAttendance->recorded_at)->diffInHours(Carbon::now()) > 24) {
                    return redirect()->back()->with('error', 'لا يمكن تعديل الحضور بعد مرور 24 ساعة من تسجيله.');
                }
                
                // تحديث السجل
                $existingAttendance->update([
                    'status' => $status, 
                    'notes' => $notes,
                    'recorded_at' => Carbon::now()
                ]);
            } else {
                // إنشاء سجل جديد
                Attendance::create([
                    'lecture_id' => $lecture->id,
                    'student_id' => $studentId,
                    'status' => $status,
                    'notes' => $notes,
                    'recorded_at' => Carbon::now(),
                ]);
            }
        }

        return redirect()->route('lectures.show', $lecture->id)->with('success', 'تم حفظ سجل الحضور بنجاح.');
    }

    // تقرير الغياب (للمدير فقط)
    public function report(Request $request)
    {
        $sections = \App\Models\Section::with('course')->get();
        $reportData = [];
        $selectedSection = null;

        // إذا تم تمرير الشعبة في الرابط، نستخدمها مباشرة
        if ($request->filled('section_id')) {
            $request->validate([
                'section_id' => 'required|exists:sections,id'
            ]);

            $selectedSection = \App\Models\Section::with(['students'])->findOrFail($request->section_id);
            $totalLectures = Lecture::where('section_id', $selectedSection->id)->count();

            if ($totalLectures > 0) {
                foreach ($selectedSection->students as $student) {
                    $absences = Attendance::where('student_id', $student->id)
                                          ->whereIn('lecture_id', function($q) use ($selectedSection) {
                                              $q->select('id')->from('lectures')->where('section_id', $selectedSection->id);
                                          })
                                          ->where('status', 'absent')
                                          ->count();
                    
                    $absencePercentage = round(($absences / $totalLectures) * 100, 2);
                    
                    $reportData[] = [
                        'student' => $student,
                        'absences' => $absences,
                        'percentage' => $absencePercentage,
                        'is_warning' => $absencePercentage > 25,
                    ];
                }
            }
        }

        $title = 'تقرير الغياب';
        return view('attendance.report', compact('sections', 'selectedSection', 'reportData', 'title'));
    }
}