@extends('layouts.app')

@section('title', 'تفاصيل المستخدم')

@section('content')
<div class="row justify-content-center mt-4">
    <div class="col-md-8">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0"><i class="bi bi-person-badge"></i> تفاصيل المستخدم</h4>
                <span class="badge bg-light text-dark">ID: {{ $user->id }}</span>
            </div>
            
            <div class="card-body p-5">
                <div class="row">
                    <!-- عرض الصورة الشخصية إن وجدت -->
                    <div class="col-md-4 text-center mb-4 mb-md-0">
                        @if($user->image)
                            <img src="{{ asset('storage/' . $user->image) }}" alt="صورة المستخدم" class="img-fluid rounded-circle shadow" style="width: 150px; height: 150px; object-fit: cover;">
                        @else
                            <div class="bg-secondary text-white rounded-circle d-flex justify-content-center align-items-center mx-auto shadow" style="width: 150px; height: 150px;">
                                <i class="bi bi-person-fill display-1"></i>
                            </div>
                        @endif
                    </div>
                    
                    <!-- عرض البيانات -->
                    <div class="col-md-8">
                        <table class="table table-borderless">
                            <tbody>
                                <tr>
                                    <th width="30%" class="text-muted"><i class="bi bi-person"></i> الاسم الكامل:</th>
                                    <td class="fw-bold fs-5">{{ $user->name }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted"><i class="bi bi-envelope"></i> البريد الإلكتروني:</th>
                                    <td>{{ $user->email }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted"><i class="bi bi-phone"></i> رقم الهاتف:</th>
                                    <td>{{ $user->phone }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted"><i class="bi bi-shield-lock"></i> الدور:</th>
                                    <td><span class="badge bg-primary px-3 py-2">{{ $user->role }}</span></td>
                                </tr>
                                <tr>
                                    <th class="text-muted"><i class="bi bi-toggle-on"></i> الحالة:</th>
                                    <td>
                                        @if($user->status == 'نشط')
                                            <span class="badge bg-success px-3 py-2">نشط</span>
                                        @else
                                            <span class="badge bg-danger px-3 py-2">معطل</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th class="text-muted"><i class="bi bi-calendar"></i> تاريخ الإضافة:</th>
                                    <td>{{ $user->created_at->format('Y-m-d') }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <div class="card-footer bg-white d-flex justify-content-between p-3">
                <a href="{{ route('users.index') }}" class="btn btn-secondary px-4"><i class="bi bi-arrow-right"></i> عودة للقائمة</a>
                <a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning px-4"><i class="bi bi-pencil-square"></i> تعديل البيانات</a>
            </div>
        </div>
    </div>
</div>
@endsection