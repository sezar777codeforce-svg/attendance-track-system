<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'full_name' => 'required|string|min:3|max:100',
            'university_id' => 'required|string|max:20|unique:students,university_id',
            'national_id' => 'required|string|size:11|unique:students,national_id|regex:/^[0-9]+$/', 
            'birth_date' => 'required|date|before:-17 years', 
            'phone' => 'required|string|min:8|max:15|regex:/^[0-9]+$/',
            'email' => 'nullable|email|max:100|unique:students,email',
            'department_id' => 'required|exists:departments,id',
            'academic_year' => 'required|in:1,2,3,4',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048', 
            'password' => 'required|string|min:8',
        ];
    }

    public function messages(): array
    {
        return [
            'full_name.required' => 'اسم الطالب مطلوب.',
            'university_id.unique' => 'الرقم الجامعي مسجل مسبقاً.',
            'national_id.size' => 'رقم الهوية يجب أن يكون 11 رقماً.',
            'national_id.regex' => 'رقم الهوية يجب أن يحتوي على أرقام فقط.',
            'national_id.unique' => 'رقم الهوية مسجل مسبقاً.',
            'birth_date.before' => 'يجب أن يكون عمر الطالب أكبر من 17 سنة.',
            'phone.regex' => 'رقم الهاتف يجب أن يحتوي على أرقام فقط.',
            'email.unique' => 'البريد الإلكتروني مسجل مسبقاً.',
            'academic_year.in' => 'السنة الدراسية يجب أن تكون بين 1 و 4.',
            'password.required' => 'يجب تعيين كلمة مرور لحساب الطالب.',
            'password.min' => 'كلمة المرور يجب أن تكون 8 أحرف على الأقل.',
        ];
    }
}