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
            'scheme' => ['nullable', 'string', Rule::in(['sell'])],
            'brand' => ['required', 'string', 'max:60'],
            'model' => ['required', 'string', 'max:120'],
            'year' => ['required', 'integer', 'min:2005', 'max:' . (now()->year + 1)],
            'mileage' => ['required', 'integer', 'min:0', 'max:500000'],
            'plate_number' => ['required', 'string', 'max:25'],
            'conditions' => ['required', 'array', 'min:1'],
            'conditions.*' => ['string', 'max:80'],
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
            'plate_number.required' => 'Plat nomor motor wajib diisi.',
            'conditions.required' => 'Pilih minimal 1 kondisi unit & surat motor Anda.',
            'conditions.min' => 'Pilih minimal 1 kondisi unit & surat motor Anda.',
            'photo_front.required' => 'Foto tampak depan wajib diunggah.',
            'photo_rear.required' => 'Foto tampak belakang wajib diunggah.',
            'photo_side.required' => 'Foto tampak samping wajib diunggah.',
            'photo_speedometer.required' => 'Foto speedometer wajib diunggah.',
            'photo_front.image' => 'Foto tampak depan harus berupa file gambar (JPG/PNG/WebP).',
            'photo_rear.image' => 'Foto tampak belakang harus berupa file gambar (JPG/PNG/WebP).',
            'photo_side.image' => 'Foto tampak samping harus berupa file gambar (JPG/PNG/WebP).',
            'photo_speedometer.image' => 'Foto speedometer harus berupa file gambar (JPG/PNG/WebP).',
        ];
    }
}
