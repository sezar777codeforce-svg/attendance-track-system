<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        // The existing route middleware and controller logic control who can add users.
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|min:3|max:100',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|min:8|max:15|regex:/^[0-9]+$/',
            'role' => 'required|string',
            'department_id' => 'nullable|required_if:role,مدرس|integer|exists:departments,id',
            'password' => 'required|string|min:8|confirmed',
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
            'email.unique' => 'هذا البريد الإلكتروني مسجل مسبقاً.',
            'phone.required' => 'رقم الهاتف مطلوب.',
            'phone.min' => 'يجب ألا يقل رقم الهاتف عن 8 أرقام.',
            'phone.max' => 'يجب ألا يزيد رقم الهاتف عن 15 رقماً.',
            'phone.regex' => 'رقم الهاتف يجب أن يحتوي على أرقام فقط.',
            'role.required' => 'يرجى اختيار دور المستخدم.',
            'department_id.required_if' => 'يرجى اختيار القسم الأكاديمي للمدرس.',
            'department_id.exists' => 'القسم الأكاديمي المختار غير موجود.',
            'password.required' => 'كلمة المرور مطلوبة.',
            'password.min' => 'يجب ألا تقل كلمة المرور عن 8 أحرف.',
            'password.confirmed' => 'تأكيد كلمة المرور غير متطابق.',
            'image.image' => 'الملف المختار يجب أن يكون صورة.',
            'image.mimes' => 'يُسمح فقط بصور JPG وJPEG وPNG.',
            'image.max' => 'يجب ألا يتجاوز حجم الصورة 5 ميجابايت.',
        ];
    }
}