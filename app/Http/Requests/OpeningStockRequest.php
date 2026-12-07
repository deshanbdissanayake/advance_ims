<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OpeningStockRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    protected function prepareForValidation(): void
    {
        if (is_array($this->input('lines'))) $this->merge(['lines' => array_values($this->input('lines'))]);
    }

    public function rules(): array
    {
        return [
            'submission_key' => ['required', 'uuid', Rule::unique('opening_stocks')->ignore($this->route('opening')?->id)],
            'opening_date' => 'required|date_format:Y-m-d|before_or_equal:today',
            'reference' => 'nullable|string|max:150', 'notes' => 'nullable|string|max:5000',
            'action' => 'nullable|in:draft,post',
            'lines' => 'required|array|min:1|max:100',
            'lines.*' => 'array:item_id,location_id,unit_id,quantity,unit_cost,fifo_date',
            'lines.*.item_id' => ['required', 'integer', Rule::exists('items', 'id')->where('active', true)],
            'lines.*.location_id' => ['required', 'integer', Rule::exists('locations', 'id')->where('active', true)],
            'lines.*.unit_id' => ['required', 'integer', Rule::exists('units', 'id')->where('active', true)],
            'lines.*.quantity' => ['required', 'numeric', 'gt:0', 'regex:/^(?:0|[1-9]\d{0,11})(?:\.\d{1,6})?$/'],
            'lines.*.unit_cost' => ['required', 'numeric', 'min:0', 'regex:/^(?:0|[1-9]\d{0,11})(?:\.\d{1,8})?$/'],
            'lines.*.fifo_date' => 'required|date_format:Y-m-d|before_or_equal:opening_date',
        ];
    }

    public function messages(): array
    {
        return ['submission_key.unique' => 'This opening stock form was already saved. Open it from the opening stock list.',
            'lines.*.quantity.regex' => 'Quantities may have up to 12 whole digits and six decimal places.',
            'lines.*.unit_cost.regex' => 'Costs may have up to 12 whole digits and eight decimal places.',
            'lines.*.fifo_date.before_or_equal' => 'The FIFO layer date must be on or before the opening date.'];
    }
}
