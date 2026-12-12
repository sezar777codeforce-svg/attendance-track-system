<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreExamTypeRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'type_name' => 'required|string|max:50|unique:exam_types,type_name',
        ];
    }

    public function messages(): array
    {
        return [
            'type_name.required' => 'اسم النوع مطلوب.',
            'type_name.unique' => 'هذا النوع موجود بالفعل! يرجى اختيار اسم آخر.',
            'type_name.max' => 'اسم النوع يجب ألا يتجاوز 50 حرفاً.',
        ];
    }
}