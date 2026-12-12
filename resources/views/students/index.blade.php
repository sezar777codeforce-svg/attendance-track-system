@extends('layouts.app')

@section('title', 'إدارة الطلاب')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold text-primary"><i class="bi bi-person-video3"></i> قائمة الطلاب</h2>
    {{-- زر الإضافة: لمدير/موظف الطلاب + شؤون الطلاب + مدير النظام --}}
    @if(in_array(session('role'), ['مدير النظام', 'مدير الطلاب', 'موظف الطلاب', 'شؤون الطلاب']))
        <a href="{{ route('students.create') }}" class="btn btn-primary shadow-sm">
            <i class="bi bi-person-plus-fill"></i> إضافة طالب جديد
        </a>
    @endif
</div>

<!-- شريط البحث والفلاتر -->
<div class="card shadow-sm border-0 mb-4 rounded-3">
    <div class="card-body">
        <form id="filterForm">
            <div class="row g-3">
                <div class="col-md-3">
                    <input type="text" name="search" id="searchInput" class="form-control" placeholder="ابحث بالاسم أو الرقم الجامعي..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <select name="department_id" id="departmentSelect" class="form-select">
                        <option value="">كل الأقسام</option>
                        @foreach($departments as $dep)
                            <option value="{{ $dep->id }}" {{ request('department_id') == $dep->id ? 'selected' : '' }}>{{ $dep->department_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="academic_year" id="yearSelect" class="form-select">
                        <option value="">كل السنوات</option>
                        <option value="1" {{ request('academic_year') == '1' ? 'selected' : '' }}>السنة الأولى</option>
                        <option value="2" {{ request('academic_year') == '2' ? 'selected' : '' }}>السنة الثانية</option>
                        <option value="3" {{ request('academic_year') == '3' ? 'selected' : '' }}>السنة الثالثة</option>
                        <option value="4" {{ request('academic_year') == '4' ? 'selected' : '' }}>السنة الرابعة</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="status" id="statusSelect" class="form-select">
                        <option value="">كل الحالات</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>مستمر</option>
                        <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>منقطع</option>
                        <option value="graduated" {{ request('status') == 'graduated' ? 'selected' : '' }}>متخرج</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i> بحث / فلترة</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- جدول الطلاب -->
<div class="card shadow-sm border-0 rounded-3">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0 text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>الصورة</th>
                        <th>الاسم الكامل</th>
                        <th>الرقم الجامعي</th>
                        <th>القسم</th>
                        <th>السنة</th>
                        <th>الحالة</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    @forelse($students as $student)
                        <tr>
                            <td>{{ $student->id }}</td>
                            <td>
                                @if($student->photo)
                                    <img src="{{ asset('storage/' . $student->photo) }}" alt="صورة" class="rounded-circle shadow-sm" style="width: 40px; height: 40px; object-fit: cover;">
                                @else
                                    <div class="bg-secondary text-white rounded-circle d-inline-flex justify-content-center align-items-center" style="width: 40px; height: 40px;">
                                        <i class="bi bi-person"></i>
                                    </div>
                                @endif
                            </td>
                            <td class="fw-bold">{{ $student->full_name }}</td>
                            <td><span class="badge bg-secondary">{{ $student->university_id }}</span></td>
                            <td>{{ $student->department->department_name }}</td>
                            <td>السنة {{ $student->academic_year }}</td>
                            <td>
                                @if($student->status == 'active')
                                    <span class="badge bg-success">مستمر</span>
                                @elseif($student->status == 'suspended')
                                    <span class="badge bg-danger">منقطع</span>
                                @else
                                    <span class="badge bg-info text-dark">متخرج</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-1">
                                    {{-- العرض: للجميع --}}
                                    <a href="{{ route('students.show', $student->id) }}" class="btn btn-sm btn-outline-info" title="عرض"><i class="bi bi-eye"></i></a>

                                    {{-- التعديل: لمدير/موظف الطلاب + شؤون الطلاب + مدير النظام --}}
                                    @if(in_array(session('role'), ['مدير النظام', 'مدير الطلاب', 'موظف الطلاب', 'شؤون الطلاب']))
                                        <a href="{{ route('students.edit', $student->id) }}" class="btn btn-sm btn-outline-warning" title="تعديل"><i class="bi bi-pencil"></i></a>
                                    @endif

                                    {{-- تغيير الحالة + الحذف: لمدير الطلاب + شؤون الطلاب + مدير النظام فقط --}}
                                    @if(in_array(session('role'), ['مدير النظام', 'مدير الطلاب', 'شؤون الطلاب']))
                                        <form action="{{ route('students.toggleStatus', $student->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-outline-secondary" title="تغيير الحالة">
                                                <i class="bi bi-arrow-repeat"></i>
                                            </button>
                                        </form>

                                        <form action="{{ route('students.destroy', $student->id) }}" method="POST" class="d-inline" onsubmit="return confirm('هل أنت متأكد من حذف هذا الطالب؟');">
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
                            <td colspan="8" class="text-center py-4 text-muted">لا يوجد طلاب يطابقون بحثك</td>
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
        function fetchStudents() {
            var search = $('#searchInput').val();
            var department_id = $('#departmentSelect').val();
            var academic_year = $('#yearSelect').val();
            var status = $('#statusSelect').val();

            $.ajax({
                url: "{{ route('students.index') }}",
                type: "GET",
                data: { search: search, department_id: department_id, academic_year: academic_year, status: status },
                success: function(data) {
                    var newTbody = $(data).find('#tableBody').html();
                    $('#tableBody').html(newTbody);
                }
            });
        }

        $('#filterForm').on('submit', function(e) {
            e.preventDefault();
            fetchStudents();
        });

        $('#departmentSelect, #yearSelect, #statusSelect').on('change', function() {
            fetchStudents();
        });

        var typingTimer;
        $('#searchInput').on('keyup', function() {
            clearTimeout(typingTimer);
            typingTimer = setTimeout(fetchStudents, 500);
        });
    });
</script>
@endpush