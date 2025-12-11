<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('administrador') ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required','string','max:120'],
            'email' => ['required','string','email','max:150','unique:users,email'],
            'password' => ['required','string','min:8','confirmed'],
            'role' => ['required','in:administrador,cajera'],
            'active' => ['nullable','boolean'],
        ];
    }
}
