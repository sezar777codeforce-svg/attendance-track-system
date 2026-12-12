<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $studentId = $this->route('student');

        return [
            'full_name' => 'required|string|min:3|max:100',
            'university_id' => 'required|string|max:20|unique:students,university_id,' . $studentId,
            'national_id' => 'required|string|size:11|unique:students,national_id,' . $studentId . '|regex:/^[0-9]+$/',
            'birth_date' => 'required|date|before:-17 years',
            'phone' => 'required|string|min:8|max:15|regex:/^[0-9]+$/',
            'email' => 'nullable|email|max:100|unique:students,email,' . $studentId,
            'department_id' => 'required|exists:departments,id',
            'academic_year' => 'required|in:1,2,3,4',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'national_id.size' => 'رقم الهوية يجب أن يكون 11 رقماً.',
            'birth_date.before' => 'يجب أن يكون عمر الطالب أكبر من 17 سنة.',
            'university_id.unique' => 'الرقم الجامعي مسجل مسبقاً.',
            'national_id.unique' => 'رقم الهوية مسجل مسبقاً.',
            'email.unique' => 'البريد الإلكتروني مسجل مسبقاً.',
            'phone.regex' => 'رقم الهاتف يجب أن يحتوي على أرقام فقط.',
        ];
    }
}