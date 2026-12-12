@extends('layouts.app')

@section('title', 'إدارة المستخدمين')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold text-primary"><i class="bi bi-people-fill"></i> قائمة المستخدمين</h2>
    @if(in_array(session('role'), ['مدير النظام', 'مدير المستخدمين', 'موظف المستخدمين']))
        <a href="{{ route('users.create') }}" class="btn btn-primary shadow-sm">
            <i class="bi bi-person-plus-fill"></i> إضافة مستخدم جديد
        </a>
    @endif
</div>

<!-- شريط البحث -->
<div class="card shadow-sm border-0 mb-4 rounded-3">
    <div class="card-body">
        <form id="filterForm">
            <div class="row g-3">
                <div class="col-md-5">
                    <input type="text" name="search" id="searchInput" class="form-control" placeholder="ابحث بالاسم، البريد الإلكتروني، أو الرقم (ID)..." value="{{ request('search') }}">
                </div>
                <div class="col-md-4">
                    <select name="role" id="roleSelect" class="form-select">
                        <option value="">كل الأدوار</option>
                        <option value="مدير النظام" {{ request('role') == 'مدير النظام' ? 'selected' : '' }}>مدير النظام</option>
                        <option value="مدير المستخدمين" {{ request('role') == 'مدير المستخدمين' ? 'selected' : '' }}>مدير المستخدمين</option>
                        <option value="موظف المستخدمين" {{ request('role') == 'موظف المستخدمين' ? 'selected' : '' }}>موظف المستخدمين</option>
                        <option value="مدير المواد" {{ request('role') == 'مدير المواد' ? 'selected' : '' }}>مدير المواد</option>
                        <option value="موظف المواد" {{ request('role') == 'موظف المواد' ? 'selected' : '' }}>موظف المواد</option>
                        <option value="مدير الطلاب" {{ request('role') == 'مدير الطلاب' ? 'selected' : '' }}>مدير الطلاب</option>
                        <option value="موظف الطلاب" {{ request('role') == 'موظف الطلاب' ? 'selected' : '' }}>موظف الطلاب</option>
                        <option value="مدير المحاضرات" {{ request('role') == 'مدير المحاضرات' ? 'selected' : '' }}>مدير المحاضرات</option>
                        <option value="موظف المحاضرات" {{ request('role') == 'موظف المحاضرات' ? 'selected' : '' }}>موظف المحاضرات</option>
                        <option value="مدير الامتحانات" {{ request('role') == 'مدير الامتحانات' ? 'selected' : '' }}>مدير الامتحانات</option>
                        <option value="موظف الامتحانات" {{ request('role') == 'موظف الامتحانات' ? 'selected' : '' }}>موظف الامتحانات</option>
                        <option value="مدرس" {{ request('role') == 'مدرس' ? 'selected' : '' }}>مدرس</option>
                        <option value="طالب" {{ request('role') == 'طالب' ? 'selected' : '' }}>طالب</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i> بحث / فلترة</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- جدول عرض المستخدمين -->
<div class="card shadow-sm border-0 rounded-3">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0 text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th># (ID)</th>
                        <th>الاسم</th>
                        <th>البريد الإلكتروني</th>
                        <th>الهاتف</th>
                        <th>الدور</th>
                        <th>الحالة</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    @forelse($users as $user)
                        @php
                            $managerRolesCheck = ['مدير المستخدمين', 'مدير المواد', 'مدير الطلاب', 'مدير المحاضرات', 'مدير الامتحانات'];
                            
                            // 1. تحديد من يحق له التعديل (للمدير والموظف)
                            $canEditThis = false;
                            if (session('role') === 'مدير النظام') {
                                $canEditThis = true;
                            } elseif (session('role') === 'مدير المستخدمين') {
                                $canEditThis = !in_array($user->role, $managerRolesCheck) && $user->role !== 'مدير النظام';
                            } elseif (session('role') === 'موظف المستخدمين') {
                                $canEditThis = in_array($user->role, ['مدرس', 'طالب']);
                            }

                            // 2. تحديد من يحق له الحذف/تغيير الحالة (للمدير فقط - كما في الـ PDF)
                            $isManager = in_array(session('role'), ['مدير النظام', 'مدير المستخدمين']);
                            
                            $canDeleteOrToggle = $isManager 
                                                 && ($user->id !== session('user_id')) 
                                                 && ($user->role !== 'مدير النظام') 
                                                 && !(session('role') === 'مدير المستخدمين' && in_array($user->role, $managerRolesCheck));
                        @endphp

                        <tr>
                            <td>{{ $user->id }}</td>
                            <td class="fw-bold">{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->phone }}</td>
                            <td><span class="badge bg-info text-dark">{{ $user->role }}</span></td>
                            <td>
                                @if($user->status == 'نشط')
                                    <span class="badge bg-success">نشط</span>
                                @else
                                    <span class="badge bg-danger">معطل</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-1">
                                    <a href="{{ route('users.show', $user->id) }}" class="btn btn-sm btn-outline-info" title="عرض"><i class="bi bi-eye"></i></a>
                                    
                                    @if($canEditThis)
                                        <a href="{{ route('users.edit', $user->id) }}" class="btn btn-sm btn-outline-warning" title="تعديل"><i class="bi bi-pencil"></i></a>
                                    @endif

                                    @if($canDeleteOrToggle)
                                        <form action="{{ route('users.toggleStatus', $user->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm {{ $user->status == 'نشط' ? 'btn-outline-secondary' : 'btn-outline-success' }}" title="تغيير الحالة">
                                                <i class="bi {{ $user->status == 'نشط' ? 'bi-toggle-on' : 'bi-toggle-off' }}"></i>
                                            </button>
                                        </form>

                                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('هل أنت متأكد من حذف هذا المستخدم؟');">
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
                            <td colspan="7" class="text-center py-4 text-muted">لا يوجد مستخدمون يطابقون بحثك</td>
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
        function fetchUsers() {
            var search = $('#searchInput').val();
            var role = $('#roleSelect').val();

            $.ajax({
                url: "{{ route('users.index') }}",
                type: "GET",
                data: { search: search, role: role },
                success: function(data) {
                    var newTbody = $(data).find('#tableBody').html();
                    $('#tableBody').html(newTbody);
                }
            });
        }

        $('#filterForm').on('submit', function(e) {
            e.preventDefault();
            fetchUsers();
        });

        $('#roleSelect').on('change', function() {
            fetchUsers();
        });

        var typingTimer;
        var doneTypingInterval = 500;
        $('#searchInput').on('keyup', function() {
            clearTimeout(typingTimer);
            typingTimer = setTimeout(fetchUsers, doneTypingInterval);
        });
    });
</script>
@endpush