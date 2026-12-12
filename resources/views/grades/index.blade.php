@extends('layouts.app')

@section('title', $title)

@section('content')

@php
    // Added 'مدرس' so teachers can see the form and inputs
    $canManageGrades = in_array(session('role'), [
        'مدير النظام',
        'مدير الامتحانات',
        'موظف الامتحانات',
        'شؤون الامتحانات',
        'مدرس' 
    ], true);

    $isSystemAdmin = session('role') === 'مدير النظام';

    // If they can manage, we show the delete column (but only admin sees the button)
    $columnCount = $canManageGrades ? 6 : 5;
@endphp

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <h2 class="fw-bold text-primary mb-0">
        <i class="bi bi-pencil-square"></i> رصد درجات الامتحان
    </h2>

    <a href="{{ route('exams.show', $exam) }}" class="btn btn-secondary">
        <i class="bi bi-arrow-right"></i> عودة للتفاصيل
    </a>
</div>

<p class="text-muted">
    {{ $exam->course->course_name }} —
    {{ $exam->section->section_name }} |
    {{ $exam->examType->type_name }} |
    الدرجة العظمى: <b>{{ $exam->max_grade }}</b>
</p>

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="alert alert-info shadow-sm border-0">
    <i class="bi bi-info-circle-fill"></i>
    اترك الحقل فارغاً للطلاب الذين لم تُرصد درجاتهم بعد. أدخل <b>0</b> لدرجة صفر فعلية.
</div>

<div class="card shadow-sm border-0 rounded-3">
    <div class="card-body p-0">

        @if($canManageGrades)
            <form method="POST" action="{{ route('grades.store', $exam) }}">
                @csrf
        @endif

        <div class="table-responsive">
            <table class="table table-hover text-center align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>الرقم الجامعي</th>
                        <th>اسم الطالب</th>
                        <th>الدرجة</th>
                        <th>تاريخ الرصد</th>
                        <th>النتيجة</th>
                        @if($canManageGrades)
                            <th>حذف</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($exam->section->students as $student)
                        @php
                            $record = $gradesByStudent->get($student->id);
                        @endphp
                        <tr>
                            <td>{{ $student->university_id }}</td>
                            <td class="fw-bold">{{ $student->full_name }}</td>
                            <td>
                                @if($canManageGrades)
                                    <input
                                        class="form-control mx-auto @error('grades.'.$student->id) is-invalid @enderror"
                                        style="max-width: 140px"
                                        aria-label="درجة {{ $student->full_name }}"
                                        type="number"
                                        name="grades[{{ $student->id }}]"
                                        min="0"
                                        max="{{ $exam->max_grade }}"
                                        step="0.01"
                                        value="{{ old('grades.'.$student->id, $record?->grade) }}"
                                        placeholder="غير مرصودة"
                                    >
                                    @error('grades.'.$student->id)
                                        <div class="invalid-feedback text-center">{{ $message }}</div>
                                    @enderror
                                @elseif($record)
                                    <span class="badge bg-primary fs-6">{{ $record->grade }} / {{ $exam->max_grade }}</span>
                                @else
                                    <span class="text-muted">غير مرصودة</span>
                                @endif
                            </td>
                            <td>{{ $record?->recorded_date?->format('Y-m-d') ?? '—' }}</td>
                            <td>
                                @if(!$record)
                                    —
                                @elseif($record->grade >= $exam->min_grade)
                                    <span class="badge bg-success">ناجح</span>
                                @else
                                    <span class="badge bg-danger">راسب</span>
                                @endif
                            </td>
                            @if($canManageGrades)
                                <td>
                                    {{-- Only System Admin sees the delete button --}}
                                    @if($record && $isSystemAdmin)
                                        <button
                                            form="delete-grade-{{ $record->id }}"
                                            type="submit"
                                            class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm('حذف درجة هذا الطالب؟')"
                                        >
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    @else
                                        —
                                    @endif
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $columnCount }}" class="text-muted py-5">لا يوجد طلاب مسجلون بالشعبة.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($canManageGrades)
            <div class="card-footer bg-white text-end p-3">
                <button class="btn btn-primary px-4" type="submit" @disabled($exam->section->students->isEmpty())>
                    <i class="bi bi-save"></i> حفظ جميع الدرجات
                </button>
            </div>
            </form>
        @endif

        @if($isSystemAdmin)
            @foreach($exam->grades as $record)
                <form id="delete-grade-{{ $record->id }}" method="POST" action="{{ route('grades.destroy', $record) }}" class="d-none">
                    @csrf
                    @method('DELETE')
                </form>
            @endforeach
        @endif

    </div>
</div>

@endsection