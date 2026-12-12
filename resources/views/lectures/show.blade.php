@extends('layouts.app')

@section('title', 'تفاصيل المحاضرة')

@section('content')
<div class="row justify-content-center mt-4">
    <div class="col-md-10">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0"><i class="bi bi-info-circle"></i> تفاصيل المحاضرة</h4>
                <span class="badge bg-light text-dark">ID: {{ $lecture->id }}</span>
            </div>

            <div class="card-body p-4">
                <table class="table table-borderless">
                    <tbody>
                        <tr>
                            <th width="25%" class="text-muted">عنوان المحاضرة:</th>
                            <td class="fw-bold fs-5">{{ $lecture->title }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">المادة / الشعبة:</th>
                            <td>{{ $lecture->section->course->course_name }} - <span class="badge bg-secondary">{{ $lecture->section->section_name }}</span></td>
                        </tr>
                        <tr>
                            <th class="text-muted">المدرس:</th>
                            <td>{{ $lecture->instructor->name }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">التاريخ والوقت:</th>
                            <td>{{ $lecture->lecture_date->format('Y-m-d') }} — {{ substr($lecture->lecture_time, 0, 5) }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">المدة:</th>
                            <td>{{ $lecture->duration }} دقيقة</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="card-footer bg-white d-flex justify-content-between p-3">
                <a href="{{ route('lectures.index') }}" class="btn btn-secondary px-4"><i class="bi bi-arrow-right"></i> عودة للقائمة</a>

                <div class="d-flex gap-2">
                    {{-- تقرير الغياب: لمدير المحاضرات + شؤون الطلاب + مدير النظام فقط --}}
                    @if(in_array(session('role'), ['مدير النظام', 'مدير المحاضرات', 'شؤون الطلاب']))
                        <a href="{{ route('attendance.report', ['section_id' => $lecture->section_id]) }}" class="btn btn-danger px-4 fw-bold">
                            <i class="bi bi-exclamation-triangle-fill"></i> تقرير الغياب
                        </a>
                    @endif

                    {{-- تسجيل الحضور: لمدير/موظف المحاضرات + شؤون الطلاب + مدير النظام (ليس للمدرس) --}}
                    @if(in_array(session('role'), ['مدير النظام', 'مدير المحاضرات', 'موظف المحاضرات', 'شؤون الطلاب']))
                        <a href="{{ route('attendance.index', $lecture->id) }}" class="btn btn-success px-4 fw-bold">
                            <i class="bi bi-person-check-fill"></i> تسجيل الحضور
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection