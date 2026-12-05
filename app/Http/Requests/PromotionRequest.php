<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PromotionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'type' => ['required', 'in:percent,fixed'],
            'value' => [
                'required',
                'integer',
                'min:1',
                Rule::when($this->input('type') === 'percent', ['max:100']),
            ],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'is_active' => ['nullable', 'boolean'],
            'menu_ids' => ['required', 'array', 'min:1'],
            'menu_ids.*' => ['integer', 'exists:menus,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'menu_ids.required' => 'Pilih minimal satu menu untuk promo ini.',
            'value.max' => 'Potongan persen maksimal 100.',
        ];
    }
}
