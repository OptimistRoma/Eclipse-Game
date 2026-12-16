<?php

namespace App\Http\Requests\Manage;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $managedUser = $this->route('user');
        $isEdit = $managedUser !== null;

        return [
            'name' => ['required', 'string', 'min:2', 'max:60'],
            'email' => ['required', 'email', 'max:120', Rule::unique('users', 'email')->ignore($managedUser)],
            'bio' => ['nullable', 'string', 'max:600'],
            // Администратор создаётся только сидером или Artisan-командой.
            'role' => ['required', Rule::in(['user', 'editor'])],
            'password' => [$isEdit ? 'nullable' : 'required', 'confirmed', Password::min(8)->letters()->numbers()],
        ];
    }
}
