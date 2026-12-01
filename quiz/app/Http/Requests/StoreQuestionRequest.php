<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreQuestionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'question' => ['required', 'string', 'min:5', 'max:255'],
            'options' => ['required', 'array', 'size:4'],
            'options.a' => ['required', 'string', 'max:150'],
            'options.b' => ['required', 'string', 'max:150'],
            'options.c' => ['required', 'string', 'max:150'],
            'options.d' => ['required', 'string', 'max:150'],
            'correct' => ['required', 'in:a,b,c,d'],
        ];
    }

    public function messages(): array
    {
        return [
            'question.required' => 'Wpisz treść pytania.',
            'question.min' => 'Treść pytania musi mieć co najmniej :min znaków.',
            'question.max' => 'Treść pytania może mieć maksymalnie :max znaków.',
            'options.a.required' => 'Uzupełnij odpowiedź A.',
            'options.b.required' => 'Uzupełnij odpowiedź B.',
            'options.c.required' => 'Uzupełnij odpowiedź C.',
            'options.d.required' => 'Uzupełnij odpowiedź D.',
            'correct.required' => 'Wskaż poprawną odpowiedź.',
            'correct.in' => 'Poprawna odpowiedź musi być jedną z opcji A, B, C lub D.',
        ];
    }
}
