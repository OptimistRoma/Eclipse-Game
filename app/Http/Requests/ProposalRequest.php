<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProposalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:8', 'max:140'],
            'summary' => ['required', 'string', 'min:20', 'max:400'],
            'body' => ['required', 'string', 'min:80', 'max:10000'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.min' => 'Сформулируйте тему подробнее — минимум 8 символов.',
            'summary.min' => 'Добавьте краткое описание от 20 символов.',
            'body.min' => 'Опишите идею материала минимум в 80 символах.',
        ];
    }
}
