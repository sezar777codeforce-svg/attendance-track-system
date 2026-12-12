
@extends('layouts.app')

@section('title', 'تعديل بيانات المستخدم')

@section('content')
<div class="row justify-content-center mt-4">
    <div class="col-md-8">
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header bg-warning text-dark">
                <h4 class="mb-0">
                    <i class="bi bi-pencil-square"></i>
                    تعديل بيانات: {{ $user->name }}
                </h4>
            </div>

            <div class="card-body p-4">
                <form
                    action="{{ route('users.update', $user->id) }}"
                    method="POST"
                    enctype="multipart/form-data"
                >
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">
                                الاسم الكامل <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                name="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $user->name) }}"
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
                                value="{{ old('email', $user->email) }}"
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
                                value="{{ old('phone', $user->phone) }}"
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
                                @foreach($allowedRoles as $role)
                                    <option
                                        value="{{ $role }}"
                                        {{ old('role', $user->role) == $role ? 'selected' : '' }}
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
                                    {{ old('department_id', $user->department_id ?? '') == $department->id ? 'selected' : '' }}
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

                    <div class="mb-4">
                        <label class="form-label fw-bold">
                            تحديث الصورة الشخصية (اختياري)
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

                    <div class="d-flex justify-content-between mt-3">
                        <a href="{{ route('users.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-right"></i>
                            إلغاء
                        </a>

                        <button type="submit" class="btn btn-warning px-4 fw-bold">
                            <i class="bi bi-save"></i>
                            تحديث البيانات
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
