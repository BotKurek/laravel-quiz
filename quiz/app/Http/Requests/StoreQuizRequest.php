<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreQuizRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:3', 'max:120', 'unique:quizzes,title'],
            'category' => ['required', 'string', 'min:2', 'max:60'],
            'description' => ['required', 'string', 'min:10', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Podaj tytuł quizu.',
            'title.min' => 'Tytuł quizu musi mieć co najmniej :min znaki.',
            'title.max' => 'Tytuł quizu może mieć maksymalnie :max znaków.',
            'title.unique' => 'Quiz o takim tytule już istnieje.',
            'category.required' => 'Podaj kategorię quizu.',
            'category.min' => 'Kategoria musi mieć co najmniej :min znaki.',
            'category.max' => 'Kategoria może mieć maksymalnie :max znaków.',
            'description.required' => 'Dodaj opis quizu.',
            'description.min' => 'Opis quizu musi mieć co najmniej :min znaków.',
            'description.max' => 'Opis quizu może mieć maksymalnie :max znaków.',
        ];
    }
}
