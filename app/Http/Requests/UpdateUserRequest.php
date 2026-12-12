<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $userId = $this->route('user');

        return [
            'name' => 'required|string|min:3|max:100',
            'email' => 'required|email|unique:users,email,' . $userId,
            'phone' => 'required|string|min:8|max:15|regex:/^[0-9]+$/',
            'role' => 'required|string',
            'department_id' => 'nullable|required_if:role,مدرس|integer|exists:departments,id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'اسم المستخدم مطلوب.',
            'name.min' => 'يجب ألا يقل الاسم عن 3 أحرف.',
            'name.max' => 'يجب ألا يزيد الاسم عن 100 حرف.',
            'email.required' => 'البريد الإلكتروني مطلوب.',
            'email.email' => 'يرجى إدخال بريد إلكتروني صحيح.',
            'email.unique' => 'هذا البريد الإلكتروني مستخدم من قبل حساب آخر.',
            'phone.required' => 'رقم الهاتف مطلوب.',
            'phone.min' => 'يجب ألا يقل رقم الهاتف عن 8 أرقام.',
            'phone.max' => 'يجب ألا يزيد رقم الهاتف عن 15 رقماً.',
            'phone.regex' => 'رقم الهاتف يجب أن يحتوي على أرقام فقط.',
            'role.required' => 'يرجى اختيار دور المستخدم.',
            'department_id.required_if' => 'يرجى اختيار القسم الأكاديمي للمدرس.',
            'department_id.exists' => 'القسم الأكاديمي المختار غير موجود.',
            'image.image' => 'الملف المختار يجب أن يكون صورة.',
            'image.mimes' => 'يُسمح فقط بصور JPG وJPEG وPNG.',
            'image.max' => 'يجب ألا يتجاوز حجم الصورة 5 ميجابايت.',
        ];
    }
}