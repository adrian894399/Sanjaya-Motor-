<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePurchaseTransactionRequest extends FormRequest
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
            'party_name' => ['required', 'string', 'max:120'],
            'party_nik' => ['required', 'digits:16'],
            'party_wa' => ['required', 'string', 'min:9', 'max:25'],
            'party_address' => ['required', 'string', 'max:500'],
            'payment_method' => ['required', Rule::in(['cash', 'transfer', 'trade_in'])],
            'final_price' => ['required', 'integer', 'min:1000000'],
            'bank_account_info' => ['nullable', 'string', 'max:200'],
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
}
