<?php

namespace App\Http\Requests\Public;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSellSubmissionRequest extends FormRequest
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
            'scheme' => ['required', 'string', Rule::in(['sell', 'consignment'])],
            'brand' => ['required', 'string', 'max:60'],
            'model' => ['required', 'string', 'max:120'],
            'year' => ['required', 'integer', 'min:2005', 'max:' . (now()->year + 1)],
            'mileage' => ['required', 'integer', 'min:0', 'max:500000'],
            'plate_number' => ['nullable', 'string', 'max:25'],
            'conditions' => ['nullable', 'array'],
            'conditions.*' => ['string', 'max:80'],
            'photo_front' => ['required', 'image', 'max:4096'],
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
            'photo_front.required' => 'Foto tampak depan wajib diunggah.',
            'photo_side.required' => 'Foto tampak samping wajib diunggah.',
            'photo_speedometer.required' => 'Foto speedometer wajib diunggah.',
            'photo_front.image' => 'Foto tampak depan harus berupa file gambar (JPG/PNG/WebP).',
            'photo_side.image' => 'Foto tampak samping harus berupa file gambar (JPG/PNG/WebP).',
            'photo_speedometer.image' => 'Foto speedometer harus berupa file gambar (JPG/PNG/WebP).',
        ];
    }
}
