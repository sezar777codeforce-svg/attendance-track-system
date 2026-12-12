<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAttendanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'statuses' => 'required|array',
            'statuses.*' => 'required|in:present,absent,late,excused',
            'notes' => 'nullable|array',
            'notes.*' => 'nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'statuses.required' => 'يجب تحديد حالة الحضور.',
            'statuses.array' => 'صيغة بيانات الحضور غير صحيحة.',
            'statuses.*.required' => 'حالة الحضور مطلوبة لكل طالب.',
            'statuses.*.in' => 'حالة الحضور المحددة غير صالحة.',
            'notes.*.max' => 'الملاحظات يجب ألا تتجاوز 255 حرفاً.',
        ];
    }
}