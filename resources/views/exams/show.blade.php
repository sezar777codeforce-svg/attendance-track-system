@extends('layouts.app')

@section('title', $title)

@section('content')

@php
    $canManageExams = in_array(session('role'), [
        'مدير النظام',
        'مدير الامتحانات',
        'موظف الامتحانات',
        'شؤون الامتحانات'
    ], true);

    $isTeacher = session('role') === 'مدرس';
@endphp

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <h2 class="fw-bold text-primary">
        <i class="bi bi-clipboard-check"></i>
        تفاصيل الامتحان
    </h2>

    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('exams.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-right"></i> رجوع
        </a>

        {{-- Admins/Staff can edit the exam and enter grades --}}
        @if($canManageExams)
            <a href="{{ route('exams.edit', $exam) }}" class="btn btn-outline-primary">
                <i class="bi bi-pencil"></i> تعديل الامتحان
            </a>
            <a href="{{ route('grades.index', $exam) }}" class="btn btn-success">
                <i class="bi bi-pencil-square"></i> رصد الدرجات
            </a>
        {{-- Teachers can also enter grades, but NOT edit the exam itself --}}
        @elseif($isTeacher)
            <a href="{{ route('grades.index', $exam) }}" class="btn btn-success">
                <i class="bi bi-pencil-square"></i> رصد الدرجات
            </a>
        @endif
    </div>
</div>

@if($isTeacher)
    <div class="alert alert-info border-0 shadow-sm">
        <i class="bi bi-info-circle-fill"></i>
        أنت في وضع المدرس. يمكنك رصد وتعديل الدرجات لطلاب شعبتك، ولكن لا يمكنك تعديل بيانات الامتحان نفسه.
    </div>
@endif

{{-- Exam Information --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-dark text-white">معلومات الامتحان</div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4"><b>النوع:</b> {{ $exam->examType->type_name }}</div>
            <div class="col-md-4"><b>المادة:</b> {{ $exam->course->course_name }}</div>
            <div class="col-md-4"><b>الشعبة:</b> {{ $exam->section->section_name }}</div>
            <div class="col-md-4"><b>التاريخ:</b> {{ $exam->exam_date->format('Y-m-d') }}</div>
            <div class="col-md-4"><b>الوقت:</b> {{ substr($exam->exam_time, 0, 5) }}</div>
            <div class="col-md-4"><b>المدة:</b> {{ $exam->duration }} دقيقة</div>
            <div class="col-md-4"><b>القاعة:</b> {{ $exam->room }}</div>
            <div class="col-md-4"><b>الدرجة العظمى:</b> {{ $exam->max_grade }}</div>
            <div class="col-md-4"><b>درجة النجاح:</b> {{ $exam->min_grade }}</div>
        </div>
    </div>
</div>

{{-- Students and Grades --}}
<div class="card border-0 shadow-sm">
    <div class="card-header bg-dark text-white">الطلاب والدرجات المسجلة</div>
    <div class="table-responsive">
        <table class="table table-striped mb-0 text-center align-middle">
            <thead>
                <tr>
                    <th>الرقم الجامعي</th>
                    <th>اسم الطالب</th>
                    <th>الدرجة</th>
                    <th>الحالة</th>
                </tr>
            </thead>
            <tbody>
                @forelse($exam->section->students as $student)
                    @php $record = $gradesByStudent->get($student->id); @endphp
                    <tr>
                        <td>{{ $student->university_id }}</td>
                        <td>{{ $student->full_name }}</td>
                        <td>
                            @if($record)
                                {{ $record->grade }} / {{ $exam->max_grade }}
                            @else
                                <span class="text-muted">لم ترصد</span>
                            @endif
                        </td>
                        <td>
                            @if(!$record)
                                <span class="badge bg-secondary">غير مكتمل</span>
                            @elseif($record->grade >= $exam->min_grade)
                                <span class="badge bg-success">ناجح</span>
                            @else
                                <span class="badge bg-danger">راسب</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-muted py-4">لا يوجد طلاب مسجلون بهذه الشعبة.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection