<?php

namespace App\Http\Requests\Public;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCreditSubmissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (! $this->filled('leasing_rule_id') && $this->filled('leasing_id')) {
            $this->merge([
                'leasing_rule_id' => $this->input('leasing_id'),
            ]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'target_motorcycle_id' => ['required', 'integer', 'exists:motorcycles,id'],
            'leasing_rule_id' => ['required', 'integer', 'exists:leasing_rules,id'],
            'dp_amount' => ['required', 'integer', 'min:500000'],
            'tenor_months' => ['required', 'integer', 'min:1', 'max:120'],
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_wa' => ['required', 'string', 'min:9', 'max:25'],
            'customer_city' => ['required', 'string', 'max:80'],
            'occupation' => ['required', 'string', 'max:80'],
            'verification_method' => ['required', 'string', Rule::in(['Datang ke Showroom', 'Survei Rumah'])],
        ];
    }
}
