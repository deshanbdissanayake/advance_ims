<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('item_code'))) $this->merge(['item_code' => strtoupper(trim($this->input('item_code')))]);
    }

    public function rules(): array
    {
        $active = $this->boolean('active');
        return [
            'item_code' => ['required', 'string', 'max:100', 'regex:/^[A-Z0-9][A-Z0-9._-]*$/', Rule::unique('items', 'item_code')->ignore($this->route('item')?->id)],
            'name' => 'required|string|max:255',
            'category_id' => ['required', 'integer', Rule::exists('item_categories', 'id')->when($active, fn($rule) => $rule->where('active', true))],
            'base_unit_id' => ['required', 'integer', Rule::exists('units', 'id')->when($active, fn($rule) => $rule->where('active', true))],
            'notes' => 'nullable|string|max:10000',
            'active' => 'required|boolean',
            'conversions' => 'prohibited',
        ];
    }

    public function messages(): array
    {
        return [
            'item_code.regex' => 'Use letters, numbers, dots, underscores, or hyphens for the item code.',
            'conversions.prohibited' => 'Configure conversion rates in Units, then select a unit for this item.',
        ];
    }
}
