<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Дозволити всім (можна змінити на auth()->check())
    }

    public function rules(): array
    {
        return [
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'year' => 'required|integer|min:1990|max:' . (date('Y') + 1),
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:1000',
            'photos' => 'nullable|array|max:8',
            'photos.*' => 'nullable|url|max:500'
        ];
    }

    public function messages(): array
    {
        return [
            'brand.required' => 'Марка автомобіля обовʼязкова!',
            'model.required' => 'Модель автомобіля обовʼязкова!',
            'year.required' => 'Рік випуску обовʼязковий!',
            'year.min' => 'Рік не може бути менше 1990!',
            'year.max' => 'Рік не може бути більше поточного!',
            'price.required' => 'Ціна обовʼязкова!',
            'price.min' => 'Ціна не може бути відʼємною!',
            'photos.max' => 'Максимум 8 фото!',
            'photos.*.url' => 'Фото має бути валідним URL!',
        ];
    }
}