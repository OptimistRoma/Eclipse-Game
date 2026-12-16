<?php

namespace App\Http\Requests\Manage;

use App\Models\Proposal;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ModerationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in(array_keys(Proposal::STATUSES))],
            'moderation_note' => ['nullable', 'string', 'max:1000', 'required_if:status,rejected'],
        ];
    }

    public function messages(): array
    {
        return ['moderation_note.required_if' => 'При отклонении объясните автору, что нужно доработать.'];
    }
}
