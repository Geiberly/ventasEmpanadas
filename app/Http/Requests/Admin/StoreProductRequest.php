<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('administrador') ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'sku' => ['required', 'string', 'max:50', 'unique:products,sku'],
            'price_usd' => ['required', 'numeric', 'min:0'],
            'unlimited_stock' => ['nullable', 'boolean'],
            'stock' => [
                Rule::requiredIf(fn () => ! $this->boolean('unlimited_stock')),
                'integer',
                'min:0',
            ],
            'active' => ['nullable', 'boolean'],

            // 👇 agrega esto
            'category_id' => ['nullable', 'exists:product_categories,id'],
        ];
    }
}
