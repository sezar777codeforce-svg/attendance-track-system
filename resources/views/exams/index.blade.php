@extends('layouts.app')
@section('title', $title)
@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <h2 class="fw-bold text-primary mb-0"><i class="bi bi-clipboard-check"></i> إدارة الامتحانات</h2>
    <div class="d-flex gap-2 flex-wrap">
        {{-- أنواع الامتحانات + كشوف الدرجات: لمدير الامتحانات ومدير النظام فقط --}}
        @if(in_array(session('role'), ['مدير النظام', 'مدير الامتحانات']))
            <a href="{{ route('exam-types.index') }}" class="btn btn-outline-info">
                <i class="bi bi-tags-fill"></i> أنواع الامتحانات
            </a>
            <a href="{{ route('exam-reports.final') }}" class="btn btn-outline-primary">
                <i class="bi bi-file-earmark-bar-graph"></i> كشوف الدرجات
            </a>
        @endif

        {{-- إضافة امتحان: لمدير/موظف الامتحانات + شؤون الامتحانات + مدير النظام --}}
        @if(in_array(session('role'), ['مدير النظام', 'مدير الامتحانات', 'موظف الامتحانات', 'شؤون الامتحانات']))
            <a href="{{ route('exams.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> إضافة امتحان
            </a>
        @endif
    </div>
</div>

<div class="card shadow-sm border-0 rounded-3 mb-4">
    <div class="card-body">
        <form id="exam-filters" method="GET" action="{{ route('exams.index') }}" class="row g-3">
            <div class="col-md-4">
                <label class="form-label fw-bold">بحث بالمادة أو القاعة</label>
                <input class="form-control" name="search" value="{{ request('search') }}" placeholder="اسم المادة / رمزها / القاعة">
            </div>
            <div class="col-md-2">
                <label class="form-label fw-bold">النوع</label>
                <select class="form-select" name="exam_type_id">
                    <option value="">كل الأنواع</option>
                    @foreach($examTypes as $type)
                        <option value="{{ $type->id }}" @selected(request('exam_type_id') == $type->id)>{{ $type->type_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-bold">المادة</label>
                <select class="form-select" name="course_id">
                    <option value="">كل المواد</option>
                    @foreach($courses as $course)
                        <option value="{{ $course->id }}" @selected(request('course_id') == $course->id)>{{ $course->course_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-bold">الشعبة</label>
                <select class="form-select" name="section_id">
                    <option value="">كل الشعب</option>
                    @foreach($sections as $section)
                        <option value="{{ $section->id }}" @selected(request('section_id') == $section->id)>{{ $section->course->course_code }} — {{ $section->section_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-bold">التاريخ</label>
                <input type="date" class="form-control" name="exam_date" value="{{ request('exam_date') }}">
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm border-0 rounded-3">
    <div class="card-body p-0" id="exam-results">
        @include('exams.partials.table')
    </div>
</div>
@endsection

@push('scripts')
<script>
// Ajax with jQuery: sending filters in the background changes only #exam-results.
// This follows the same no-full-page-refresh style as teammates' earlier modules.
$(function () {
    let timeout;
    let currentRequest;
    let baseUrl = "{{ url('/exams') }}"; // Using url() to avoid route caching issues
    $('#exam-filters').on('input change', 'input,select', function () {
        clearTimeout(timeout);
        timeout = setTimeout(function () {
            if (currentRequest) currentRequest.abort();
            const params = $('#exam-filters').serialize();
            
            currentRequest = $.ajax({ url: baseUrl, data: params, type: 'GET' })
                .done(function (html) {
                    $('#exam-results').html(html);
                    window.history.replaceState(null, '', baseUrl + '?' + params);
                })
                .fail(function (_xhr, status) {
                    if (status !== 'abort') {
                        $('#exam-results').html('<div class="alert alert-danger m-3">تعذر تحميل النتائج، يرجى المحاولة مجدداً.</div>');
                    }
                });
        }, 250);
    });
});
</script>
@endpush