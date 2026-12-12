@extends('layouts.app')

@section('title', 'تفاصيل المادة')

@section('content')
<div class="row justify-content-center mt-4">
    <div class="col-md-10"> <!-- Changed to 10 to fit the table better -->
        
        <!-- Course Details Card -->
        <div class="card shadow-sm border-0 rounded-4 mb-4">
            <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0"><i class="bi bi-book-half"></i> تفاصيل المادة</h4>
                <span class="badge bg-light text-dark">ID: {{ $course->id }}</span>
            </div>
            
            <div class="card-body p-4">
                <table class="table table-borderless">
                    <tbody>
                        <tr>
                            <th width="30%" class="text-muted"><i class="bi bi-journal-text"></i> اسم المادة:</th>
                            <td class="fw-bold fs-5">{{ $course->course_name }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted"><i class="bi bi-hash"></i> رمز المادة:</th>
                            <td><span class="badge bg-secondary">{{ $course->course_code }}</span></td>
                        </tr>
                        <tr>
                            <th class="text-muted"><i class="bi bi-clock"></i> عدد الساعات:</th>
                            <td>{{ $course->credit_hours }} ساعات</td>
                        </tr>
                        <tr>
                            <th class="text-muted"><i class="bi bi-building"></i> القسم:</th>
                            <td>{{ $course->department->department_name }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted"><i class="bi bi-person-badge"></i> المدرس:</th>
                            <td>{{ $course->instructor->name }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted"><i class="bi bi-calendar-event"></i> الفصل الدراسي:</th>
                            <td>{{ $course->semester->semester_name }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted"><i class="bi bi-link-45deg"></i> المتطلب السابق:</th>
                            <td>{{ $course->prerequisite ? $course->prerequisite->course_name : 'لا يوجد' }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted"><i class="bi bi-toggle-on"></i> الحالة:</th>
                            <td>
                                @if($course->status == 'active')
                                    <span class="badge bg-success px-3 py-2">مفعلة</span>
                                @else
                                    <span class="badge bg-danger px-3 py-2">معطلة</span>
                                @endif
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            <div class="card-footer bg-white d-flex justify-content-between p-3">
                <a href="{{ route('courses.index') }}" class="btn btn-secondary px-4"><i class="bi bi-arrow-right"></i> عودة للقائمة</a>
                <a href="{{ route('courses.edit', $course->id) }}" class="btn btn-warning px-4"><i class="bi bi-pencil-square"></i> تعديل المادة</a>
            </div>
        </div>

        <!-- 👇 NEW SECTION: MANAGE SECTIONS 👇 -->
        @if(in_array(session('role'), ['مدير النظام', 'مدير المواد', 'موظف المواد']))
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0"><i class="bi bi-diagram-3"></i> إدارة الشعب (Sections)</h5>
            </div>
            <div class="card-body p-4">
                
                <!-- Add Section Form -->
                <h6 class="fw-bold mb-3 text-primary">إضافة شعبة جديدة</h6>
                <form action="{{ route('courses.storeSection', $course->id) }}" method="POST" class="row g-3 mb-4 bg-light p-3 rounded border">
                    @csrf
                    <div class="col-md-4">
                        <label class="form-label fw-bold">اسم الشعبة <span class="text-danger">*</span></label>
                        <input type="text" name="section_name" class="form-control @error('section_name') is-invalid @enderror" value="{{ old('section_name') }}" required maxlength="50" placeholder="مثال: Section A">
                        @error('section_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">الفصل الدراسي <span class="text-danger">*</span></label>
                        <select name="semester_id" class="form-select @error('semester_id') is-invalid @enderror" required>
                            <option value="">-- اختر الفصل --</option>
                            @foreach($semesters as $sem)
                                <option value="{{ $sem->id }}" {{ old('semester_id', $course->semester_id) == $sem->id ? 'selected' : '' }}>{{ $sem->semester_name }}</option>
                            @endforeach
                        </select>
                        @error('semester_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">السعة <span class="text-danger">*</span></label>
                        <input type="number" name="capacity" class="form-control @error('capacity') is-invalid @enderror" value="{{ old('capacity', 30) }}" required min="1">
                        @error('capacity') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-1 d-flex align-items-end">
                        <button type="submit" class="btn btn-success w-100" title="إضافة"><i class="bi bi-plus-lg"></i></button>
                    </div>
                </form>

                <!-- List Existing Sections -->
                <h6 class="fw-bold mb-3 text-primary mt-4">الشعب الحالية لهذه المادة</h6>
                <div class="table-responsive">
                    <table class="table table-bordered text-center align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>اسم الشعبة</th>
                                <th>المدرس</th>
                                <th>الفصل</th>
                                <th>السعة</th>
                                <th>الطلاب المسجلين</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($course->sections as $section)
                                <tr>
                                    <td class="fw-bold">{{ $section->section_name }}</td>
                                    <td>{{ $section->instructor->name }}</td>
                                    <td>{{ $section->semester->semester_name }}</td>
                                    <td>{{ $section->capacity }}</td>
                                    <td><span class="badge bg-primary">{{ $section->students()->count() }} طالب</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-muted py-3">لا توجد شعب لهذه المادة حتى الآن.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
        @endif
        <!-- 👆 END OF NEW SECTION 👆 -->

    </div>
</div>
@endsection