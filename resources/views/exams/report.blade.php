@extends('layouts.app')
@section('title', 'كشوف الدرجات النهائية')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold text-primary mb-0"><i class="bi bi-file-earmark-bar-graph"></i> كشوف الدرجات النهائية</h2>
    <a href="{{ route('exams.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-right"></i> عودة للامتحانات</a>
</div>

<!-- صندوق البحث -->
<div class="card shadow-sm border-0 rounded-4 mb-4">
    <div class="card-body p-5 text-center">
        <h5 class="fw-bold mb-4 text-muted"><i class="bi bi-search"></i> اختر الشعبة لعرض كشف الدرجات الخاص بها</h5>
        <form action="{{ route('exam-reports.final') }}" method="GET" class="d-flex justify-content-center">
            <div class="input-group" style="max-width: 600px;">
                <select name="section_id" class="form-select form-select-lg" required>
                    <option value="">-- اختر الشعبة --</option>
                    @foreach($sections as $section)
                        <option value="{{ $section->id }}" {{ request('section_id') == $section->id ? 'selected' : '' }}>
                            {{ $section->course->course_name }} — {{ $section->section_name }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary px-4"><i class="bi bi-file-earmark-text"></i> عرض</button>
            </div>
        </form>
    </div>
</div>

<!-- عرض النتائج -->
@if($selectedSection)
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center p-3">
            <h5 class="mb-0"><i class="bi bi-journal-check"></i> كشف درجات: {{ $selectedSection->course->course_name }} - {{ $selectedSection->section_name }}</h5>
            <a href="{{ route('exam-reports.export', ['section_id' => $selectedSection->id]) }}" class="btn btn-sm btn-success"><i class="bi bi-file-earmark-excel"></i> تصدير Excel</a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover text-center align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>الرقم الجامعي</th>
                            <th>اسم الطالب</th>
                            <th>مجموع الدرجات</th>
                            <th>المجموع الأعظمي</th>
                            <th>النسبة المئوية</th>
                            <th>النتيجة</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reportData as $data)
                            <tr>
                                <td>{{ $data['student']->university_id }}</td>
                                <td class="fw-bold">{{ $data['student']->full_name }}</td>
                                <td><span class="badge bg-primary fs-6">{{ $data['total'] }}</span></td>
                                <td><span class="badge bg-secondary fs-6">{{ $data['max_total'] }}</span></td>
                                <td><span class="badge {{ $data['percentage'] >= 50 ? 'bg-success' : 'bg-danger' }} fs-6">{{ $data['percentage'] }}%</span></td>
                                <td>
                                    @if($data['percentage'] >= 50)
                                        <span class="badge bg-success px-3 py-2">ناجح</span>
                                    @else
                                        <span class="badge bg-danger px-3 py-2">راسب</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-muted py-5">لا يوجد طلاب مسجلين في هذه الشعبة أو لم ترصد درجاتهم بعد.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@else
    <!-- حالة فارغة جميلة تظهر قبل الاختيار -->
    <div class="text-center py-5 text-muted mt-5">
        <i class="bi bi-file-earmark-bar-graph display-1 text-secondary opacity-50"></i>
        <h4 class="mt-3">لم يتم اختيار شعبة بعد</h4>
        <p>يرجى اختيار الشعبة من القائمة أعلاه لعرض كشف الدرجات الخاص بها.</p>
    </div>
@endif
@endsection