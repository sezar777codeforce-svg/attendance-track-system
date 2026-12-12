@if($errors->any())
    <div class="alert alert-danger shadow-sm border-0">
        <ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif

<div class="row g-4">
    <div class="col-md-12">
        <label class="form-label fw-bold">عنوان المحاضرة <span class="text-danger">*</span></label>
        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $lecture->title ?? '') }}" required minlength="3" maxlength="200">
        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-bold">الشعبة / المادة <span class="text-danger">*</span></label>
        <select name="section_id" class="form-select @error('section_id') is-invalid @enderror" required>
            <option value="">-- اختر الشعبة --</option>
            @foreach($sections as $sec)
                <option value="{{ $sec->id }}" @selected(old('section_id', $lecture->section_id ?? '') == $sec->id)>
                    {{ $sec->course->course_name }} - {{ $sec->section_name }} (المدرس: {{ $sec->instructor->name }})
                </option>
            @endforeach
        </select>
        @error('section_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-bold">تاريخ المحاضرة <span class="text-danger">*</span></label>
        <input type="date" name="lecture_date" class="form-control @error('lecture_date') is-invalid @enderror" value="{{ old('lecture_date', isset($lecture) ? $lecture->lecture_date->format('Y-m-d') : date('Y-m-d')) }}" required>
        @error('lecture_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-bold">وقت المحاضرة <span class="text-danger">*</span></label>
        <input type="time" name="lecture_time" class="form-control @error('lecture_time') is-invalid @enderror" value="{{ old('lecture_time', isset($lecture) ? substr($lecture->lecture_time, 0, 5) : '09:00') }}" required>
        @error('lecture_time') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-bold">المدة (بالدقائق) <span class="text-danger">*</span></label>
        <input type="number" name="duration" class="form-control @error('duration') is-invalid @enderror" value="{{ old('duration', $lecture->duration ?? 90) }}" min="1" required>
        @error('duration') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="d-flex justify-content-between mt-5 pt-3 border-top">
    <a href="{{ route('lectures.index') }}" class="btn btn-secondary px-4"><i class="bi bi-arrow-right"></i> إلغاء</a>
    <button type="submit" class="btn btn-primary px-4 fw-bold"><i class="bi bi-save"></i> حفظ المحاضرة</button>
</div>