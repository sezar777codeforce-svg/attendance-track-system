@extends('layouts.app')
@section('title', $title)
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold text-primary mb-0"><i class="bi bi-tags-fill"></i> إدارة أنواع الامتحانات</h2>
    <a href="{{ route('exams.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-right"></i> عودة للامتحانات</a>
</div>

@if($errors->any())
    <div class="alert alert-danger shadow-sm border-0">
        <ul class="mb-0">@foreach($errors->all() as $error)<li><i class="bi bi-exclamation-circle"></i> {{ $error }}</li>@endforeach</ul>
    </div>
@endif
@if(session('success'))
    <div class="alert alert-success shadow-sm border-0"><i class="bi bi-check-circle"></i> {{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger shadow-sm border-0"><i class="bi bi-exclamation-triangle"></i> {{ session('error') }}</div>
@endif

<!-- إضافة نوع جديد -->
<div class="card shadow-sm border-0 mb-4 rounded-3">
    <div class="card-body p-4">
        <form action="{{ route('exam-types.store') }}" method="POST">
            @csrf
            <label class="form-label fw-bold">إضافة نوع امتحان جديد</label>
            <div class="input-group">
                <input class="form-control @error('type_name') is-invalid @enderror" name="type_name" maxlength="50" value="{{ old('type_name') }}" placeholder="مثلاً: عملي، شفهي، نهائي..." required>
                <button type="submit" class="btn btn-primary px-4"><i class="bi bi-plus-lg"></i> إضافة</button>
            </div>
            @error('type_name') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </form>
    </div>
</div>

<!-- التنبيه الجديد -->
<div class="alert alert-info border-0 shadow-sm">
    <i class="bi bi-info-circle-fill"></i> <strong>ملاحظة:</strong> لا يمكن حذف نوع امتحان مرتبط بامتحانات مسجلة في النظام. (الأزرار الباهتة تعني أن النوع مرتبط بامتحانات).
</div>

<!-- جدول الأنواع -->
<div class="card shadow-sm border-0 rounded-3">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover text-center align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>اسم النوع</th>
                        <th>الامتحانات المرتبطة</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($examTypes as $type)
                    <tr>
                        <td class="fw-bold fs-5">{{ $type->type_name }}</td>
                        <td><span class="badge bg-info text-dark px-3 py-2">{{ $type->exams_count }} امتحان</span></td>
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                <!-- زر التعديل يفتح نافذة منبثقة -->
                                <button type="button" class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#editTypeModal{{ $type->id }}" title="تعديل">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                
                                <!-- نموذج الحذف -->
                                <form method="POST" action="{{ route('exam-types.destroy', $type) }}" onsubmit="return confirm('حذف نوع الامتحان؟')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" @disabled($type->exams_count > 0) title="حذف"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>

                            <!-- النافذة المنبثقة (Modal) للتعديل -->
                            <div class="modal fade" id="editTypeModal{{ $type->id }}" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content text-start border-0 shadow">
                                        <div class="modal-header bg-warning text-dark">
                                            <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square"></i> تعديل نوع الامتحان</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form method="POST" action="{{ route('exam-types.update', $type) }}">
                                            @csrf @method('PUT')
                                            <div class="modal-body p-4">
                                                <label class="form-label fw-bold">اسم النوع</label>
                                                <input class="form-control form-control-lg @error('type_name') is-invalid @enderror" name="type_name" value="{{ $type->type_name }}" required maxlength="50">
                                                @error('type_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                            </div>
                                            <div class="modal-footer bg-light">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                                                <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> حفظ التعديلات</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <!-- نهاية النافذة المنبثقة -->

                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection