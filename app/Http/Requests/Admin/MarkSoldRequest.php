<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MarkSoldRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $merge = [];

        foreach (['final_price', 'dp_amount'] as $field) {
            if ($this->has($field)) {
                $raw = $this->input($field);
                $digits = is_scalar($raw) ? preg_replace('/\D+/', '', (string) $raw) : '';
                $merge[$field] = $digits === '' ? null : $digits;
            }
        }

        if ($merge !== []) {
            $this->merge($merge);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'submission_id' => ['nullable', 'integer', 'exists:submissions,id'],
            'party_name' => ['required', 'string', 'max:120'],
            'party_nik' => ['required', 'digits:16'],
            'party_wa' => ['required', 'string', 'min:9', 'max:25'],
            'party_address' => ['required', 'string', 'max:500'],
            'payment_method' => ['required', Rule::in(['cash', 'credit'])],
            'dp_amount' => ['nullable', 'required_if:payment_method,credit', 'integer', 'min:0'],
            'tenor_months' => ['nullable', 'required_if:payment_method,credit', 'integer', 'min:1', 'max:60'],
            'final_price' => ['required', 'integer', 'min:1000000'],
            'factory_invoice_number' => ['nullable', 'string', 'max:80'],
            'bpkb_number' => ['nullable', 'string', 'max:80'],
            'bpkb_name' => ['nullable', 'string', 'max:120'],
            'stnk_date' => ['nullable', 'string', 'max:60'],
            'notes' => ['nullable', 'string', 'max:255'],
            'document_checklist' => ['nullable', 'array'],
            'document_checklist.*' => ['string', 'max:80'],
            'transaction_date' => ['required', 'date'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'party_nik.digits' => 'NIK KTP Pembeli wajib tepat 16 digit angka.',
            'dp_amount.required_if' => 'Masukkan Uang Muka / DP untuk transaksi kredit.',
            'tenor_months.required_if' => 'Masukkan tenor cicilan untuk transaksi kredit.',
        ];
    }
}
