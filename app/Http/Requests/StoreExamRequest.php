<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreExamRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'exam_type_id' => 'required|exists:exam_types,id',
            'exam_date' => 'required|date_format:Y-m-d',
            'exam_time' => 'required|date_format:H:i',
            'duration' => 'required|integer|min:1|max:1440',
            'max_grade' => 'required|numeric|between:10,100|decimal:0,2',
            'min_grade' => 'required|numeric|min:0|lt:max_grade|decimal:0,2',
            'section_id' => 'required|exists:sections,id',
            'room' => 'required|string|max:50',
        ];
    }

    public function messages(): array
    {
        return [
            'exam_type_id.required' => 'يرجى اختيار نوع الامتحان.',
            'exam_type_id.exists' => 'نوع الامتحان غير موجود.',
            'exam_date.required' => 'تاريخ الامتحان مطلوب.',
            'exam_date.date_format' => 'صيغة التاريخ غير صحيحة.',
            'exam_time.required' => 'وقت الامتحان مطلوب.',
            'exam_time.date_format' => 'صيغة الوقت غير صحيحة.',
            'duration.required' => 'مدة الامتحان مطلوبة.',
            'duration.integer' => 'المدة يجب أن تكون رقماً.',
            'duration.min' => 'المدة يجب أن تكون دقيقة واحدة على الأقل.',
            'duration.max' => 'المدة طويلة جداً (الحد الأقصى 1440 دقيقة).',
            'max_grade.required' => 'الدرجة العظمى مطلوبة.',
            'max_grade.between' => 'الدرجة العظمى يجب أن تكون بين 10 و100.',
            'min_grade.required' => 'درجة النجاح مطلوبة.',
            'min_grade.lt' => 'الدرجة الدنيا يجب أن تكون أقل من العظمى.',
            'section_id.required' => 'يرجى اختيار الشعبة.',
            'section_id.exists' => 'الشعبة المختارة غير موجودة.',
            'room.required' => 'القاعة مطلوبة.',
            'room.max' => 'اسم القاعة يجب ألا يتجاوز 50 حرفاً.',
        ];
    }
}