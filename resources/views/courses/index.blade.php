@extends('layouts.app')

@section('title', 'إدارة المواد')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold text-primary"><i class="bi bi-book-fill"></i> قائمة المواد الدراسية</h2>
    {{-- زر الإضافة: لمدير/موظف المواد ومدير النظام --}}
    @if(in_array(session('role'), ['مدير النظام', 'مدير المواد', 'موظف المواد']))
        <a href="{{ route('courses.create') }}" class="btn btn-primary shadow-sm">
            <i class="bi bi-journal-plus"></i> إضافة مادة جديدة
        </a>
    @endif
</div>

<!-- شريط البحث والفلاتر -->
<div class="card shadow-sm border-0 mb-4 rounded-3">
    <div class="card-body">
        <form id="filterForm">
            <div class="row g-3">
                <div class="col-md-4">
                    <input type="text" name="search" id="searchInput" class="form-control" placeholder="ابحث باسم المادة أو رمزها..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select name="department_id" id="departmentSelect" class="form-select">
                        <option value="">كل الأقسام</option>
                        @foreach($departments as $dep)
                            <option value="{{ $dep->id }}" {{ request('department_id') == $dep->id ? 'selected' : '' }}>{{ $dep->department_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="semester_id" id="semesterSelect" class="form-select">
                        <option value="">كل الفصول</option>
                        @foreach($semesters as $sem)
                            <option value="{{ $sem->id }}" {{ request('semester_id') == $sem->id ? 'selected' : '' }}>{{ $sem->semester_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i> بحث</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- جدول المواد -->
<div class="card shadow-sm border-0 rounded-3">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0 text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>اسم المادة</th>
                        <th>الرمز</th>
                        <th>الساعات</th>
                        <th>القسم</th>
                        <th>المدرس</th>
                        <th>الفصل</th>
                        <th>الحالة</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    @forelse($courses as $course)
                        <tr>
                            <td>{{ $course->id }}</td>
                            <td class="fw-bold">{{ $course->course_name }}</td>
                            <td><span class="badge bg-secondary">{{ $course->course_code }}</span></td>
                            <td>{{ $course->credit_hours }}</td>
                            <td>{{ $course->department->department_name }}</td>
                            <td>{{ $course->instructor->name }}</td>
                            <td>{{ $course->semester->semester_name }}</td>
                            <td>
                                @if($course->status == 'active')
                                    <span class="badge bg-success">مفعلة</span>
                                @else
                                    <span class="badge bg-danger">معطلة</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-1">
                                    {{-- العرض: للجميع --}}
                                    <a href="{{ route('courses.show', $course->id) }}" class="btn btn-sm btn-outline-info" title="عرض"><i class="bi bi-eye"></i></a>

                                    {{-- التعديل: لمدير/موظف المواد ومدير النظام --}}
                                    @if(in_array(session('role'), ['مدير النظام', 'مدير المواد', 'موظف المواد']))
                                        <a href="{{ route('courses.edit', $course->id) }}" class="btn btn-sm btn-outline-warning" title="تعديل"><i class="bi bi-pencil"></i></a>
                                    @endif

                                    {{-- تغيير الحالة + الحذف: لمدير المواد ومدير النظام فقط --}}
                                    @if(in_array(session('role'), ['مدير النظام', 'مدير المواد']))
                                        <form action="{{ route('courses.toggleStatus', $course->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm {{ $course->status == 'active' ? 'btn-outline-secondary' : 'btn-outline-success' }}" title="تغيير الحالة">
                                                <i class="bi {{ $course->status == 'active' ? 'bi-toggle-on' : 'bi-toggle-off' }}"></i>
                                            </button>
                                        </form>

                                        <form action="{{ route('courses.destroy', $course->id) }}" method="POST" class="d-inline" onsubmit="return confirm('هل أنت متأكد من حذف هذه المادة؟');">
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
                            <td colspan="9" class="text-center py-4 text-muted">لا توجد مواد تطابق بحثك</td>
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
        function fetchCourses() {
            var search = $('#searchInput').val();
            var department_id = $('#departmentSelect').val();
            var semester_id = $('#semesterSelect').val();

            $.ajax({
                url: "{{ route('courses.index') }}",
                type: "GET",
                data: { search: search, department_id: department_id, semester_id: semester_id },
                success: function(data) {
                    var newTbody = $(data).find('#tableBody').html();
                    $('#tableBody').html(newTbody);
                }
            });
        }

        $('#filterForm').on('submit', function(e) {
            e.preventDefault();
            fetchCourses();
        });

        $('#departmentSelect, #semesterSelect').on('change', function() {
            fetchCourses();
        });

        var typingTimer;
        $('#searchInput').on('keyup', function() {
            clearTimeout(typingTimer);
            typingTimer = setTimeout(fetchCourses, 500);
        });
    });
</script>
@endpush