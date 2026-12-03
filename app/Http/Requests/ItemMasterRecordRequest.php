<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;
use App\Models\Unit;

class ItemMasterRecordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Route middleware enforces read/manage permissions.
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('code'))) $this->merge(['code' => strtoupper(trim($this->input('code')))]);
    }

    public function rules(): array
    {
        $isUnit = $this->routeIs('units.*');
        $record = $this->route($isUnit ? 'unit' : 'category');
        $rules = [
            'code' => ['required', 'string', 'max:'.($isUnit ? 30 : 50), 'regex:/^[A-Z0-9][A-Z0-9._-]*$/', Rule::unique($isUnit ? 'units' : 'item_categories', 'code')->ignore($record?->id)],
            'name' => 'required|string|max:255',
            'active' => 'required|boolean',
        ];
        if ($isUnit) {
            $rules['allows_fractional'] = 'required|boolean';
            $rules['conversion_unit_id'] = ['nullable', 'integer', Rule::exists('units', 'id')->when($this->boolean('active'), fn($rule) => $rule->where('active', true))];
            foreach (['conversion_quantity', 'converted_quantity'] as $field) {
                $rules[$field] = ['nullable', 'required_with:conversion_unit_id', 'numeric', 'gt:0', 'regex:/^(?:0|[1-9]\d{0,11})(?:\.\d{1,6})?$/'];
            }
        } else $rules['description'] = 'nullable|string|max:5000';
        return $rules;
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if (!$this->routeIs('units.*') || $validator->errors()->isNotEmpty() || !$this->filled('conversion_unit_id')) return;
            $currentId = $this->route('unit')?->id;
            $next = $this->integer('conversion_unit_id');
            $visited = $currentId ? [$currentId] : [];
            while ($next !== null) {
                if (in_array($next, $visited)) {
                    $validator->errors()->add('conversion_unit_id', 'A unit cannot convert to itself or form a circular conversion.');
                    return;
                }
                $visited[] = $next;
                $next = Unit::whereKey($next)->value('conversion_unit_id');
            }
        });
    }

    public function messages(): array
    {
        return [
            'code.regex' => 'Use letters, numbers, dots, underscores, or hyphens for the code.',
            'conversion_quantity.required_with' => 'Enter the quantity of this unit in the conversion.',
            'converted_quantity.required_with' => 'Enter the equivalent quantity of the other unit.',
            'conversion_quantity.regex' => 'Enter a positive quantity with up to six decimal places.',
            'converted_quantity.regex' => 'Enter a positive quantity with up to six decimal places.',
        ];
    }
}
