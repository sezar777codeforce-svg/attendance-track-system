@extends('layouts.app')

@section('title', 'لوحة التحكم الرئيسية')

@section('content')

{{-- ========================================== --}}
{{-- 1. واجهة الطالب (تظهر فقط إذا كان المستخدم طالباً) --}}
{{-- ========================================== --}}
@if(session('role') == 'طالب')
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-warning text-dark shadow-lg border-0 rounded-4">
                <div class="card-body p-5 text-center">
                    <h1 class="display-4 fw-bold"><i class="bi bi-mortarboard-fill"></i> بوابة الطالب</h1>
                    <p class="lead mb-0">مرحباً بك، {{ $studentData->full_name ?? session('username') }}</p>
                    <hr class="my-4 bg-dark opacity-25">
                    <div class="d-flex justify-content-center gap-3 flex-wrap">
                        <span class="badge bg-dark text-white fs-6 p-3 rounded-pill">
                            <i class="bi bi-hash"></i> الرقم الجامعي: {{ $studentData->university_id ?? 'غير مرتبط' }}
                        </span>
                        <span class="badge bg-dark text-white fs-6 p-3 rounded-pill">
                            <i class="bi bi-building"></i> القسم: {{ $studentData->department->department_name ?? 'غير محدد' }}
                        </span>
                        <span class="badge bg-dark text-white fs-6 p-3 rounded-pill">
                            <i class="bi bi-clock-history"></i> الساعات المسجلة: {{ $studentTotalHours }} / 18
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- جدول مواد الطالب -->
    <div class="card shadow-sm border-0 rounded-4 mt-4">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0"><i class="bi bi-journal-bookmark-fill"></i> المواد المسجل فيها (الشعب)</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 text-center align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>المادة</th>
                            <th>الشعبة</th>
                            <th>المدرس</th>
                            <th>عدد الساعات</th>
                            <th>تاريخ التسجيل</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse(($studentData->sections ?? []) as $section)
                            <tr>
                                <td class="fw-bold">{{ $section->course->course_name }}</td>
                                <td><span class="badge bg-primary">{{ $section->section_name }}</span></td>
                                <td>{{ $section->instructor->name }}</td>
                                <td>{{ $section->course->credit_hours }}</td>
                                <td>{{ \Carbon\Carbon::parse($section->pivot->registration_date)->format('Y-m-d') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-muted py-4">لم يتم تسجيلك في أي مادة حتى الآن. يرجى مراجعة شؤون الطلاب.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- جدول محاضرات الطالب وحضوره -->
    <div class="card shadow-sm border-0 rounded-4 mt-4">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0"><i class="bi bi-calendar-check"></i> سجل المحاضرات والحضور</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 text-center align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>المادة</th>
                            <th>عنوان المحاضرة</th>
                            <th>التاريخ</th>
                            <th>حالة الحضور</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $studentSectionIds = $studentData ? $studentData->sections->pluck('id')->toArray() : [];
                            $studentLectures = \App\Models\Lecture::with('course')->whereIn('section_id', $studentSectionIds)->orderByDesc('lecture_date')->get();
                        @endphp
                        @forelse($studentLectures as $lecture)
                            @php
                                $attendance = \App\Models\Attendance::where('lecture_id', $lecture->id)
                                                ->where('student_id', $studentData->id)
                                                ->first();
                            @endphp
                            <tr>
                                <td class="fw-bold">{{ $lecture->course->course_name }}</td>
                                <td>{{ $lecture->title }}</td>
                                <td>{{ $lecture->lecture_date->format('Y-m-d') }}</td>
                                <td>
                                    @if(!$attendance)
                                        <span class="badge bg-secondary">لم يسجل بعد</span>
                                    @elseif($attendance->status == 'present')
                                        <span class="badge bg-success">حاضر</span>
                                    @elseif($attendance->status == 'absent')
                                        <span class="badge bg-danger">غائب</span>
                                    @elseif($attendance->status == 'late')
                                        <span class="badge bg-warning text-dark">متأخر</span>
                                    @else
                                        <span class="badge bg-info text-dark">معذور</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-muted py-4">لا توجد محاضرات مسجلة حتى الآن.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- درجات الطالب --}}
    <div class="card shadow-sm border-0 rounded-4 mt-4">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0"><i class="bi bi-clipboard-check"></i> درجاتي في الامتحانات</h5>
        </div>
        <div class="card-body p-0"><div class="table-responsive">
            <table class="table table-hover mb-0 text-center align-middle">
                <thead class="table-light"><tr><th>المادة</th><th>الشعبة</th><th>النوع</th><th>التاريخ</th><th>الدرجة</th><th>النتيجة</th></tr></thead>
                <tbody>
                    @forelse($studentGrades as $record)
                        <tr>
                            <td>{{ $record->exam->course->course_name }}</td>
                            <td>{{ $record->exam->section->section_name }}</td>
                            <td>{{ $record->exam->examType->type_name }}</td>
                            <td>{{ $record->exam->exam_date->format('Y-m-d') }}</td>
                            <td class="fw-bold">{{ $record->grade }} / {{ $record->exam->max_grade }}</td>
                            <td><span class="badge {{ $record->grade >= $record->exam->min_grade ? 'bg-success' : 'bg-danger' }}">{{ $record->grade >= $record->exam->min_grade ? 'ناجح' : 'راسب' }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-muted py-4">لم تُرصد لك أي درجات حتى الآن.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div></div>
    </div>

{{-- ========================================== --}}
{{-- 2. واجهة الإداريين (المدير والموظف والمدرس) --}}
{{-- ========================================== --}}
@else
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-primary text-white shadow-lg border-0 rounded-4">
                <div class="card-body p-5 text-center">
                    <h1 class="display-4 fw-bold"><i class="bi bi-speedometer2"></i> لوحة التحكم</h1>
                    <p class="lead mb-0">مرحباً بك في نظام AttendanceTrack</p>
                    <hr class="my-4 bg-white opacity-50">
                    <div class="d-flex justify-content-center gap-3">
                        <span class="badge bg-light text-primary fs-6 p-3 rounded-pill">
                            <i class="bi bi-person-badge"></i> مرحباً: {{ session('username') }}
                        </span>
                        <span class="badge bg-light text-primary fs-6 p-3 rounded-pill">
                            <i class="bi bi-shield-check"></i> دورك: {{ session('role') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- بطاقات إحصائية -->
    <div class="row g-4 mt-2">
        <div class="col-md-3">
            <div class="card shadow-sm border-0 border-start border-4 border-primary h-100 rounded-3">
                <div class="card-body">
                    <h6 class="text-muted mb-1">إجمالي المستخدمين</h6>
                    <h3 class="mb-0 fw-bold">{{ $totalUsers }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 border-start border-4 border-success h-100 rounded-3">
                <div class="card-body">
                    <h6 class="text-muted mb-1">الحسابات النشطة</h6>
                    <h3 class="mb-0 fw-bold">{{ $activeUsers }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 border-start border-4 border-warning h-100 rounded-3">
                <div class="card-body">
                    <h6 class="text-muted mb-1">الحسابات المعطلة</h6>
                    <h3 class="mb-0 fw-bold">{{ $inactiveUsers }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 border-start border-4 border-info h-100 rounded-3">
                <div class="card-body">
                    <h6 class="text-muted mb-1">الأدوار</h6>
                    <h3 class="mb-0 fw-bold">{{ $rolesCount }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- أزرار الإدارة (ديناميكية حسب الدور) -->
    <div class="row mt-5">
        <div class="col-12 text-center d-flex justify-content-center gap-3 flex-wrap">

            {{-- Block 1: Users --}}
            @if(in_array(session('role'), ['مدير النظام', 'مدير المستخدمين', 'موظف المستخدمين']))
                <a href="{{ route('users.index') }}" class="btn btn-outline-primary btn-lg px-5 rounded-pill shadow-sm">
                    <i class="bi bi-people-fill"></i> إدارة المستخدمين
                </a>
            @endif

            {{-- Block 2: Courses --}}
            @if(in_array(session('role'), ['مدير النظام', 'مدير المواد', 'موظف المواد']))
                <a href="{{ route('courses.index') }}" class="btn btn-outline-success btn-lg px-5 rounded-pill shadow-sm">
                    <i class="bi bi-book-fill"></i> إدارة المواد
                </a>
            @endif

            {{-- Block 3: Students (includes legacy شؤون الطلاب) --}}
            @if(in_array(session('role'), ['مدير النظام', 'مدير الطلاب', 'موظف الطلاب', 'شؤون الطلاب']))
                <a href="{{ route('students.index') }}" class="btn btn-outline-warning btn-lg px-5 rounded-pill shadow-sm">
                    <i class="bi bi-person-video3"></i> إدارة الطلاب
                </a>
            @endif

            {{-- Block 4: Lectures (includes legacy شؤون الطلاب + teacher view-only) --}}
            @if(in_array(session('role'), ['مدير النظام', 'مدير المحاضرات', 'موظف المحاضرات', 'شؤون الطلاب', 'مدرس']))
                <a href="{{ route('lectures.index') }}" class="btn btn-outline-dark btn-lg px-5 rounded-pill shadow-sm">
                    <i class="bi bi-calendar-event-fill"></i> إدارة المحاضرات
                </a>
            @endif

            {{-- Block 5: Exams (includes legacy شؤون الامتحانات + teacher view-only) --}}
            @if(in_array(session('role'), ['مدير النظام', 'مدير الامتحانات', 'موظف الامتحانات', 'شؤون الامتحانات', 'مدرس']))
                <a href="{{ route('exams.index') }}" class="btn btn-outline-info btn-lg px-5 rounded-pill shadow-sm">
                    <i class="bi bi-clipboard-check"></i> إدارة الامتحانات
                </a>
            @endif

        </div>
    </div>
@endif

@endsection