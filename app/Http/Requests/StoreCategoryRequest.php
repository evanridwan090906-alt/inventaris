<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // We use middleware for authorization
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ];
    }
    
    public function messages(): array
    {
        return [
            'name.required' => 'Nama kategori tidak boleh kosong.',
        ];
    }
}
