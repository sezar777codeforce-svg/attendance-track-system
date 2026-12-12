<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateExamTypeRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $typeId = $this->route('exam_type'); // Laravel automatically matches the route parameter

        return [
            'type_name' => [
                'required', 'string', 'max:50', 
                Rule::unique('exam_types', 'type_name')->ignore($typeId)
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'type_name.required' => 'اسم النوع مطلوب.',
            'type_name.unique' => 'هذا النوع موجود بالفعل!',
            'type_name.max' => 'اسم النوع يجب ألا يتجاوز 50 حرفاً.',
        ];
    }
}