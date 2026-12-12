@extends('layouts.app')
@section('title', 'تعديل محاضرة')
@section('content')
<div class="row justify-content-center mt-4">
    <div class="col-md-8">
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header bg-warning text-dark">
                <h4 class="mb-0"><i class="bi bi-pencil-square"></i> تعديل المحاضرة: {{ $lecture->title }}</h4>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('lectures.update', $lecture->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    @include('lectures.partials.form')
                </form>
            </div>
        </div>
    </div>
</div>
@endsection