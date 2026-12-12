
@extends('layouts.app')

@section('title', 'تعديل المادة')

@section('content')
<div class="row justify-content-center mt-4">
    <div class="col-md-10">
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header bg-warning text-dark">
                <h4 class="mb-0">
                    <i class="bi bi-pencil-square"></i>
                    تعديل المادة: {{ $course->course_name }}
                </h4>
            </div>

            <div class="card-body p-4">
                <form action="{{ route('courses.update', $course->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">
                                اسم المادة <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                name="course_name"
                                class="form-control @error('course_name') is-invalid @enderror"
                                value="{{ old('course_name', $course->course_name) }}"
                                minlength="2"
                                maxlength="100"
                                required
                            >

                            @error('course_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">
                                رمز المادة <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                name="course_code"
                                class="form-control @error('course_code') is-invalid @enderror"
                                value="{{ old('course_code', $course->course_code) }}"
                                minlength="2"
                                maxlength="20"
                                required
                            >

                            @error('course_code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">
                                عدد الساعات <span class="text-danger">*</span>
                            </label>

                            <input
                                type="number"
                                name="credit_hours"
                                class="form-control @error('credit_hours') is-invalid @enderror"
                                value="{{ old('credit_hours', $course->credit_hours) }}"
                                min="1"
                                max="6"
                                step="1"
                                required
                            >

                            @error('credit_hours')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">
                                القسم <span class="text-danger">*</span>
                            </label>

                            <select
                                name="department_id"
                                class="form-select @error('department_id') is-invalid @enderror"
                                required
                            >
                                @foreach($departments as $dep)
                                    <option
                                        value="{{ $dep->id }}"
                                        {{ old('department_id', $course->department_id) == $dep->id ? 'selected' : '' }}
                                    >
                                        {{ $dep->department_name }}
                                    </option>
                                @endforeach
                            </select>

                            @error('department_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">
                                المدرس <span class="text-danger">*</span>
                            </label>

                            <select
                                name="instructor_id"
                                class="form-select @error('instructor_id') is-invalid @enderror"
                                required
                            >
                                @foreach($instructors as $inst)
                                    <option
                                        value="{{ $inst->id }}"
                                        {{ old('instructor_id', $course->instructor_id) == $inst->id ? 'selected' : '' }}
                                    >
                                        {{ $inst->name }}
                                    </option>
                                @endforeach
                            </select>

                            @error('instructor_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">
                                الفصل الدراسي <span class="text-danger">*</span>
                            </label>

                            <select
                                name="semester_id"
                                class="form-select @error('semester_id') is-invalid @enderror"
                                required
                            >
                                @foreach($semesters as $sem)
                                    <option
                                        value="{{ $sem->id }}"
                                        {{ old('semester_id', $course->semester_id) == $sem->id ? 'selected' : '' }}
                                    >
                                        {{ $sem->semester_name }}
                                    </option>
                                @endforeach
                            </select>

                            @error('semester_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">
                                السنة الدراسية <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                name="academic_year"
                                class="form-control @error('academic_year') is-invalid @enderror"
                                value="{{ old('academic_year', $course->academic_year) }}"
                                maxlength="20"
                                required
                            >

                            @error('academic_year')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">
                                المتطلب السابق (اختياري)
                            </label>

                            <select
                                name="prerequisite_id"
                                class="form-select @error('prerequisite_id') is-invalid @enderror"
                            >
                                <option value="">-- لا يوجد --</option>

                                @foreach($prerequisites as $pre)
                                    <option
                                        value="{{ $pre->id }}"
                                        {{ old('prerequisite_id', $course->prerequisite_id) == $pre->id ? 'selected' : '' }}
                                    >
                                        {{ $pre->course_name }}
                                    </option>
                                @endforeach
                            </select>

                            @error('prerequisite_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">
                            وصف المادة (اختياري)
                        </label>

                        <textarea
                            name="description"
                            class="form-control @error('description') is-invalid @enderror"
                            rows="3"
                        >{{ old('description', $course->description) }}</textarea>

                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('courses.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-right"></i>
                            إلغاء
                        </a>

                        <button type="submit" class="btn btn-warning px-4 fw-bold">
                            <i class="bi bi-save"></i>
                            تحديث المادة
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
