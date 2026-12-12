@extends('layouts.app')
@section('title', 'إضافة محاضرة')
@section('content')
<div class="row justify-content-center mt-4">
    <div class="col-md-8">
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="bi bi-plus-circle"></i> إضافة محاضرة جديدة</h4>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('lectures.store') }}" method="POST">
                    @csrf
                    @include('lectures.partials.form')
                </form>
            </div>
        </div>
    </div>
</div>
@endsection