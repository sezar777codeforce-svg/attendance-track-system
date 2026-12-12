@extends('layouts.app')

@section('title', 'تقرير الغياب')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold text-primary mb-0"><i class="bi bi-file-earmark-bar-graph"></i> تقرير الغياب</h2>
    <a href="{{ route('lectures.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-right"></i> عودة للمحاضرات</a>
</div>

<div class="card shadow-sm border-0 rounded-3 mb-4">
    <div class="card-body p-4">
        <form action="{{ route('attendance.report') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-8">
                <label class="form-label fw-bold">اختر الشعبة لعرض تقرير الغياب</label>
                <select name="section_id" class="form-select" required>
                    <option value="">-- اختر الشعبة --</option>
                    @foreach($sections as $section)
                        <option value="{{ $section->id }}" {{ request('section_id') == $section->id ? 'selected' : '' }}>
                            {{ $section->course->course_name }} — {{ $section->section_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i> عرض التقرير</button>
            </div>
        </form>
    </div>
</div>

@if($selectedSection)
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">تقرير غياب: {{ $selectedSection->course->course_name }} - {{ $selectedSection->section_name }}</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover text-center align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>الرقم الجامعي</th>
                            <th>اسم الطالب</th>
                            <th>عدد الغيابات</th>
                            <th>نسبة الغياب</th>
                            <th>الملاحظات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reportData as $data)
                            <tr>
                                <td>{{ $data['student']->university_id }}</td>
                                <td class="fw-bold">{{ $data['student']->full_name }}</td>
                                <td><span class="badge bg-secondary fs-6">{{ $data['absences'] }}</span></td>
                                <td>
                                    <span class="badge {{ $data['is_warning'] ? 'bg-danger' : 'bg-success' }} fs-6">
                                        {{ $data['percentage'] }}%
                                    </span>
                                </td>
                                <td>
                                    @if($data['is_warning'])
                                        <span class="text-danger fw-bold"><i class="bi bi-exclamation-triangle-fill"></i> تجاوز الحد المسموح (25%)</span>
                                    @else
                                        <span class="text-success">منتظم</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-muted py-4">لا يوجد طلاب أو محاضرات مسجلة في هذه الشعبة.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endif
@endsection