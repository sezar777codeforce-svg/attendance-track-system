@extends('layouts.app')

@section('title', 'إضافة طالب جديد')

@section('content')
<div class="row justify-content-center mt-4">
    <div class="col-md-10">
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="bi bi-person-plus-fill"></i> إضافة طالب جديد</h4>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('students.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">الاسم الكامل <span class="text-danger">*</span></label>
                            <input type="text" name="full_name" class="form-control @error('full_name') is-invalid @enderror" value="{{ old('full_name') }}" required minlength="3" maxlength="100">
                            @error('full_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">الرقم الجامعي <span class="text-danger">*</span></label>
                            <input type="text" name="university_id" class="form-control @error('university_id') is-invalid @enderror" value="{{ old('university_id') }}" required maxlength="20">
                            @error('university_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">رقم الهوية الوطنية <span class="text-danger">*</span></label>
                            <input type="text" name="national_id" class="form-control @error('national_id') is-invalid @enderror" value="{{ old('national_id') }}" required maxlength="11" minlength="11" pattern="[0-9]{11}" inputmode="numeric" title="يجب أن يحتوي على 11 رقماً فقط">
                            @error('national_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">تاريخ الميلاد <span class="text-danger">*</span></label>
                            <input type="date" name="birth_date" class="form-control @error('birth_date') is-invalid @enderror" value="{{ old('birth_date') }}" required>
                            @error('birth_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">رقم الهاتف <span class="text-danger">*</span></label>
                            <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}" required minlength="8" maxlength="15" pattern="[0-9]{8,15}" inputmode="numeric" title="يجب أن يحتوي على أرقام فقط (8 إلى 15 رقماً)">
                            @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">البريد الإلكتروني (اختياري)</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" maxlength="100">
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">القسم <span class="text-danger">*</span></label>
                            <select name="department_id" class="form-select @error('department_id') is-invalid @enderror" required>
                                <option value="">-- اختر القسم --</option>
                                @foreach($departments as $dep)
                                    <option value="{{ $dep->id }}" {{ old('department_id') == $dep->id ? 'selected' : '' }}>{{ $dep->department_name }}</option>
                                @endforeach
                            </select>
                            @error('department_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">السنة الدراسية <span class="text-danger">*</span></label>
                            <select name="academic_year" class="form-select @error('academic_year') is-invalid @enderror" required>
                                <option value="">-- اختر السنة --</option>
                                <option value="1" {{ old('academic_year') == '1' ? 'selected' : '' }}>السنة الأولى</option>
                                <option value="2" {{ old('academic_year') == '2' ? 'selected' : '' }}>السنة الثانية</option>
                                <option value="3" {{ old('academic_year') == '3' ? 'selected' : '' }}>السنة الثالثة</option>
                                <option value="4" {{ old('academic_year') == '4' ? 'selected' : '' }}>السنة الرابعة</option>
                            </select>
                            @error('academic_year') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">الصورة الشخصية (اختياري)</label>
                            <input type="file" name="photo" class="form-control @error('photo') is-invalid @enderror" accept="image/png, image/jpeg">
                            @error('photo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <!-- حقل كلمة مرور الطالب الجديد -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">كلمة مرور حساب الطالب <span class="text-danger">*</span></label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required minlength="8">
                            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <small class="text-muted">سيستخدم الطالب رقمه الجامعي مع كلمة المرور هذه للدخول إلى النظام.</small>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('students.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-right"></i> إلغاء والعودة</a>
                        <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save"></i> حفظ الطالب</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection