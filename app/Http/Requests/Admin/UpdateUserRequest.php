<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('administrador') ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required','string','max:120'],
            'email' => [
                'required','string','email','max:150',
                Rule::unique('users','email')->ignore($this->userModel?->id ?? $this->route('user')?->id),
            ],
            // password opcional al editar
            'password' => ['nullable','string','min:8','confirmed'],
            'role' => ['required','in:administrador,cajera'],
            'active' => ['nullable','boolean'],
        ];
    }
}
