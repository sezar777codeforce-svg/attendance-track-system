<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        // The existing route middleware controls who can add courses.
        return true;
    }

    public function rules(): array
    {
        return [
            'course_name' => [
                'required',
                'string',
                'min:2',
                'max:100',
                'unique:courses,course_name',
            ],

            'course_code' => [
                'required',
                'string',
                'min:2',
                'max:20',
                'unique:courses,course_code',
            ],

            'credit_hours' => [
                'required',
                'integer',
                'min:1',
                'max:6',
            ],

            'department_id' => [
                'required',
                'integer',
                'exists:departments,id',
            ],

            'instructor_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->where('role', 'مدرس'),
            ],

            'semester_id' => [
                'required',
                'integer',
                'exists:semesters,id',
            ],

            'academic_year' => [
                'required',
                'string',
                'max:20',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'prerequisite_id' => [
                'nullable',
                'integer',
                'exists:courses,id',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'course_name.required' => 'اسم المادة مطلوب.',
            'course_name.unique' => 'اسم المادة هذا موجود مسبقاً.',
            'course_name.min' => 'اسم المادة يجب أن يحتوي على حرفين على الأقل.',

            'course_code.required' => 'رمز المادة مطلوب.',
            'course_code.unique' => 'رمز المادة مستخدم مسبقاً.',
            'course_code.min' => 'رمز المادة يجب أن يحتوي على حرفين على الأقل.',

            'credit_hours.required' => 'عدد الساعات مطلوب.',
            'credit_hours.integer' => 'عدد الساعات يجب أن يكون رقماً صحيحاً.',
            'credit_hours.min' => 'عدد الساعات يجب ألا يقل عن ساعة واحدة.',
            'credit_hours.max' => 'عدد الساعات يجب ألا يزيد عن 6 ساعات.',

            'department_id.required' => 'يرجى اختيار القسم.',
            'department_id.exists' => 'القسم المحدد غير موجود.',

            'instructor_id.required' => 'يرجى اختيار المدرس.',
            'instructor_id.exists' => 'المدرس المحدد غير صالح.',

            'semester_id.required' => 'يرجى اختيار الفصل الدراسي.',
            'semester_id.exists' => 'الفصل الدراسي المحدد غير موجود.',

            'academic_year.required' => 'السنة الدراسية مطلوبة.',
            'academic_year.max' => 'السنة الدراسية طويلة جداً.',

            'prerequisite_id.exists' => 'المادة السابقة المحددة غير موجودة.',
        ];
    }
}