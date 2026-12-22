<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CommentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'text' => ['required', 'string', 'min:3', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'text.required' => 'Введите текст комментария.',
            'text.min' => 'Комментарий должен быть не короче :min символов.',
            'text.max' => 'Комментарий должен быть не длиннее :max символов.',
        ];
    }
}
