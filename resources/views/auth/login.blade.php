@extends('layouts.guest')

@section('title', 'تسجيل الدخول')

@section('content')
@if(session('success'))
    <div class="alert alert-success mb-4 shadow-sm border-0">
        <i class="bi bi-check-circle-fill"></i>
        {{ session('success') }}
    </div>
@endif

@if(session('success'))
    <div class="alert alert-success mb-4 shadow-sm border-0">
        <i class="bi bi-check-circle-fill"></i>
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger mb-4 shadow-sm border-0">
        <i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger mb-4 shadow-sm border-0">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="mb-5">
    <h2 class="fw-bold mb-2" style="color: #0f172a;">مرحباً بك مجدداً 👋</h2>
    <p class="text-muted">يرجى إدخال بياناتك للوصول إلى لوحة التحكم.</p>
</div>

<form action="{{ route('login.post') }}" method="POST">
    @csrf
    
    <div class="mb-4">
        <label class="form-label fw-bold text-dark">البريد الإلكتروني / الرقم الجامعي</label>
        <div class="input-group">
            <span class="input-group-text bg-light border-end-0"><i class="bi bi-person text-muted"></i></span>
            <input type="text" name="login_id" class="form-control border-start-0 @error('login_id') is-invalid @enderror" value="{{ old('login_id') }}" required placeholder="أدخل بيانات الدخول...">
        </div>
        @error('login_id')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-4">
        <label class="form-label fw-bold text-dark">كلمة المرور</label>
        <div class="input-group">
            <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock text-muted"></i></span>
            <input type="password" name="password" class="form-control border-start-0 @error('password') is-invalid @enderror" required placeholder="********">
        </div>
        @error('password')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary mb-4">تسجيل الدخول</button>
</form>
@endsection