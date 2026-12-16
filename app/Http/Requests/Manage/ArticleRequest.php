<?php

namespace App\Http\Requests\Manage;

use App\Models\Article;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ArticleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->canManageArticles() ?? false;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:8', 'max:180'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'excerpt' => ['required', 'string', 'min:40', 'max:350'],
            'content' => ['required', 'string', 'min:300'],
            'cover_path' => ['required', Rule::in(Article::COVERS)],
            'status' => ['required', Rule::in(['draft', 'published'])],
        ];
    }

    public function messages(): array
    {
        return [
            'excerpt.min' => 'Лид должен быть не короче 40 символов.',
            'content.min' => 'Для полноценного материала добавьте не менее 300 символов.',
            'cover_path.required' => 'Выберите обложку материала.',
        ];
    }
}
