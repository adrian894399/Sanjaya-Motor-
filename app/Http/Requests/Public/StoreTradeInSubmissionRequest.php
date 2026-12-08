<?php

namespace App\Http\Requests\Public;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTradeInSubmissionRequest extends FormRequest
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
            'old_brand' => ['required', 'string', 'max:60'],
            'old_model' => ['required', 'string', 'max:120'],
            'old_year' => ['required', 'integer', 'min:2005', 'max:' . (now()->year + 1)],
            'old_mileage' => ['required', 'integer', 'min:0', 'max:500000'],
            'old_plate_number' => ['required', 'string', 'max:25'],
            'conditions' => ['required', 'array', 'min:1'],
            'conditions.*' => ['string', 'max:80'],
            'trade_in_payment' => ['required', 'string', Rule::in(['Bayar Tunai Selisih', 'Konversi DP Kredit'])],
            'photo_front' => ['required', 'image', 'max:4096'],
            'photo_rear' => ['required', 'image', 'max:4096'],
            'photo_side' => ['required', 'image', 'max:4096'],
            'photo_speedometer' => ['required', 'image', 'max:4096'],
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_wa' => ['required', 'string', 'min:9', 'max:25'],
            'customer_city' => ['required', 'string', 'max:80'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'old_plate_number.required' => 'Plat nomor motor lama wajib diisi.',
            'conditions.required' => 'Pilih minimal 1 kondisi motor lama Anda.',
            'conditions.min' => 'Pilih minimal 1 kondisi motor lama Anda.',
            'photo_front.required' => 'Foto tampak depan motor lama wajib diunggah.',
            'photo_rear.required' => 'Foto tampak belakang motor lama wajib diunggah.',
            'photo_side.required' => 'Foto tampak samping motor lama wajib diunggah.',
            'photo_speedometer.required' => 'Foto speedometer motor lama wajib diunggah.',
            'photo_front.image' => 'Foto tampak depan harus berupa file gambar (JPG/PNG/WebP).',
            'photo_rear.image' => 'Foto tampak belakang harus berupa file gambar (JPG/PNG/WebP).',
            'photo_side.image' => 'Foto tampak samping harus berupa file gambar (JPG/PNG/WebP).',
            'photo_speedometer.image' => 'Foto speedometer harus berupa file gambar (JPG/PNG/WebP).',
        ];
    }
}
