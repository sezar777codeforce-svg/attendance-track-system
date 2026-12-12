<?php

namespace App\Http\Controllers;

use App\Models\ExamType;
use App\Http\Requests\StoreExamTypeRequest;
use App\Http\Requests\UpdateExamTypeRequest;

class ExamTypeController extends Controller
{
    public function index()
    {
        $examTypes = ExamType::withCount('exams')->orderBy('id')->get();
        $title = 'إدارة أنواع الامتحانات';
        return view('exam_types.index', compact('examTypes', 'title'));
    }

    public function store(StoreExamTypeRequest $request)
    {
        ExamType::create($request->validated());
        return back()->with('success', 'تم إضافة نوع الامتحان.');
    }

    public function update(UpdateExamTypeRequest $request, ExamType $examType)
    {
        $examType->update($request->validated());
        return back()->with('success', 'تم تعديل نوع الامتحان.');
    }

    public function destroy(ExamType $examType)
    {
        if ($examType->exams()->exists()) {
            return back()->with('error', 'لا يمكن حذف نوع مستخدم في امتحانات موجودة.');
        }
        $examType->delete();
        return back()->with('success', 'تم حذف النوع.');
    }
}