
@extends('layouts.app')

@section('title', 'إضافة مستخدم جديد')

@section('content')
<div class="row justify-content-center mt-4">
    <div class="col-md-8">
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">
                    <i class="bi bi-person-plus-fill"></i>
                    إضافة مستخدم جديد
                </h4>
            </div>

            <div class="card-body p-4">
                <form
                    action="{{ route('users.store') }}"
                    method="POST"
                    enctype="multipart/form-data"
                >
                    @csrf

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">
                                الاسم الكامل <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                name="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name') }}"
                                minlength="3"
                                maxlength="100"
                                required
                            >

                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">
                                البريد الإلكتروني <span class="text-danger">*</span>
                            </label>

                            <input
                                type="email"
                                name="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email') }}"
                                required
                            >

                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">
                                رقم الهاتف <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                name="phone"
                                class="form-control @error('phone') is-invalid @enderror"
                                value="{{ old('phone') }}"
                                minlength="8"
                                maxlength="15"
                                pattern="[0-9]{8,15}"
                                inputmode="numeric"
                                required
                            >

                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">
                                الدور (Role) <span class="text-danger">*</span>
                            </label>

                            <select
                                name="role"
                                class="form-select @error('role') is-invalid @enderror"
                                required
                            >
                                <option value="">-- اختر الدور --</option>

                                @foreach($allowedRoles as $role)
                                    <option
                                        value="{{ $role }}"
                                        {{ old('role') == $role ? 'selected' : '' }}
                                    >
                                        {{ $role }}
                                    </option>
                                @endforeach
                            </select>

                            @error('role')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3" id="department-field">
                        <label class="form-label fw-bold">
                            القسم الأكاديمي
                            <span
                                class="text-danger"
                                id="department-required-mark"
                                style="display: none;"
                            >*</span>
                        </label>

                        <select
                            name="department_id"
                            id="department_id"
                            class="form-select @error('department_id') is-invalid @enderror"
                        >
                            <option value="">-- اختر القسم الأكاديمي --</option>

                            @foreach($departments as $department)
                                <option
                                    value="{{ $department->id }}"
                                    {{ old('department_id') == $department->id ? 'selected' : '' }}
                                >
                                    {{ $department->department_name }}
                                </option>
                            @endforeach
                        </select>

                        @error('department_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="text-muted">
                            اختيار القسم مطلوب للمدرس، واختياري لبقية الموظفين.
                        </small>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">
                                كلمة المرور <span class="text-danger">*</span>
                            </label>

                            <input
                                type="password"
                                name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                minlength="8"
                                required
                            >

                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">
                                تأكيد كلمة المرور <span class="text-danger">*</span>
                            </label>

                            <input
                                type="password"
                                name="password_confirmation"
                                class="form-control"
                                minlength="8"
                                required
                            >
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">
                            الصورة الشخصية (اختياري)
                        </label>

                        <input
                            type="file"
                            name="image"
                            class="form-control @error('image') is-invalid @enderror"
                            accept="image/png, image/jpeg"
                        >

                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('users.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-right"></i>
                            إلغاء والعودة
                        </a>

                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-save"></i>
                            حفظ المستخدم
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const roleSelect = document.querySelector('select[name="role"]');
    const departmentField = document.getElementById('department-field');
    const departmentSelect = document.getElementById('department_id');
    const requiredMark = document.getElementById('department-required-mark');

    if (!roleSelect || !departmentField || !departmentSelect || !requiredMark) {
        return;
    }

    function updateDepartmentField() {
        const role = roleSelect.value;

        const isStudent = role === 'طالب';
        const isSuperAdmin = role === 'مدير النظام';
        const isTeacher = role === 'مدرس';

        departmentField.style.display =
            (isStudent || isSuperAdmin) ? 'none' : 'block';

        departmentSelect.required = isTeacher;
        requiredMark.style.display = isTeacher ? 'inline' : 'none';

        if (isStudent || isSuperAdmin) {
            departmentSelect.value = '';
        }
    }

    roleSelect.addEventListener('change', updateDepartmentField);

    updateDepartmentField();
});
</script>
@endpush
