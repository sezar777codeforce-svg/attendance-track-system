@extends('layouts.app')
{{-- 
    [DEVELOPMENT PROGRESS] - Phase 1 vs Phase 2: Smart UI (UX)
    Phase 1 (Basic): Displayed all sections. Error only appeared after form submission.
    Phase 2 (Advanced): Implemented inline logic to disable sections that are 
    full (@if($isFull)) or will cause the student to exceed the 18-hour limit 
    (@if($willExceedHours)). This prevents user errors before they happen.
--}}
@section('title', 'تفاصيل الطالب')

@section('content')
<div class="row justify-content-center mt-4">
    <div class="col-md-10">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0"><i class="bi bi-person-badge"></i> تفاصيل الطالب</h4>
                <span class="badge bg-light text-dark">ID: {{ $student->id }}</span>
            </div>
            
            <div class="card-body p-4">
                <div class="row">
                    <!-- الصورة -->
                    <div class="col-md-4 text-center mb-4 mb-md-0">
                        @if($student->photo)
                            <img src="{{ asset('storage/' . $student->photo) }}" alt="صورة" class="img-fluid rounded-circle shadow" style="width: 180px; height: 180px; object-fit: cover;">
                        @else
                            <div class="bg-secondary text-white rounded-circle d-flex justify-content-center align-items-center mx-auto shadow" style="width: 180px; height: 180px;">
                                <i class="bi bi-person-fill display-1"></i>
                            </div>
                        @endif
                        <h4 class="mt-3 fw-bold">{{ $student->full_name }}</h4>
                        <span class="badge bg-secondary fs-6">{{ $student->university_id }}</span>
                    </div>
                    
                    <!-- البيانات -->
                    <div class="col-md-8">
                        <table class="table table-borderless">
                            <tbody>
                                <tr>
                                    <th width="30%" class="text-muted"><i class="bi bi-card-list"></i> رقم الهوية:</th>
                                    <td>{{ $student->national_id }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted"><i class="bi bi-calendar"></i> تاريخ الميلاد:</th>
                                    <td>{{ $student->birth_date->format('Y-m-d') }} ({{ $student->age }} سنة)</td>
                                </tr>
                                <tr>
                                    <th class="text-muted"><i class="bi bi-phone"></i> رقم الهاتف:</th>
                                    <td>{{ $student->phone }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted"><i class="bi bi-envelope"></i> البريد الإلكتروني:</th>
                                    <td>{{ $student->email ?? 'غير مسجل' }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted"><i class="bi bi-building"></i> القسم:</th>
                                    <td>{{ $student->department->department_name }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted"><i class="bi bi-book"></i> السنة الدراسية:</th>
                                    <td>السنة {{ $student->academic_year }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted"><i class="bi bi-clock-history"></i> إجمالي الساعات المسجلة:</th>
                                    <td>
                                        @php
                                            $totalHours = $student->sections->sum(function($s) { return $s->course->credit_hours; });
                                        @endphp
                                        <span class="badge {{ $totalHours >= 18 ? 'bg-danger' : 'bg-info text-dark' }} px-3 py-2">
                                            {{ $totalHours }} / 18 ساعة
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="text-muted"><i class="bi bi-toggle-on"></i> الحالة:</th>
                                    <td>
                                        @if($student->status == 'active')
                                            <span class="badge bg-success px-3 py-2">مستمر</span>
                                        @elseif($student->status == 'suspended')
                                            <span class="badge bg-danger px-3 py-2">منقطع</span>
                                        @else
                                            <span class="badge bg-info text-dark px-3 py-2">متخرج</span>
                                        @endif
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <hr class="my-4">
                
                <!-- نموذج تسجيل الطالب في شعبة جديدة -->
                <div class="card bg-light border-0 mb-4 shadow-sm">
                    <div class="card-body">
                        <h6 class="fw-bold text-success mb-3"><i class="bi bi-plus-circle-fill"></i> تسجيل الطالب في شعبة جديدة</h6>
                        
                        {{-- تنبيه إذا كان الطالب غير مستمر --}}
                        @if($student->status !== 'active')
                            <div class="alert alert-warning py-2 mb-0">
                                <i class="bi bi-exclamation-triangle-fill"></i> لا يمكن تسجيل الطالب في الشعب لأن حالته الحالية هي ({{ $student->status == 'suspended' ? 'منقطع' : 'متخرج' }}). يجب أن يكون الطالب مستمراً للتسجيل.
                            </div>
                        @else
                            <form action="{{ route('students.enroll', $student->id) }}" method="POST" class="row g-3 align-items-center">
                                @csrf
                                <div class="col-md-8">
                                    <select name="section_id" class="form-select" required>
                                        <option value="">-- اختر الشعبة والمادة --</option>
                                        @foreach($availableSections as $sec)
                                            @php
                                                $availableSeats = $sec->capacity - $sec->students_count;
                                                $isFull = $availableSeats <= 0;
                                                
                                                // التحقق من تجاوز الساعات
                                                $willExceedHours = ($currentTotalHours + $sec->course->credit_hours) > 18;
                                            @endphp
                                            <option value="{{ $sec->id }}" {{ ($isFull || $willExceedHours) ? 'disabled' : '' }}>
                                                {{ $sec->course->course_name }} - {{ $sec->section_name }} 
                                                (المدرس: {{ $sec->instructor->name }}) 
                                                - السعة المتاحة: {{ $availableSeats }} من أصل {{ $sec->capacity }}
                                                @if($isFull)
                                                    ⚠️ (الشعبة ممتلئة)
                                                @elseif($willExceedHours)
                                                    ⚠️ (يتجاوز 18 ساعة)
                                                @endif
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <button type="submit" class="btn btn-success w-100"><i class="bi bi-check-circle"></i> تسجيل في الشعبة</button>
                                </div>
                            </form>
                        @endif
                    </div>
                </div>

                <!-- الشعب المسجل فيها الطالب -->
                <h5 class="fw-bold text-primary mb-3"><i class="bi bi-diagram-3"></i> الشعب المسجل فيها:</h5>
                <div class="table-responsive mb-4">
                    <table class="table table-bordered text-center align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>الشعبة</th>
                                <th>المادة</th>
                                <th>تاريخ التسجيل</th>
                                <th>الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($student->sections as $section)
                                <tr>
                                    <td>{{ $section->section_name }}</td>
                                    <td>{{ $section->course->course_name }}</td>
                                    <td>{{ \Carbon\Carbon::parse($section->pivot->registration_date)->format('Y-m-d') }}</td>
                                    <td>
                                        <!-- زر إلغاء التسجيل -->
                                        <form action="{{ route('students.dropSection', [$student->id, $section->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('هل أنت متأكد من إلغاء تسجيل الطالب من هذه الشعبة؟');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="إلغاء التسجيل">
                                                <i class="bi bi-x-circle"></i> إلغاء
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-muted">هذا الطالب غير مسجل في أي شعبة حتى الآن.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- ============================================== -->
                <!-- جدول درجات الطالب (الكتلة الخامسة) -->
                <!-- ============================================== -->
                <h5 class="fw-bold text-primary mb-3"><i class="bi bi-clipboard-check"></i> درجات الطالب في الامتحانات:</h5>
                <div class="table-responsive mb-4">
                    <table class="table table-bordered text-center align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>المادة</th>
                                <th>نوع الامتحان</th>
                                <th>تاريخ الامتحان</th>
                                <th>الدرجة</th>
                                <th>النتيجة</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($studentGrades as $grade)
                                <tr>
                                    <td>{{ $grade->exam->course->course_name }}</td>
                                    <td>{{ $grade->exam->examType->type_name }}</td>
                                    <td>{{ $grade->exam->exam_date->format('Y-m-d') }}</td>
                                    <td class="fw-bold">{{ $grade->grade }} / {{ $grade->exam->max_grade }}</td>
                                    <td>
                                        @if($grade->grade >= $grade->exam->min_grade)
                                            <span class="badge bg-success">ناجح</span>
                                        @else
                                            <span class="badge bg-danger">راسب</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-muted py-3">لم يتم رصد أي درجات لهذا الطالب حتى الآن.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- ============================================== -->
                <!-- جدول حضور الطالب (الكتلة الرابعة) -->
                <!-- ============================================== -->
                <h5 class="fw-bold text-primary mb-3"><i class="bi bi-calendar-check"></i> سجل حضور الطالب في المحاضرات:</h5>
                <div class="table-responsive">
                    <table class="table table-bordered text-center align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>المادة</th>
                                <th>عنوان المحاضرة</th>
                                <th>تاريخ المحاضرة</th>
                                <th>حالة الحضور</th>
                                <th>ملاحظات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($studentAttendances as $attendance)
                                <tr>
                                    <td>{{ $attendance->lecture->course->course_name }}</td>
                                    <td>{{ $attendance->lecture->title }}</td>
                                    <td>{{ $attendance->lecture->lecture_date->format('Y-m-d') }}</td>
                                    <td>
                                        @if($attendance->status == 'present')
                                            <span class="badge bg-success">حاضر</span>
                                        @elseif($attendance->status == 'absent')
                                            <span class="badge bg-danger">غائب</span>
                                        @elseif($attendance->status == 'late')
                                            <span class="badge bg-warning text-dark">متأخر</span>
                                        @else
                                            <span class="badge bg-info text-dark">معذور</span>
                                        @endif
                                    </td>
                                    <td>{{ $attendance->notes ?? '—' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-muted py-3">لم يتم تسجيل أي حضور لهذا الطالب حتى الآن.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
            
            <div class="card-footer bg-white d-flex justify-content-between p-3">
                <a href="{{ route('students.index') }}" class="btn btn-secondary px-4"><i class="bi bi-arrow-right"></i> عودة للقائمة</a>
                <a href="{{ route('students.edit', $student->id) }}" class="btn btn-warning px-4"><i class="bi bi-pencil-square"></i> تعديل البيانات</a>
            </div>
        </div>
    </div>
</div>
@endsection