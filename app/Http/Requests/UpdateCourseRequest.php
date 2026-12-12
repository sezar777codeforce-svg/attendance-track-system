<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $courseId = $this->route('course');

        return [
            'course_name' => [
                'required',
                'string',
                'min:2',
                'max:100',
                Rule::unique('courses', 'course_name')->ignore($courseId),
            ],

            'course_code' => [
                'required',
                'string',
                'min:2',
                'max:20',
                Rule::unique('courses', 'course_code')->ignore($courseId),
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
                Rule::notIn([(int) $courseId]),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'course_name.required' => 'اسم المادة مطلوب.',
            'course_name.unique' => 'اسم المادة مستخدم من قبل مادة أخرى.',

            'course_code.required' => 'رمز المادة مطلوب.',
            'course_code.unique' => 'رمز المادة مستخدم من قبل مادة أخرى.',

            'credit_hours.required' => 'عدد الساعات مطلوب.',
            'credit_hours.integer' => 'عدد الساعات يجب أن يكون رقماً صحيحاً.',
            'credit_hours.min' => 'عدد الساعات يجب أن يكون بين 1 و6.',
            'credit_hours.max' => 'عدد الساعات يجب أن يكون بين 1 و6.',

            'department_id.required' => 'يرجى اختيار القسم.',
            'department_id.exists' => 'القسم المحدد غير موجود.',

            'instructor_id.required' => 'يرجى اختيار المدرس.',
            'instructor_id.exists' => 'المدرس المحدد غير صالح.',

            'semester_id.required' => 'يرجى اختيار الفصل الدراسي.',
            'semester_id.exists' => 'الفصل الدراسي المحدد غير موجود.',

            'academic_year.required' => 'السنة الدراسية مطلوبة.',

            'prerequisite_id.exists' => 'المادة السابقة المحددة غير موجودة.',
            'prerequisite_id.not_in' => 'لا يمكن اختيار المادة نفسها كمتطلب سابق.',
        ];
    }
}