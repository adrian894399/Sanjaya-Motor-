<?php

namespace App\Services;

use App\Models\PriceDeductionRule;
use App\Models\ReferencePrice;

class ValuationService
{
    /**
     * Taksiran Hybrid Otomatis berdasarkan tabel reference_prices & price_deduction_rules.
     *
     * @param  array<int, string>  $selectedRuleKeys
     * @return array<string, mixed>
     */
    public function estimate(string $brand, string $modelVariant, int $year, array $selectedRuleKeys = []): array
    {
        $reference = ReferencePrice::query()
            ->active()
            ->whereRaw('LOWER(brand) = ?', [strtolower(trim($brand))])
            ->whereRaw('LOWER(model_variant) = ?', [strtolower(trim($modelVariant))])
            ->where('year', $year)
            ->first();

        if (! $reference) {
            return [
                'matched' => false,
                'min_estimate' => null,
                'max_estimate' => null,
                'mid_estimate' => null,
                'total_deduction' => 0,
                'deduction_details' => [],
                'message' => 'Menunggu Penilaian Tim Showroom',
            ];
        }

        $rules = PriceDeductionRule::query()
            ->whereIn('rule_key', $selectedRuleKeys)
            ->get();

        $minDeduction = 0;
        $maxDeduction = 0;
        $details = [];

        foreach ($rules as $rule) {
            $deductMin = $rule->calculateDeduction($reference->min_price);
            $deductMax = $rule->calculateDeduction($reference->max_price);
            $minDeduction += $deductMin;
            $maxDeduction += $deductMax;
            $details[] = [
                'rule_key' => $rule->rule_key,
                'label' => $rule->label,
                'amount' => $deductMin,
            ];
        }

        $minEstimate = max(1000000, $reference->min_price - $minDeduction);
        $maxEstimate = max($minEstimate, $reference->max_price - $maxDeduction);
        $midEstimate = (int) (round((($minEstimate + $maxEstimate) / 2) / 100000) * 100000);

        return [
            'matched' => true,
            'reference_id' => $reference->id,
            'base_min' => $reference->min_price,
            'base_max' => $reference->max_price,
            'min_estimate' => $minEstimate,
            'max_estimate' => $maxEstimate,
            'mid_estimate' => $midEstimate,
            'total_deduction' => $minDeduction,
            'deduction_details' => $details,
            'message' => null,
        ];
    }
}
