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

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'target_motorcycle_id' => ['required', 'integer', 'exists:motorcycles,id'],
            'leasing_id' => ['required', 'integer', 'exists:leasings,id'],
            'dp_amount' => ['required', 'integer', 'min:500000'],
            'tenor_months' => ['required', 'integer', Rule::in([11, 17, 23, 29, 35])],
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_wa' => ['required', 'string', 'min:9', 'max:25'],
            'customer_city' => ['required', 'string', 'max:80'],
            'occupation' => ['required', 'string', 'max:80'],
            'verification_method' => ['required', 'string', Rule::in(['Datang ke Showroom', 'Survei Rumah'])],
        ];
    }
}
