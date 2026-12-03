<?php

namespace App\Http\Requests\Admin;

use App\Models\Motorcycle;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMotorcycleRequest extends FormRequest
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
            'brand' => ['required', 'string', Rule::in(Motorcycle::BRANDS)],
            'model' => ['required', 'string', 'max:120'],
            'style' => ['required', 'string', Rule::in(Motorcycle::STYLES)],
            'year' => ['required', 'integer', 'min:2005', 'max:' . (now()->year + 1)],
            'color' => ['required', 'string', 'max:60'],
            'mileage' => ['required', 'integer', 'min:0', 'max:500000'],
            'engine_cc' => ['required', 'integer', 'min:50', 'max:1500'],
            'plate_number' => ['required', 'string', 'max:25'],
            'frame_number' => ['required', 'string', 'max:60'],
            'engine_number' => ['required', 'string', 'max:60'],
            'tax_status' => ['required', 'string', 'max:80'],
            'price' => ['required', 'integer', 'min:1000000'],
            'highlight_badge' => ['nullable', 'string', 'max:50'],
            'description' => ['nullable', 'string', 'max:2000'],
            'photos' => ['nullable', 'array', 'max:6'],
            'photos.*' => ['image', 'max:4096'],
        ];
    }
}
