@if($errors->any())
    <div class="alert alert-danger shadow-sm border-0">
        <strong><i class="bi bi-exclamation-triangle-fill"></i> يرجى تصحيح الأخطاء:</strong>
        <ul class="mb-0 mt-2">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif

<div class="row g-4">
    <div class="col-md-6">
        <label class="form-label fw-bold"><i class="bi bi-tag-fill text-primary"></i> نوع الامتحان <span class="text-danger">*</span></label>
        <select class="form-select @error('exam_type_id') is-invalid @enderror" name="exam_type_id" required>
            <option value="">اختر نوع الامتحان</option>
            @foreach($examTypes as $type)
                <option value="{{ $type->id }}" @selected(old('exam_type_id', $exam->exam_type_id ?? '') == $type->id)>{{ $type->type_name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label fw-bold"><i class="bi bi-diagram-3-fill text-primary"></i> الشعبة / المادة <span class="text-danger">*</span></label>
        <select class="form-select @error('section_id') is-invalid @enderror" name="section_id" required>
            <option value="">اختر الشعبة</option>
            @foreach($sections as $section)
                <option value="{{ $section->id }}" @selected(old('section_id', $exam->section_id ?? '') == $section->id)>
                    {{ $section->course->course_name }} ({{ $section->course->course_code }}) — {{ $section->section_name }}
                </option>
            @endforeach
        </select>
    </div>
    
    <div class="col-md-4">
        <label class="form-label fw-bold"><i class="bi bi-calendar-event text-primary"></i> تاريخ الامتحان <span class="text-danger">*</span></label>
        <input type="date" class="form-control @error('exam_date') is-invalid @enderror" name="exam_date" value="{{ old('exam_date', isset($exam) ? $exam->exam_date->format('Y-m-d') : '') }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label fw-bold"><i class="bi bi-clock-fill text-primary"></i> وقت الامتحان <span class="text-danger">*</span></label>
        <input type="time" class="form-control @error('exam_time') is-invalid @enderror" name="exam_time" value="{{ old('exam_time', isset($exam) ? substr($exam->exam_time, 0, 5) : '') }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label fw-bold"><i class="bi bi-hourglass-split text-primary"></i> المدة (دقيقة) <span class="text-danger">*</span></label>
        <input type="number" class="form-control @error('duration') is-invalid @enderror" name="duration" min="1" max="1440" value="{{ old('duration', $exam->duration ?? 90) }}" required>
    </div>

    <div class="col-md-4">
        <label class="form-label fw-bold"><i class="bi bi-arrow-up-circle-fill text-primary"></i> الدرجة العظمى (10–100) <span class="text-danger">*</span></label>
        <input type="number" step="0.01" min="10" max="100" class="form-control @error('max_grade') is-invalid @enderror" name="max_grade" value="{{ old('max_grade', $exam->max_grade ?? 100) }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label fw-bold"><i class="bi bi-check-circle-fill text-primary"></i> درجة النجاح (أقل من العظمى) <span class="text-danger">*</span></label>
        <input type="number" step="0.01" min="0" class="form-control @error('min_grade') is-invalid @enderror" name="min_grade" value="{{ old('min_grade', $exam->min_grade ?? 50) }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label fw-bold"><i class="bi bi-door-closed-fill text-primary"></i> القاعة <span class="text-danger">*</span></label>
        <input type="text" maxlength="50" class="form-control @error('room') is-invalid @enderror" name="room" value="{{ old('room', $exam->room ?? '') }}" required>
    </div>
</div>

<div class="d-flex justify-content-between mt-5 pt-3 border-top">
    <a href="{{ route('exams.index') }}" class="btn btn-secondary px-4"><i class="bi bi-arrow-right"></i> إلغاء والعودة</a>
    <button type="submit" class="btn btn-primary px-4 fw-bold"><i class="bi bi-save"></i> حفظ الامتحان</button>
</div>