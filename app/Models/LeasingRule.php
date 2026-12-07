<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LeasingRule extends Model
{
    use HasFactory;

    protected $table = 'leasing_rules';

    protected $fillable = [
        'nama_leasing',
        'badge_promo',
        'estimasi_acc',
        'deskripsi',
        'min_dp_persen',
        'asuransi_persen',
        'provisi_persen',
        'biaya_admin',
        'biaya_masuk_tdp',
        'maks_usia_motor',
        'skema_tenor',
        'kelebihan_utama',
        'dokumen_syarat',
        'is_active',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'min_dp_persen' => 'float',
        'asuransi_persen' => 'float',
        'provisi_persen' => 'float',
        'biaya_admin' => 'integer',
        'biaya_masuk_tdp' => 'boolean',
        'maks_usia_motor' => 'integer',
        'skema_tenor' => 'array',
        'kelebihan_utama' => 'array',
        'dokumen_syarat' => 'array',
        'is_active' => 'boolean',
    ];

    public function logs(): HasMany
    {
        return $this->hasMany(LeasingRuleLog::class, 'leasing_rule_id')->latest();
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * @return array<int, array{tenor: int, bunga: float}>
     */
    public function sortedTenors(): array
    {
        $items = collect($this->skema_tenor ?? [])
            ->filter(fn (mixed $item): bool => is_array($item) && isset($item['tenor'], $item['bunga']))
            ->map(fn (array $item): array => [
                'tenor' => (int) $item['tenor'],
                'bunga' => round((float) $item['bunga'], 2),
            ])
            ->sortBy('tenor')
            ->values()
            ->all();

        return $items;
    }

    /**
     * @return array<string, mixed>
     */
    public function toAuditSnapshot(): array
    {
        return [
            'nama_leasing' => $this->nama_leasing,
            'badge_promo' => $this->badge_promo,
            'estimasi_acc' => $this->estimasi_acc,
            'deskripsi' => $this->deskripsi,
            'min_dp_persen' => (float) $this->min_dp_persen,
            'asuransi_persen' => (float) $this->asuransi_persen,
            'provisi_persen' => (float) $this->provisi_persen,
            'biaya_admin' => (int) $this->biaya_admin,
            'biaya_masuk_tdp' => (bool) $this->biaya_masuk_tdp,
            'maks_usia_motor' => (int) $this->maks_usia_motor,
            'skema_tenor' => $this->sortedTenors(),
            'kelebihan_utama' => array_values($this->kelebihan_utama ?? []),
            'dokumen_syarat' => array_values($this->dokumen_syarat ?? []),
            'is_active' => (bool) $this->is_active,
        ];
    }
}
