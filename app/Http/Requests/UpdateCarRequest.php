<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'brand' => 'sometimes|required|string|max:255',
            'model' => 'sometimes|required|string|max:255',
            'year' => 'sometimes|required|integer|min:1990|max:' . (date('Y') + 1),
            'price' => 'sometimes|required|numeric|min:0',
            'description' => 'nullable|string|max:1000',
            'photos' => 'nullable|array|max:8',
            'photos.*' => 'nullable|url|max:500'
        ];
    }
}