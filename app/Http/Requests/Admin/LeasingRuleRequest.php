<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class LeasingRuleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->canManageLeasing();
    }

    protected function prepareForValidation(): void
    {
        $biayaAdminRaw = $this->input('biaya_admin');
        $biayaAdmin = is_string($biayaAdminRaw)
            ? preg_replace('/[^0-9]/', '', $biayaAdminRaw)
            : $biayaAdminRaw;

        $normalizeDecimal = static function (mixed $value): mixed {
            if (is_string($value)) {
                return str_replace(',', '.', trim($value));
            }

            return $value;
        };

        $skemaTenor = collect($this->input('skema_tenor', []))
            ->filter(function (mixed $row): bool {
                if (! is_array($row)) {
                    return false;
                }

                $tenor = trim((string) ($row['tenor'] ?? ''));
                $bunga = trim((string) ($row['bunga'] ?? ''));

                return $tenor !== '' || $bunga !== '';
            })
            ->map(fn (array $row): array => [
                'tenor' => $row['tenor'] !== null && $row['tenor'] !== '' ? (int) $row['tenor'] : null,
                'bunga' => $normalizeDecimal($row['bunga'] ?? null),
            ])
            ->values()
            ->all();

        $kelebihanUtama = collect($this->input('kelebihan_utama', []))
            ->map(fn (mixed $item): string => trim((string) $item))
            ->filter(fn (string $item): bool => $item !== '')
            ->values()
            ->all();

        $dokumenSyarat = collect($this->input('dokumen_syarat', []))
            ->map(fn (mixed $item): string => trim((string) $item))
            ->filter(fn (string $item): bool => $item !== '')
            ->values()
            ->all();

        $this->merge([
            'nama_leasing' => trim((string) $this->input('nama_leasing', '')),
            'badge_promo' => $this->filled('badge_promo') ? trim((string) $this->input('badge_promo')) : null,
            'estimasi_acc' => trim((string) $this->input('estimasi_acc', '')),
            'deskripsi' => $this->filled('deskripsi') ? trim((string) $this->input('deskripsi')) : null,
            'min_dp_persen' => $normalizeDecimal($this->input('min_dp_persen')),
            'asuransi_persen' => $normalizeDecimal($this->input('asuransi_persen')),
            'provisi_persen' => $normalizeDecimal($this->input('provisi_persen')),
            'biaya_admin' => $biayaAdmin === '' ? null : (int) $biayaAdmin,
            'biaya_masuk_tdp' => $this->boolean('biaya_masuk_tdp'),
            'is_active' => $this->boolean('is_active'),
            'skema_tenor' => $skemaTenor,
            'kelebihan_utama' => $kelebihanUtama,
            'dokumen_syarat' => $dokumenSyarat,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'nama_leasing' => ['required', 'string', 'max:120'],
            'badge_promo' => ['nullable', 'string', 'max:60'],
            'estimasi_acc' => ['required', 'string', 'max:80'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'min_dp_persen' => ['required', 'numeric', 'min:0', 'max:90'],
            'asuransi_persen' => ['required', 'numeric', 'min:0', 'max:50'],
            'provisi_persen' => ['required', 'numeric', 'min:0', 'max:50'],
            'biaya_admin' => ['required', 'integer', 'min:0', 'max:50000000'],
            'biaya_masuk_tdp' => ['required', 'boolean'],
            'maks_usia_motor' => ['required', 'integer', 'min:1', 'max:30'],
            'skema_tenor' => ['required', 'array', 'min:1'],
            'skema_tenor.*.tenor' => ['required', 'integer', 'min:1', 'max:120', 'distinct'],
            'skema_tenor.*.bunga' => ['required', 'numeric', 'min:0', 'max:20'],
            'kelebihan_utama' => ['required', 'array', 'min:1'],
            'kelebihan_utama.*' => ['required', 'string', 'max:255'],
            'dokumen_syarat' => ['required', 'array', 'min:1'],
            'dokumen_syarat.*' => ['required', 'string', 'max:255'],
            'is_active' => ['required', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama_leasing.required' => 'Nama mitra leasing wajib diisi.',
            'estimasi_acc.required' => 'Estimasi ACC wajib diisi.',
            'min_dp_persen.required' => 'Minimal DP (%) wajib diisi.',
            'asuransi_persen.required' => 'Persentase asuransi TLO wajib diisi.',
            'provisi_persen.required' => 'Persentase biaya provisi wajib diisi.',
            'biaya_admin.required' => 'Biaya admin wajib diisi.',
            'maks_usia_motor.required' => 'Maksimal usia motor wajib diisi.',
            'skema_tenor.required' => 'Minimal harus ada 1 skema tenor & bunga flat.',
            'skema_tenor.min' => 'Minimal harus ada 1 skema tenor & bunga flat.',
            'skema_tenor.*.tenor.required' => 'Tenor (bulan) pada setiap baris wajib diisi.',
            'skema_tenor.*.tenor.distinct' => 'Tidak boleh ada angka tenor bulan yang duplikat.',
            'skema_tenor.*.bunga.required' => 'Bunga flat (%/bln) pada setiap baris wajib diisi.',
            'kelebihan_utama.required' => 'Minimal masukkan 1 poin kelebihan utama leasing.',
            'kelebihan_utama.min' => 'Minimal masukkan 1 poin kelebihan utama leasing.',
            'dokumen_syarat.required' => 'Minimal masukkan 1 persyaratan dokumen wajib.',
            'dokumen_syarat.min' => 'Minimal masukkan 1 persyaratan dokumen wajib.',
        ];
    }
}
