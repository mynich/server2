<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreArticleRequest extends FormRequest
{
    /**
     * Права проверяет ArticlePolicy в контроллере, здесь доступ не ограничиваем.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:3', 'max:255'],
            'content' => ['required', 'string', 'min:20'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Укажите заголовок новости.',
            'title.min' => 'Заголовок должен быть не короче :min символов.',
            'title.max' => 'Заголовок должен быть не длиннее :max символов.',
            'content.required' => 'Введите текст новости.',
            'content.min' => 'Текст новости должен быть не короче :min символов.',
            'image.image' => 'Файл должен быть изображением.',
            'image.mimes' => 'Допустимые форматы картинки: jpg, jpeg, png, webp.',
            'image.max' => 'Размер картинки не должен превышать 2 МБ.',
        ];
    }
}
