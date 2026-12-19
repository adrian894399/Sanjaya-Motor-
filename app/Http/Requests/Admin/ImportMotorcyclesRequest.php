<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ImportMotorcyclesRequest extends FormRequest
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
            'file' => [
                'required',
                'file',
                'max:20480',
                static function (string $attribute, mixed $value, \Closure $fail): void {
                    $ext = strtolower((string) $value->getClientOriginalExtension());
                    if (! in_array($ext, ['xlsx', 'csv', 'txt'], true)) {
                        $fail('File data motor wajib berformat Excel (.xlsx) atau CSV (.csv).');
                    }
                },
            ],
            'photos_zip' => [
                'nullable',
                'file',
                'max:204800',
                static function (string $attribute, mixed $value, \Closure $fail): void {
                    $ext = strtolower((string) $value->getClientOriginalExtension());
                    if ($ext !== 'zip') {
                        $fail('File kumpulan foto opsional wajib berformat arsip .zip.');
                    }
                },
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'file.required' => 'Pilih file Excel (.xlsx) atau CSV (.csv) terlebih dahulu.',
            'file.max' => 'Ukuran file data maksimal 20 MB.',
            'photos_zip.max' => 'Ukuran file ZIP foto maksimal 200 MB.',
        ];
    }
}
