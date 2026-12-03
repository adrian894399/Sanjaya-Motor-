<?php

namespace App\Http\Requests\Public;

use App\Models\InspectionBooking;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBookingRequest extends FormRequest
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
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_wa' => ['required', 'string', 'min:9', 'max:25'],
            'visit_date' => ['required', 'date', 'after_or_equal:today'],
            'visit_slot' => ['required', 'string', Rule::in(InspectionBooking::SLOTS)],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'customer_name.required' => 'Nama lengkap wajib diisi.',
            'customer_wa.required' => 'Nomor WhatsApp aktif wajib diisi.',
            'visit_date.after_or_equal' => 'Tanggal kunjungan minimal hari ini.',
            'visit_slot.in' => 'Pilih sesi kunjungan yang tersedia.',
        ];
    }
}
