<?php

namespace App\Http\Requests\Manage;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $category = $this->route('category');

        return [
            'name' => ['required', 'string', 'min:2', 'max:80'],
            'slug' => ['required', 'alpha_dash', 'max:90', Rule::unique('categories', 'slug')->ignore($category)],
            'description' => ['nullable', 'string', 'max:300'],
        ];
    }
}
