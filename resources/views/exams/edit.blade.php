@extends('layouts.app')
@section('title', $title)
@section('content')
<h2 class="mb-4">تعديل امتحان — {{ $exam->id }}</h2>
<div class="card border-0 shadow-sm"><div class="card-body p-4">
<form method="POST" action="{{ route('exams.update', $exam) }}">@csrf @method('PUT')
    @include('exams.partials.form')
</form>
</div></div>
@endsection
