<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreGradeRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'grades' => 'required|array',
            'grades.*' => 'nullable|numeric|min:0|decimal:0,2',
        ];
    }

    public function messages(): array
    {
        return [
            'grades.required' => 'بيانات الدرجات مطلوبة.',
            'grades.array' => 'صيغة الدرجات غير صحيحة.',
            'grades.*.numeric' => 'الدرجة يجب أن تكون رقماً.',
            'grades.*.min' => 'الدرجة لا يمكن أن تكون سالبة.',
        ];
    }
}