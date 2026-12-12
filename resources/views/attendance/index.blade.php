@extends('layouts.app')

@section('title', 'تسجيل الحضور')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold text-primary mb-0"><i class="bi bi-person-check-fill"></i> تسجيل الحضور: {{ $lecture->title }}</h2>
    <a href="{{ route('lectures.show', $lecture->id) }}" class="btn btn-secondary"><i class="bi bi-arrow-right"></i> عودة للتفاصيل</a>
</div>

<div class="alert alert-info shadow-sm border-0">
    <i class="bi bi-info-circle-fill"></i> <strong>ملاحظة:</strong> لا يمكن تعديل سجلات الحضور بعد مرور 24 ساعة من تسجيلها.
</div>

@if($errors->any())
    <div class="alert alert-danger shadow-sm border-0">
        <ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif

<div class="card shadow-sm border-0 rounded-3">
    <div class="card-body p-0">
        <form action="{{ route('attendance.store', $lecture->id) }}" method="POST">
            @csrf
            <div class="table-responsive">
                <table class="table table-hover text-center align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>الرقم الجامعي</th>
                            <th>اسم الطالب</th>
                            <th>حالة الحضور</th>
                            <th>ملاحظات (اختياري)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($lecture->section->students as $student)
                            @php $currentStatus = $attendances->get($student->id)?->status ?? 'present'; @endphp
                            <tr>
                                <td>{{ $student->university_id }}</td>
                                <td class="fw-bold">{{ $student->full_name }}</td>
                                <td>
                                    <select name="statuses[{{ $student->id }}]" class="form-select form-select-sm mx-auto @error('statuses.'.$student->id) is-invalid @enderror" style="max-width: 150px;" required>
                                        <option value="present" {{ $currentStatus == 'present' ? 'selected' : '' }}>حاضر</option>
                                        <option value="absent" {{ $currentStatus == 'absent' ? 'selected' : '' }}>غائب</option>
                                        <option value="late" {{ $currentStatus == 'late' ? 'selected' : '' }}>متأخر</option>
                                        <option value="excused" {{ $currentStatus == 'excused' ? 'selected' : '' }}>معذور</option>
                                    </select>
                                </td>
                                <td>
                                    <input type="text" name="notes[{{ $student->id }}]" class="form-control form-control-sm @error('notes.'.$student->id) is-invalid @enderror" placeholder="ملاحظة..." value="{{ $attendances->get($student->id)?->notes ?? '' }}" maxlength="255">
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-muted py-4">لا يوجد طلاب مسجلون في هذه الشعبة.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($lecture->section->students->isNotEmpty())
                <div class="p-3 text-end bg-light border-top">
                    <button type="submit" class="btn btn-primary px-4 fw-bold"><i class="bi bi-save"></i> حفظ سجل الحضور</button>
                </div>
            @endif
        </form>
    </div>
</div>
@endsection