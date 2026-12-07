<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StockLocationRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('code'))) $this->merge(['code' => strtoupper(trim($this->input('code')))]);
        $this->merge(['main_slot' => $this->input('type') === 'main' ? 1 : null]);
    }

    public function rules(): array
    {
        $id = $this->route('location')?->id;
        return ['code' => ['required', 'string', 'max:50', 'regex:/^[A-Z0-9][A-Z0-9._-]*$/', Rule::unique('locations', 'code')->ignore($id)],
            'name' => 'required|string|max:255', 'type' => 'required|in:main,store,used',
            'main_slot' => ['nullable', Rule::unique('locations', 'main_slot')->ignore($id)],
            'description' => 'nullable|string|max:5000', 'active' => 'required|boolean'];
    }

    public function messages(): array { return ['main_slot.unique' => 'A main store already exists. Choose Store or Used items.']; }
}
