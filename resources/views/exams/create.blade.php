@extends('layouts.app')
@section('title', 'إضافة امتحان جديد')
@section('content')
<div class="row justify-content-center mt-4">
    <div class="col-md-10">
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="bi bi-plus-circle"></i> إضافة امتحان جديد</h4>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('exams.store') }}">
                    @csrf
                    @include('exams.partials.form')
                </form>
            </div>
        </div>
    </div>
</div>
@endsection