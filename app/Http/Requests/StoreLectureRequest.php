<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLectureRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|min:3|max:200',
            'lecture_date' => 'required|date|after_or_equal:today',
            'lecture_time' => 'required',
            'duration' => 'required|integer|min:1',
            'section_id' => 'required|exists:sections,id',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'عنوان المحاضرة مطلوب.',
            'title.min' => 'العنوان يجب أن يكون 3 أحرف على الأقل.',
            'title.max' => 'العنوان طويل جداً (الحد الأقصى 200 حرف).',
            'lecture_date.required' => 'تاريخ المحاضرة مطلوب.',
            'lecture_date.after_or_equal' => 'لا يمكن إنشاء محاضرة بتاريخ في الماضي.',
            'lecture_time.required' => 'وقت المحاضرة مطلوب.',
            'duration.required' => 'مدة المحاضرة مطلوبة.',
            'duration.min' => 'المدة يجب أن تكون أكبر من صفر.',
            'section_id.required' => 'يرجى اختيار الشعبة.',
            'section_id.exists' => 'الشعبة المحددة غير موجودة.',
        ];
    }
}