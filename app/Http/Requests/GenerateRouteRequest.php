<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GenerateRouteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'prompt' => ['required', 'string', 'min:5', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'prompt.required' => 'Введите описание маршрута.',
            'prompt.min' => 'Запрос должен содержать минимум 5 символов.',
            'prompt.max' => 'Запрос слишком длинный.',
        ];
    }
}