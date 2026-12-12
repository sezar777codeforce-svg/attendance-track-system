@extends('layouts.app')

@section('title', 'إدارة المحاضرات')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold text-primary mb-0"><i class="bi bi-calendar-event-fill"></i> إدارة المحاضرات</h2>
    {{-- زر الإضافة: لمدير/موظف المحاضرات + شؤون الطلاب + مدير النظام --}}
    @if(in_array(session('role'), ['مدير النظام', 'مدير المحاضرات', 'موظف المحاضرات', 'شؤون الطلاب']))
        <a href="{{ route('lectures.create') }}" class="btn btn-primary shadow-sm">
            <i class="bi bi-plus-circle"></i> إضافة محاضرة جديدة
        </a>
    @endif
</div>

<!-- شريط البحث والفلاتر -->
<div class="card shadow-sm border-0 mb-4 rounded-3">
    <div class="card-body">
        <form id="filterForm">
            <div class="row g-3">
                <div class="col-md-3">
                    <input type="text" name="search" id="searchInput" class="form-control" placeholder="ابحث بعنوان المحاضرة..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select name="section_id" id="sectionSelect" class="form-select">
                        <option value="">كل الشعب</option>
                        @foreach($sections as $sec)
                            <option value="{{ $sec->id }}" {{ request('section_id') == $sec->id ? 'selected' : '' }}>
                                {{ $sec->course->course_name }} - {{ $sec->section_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="date" name="lecture_date" id="dateInput" class="form-control" value="{{ request('lecture_date') }}">
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i> بحث / فلترة</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- جدول المحاضرات -->
<div class="card shadow-sm border-0 rounded-3">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0 text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>عنوان المحاضرة</th>
                        <th>المادة / الشعبة</th>
                        <th>المدرس</th>
                        <th>التاريخ / الوقت</th>
                        <th>المدة</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    @forelse($lectures as $lecture)
                        <tr>
                            <td>{{ $lecture->id }}</td>
                            <td class="fw-bold">{{ $lecture->title }}</td>
                            <td>
                                {{ $lecture->section->course->course_name }} <br>
                                <span class="badge bg-secondary">{{ $lecture->section->section_name }}</span>
                            </td>
                            <td>{{ $lecture->instructor->name }}</td>
                            <td>{{ $lecture->lecture_date->format('Y-m-d') }} <br> <small>{{ substr($lecture->lecture_time, 0, 5) }}</small></td>
                            <td>{{ $lecture->duration }} دقيقة</td>
                            <td>
                                <div class="d-flex justify-content-center gap-1">
                                    {{-- العرض: للجميع --}}
                                    <a href="{{ route('lectures.show', $lecture->id) }}" class="btn btn-sm btn-outline-info" title="عرض"><i class="bi bi-eye"></i></a>

                                    {{-- التعديل: لمدير/موظف المحاضرات + شؤون الطلاب + مدير النظام --}}
                                    @if(in_array(session('role'), ['مدير النظام', 'مدير المحاضرات', 'موظف المحاضرات', 'شؤون الطلاب']))
                                        <a href="{{ route('lectures.edit', $lecture->id) }}" class="btn btn-sm btn-outline-warning" title="تعديل"><i class="bi bi-pencil"></i></a>
                                    @endif

                                    {{-- الحذف: لمدير المحاضرات + شؤون الطلاب + مدير النظام فقط --}}
                                    @if(in_array(session('role'), ['مدير النظام', 'مدير المحاضرات', 'شؤون الطلاب']))
                                        <form action="{{ route('lectures.destroy', $lecture->id) }}" method="POST" class="d-inline" onsubmit="return confirm('هل أنت متأكد من حذف هذه المحاضرة؟');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="حذف"><i class="bi bi-trash"></i></button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">لا توجد محاضرات تطابق بحثك</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        function fetchLectures() {
            var search = $('#searchInput').val();
            var section_id = $('#sectionSelect').val();
            var lecture_date = $('#dateInput').val();

            $.ajax({
                url: "{{ route('lectures.index') }}",
                type: "GET",
                data: { search: search, section_id: section_id, lecture_date: lecture_date },
                success: function(data) {
                    var newTbody = $(data).find('#tableBody').html();
                    $('#tableBody').html(newTbody);
                }
            });
        }

        $('#filterForm').on('submit', function(e) {
            e.preventDefault();
            fetchLectures();
        });

        $('#sectionSelect, #dateInput').on('change', function() {
            fetchLectures();
        });

        var typingTimer;
        $('#searchInput').on('keyup', function() {
            clearTimeout(typingTimer);
            typingTimer = setTimeout(fetchLectures, 500);
        });
    });
</script>
@endpush